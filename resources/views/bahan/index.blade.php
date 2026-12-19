<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Bahan</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('bahan.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">+ Tambah Bahan</a>
                <table class="w-full text-sm text-left">
                    <thead class="border-b font-semibold">
                        <tr>
                            <th class="py-2">Nama</th>
                            <th>Satuan</th>
                            <th>Stok</th>
                            <th>Stok Min</th>
                            <th>Harga Satuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bahans as $b)
                            <tr class="border-b">
                                <td class="py-2">{{ $b->nama }}</td>
                                <td>{{ $b->satuan }}</td>
                                <td class="{{ $b->stok <= $b->stok_minimum ? 'text-red-600 font-semibold' : '' }}">{{ $b->stok + 0 }}</td>
                                <td>{{ $b->stok_minimum + 0 }}</td>
                                <td>Rp {{ number_format($b->harga_satuan, 0, ',', '.') }}</td>
                                <td class="flex gap-3 py-2">
                                    <a href="{{ route('bahan.edit', $b) }}" class="text-blue-600">Edit</a>
                                    <form method="POST" action="{{ route('bahan.destroy', $b) }}" onsubmit="return confirm('Hapus bahan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-4 text-center text-gray-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $bahans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>