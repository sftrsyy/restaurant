<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\menu;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = menu::orderBy('created_at', 'desc')->get();
        return view('menu.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('menu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namamenu' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $data = [
                'namamenu' => $request->namamenu,
                'harga' => $request->harga,
            ];

            // Handle photo upload
            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $filename = time() . '_' . Str::slug($request->namamenu) . '.' . $foto->getClientOriginalExtension();
                $path = $foto->storeAs('menu-photos', $filename, 'public');
                $data['foto'] = $path;
            }

            menu::create($data);

            return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menu = menu::findOrFail($id);
        return view('menu.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menu = menu::findOrFail($id);
        return view('menu.edit', compact('menu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'namamenu' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $menu = menu::findOrFail($id);
            $data = [
                'namamenu' => $request->namamenu,
                'harga' => $request->harga,
            ];

            // Handle photo upload
            if ($request->hasFile('foto')) {
                // Delete old photo if exists
                if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
                    Storage::disk('public')->delete($menu->foto);
                }

                $foto = $request->file('foto');
                $filename = time() . '_' . Str::slug($request->namamenu) . '.' . $foto->getClientOriginalExtension();
                $path = $foto->storeAs('menu-photos', $filename, 'public');
                $data['foto'] = $path;
            }

            $menu->update($data);

            return redirect()->route('menu.index')->with('success', 'Menu berhasil diupdate.');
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
            $menu = menu::findOrFail($id);
            
            // Delete photo if exists
            if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
                Storage::disk('public')->delete($menu->foto);
            }
            
            $menu->delete();

            return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}