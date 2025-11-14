<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\transaksi;
use App\Models\pelanggan;
use App\Models\pesanan;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    

    public function index()
    {
        $transaksiList = transaksi::with(['pelanggan', 'pesanan'])->orderBy('created_at', 'desc')->get();
        return view('transaksi.index', compact('transaksiList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggans = pelanggan::orderBy('namapelanggan')->get();
        $pesanans = collect();
        return view('transaksi.create', compact('pelanggans', 'pesanans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'idpelanggan' => 'required|exists:pelanggan,idpelanggan',
            'idpesanan' => 'required|array',
            'idpesanan.*' => 'exists:pesanan,idpesanan',
            'meja' => 'required|integer|min:1',
            'total' => 'required|integer|min:0',
            'bayar' => 'required|integer|min:0',
        ]);

        // Ambil data pesanan untuk hitung total sebenarnya (berdasarkan harga*jumlah)
        $pesananItems = pesanan::with('menu')->whereIn('idpesanan', $validated['idpesanan'])->get();
        $computedTotal = $pesananItems->reduce(function ($carry, $ps) {
            $harga = (int) ($ps->menu->harga ?? 0);
            return $carry + ($harga * (int) $ps->jumlah);
        }, 0);

        // Pakai computed total sebagai sumber kebenaran
        if ((int) $validated['total'] !== (int) $computedTotal) {
            // Sinkronkan total dari server untuk mencegah manipulasi
            $request->merge(['total' => $computedTotal]);
            $validated['total'] = $computedTotal;
        }

        if ($validated['bayar'] < $validated['total']) {
            return back()->withErrors(['bayar' => 'Jumlah bayar tidak boleh kurang dari total.'])->withInput();
        }

        // Buat satu transaksi per pesanan dengan total per-item
        $desiredChange = (int)$validated['bayar'] - (int)$validated['total'];
        $isFirst = true;
        foreach ($pesananItems as $ps) {
            $subtotal = ((int) ($ps->menu->harga ?? 0)) * ((int) $ps->jumlah);
            $bayarLine = $isFirst ? ($subtotal + max(0, $desiredChange)) : $subtotal;
            transaksi::create([
                'idpelanggan' => $validated['idpelanggan'],
                'idpesanan' => $ps->idpesanan,
                'meja' => $validated['meja'],
                'total' => $subtotal,
                'bayar' => $bayarLine,
            ]);
            $isFirst = false;
        }
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaksi = transaksi::with(['pelanggan', 'pesanan'])->findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $transaksi = transaksi::findOrFail($id);
        $pelanggans = pelanggan::orderBy('namapelanggan')->get();
        $pesanans = pesanan::with('menu')->orderBy('created_at', 'desc')->get();
        return view('transaksi.edit', compact('transaksi', 'pelanggans', 'pesanans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'idpelanggan' => 'required|exists:pelanggan,idpelanggan',
            'idpesanan' => 'required|exists:pesanan,idpesanan',
            'meja' => 'required|integer|min:1',
            'total' => 'required|integer|min:0',
            'bayar' => 'required|integer|min:0',
        ]);

        // Validate that bayar is not less than total
        if ($validated['bayar'] < $validated['total']) {
            return back()->withErrors(['bayar' => 'Jumlah bayar tidak boleh kurang dari total.'])->withInput();
        }

        $transaksi = transaksi::findOrFail($id);
        $transaksi->update($validated);
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaksi = transaksi::findOrFail($id);
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }


    public function downloadPDF(string $id)
    {
        $transaksiFirst = transaksi::with(['pelanggan', 'pesanan.menu'])->findOrFail($id);
        
        // Ambil semua transaksi yang terkait (pelanggan + meja + waktu yang sama dalam 1 menit)
        $startTime = $transaksiFirst->created_at->copy();
        $endTime = $transaksiFirst->created_at->copy()->addMinutes(1);
        
        $transaksiGroup = transaksi::with(['pelanggan', 'pesanan.menu'])
            ->where('idpelanggan', $transaksiFirst->idpelanggan)
            ->where('meja', $transaksiFirst->meja)
            ->whereBetween('created_at', [$startTime, $endTime])
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Kelompokkan dan hitung total
        $transaksi = (object) [
            'idtransaksi' => $transaksiFirst->idtransaksi,
            'pelanggan' => $transaksiFirst->pelanggan,
            'meja' => $transaksiFirst->meja,
            'created_at' => $transaksiFirst->created_at,
            'pesanan_list' => $transaksiGroup->map(function ($t) {
                return $t->pesanan;
            }),
            'total' => $transaksiGroup->sum('total'),
            'bayar' => $transaksiGroup->sum('bayar'),
        ];
        
        $filename = 'Transaksi_' . $transaksi->idtransaksi . '_' . $transaksi->created_at->format('Y-m-d') . '.pdf';
        
        $pdf = Pdf::loadView('transaksi.pdf', compact('transaksi'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download($filename);
    }

}
