<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::withCount('reseps')->latest()->get();
        return view('menu.index', compact('menus'));
    }

    public function create()
    {
        $bahans = Bahan::orderBy('nama')->get();
        return view('menu.create', compact('bahans'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        DB::transaction(function () use ($data) {
            $menu = Menu::create([
                'nama' => $data['nama'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'harga_jual' => $data['harga_jual'],
            ]);
            $menu->reseps()->createMany($data['reseps']);
        });

        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $menu->load('reseps');
        $bahans = Bahan::orderBy('nama')->get();
        return view('menu.edit', compact('menu', 'bahans'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validateData($request);

        DB::transaction(function () use ($data, $menu) {
            $menu->update([
                'nama' => $data['nama'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'harga_jual' => $data['harga_jual'],
            ]);
            $menu->reseps()->delete();
            $menu->reseps()->createMany($data['reseps']);
        });

        return redirect()->route('menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga_jual' => 'required|numeric|min:0',
            'reseps' => 'required|array|min:1',
            'reseps.*.bahan_id' => 'required|exists:bahans,id',
            'reseps.*.jumlah' => 'required|numeric|min:0.01',
        ]);
    }
}