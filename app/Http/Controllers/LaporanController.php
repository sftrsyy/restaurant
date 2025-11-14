<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\transaksi;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        $query = transaksi::query();

        if ($start) {
            $query->whereDate('created_at', '>=', $start);
        }
        if ($end) {
            $query->whereDate('created_at', '<=', $end);
        }

        $transaksiList = $query->with(['pelanggan', 'pesanan.menu'])->orderBy('created_at', 'desc')->get();
        
        // Kelompokkan transaksi berdasarkan pelanggan + meja + waktu (dalam 1 menit)
        $laporan = $transaksiList->groupBy(function ($item) {
            return $item->idpelanggan . '_' . $item->meja . '_' . $item->created_at->format('Y-m-d H:i');
        })->map(function ($group) {
            $first = $group->first();
            return (object) [
                'idtransaksi' => $first->idtransaksi,
                'pelanggan' => $first->pelanggan,
                'meja' => $first->meja,
                'created_at' => $first->created_at,
                'pesanan_list' => $group->map(function ($t) {
                    return $t->pesanan;
                }),
                'total' => $group->sum('total'),
                'bayar' => $group->sum('bayar'),
            ];
        })->values();
        
        $totalPendapatan = $laporan->sum('total');
        $totalTransaksi = $laporan->count();

        return view('laporan.index', compact('laporan', 'start', 'end', 'totalPendapatan', 'totalTransaksi'));
    }

    public function downloadPDF(Request $request)
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        $query = transaksi::query();

        if ($start) {
            $query->whereDate('created_at', '>=', $start);
        }
        if ($end) {
            $query->whereDate('created_at', '<=', $end);
        }

        $transaksiList = $query->with(['pelanggan', 'pesanan.menu'])->orderBy('created_at', 'desc')->get();
        
        // Kelompokkan transaksi berdasarkan pelanggan + meja + waktu (dalam 1 menit)
        $laporan = $transaksiList->groupBy(function ($item) {
            return $item->idpelanggan . '_' . $item->meja . '_' . $item->created_at->format('Y-m-d H:i');
        })->map(function ($group) {
            $first = $group->first();
            return (object) [
                'idtransaksi' => $first->idtransaksi,
                'pelanggan' => $first->pelanggan,
                'meja' => $first->meja,
                'created_at' => $first->created_at,
                'pesanan_list' => $group->map(function ($t) {
                    return $t->pesanan;
                }),
                'total' => $group->sum('total'),
                'bayar' => $group->sum('bayar'),
            ];
        })->values();
        
        $totalPendapatan = $laporan->sum('total');
        $totalTransaksi = $laporan->count();

        // Generate filename with date range
        $filename = 'Laporan_Transaksi';
        if ($start && $end) {
            $filename .= '_' . Carbon::parse($start)->format('Y-m-d') . '_to_' . Carbon::parse($end)->format('Y-m-d');
        } elseif ($start) {
            $filename .= '_from_' . Carbon::parse($start)->format('Y-m-d');
        } elseif ($end) {
            $filename .= '_until_' . Carbon::parse($end)->format('Y-m-d');
        } else {
            $filename .= '_' . Carbon::now()->format('Y-m-d');
        }
        $filename .= '.pdf';

        $pdf = Pdf::loadView('laporan.pdf', compact('laporan', 'start', 'end', 'totalPendapatan', 'totalTransaksi'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download($filename);
    }
}



