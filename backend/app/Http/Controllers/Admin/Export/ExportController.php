<?php

namespace App\Http\Controllers\Admin\Export;

use App\Exports\LogTransaksiExport;
use App\Exports\RekapGajiExport;
use App\Exports\TambahanGajiExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    // Export rekap gaji guru
    public function exportRekapGaji(){
        $fileName = 'rekap_gaji_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new RekapGajiExport, $fileName);
    }

    // Export tambahan gaji guru
    public function exportTambahanGaji()
    {
        $fileName = 'tambahan_gaji_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new TambahanGajiExport, $fileName);
    }

    // Export log transaksi
    public function exportLogTransakasi()
    {
        $fileName = 'log_transaksi_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new LogTransaksiExport, $fileName);
    }
}