<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->input('tahun');
        $menus = Menu::orderBy('kategori', 'asc')->get();
        $transaksi = [];
        
        if ($tahun) {
            $dataPenjualan = DB::table('t_pesanan_detail as d')
                ->join('t_pesanan as p', 'd.t_pesanan_id', '=', 'p.id')
                ->selectRaw('d.m_menu_id, MONTH(p.tanggal) as bulan, SUM(d.total) as total_bayar')
                ->whereYear('p.tanggal', $tahun)
                ->groupBy('d.m_menu_id', 'bulan')
                ->get();

            foreach ($dataPenjualan as $data) {
                $transaksi[$data->m_menu_id][$data->bulan] = $data->total_bayar;
            }
        }

        return view('laporan.index', compact('menus', 'transaksi', 'tahun'));
    }

    public function downloadDatabase()
    {   
        $filename = "backup-penjualan-" . date('Y-m-d') . ".sql";
        $tables = ['m_menu', 't_pesanan', 't_pesanan_detail'];
        $content = "-- Backup Database Sederhana\n\n";

        foreach ($tables as $table) {
            $rows = DB::table($table)->get();
            
            foreach ($rows as $row) {
                $rowArray = (array) $row;
                $values = array_map(function ($value) {
                    return "'" . addslashes($value) . "'";
                }, $rowArray);
                
                $content .= "INSERT INTO `$table` VALUES (" . implode(", ", $values) . ");\n";
            }
            $content .= "\n";
        }

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', "attachment; filename=\"$filename\"");
    }
}