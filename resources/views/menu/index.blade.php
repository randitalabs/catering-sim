<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Menu</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('menu.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">+ Tambah Menu</a>
                <table class="w-full text-sm text-left">
                    <thead class="border-b font-semibold">
                        <tr>
                            <th class="py-2">Nama</th>
                            <th>Deskripsi</th>
                            <th>Harga Jual</th>
                            <th>Jumlah Bahan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $m)
                            <tr class="border-b">
                                <td class="py-2">{{ $m->nama }}</td>
                                <td>{{ $m->deskripsi }}</td>
                                <td>Rp {{ number_format($m->harga_jual, 0, ',', '.') }}</td>
                                <td>{{ $m->reseps_count }}</td>
                                <td class="flex gap-3 py-2">
                                    <a href="{{ route('menu.edit', $m) }}" class="text-blue-600">Edit</a>
                                    <form method="POST" action="{{ route('menu.destroy', $m) }}" onsubmit="return confirm('Hapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-center text-gray-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>