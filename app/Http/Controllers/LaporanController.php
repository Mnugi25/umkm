<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Transaksi::with(['user', 'detailTransaksi.barang']);

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        $transaksis = $query->orderBy('created_at', 'desc')->get();

        return view('admin.laporan.index', compact('transaksis', 'startDate', 'endDate'));
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Transaksi::with(['user', 'detailTransaksi.barang']);

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        $transaksis = $query->orderBy('created_at', 'desc')->get();

        $filename = "laporan_penjualan_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['No', 'Tanggal', 'Kode Transaksi', 'Kasir', 'Barang (Qty @ Harga)', 'Total Pembayaran'];

        $callback = function() use($transaksis, $columns) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM to fix Excel encoding issues
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, $columns, ';');

            foreach ($transaksis as $index => $transaksi) {
                $barangList = [];
                foreach ($transaksi->detailTransaksi as $detail) {
                    $barangName = $detail->barang->nama_barang ?? 'Barang';
                    $barangList[] = "{$barangName} ({$detail->jumlah} @ Rp" . number_format($detail->harga_satuan, 0, ',', '.') . ")";
                }
                $barangStr = implode(', ', $barangList);

                fputcsv($file, [
                    $index + 1,
                    $transaksi->created_at->format('Y-m-d H:i:s'),
                    $transaksi->kode_transaksi,
                    $transaksi->user->name ?? 'Kasir',
                    $barangStr,
                    $transaksi->total_harga
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:csv,txt'
        ]);

        $file = $request->file('excel_file');
        $filePath = $file->getRealPath();

        // Open the file
        if (($handle = fopen($filePath, 'r')) !== FALSE) {
            // Read UTF-8 BOM if present
            $bom = fread($handle, 3);
            if ($bom != chr(0xEF) . chr(0xBB) . chr(0xBF)) {
                rewind($handle);
            }

            // Read the header row
            $header = fgetcsv($handle, 1000, ';');
            if (!$header || count($header) < 5) {
                // Try comma separated if semicolon failed
                rewind($handle);
                $bom = fread($handle, 3);
                if ($bom != chr(0xEF) . chr(0xBB) . chr(0xBF)) {
                    rewind($handle);
                }
                $header = fgetcsv($handle, 1000, ',');
                $delimiter = ',';
            } else {
                $delimiter = ';';
            }

            // Verify headers
            if (!$header || !in_array('Kode Transaksi', $header)) {
                return redirect()->back()->with('error', 'Format header CSV tidak valid. Harus mengandung kolom: Kode Transaksi');
            }

            // Map header indexes
            $headerFlip = array_flip($header);
            $idxTanggal = $headerFlip['Tanggal'] ?? null;
            $idxKode = $headerFlip['Kode Transaksi'] ?? null;
            $idxKasir = $headerFlip['Kasir'] ?? null;
            $idxBarang = $headerFlip['Barang (Qty @ Harga)'] ?? null;
            $idxTotal = $headerFlip['Total Pembayaran'] ?? null;

            if ($idxKode === null || $idxBarang === null) {
                return redirect()->back()->with('error', 'Kolom penting (Kode Transaksi, Barang) tidak ditemukan.');
            }

            $successCount = 0;
            $errorRows = [];

            DB::beginTransaction();

            try {
                while (($row = fgetcsv($handle, 2000, $delimiter)) !== FALSE) {
                    if (empty($row) || count($row) < count($header)) {
                        continue;
                    }

                    $kode = $row[$idxKode];
                    
                    // Skip if transaction already exists
                    if (Transaksi::where('kode_transaksi', $kode)->exists()) {
                        continue;
                    }

                    $tanggalStr = $idxTanggal !== null ? $row[$idxTanggal] : null;
                    $tanggal = $tanggalStr ? Carbon::parse($tanggalStr) : now();

                    $kasirName = $idxKasir !== null ? $row[$idxKasir] : null;
                    $user = null;
                    if ($kasirName) {
                        $user = User::where('name', 'like', "%{$kasirName}%")->first();
                    }
                    $userId = $user ? $user->id : auth()->id();

                    $totalHarga = $idxTotal !== null ? (float)str_replace(['.', ','], '', $row[$idxTotal]) : 0;

                    // Create Transaksi
                    $transaksi = Transaksi::create([
                        'user_id' => $userId,
                        'kode_transaksi' => $kode,
                        'total_harga' => $totalHarga,
                        'bayar' => $totalHarga,
                        'kembalian' => 0,
                        'created_at' => $tanggal,
                        'updated_at' => $tanggal
                    ]);

                    // Parse Barang
                    $barangDataStr = $row[$idxBarang];
                    // Split items by comma
                    $items = explode(', ', $barangDataStr);
                    
                    $actualTotal = 0;

                    foreach ($items as $item) {
                        if (empty(trim($item))) continue;

                        // Parse format: Product Name (Qty @ RpPrice)
                        if (preg_match('/(.*)\s*\((\d+)\s*@\s*Rp?([0-9.,]+)\)/i', trim($item), $matches)) {
                            $productName = trim($matches[1]);
                            $jumlah = (int)$matches[2];
                            $hargaSatuan = (float)str_replace(['.', ','], '', $matches[3]);
                            $subtotal = $jumlah * $hargaSatuan;

                            // Find product
                            $barang = Barang::where('nama_barang', 'like', "%{$productName}%")->first();

                            if ($barang) {
                                // Deduct stock
                                $barang->stok = max(0, $barang->stok - $jumlah);
                                $barang->save();
                                $barangId = $barang->id;
                            } else {
                                $barangId = null;
                            }

                            DetailTransaksi::create([
                                'transaksi_id' => $transaksi->id,
                                'barang_id' => $barangId,
                                'jumlah' => $jumlah,
                                'harga_satuan' => $hargaSatuan,
                                'subtotal' => $subtotal,
                                'created_at' => $tanggal,
                                'updated_at' => $tanggal
                            ]);

                            $actualTotal += $subtotal;
                        }
                    }

                    if ($totalHarga == 0 && $actualTotal > 0) {
                        $transaksi->total_harga = $actualTotal;
                        $transaksi->bayar = $actualTotal;
                        $transaksi->save();
                    }

                    $successCount++;
                }

                DB::commit();
                fclose($handle);

                return redirect()->back()->with('success', "Berhasil mengimpor {$successCount} transaksi penjualan!");

            } catch (\Exception $e) {
                DB::rollBack();
                fclose($handle);
                return redirect()->back()->with('error', 'Terjadi kesalahan saat mengimpor data: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('error', 'File tidak dapat dibuka.');
    }
}
