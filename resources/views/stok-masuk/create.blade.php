<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catat Stok Masuk</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('stok-masuk.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block mb-1 font-semibold">Bahan</label>
                        <select name="bahan_id" class="w-full border-gray-300 rounded">
                            <option value="">-- Pilih bahan --</option>
                            @foreach ($bahans as $b)
                                <option value="{{ $b->id }}" @selected(old('bahan_id') == $b->id)>{{ $b->nama }} ({{ $b->satuan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1 font-semibold">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="w-full border-gray-300 rounded">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1 font-semibold">Jumlah</label>
                        <input type="number" step="0.01" name="jumlah" value="{{ old('jumlah') }}" class="w-full border-gray-300 rounded">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1 font-semibold">Harga Satuan</label>
                        <input type="number" step="0.01" name="harga_satuan" value="{{ old('harga_satuan') }}" class="w-full border-gray-300 rounded">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1 font-semibold">Keterangan</label>
                        <input type="text" name="keterangan" value="{{ old('keterangan') }}" class="w-full border-gray-300 rounded">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
                    <a href="{{ route('stok-masuk.index') }}" class="ml-3 text-gray-600">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>