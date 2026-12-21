<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with('pelanggan')->latest()->paginate(10);
        return view('pesanan.index', compact('pesanans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $menus = Menu::with('reseps.bahan')->orderBy('nama')->get();
        return view('pesanan.create', compact('pelanggans', 'menus'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($data) {
            $pesanan = Pesanan::create([
                'user_id' => auth()->id(),
                'pelanggan_id' => $data['pelanggan_id'],
                'tanggal' => $data['tanggal'],
            ]);

            $total = 0;
            $totalHpp = 0;

            foreach ($data['items'] as $item) {
                $menu = Menu::with('reseps.bahan')->find($item['menu_id']);
                $jumlah = (int) $item['jumlah'];
                $hpp = $menu->hpp;

                foreach ($menu->reseps as $resep) {
                    $butuh = $resep->jumlah * $jumlah;
                    if ($resep->bahan->stok < $butuh) {
                        throw ValidationException::withMessages([
                            'items' => "Stok {$resep->bahan->nama} tidak cukup untuk {$menu->nama}.",
                        ]);
                    }
                    $resep->bahan->decrement('stok', $butuh);
                }

                $pesanan->details()->create([
                    'menu_id' => $menu->id,
                    'jumlah' => $jumlah,
                    'harga_jual' => $menu->harga_jual,
                    'hpp' => $hpp,
                ]);

                $total += $menu->harga_jual * $jumlah;
                $totalHpp += $hpp * $jumlah;
            }

            $pesanan->update([
                'total' => $total,
                'total_hpp' => $totalHpp,
                'margin' => $total - $totalHpp,
            ]);
        });

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil disimpan.');
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load('pelanggan', 'details.menu');
        return view('pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => 'required|in:baru,diproses,selesai,batal',
        ]);
        $pesanan->update($data);
        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        DB::transaction(function () use ($pesanan) {
            foreach ($pesanan->details()->with('menu.reseps.bahan')->get() as $detail) {
                foreach ($detail->menu->reseps as $resep) {
                    $resep->bahan->increment('stok', $resep->jumlah * $detail->jumlah);
                }
            }
            $pesanan->delete();
        });

        return redirect()->route('pesanan.index')->with('success', 'Pesanan dihapus, stok dikembalikan.');
    }
}