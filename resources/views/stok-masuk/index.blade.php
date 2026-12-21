<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Stok Masuk Bahan</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ $errors->first() }}</div>
            @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('stok-masuk.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">+ Catat Stok Masuk</a>
                <table class="w-full text-sm text-left">
                    <thead class="border-b font-semibold">
                        <tr>
                            <th class="py-2">Tanggal</th>
                            <th>Bahan</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stokMasuks as $s)
                            <tr class="border-b">
                                <td class="py-2">{{ $s->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $s->bahan->nama }}</td>
                                <td>{{ $s->jumlah + 0 }} {{ $s->bahan->satuan }}</td>
                                <td>Rp {{ number_format($s->harga_satuan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($s->jumlah * $s->harga_satuan, 0, ',', '.') }}</td>
                                <td>{{ $s->keterangan }}</td>
                                <td class="py-2">
                                    <form method="POST" action="{{ route('stok-masuk.destroy', $s) }}" onsubmit="return confirm('Hapus catatan ini? Stok akan dikurangi.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-4 text-center text-gray-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $stokMasuks->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>