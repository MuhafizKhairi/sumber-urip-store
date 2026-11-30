<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date', now()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $search = $request->string('search')->trim()->toString();

        $query = $this->filteredQuery($request);

        $totalRevenue = (clone $query)
            ->where('status', 'selesai')
            ->sum('total');

        $transactions = $query
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('transactions.index', compact('transactions', 'totalRevenue', 'startDate', 'endDate', 'search'));
    }

    public function export(Request $request): StreamedResponse
    {
        $format = $request->input('format') === 'excel' ? 'excel' : 'csv';
        $startDate = $request->input('start_date', now()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $rows = $this->filteredQuery($request)
            ->latest('created_at')
            ->get()
            ->map(fn (Transaction $transaction) => [
                $transaction->invoice_number,
                $transaction->created_at->format('Y-m-d H:i'),
                (int) $transaction->items_sum_quantity,
                $transaction->total,
                ucfirst($transaction->payment_method),
                ucfirst($transaction->status),
            ]);

        $header = ['Invoice', 'Tanggal', 'Item', 'Total', 'Pembayaran', 'Status'];
        $filename = 'transaksi-'.$startDate.'-'.$endDate.($format === 'excel' ? '.xlsx' : '.csv');

        return $format === 'excel'
            ? $this->downloadExcel($filename, $header, $rows)
            : $this->downloadCsv($filename, $header, $rows);
    }

    private function filteredQuery(Request $request): Builder
    {
        $startDate = $request->input('start_date', now()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $search = $request->string('search')->trim()->toString();

        return Transaction::query()
            ->withSum('items', 'quantity')
            ->when($startDate !== '', fn ($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate !== '', fn ($q) => $q->whereDate('created_at', '<=', $endDate))
            ->when($search !== '', fn ($q) => $q->where('invoice_number', 'like', "%{$search}%"));
    }

    /**
     * @param  array<int, string>  $header
     * @param  Collection<int, array<int, string|int>>  $rows
     */
    private function downloadCsv(string $filename, array $header, $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $header);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @param  array<int, string>  $header
     * @param  Collection<int, array<int, string|int>>  $rows
     */
    private function downloadExcel(string $filename, array $header, $rows): StreamedResponse
    {
        $escape = fn (string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $cell = function (string|int $value, int $index, int $rowNumber): string {
            $ref = chr(65 + $index).$rowNumber;

            return is_int($value)
                ? '<c r="'.$ref.'"><v>'.$value.'</v></c>'
                : '<c r="'.$ref.'" t="inlineStr"><is><t>'.$value.'</t></is></c>';
        };

        $sheetRows = collect([$header, ...$rows->all()])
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
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Transaksi" sheetId="1" r:id="rId1"/></sheets></workbook>',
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

    public function show(Transaction $transaction): View
    {
        $transaction->load('items.product');

        return view('transactions.show', compact('transaction'));
    }

    public function cancel(Transaction $transaction): RedirectResponse
    {
        if ($transaction->isCancelled()) {
            return back()->withErrors(['transaction' => 'Transaksi ini sudah dibatalkan.']);
        }

        DB::transaction(function () use ($transaction) {
            $transaction->load('items.product');

            foreach ($transaction->items as $item) {
                $product = $item->product;

                if ($product && $product->track_stock) {
                    $product->increment('stock', $item->quantity);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'type' => 'masuk',
                        'quantity' => $item->quantity,
                        'note' => "Pembatalan transaksi {$transaction->invoice_number}",
                        'transaction_id' => $transaction->id,
                        'movement_date' => now()->toDateString(),
                    ]);
                }
            }

            $transaction->update([
                'status' => 'batal',
                'cancelled_at' => now(),
            ]);
        });

        return back()->with('success', 'Transaksi berhasil dibatalkan dan stok telah dikembalikan.');
    }
}
