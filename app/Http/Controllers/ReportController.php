<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Transaction;
use DateTimeImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        return view('reports.index', $this->reportData($request));
    }

    public function preview(Request $request): View
    {
        return view('reports._report', $this->reportData($request));
    }

    public function export(Request $request): StreamedResponse
    {
        $data = $this->reportData($request);
        $format = $request->input('format') === 'excel' ? 'excel' : 'csv';
        $filename = 'laporan-'.$data['startDate'].'-'.$data['endDate'].($format === 'excel' ? '.xlsx' : '.csv');
        $rows = $this->exportRows($data);

        return $format === 'excel'
            ? $this->downloadExcel($filename, $rows)
            : $this->downloadCsv($filename, $rows);
    }

    /**
     * @return array{startDate: string, endDate: string, periodLabel: string, transactions: Collection<int, Transaction>, expenses: Collection<int, Expense>, revenue: int, expenseTotal: int, netProfit: int}
     */
    private function reportData(Request $request): array
    {
        $startDate = $this->parseDate($request->input('start_date'), now()->toDateString());
        $endDate = $this->parseDate($request->input('end_date'), now()->toDateString());

        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $transactions = Transaction::query()
            ->with('items')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('created_at')
            ->get();

        $expenses = Expense::query()
            ->whereBetween('month', [substr($startDate, 0, 7), substr($endDate, 0, 7)])
            ->orderBy('month')
            ->orderBy('name')
            ->get();

        $revenue = (int) $transactions->where('status', 'selesai')->sum('total');
        $expenseTotal = (int) $expenses->sum('amount');

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'periodLabel' => Carbon::parse($startDate)->translatedFormat('d M Y').' – '.Carbon::parse($endDate)->translatedFormat('d M Y'),
            'transactions' => $transactions,
            'expenses' => $expenses,
            'revenue' => $revenue,
            'expenseTotal' => $expenseTotal,
            'netProfit' => $revenue - $expenseTotal,
        ];
    }

    private function parseDate(mixed $value, string $default): string
    {
        if (! is_string($value)) {
            return $default;
        }

        $date = DateTimeImmutable::createFromFormat('Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value ? $value : $default;
    }

    /**
     * @param  array{startDate: string, endDate: string, periodLabel: string, transactions: Collection<int, Transaction>, expenses: Collection<int, Expense>, revenue: int, expenseTotal: int, netProfit: int}  $data
     * @return array<int, array<int, string|int>>
     */
    private function exportRows(array $data): array
    {
        $rows = [
            ['Laporan Transaksi Sumber Urip'],
            ['Periode', $data['periodLabel']],
            ['Dicetak', now()->translatedFormat('d M Y, H:i')],
            [],
            ['Ringkasan'],
            ['Total Pendapatan', $data['revenue']],
            ['Total Transaksi', $data['transactions']->where('status', 'selesai')->count()],
            ['Total Pengeluaran', $data['expenseTotal']],
            ['Laba Bersih', $data['netProfit']],
            [],
            ['Daftar Transaksi'],
            ['Invoice', 'Tanggal', 'Item', 'Total', 'Pembayaran', 'Status'],
        ];

        foreach ($data['transactions'] as $transaction) {
            $rows[] = [
                $transaction->invoice_number,
                $transaction->created_at->format('Y-m-d H:i'),
                (int) $transaction->items->sum('quantity'),
                $transaction->total,
                ucfirst($transaction->payment_method),
                ucfirst($transaction->status),
            ];
        }

        $rows[] = [];
        $rows[] = ['Detail Item Transaksi'];
        $rows[] = ['Invoice', 'Produk', 'Qty', 'Harga', 'Subtotal'];

        foreach ($data['transactions'] as $transaction) {
            foreach ($transaction->items as $item) {
                $rows[] = [
                    $transaction->invoice_number,
                    $item->product_name,
                    $item->quantity,
                    $item->price,
                    $item->subtotal,
                ];
            }
        }

        $rows[] = [];
        $rows[] = ['Pengeluaran'];
        $rows[] = ['Jenis', 'Bulan', 'Nominal'];

        foreach ($data['expenses'] as $expense) {
            $rows[] = [$expense->name, (string) $expense->month, $expense->amount];
        }

        $rows[] = ['Total Pengeluaran', '', $data['expenseTotal']];
        $rows[] = ['Laba Bersih', '', $data['netProfit']];

        return $rows;
    }

    /**
     * @param  array<int, array<int, string|int>>  $rows
     */
    private function downloadCsv(string $filename, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @param  array<int, array<int, string|int>>  $rows
     */
    private function downloadExcel(string $filename, array $rows): StreamedResponse
    {
        $escape = fn (string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $cell = function (string|int $value, int $index, int $rowNumber): string {
            $ref = chr(65 + $index).$rowNumber;

            return is_int($value)
                ? '<c r="'.$ref.'"><v>'.$value.'</v></c>'
                : '<c r="'.$ref.'" t="inlineStr"><is><t>'.$value.'</t></is></c>';
        };

        $sheetRows = collect($rows)
            ->map(function (array $row, int $rowNumber) use ($escape, $cell) {
                $cells = collect($row)
                    ->map(fn ($value, $index) => $cell(is_string($value) ? $escape($value) : $value, $index, $rowNumber + 1))
                    ->implode('');

                return '<row r="'.($rowNumber + 1).'">'.$cells.'</row>';
            })
            ->implode('');

        $files = [
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Laporan" sheetId="1" r:id="rId1"/></sheets></workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>',
            'xl/worksheets/sheet1.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.$sheetRows.'</sheetData></worksheet>',
        ];

        return response()->streamDownload(function () use ($files) {
            $path = tempnam(sys_get_temp_dir(), 'xlsx');
            $zip = new \ZipArchive;
            $zip->open($path, \ZipArchive::OVERWRITE);
            foreach ($files as $name => $content) {
                $zip->addFromString($name, $content);
            }
            $zip->close();
            readfile($path);
            unlink($path);
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }
}
