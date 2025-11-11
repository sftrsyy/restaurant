<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pelanggan;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelangganList = pelanggan::orderBy('created_at', 'desc')->get();
        return view('pelanggan.index', compact('pelangganList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'namapelanggan' => 'required|string|max:100',
            'jeniskelamin' => 'required|in:L,P',
            'nohp' => 'required',
            'alamat' => 'required|string|max:255',
        ]);

        // sanitize phone to digits only and validate length
        $sanitizedPhone = preg_replace('/\D+/', '', (string)($request->input('nohp') ?? ''));
        if (strlen($sanitizedPhone) < 8 || strlen($sanitizedPhone) > 20) {
            return back()->withErrors(['nohp' => 'No HP harus 8-20 digit angka.'])->withInput();
        }

        $validated['nohp'] = $sanitizedPhone;

        pelanggan::create($validated);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pelanggan = pelanggan::findOrFail($id);
        return view('pelanggan.show', compact('pelanggan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pelanggan = pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'namapelanggan' => 'required|string|max:100',
            'jeniskelamin' => 'required|in:L,P',
            'nohp' => 'required',
            'alamat' => 'required|string|max:255',
        ]);

        // sanitize phone to digits only and validate length
        $sanitizedPhone = preg_replace('/\D+/', '', (string)($request->input('nohp') ?? ''));
        if (strlen($sanitizedPhone) < 8 || strlen($sanitizedPhone) > 20) {
            return back()->withErrors(['nohp' => 'No HP harus 8-20 digit angka.'])->withInput();
        }

        $validated['nohp'] = $sanitizedPhone;

        $pelanggan = pelanggan::findOrFail($id);
        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}


