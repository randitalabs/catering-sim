<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index()
    {
        $stokMasuks = StokMasuk::with('bahan')->latest('tanggal')->latest('id')->paginate(10);
        return view('stok-masuk.index', compact('stokMasuks'));
    }

    public function create()
    {
        $bahans = Bahan::orderBy('nama')->get();
        return view('stok-masuk.create', compact('bahans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bahan_id' => 'required|exists:bahans,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:0.01',
            'harga_satuan' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($data) {
            StokMasuk::create($data);
            $bahan = Bahan::lockForUpdate()->find($data['bahan_id']);
            $bahan->stok += $data['jumlah'];
            $bahan->harga_satuan = $data['harga_satuan'];
            $bahan->save();
        });

        return redirect()->route('stok-masuk.index')->with('success', 'Stok masuk berhasil dicatat.');
    }

    public function destroy(StokMasuk $stok_masuk)
    {
        $bahan = $stok_masuk->bahan;

        if ($bahan->stok < $stok_masuk->jumlah) {
            return redirect()->route('stok-masuk.index')
                ->withErrors('Tidak bisa dihapus: stok bahan saat ini lebih kecil dari jumlah yang dicatat.');
        }

        DB::transaction(function () use ($stok_masuk, $bahan) {
            $bahan->decrement('stok', $stok_masuk->jumlah);
            $stok_masuk->delete();
        });

        return redirect()->route('stok-masuk.index')->with('success', 'Catatan stok masuk dihapus, stok dikembalikan.');
    }
}