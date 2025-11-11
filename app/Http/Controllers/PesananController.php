<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pesanan;
use Illuminate\Support\Facades\Auth;
use App\Models\menu;
use App\Models\pelanggan;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua pesanan dengan relasi menu, user, dan pelanggan
    $pesananList = Pesanan::with(['menu', 'user', 'pelanggan'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy(function ($item) {
            // Kelompokkan berdasarkan kombinasi meja + user
            return 'Meja ' . $item->meja . ' - User ' . ($item->user->username ?? 'Tidak diketahui');
        });

    return view('pesanan.index', compact('pesananList'));
    }

    /**
     * Show the form for creating a new resource.
     */
        public function create()
        {
            $pelanggans = \App\Models\Pelanggan::orderBy('namapelanggan')->get();
            $menus = \App\Models\Menu::all();
            return view('pesanan.create', compact('menus', 'pelanggans'));
        }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'idmenu' => 'required|array',
        'idmenu.*' => 'exists:menu,idmenu',
        'jumlah' => 'required|array',
        'jumlah.*' => 'integer|min:1',
        'idpelanggan' => 'required|exists:pelanggan,idpelanggan',
        'meja' => 'required|integer|min:1',
    ]);

    try {
        foreach ($request->idmenu as $index => $menuId) {
            Pesanan::create([
                'idmenu' => $menuId,
                'jumlah' => $request->jumlah[$index],
                'meja' => $request->meja,
                'idpelanggan' => $request->idpelanggan,
                'iduser' => Auth::id(),
            ]);
        }

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan.');
    } catch (\Exception $e) {
        return redirect()->back()
            ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
            ->withInput();
    }
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Ambil pesanan beserta relasi user & menu
    $pesanan = Pesanan::with(['menu', 'user'])->findOrFail($id);

    // Ambil semua menu untuk dropdown
    $menus = Menu::orderBy('namamenu', 'asc')->get();

    return view('pesanan.edit', compact('pesanan', 'menus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi input
    $validated = $request->validate([
        'idmenu' => 'required|exists:menu,idmenu',
        'jumlah' => 'required|integer|min:1',
        'meja'   => 'required|integer|min:1',
    ], [
        'idmenu.required' => 'Menu harus dipilih.',
        'idmenu.exists'   => 'Menu yang dipilih tidak valid.',
        'jumlah.required' => 'Jumlah tidak boleh kosong.',
        'jumlah.integer'  => 'Jumlah harus berupa angka.',
        'jumlah.min'      => 'Jumlah minimal 1.',
        'meja.required'   => 'Nomor meja harus diisi.',
        'meja.integer'    => 'Nomor meja harus berupa angka.',
        'meja.min'        => 'Nomor meja minimal 1.',
    ]);

    try {
        $pesanan = Pesanan::findOrFail($id);

        // Update data pesanan
        $pesanan->update([
            'idmenu' => $validated['idmenu'],
            'jumlah' => $validated['jumlah'],
            'meja'   => $validated['meja'],
            'iduser' => Auth::id(), // otomatis ambil user login
        ]);

        return redirect()
            ->route('pesanan.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    } catch (\Exception $e) {
        // Tangani error tak terduga
        return back()
            ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
            ->withInput();
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
    }

    public function getByPelanggan($idpelanggan)
{
    $pesanan = Pesanan::with('menu')
        ->where('idpelanggan', $idpelanggan)
        ->get();

    return response()->json($pesanan);
}


}


