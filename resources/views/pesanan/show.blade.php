<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pesanan #{{ $pesanan->id }}</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><span class="font-semibold">Pelanggan:</span> {{ $pesanan->pelanggan->nama }}</p>
                <p class="mb-4"><span class="font-semibold">Tanggal:</span> {{ $pesanan->tanggal->format('d/m/Y') }}</p>

                <table class="w-full text-sm text-left mb-4">
                    <thead class="border-b font-semibold">
                        <tr>
                            <th class="py-2">Menu</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>HPP</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pesanan->details as $d)
                            <tr class="border-b">
                                <td class="py-2">{{ $d->menu->nama }}</td>
                                <td>{{ $d->jumlah }}</td>
                                <td>Rp {{ number_format($d->harga_jual, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($d->hpp, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($d->harga_jual * $d->jumlah, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mb-4 p-3 bg-gray-100 rounded text-sm">
                    <div>Total: Rp {{ number_format($pesanan->total, 0, ',', '.') }}</div>
                    <div>HPP: Rp {{ number_format($pesanan->total_hpp, 0, ',', '.') }}</div>
                    <div class="font-semibold">Margin: Rp {{ number_format($pesanan->margin, 0, ',', '.') }}</div>
                </div>

                <form method="POST" action="{{ route('pesanan.status', $pesanan) }}" class="flex gap-2 items-center">
                    @csrf
                    @method('PATCH')
                    <label class="font-semibold">Status:</label>
                    <select name="status" class="border-gray-300 rounded">
                        @foreach (['baru', 'diproses', 'selesai', 'batal'] as $st)
                            <option value="{{ $st }}" @selected($pesanan->status == $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                    <button class="px-3 py-2 bg-gray-800 text-white rounded">Ubah</button>
                </form>

                <a href="{{ route('pesanan.index') }}" class="inline-block mt-4 text-gray-600">&larr; Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>