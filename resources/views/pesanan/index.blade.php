<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('pesanan.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">+ Buat Pesanan</a>
                <table class="w-full text-sm text-left">
                    <thead class="border-b font-semibold">
                        <tr>
                            <th class="py-2">Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>HPP</th>
                            <th>Margin</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesanans as $p)
                            <tr class="border-b">
                                <td class="py-2">{{ $p->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $p->pelanggan->nama }}</td>
                                <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($p->total_hpp, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($p->margin, 0, ',', '.') }}</td>
                                <td>{{ ucfirst($p->status) }}</td>
                                <td class="py-2 flex gap-3">
                                    <a href="{{ route('pesanan.show', $p) }}" class="text-blue-600">Detail</a>
                                    <form method="POST" action="{{ route('pesanan.destroy', $p) }}" onsubmit="return confirm('Hapus pesanan ini? Stok bahan akan dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-4 text-center text-gray-500">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $pesanans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>