<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pesanan;
use App\Models\menu;
use Illuminate\Support\Facades\Auth;

class MejaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all unique table numbers from pesanan table
        $occupiedTables = pesanan::select('meja')
            ->whereNotNull('meja')
            ->distinct()
            ->pluck('meja')
            ->toArray();

        // Generate table list (1-20 tables)
        $allTables = range(1, 20);
        $tables = [];

        foreach ($allTables as $tableNumber) {
            $isOccupied = in_array($tableNumber, $occupiedTables);
            $pesanan = null;
            
            if ($isOccupied) {
                // Get the latest pesanan for this table
                $pesanan = pesanan::where('meja', $tableNumber)
                    ->with(['menu', 'user'])
                    ->latest()
                    ->first();
            }

            $tables[] = [
                'nomor' => $tableNumber,
                'status' => $isOccupied ? 'terpesan' : 'tersedia',
                'pesanan' => $pesanan,
                'waktu_pemesanan' => $pesanan ? $pesanan->created_at : null,
                'dipesan_oleh' => $pesanan ? $pesanan->user->username : null,
            ];
        }

        return view('meja.index', compact('tables'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get available tables
        $occupiedTables = pesanan::select('meja')
            ->whereNotNull('meja')
            ->distinct()
            ->pluck('meja')
            ->toArray();

        $allTables = range(1, 20);
        $availableTables = array_diff($allTables, $occupiedTables);

        return view('meja.create', compact('availableTables'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'meja' => 'required|integer|min:1|max:20',
            'keterangan' => 'nullable|string|max:255',
        ]);

        try {
            // Check if table is already occupied
            $isOccupied = pesanan::where('meja', $request->meja)->exists();
            
            if ($isOccupied) {
                return redirect()->back()->withErrors(['meja' => 'Meja nomor ' . $request->meja . ' sudah terpesan.']);
            }

            // Ensure there is a dedicated menu item for table reservation
            $reservationMenu = menu::firstOrCreate(
                ['namamenu' => 'Reservasi Meja'],
                [
                    'harga' => 0,
                    'keterangan' => 'Item khusus untuk reservasi meja',
                    // if your table has a foto column that is nullable, we can leave it null
                ]
            );

            // Create a placeholder pesanan to reserve the table safely
            pesanan::create([
                'idmenu' => $reservationMenu->idmenu,
                'jumlah' => 0, // No items ordered yet
                'meja' => $request->meja,
                'iduser' => Auth::id(),
            ]);

            return redirect()->route('meja.index')->with('success', 'Meja nomor ' . $request->meja . ' berhasil dipesan.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $meja = (int) $id;
        
        // Get all pesanan for this table
        $pesananList = pesanan::where('meja', $meja)
            ->with(['menu', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        $isOccupied = $pesananList->count() > 0;
        $latestPesanan = $pesananList->first();

        return view('meja.show', compact('meja', 'pesananList', 'isOccupied', 'latestPesanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $meja = (int) $id;
        
        // Check if table is occupied
        $pesanan = pesanan::where('meja', $meja)->first();
        
        if (!$pesanan) {
            return redirect()->route('meja.index')->withErrors(['error' => 'Meja nomor ' . $meja . ' tidak terpesan.']);
        }

        return view('meja.edit', compact('meja', 'pesanan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'keterangan' => 'nullable|string|max:255',
        ]);

        try {
            $meja = (int) $id;
            
            // Update the latest pesanan for this table
            $pesanan = pesanan::where('meja', $meja)->latest()->first();
            
            if (!$pesanan) {
                return redirect()->route('meja.index')->withErrors(['error' => 'Meja nomor ' . $meja . ' tidak terpesan.']);
            }

            // You can add more fields to update here if needed
            // For now, we'll just update the user (who is managing the reservation)
            $pesanan->update([
                'iduser' => Auth::id(),
            ]);

            return redirect()->route('meja.index')->with('success', 'Informasi meja nomor ' . $meja . ' berhasil diupdate.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $meja = (int) $id;
            
            // Delete all pesanan for this table (free the table)
            $deletedCount = pesanan::where('meja', $meja)->delete();

            if ($deletedCount > 0) {
                return redirect()->route('meja.index')->with('success', 'Meja nomor ' . $meja . ' berhasil dibebaskan.');
            } else {
                return redirect()->route('meja.index')->withErrors(['error' => 'Meja nomor ' . $meja . ' tidak terpesan.']);
            }
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}