<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Pelanggan</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('pelanggan.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">+ Tambah Pelanggan</a>
                <table class="w-full text-sm text-left">
                    <thead class="border-b font-semibold">
                        <tr>
                            <th class="py-2">Nama</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pelanggans as $p)
                            <tr class="border-b">
                                <td class="py-2">{{ $p->nama }}</td>
                                <td>{{ $p->telepon }}</td>
                                <td>{{ $p->alamat }}</td>
                                <td class="flex gap-3 py-2">
                                    <a href="{{ route('pelanggan.edit', $p) }}" class="text-blue-600">Edit</a>
                                    <form method="POST" action="{{ route('pelanggan.destroy', $p) }}" onsubmit="return confirm('Hapus pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-center text-gray-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $pelanggans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>