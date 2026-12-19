@php
    $rows = old('reseps', isset($menu)
        ? $menu->reseps->map(fn ($r) => ['bahan_id' => $r->bahan_id, 'jumlah' => $r->jumlah])->values()->all()
        : [['bahan_id' => '', 'jumlah' => '']]);
@endphp

@if ($errors->any())
    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div x-data="{ rows: {{ Js::from($rows) }} }">
    <div class="mb-4">
        <label class="block mb-1 font-semibold">Nama</label>
        <input type="text" name="nama" value="{{ old('nama', $menu->nama ?? '') }}" class="w-full border-gray-300 rounded">
    </div>
    <div class="mb-4">
        <label class="block mb-1 font-semibold">Deskripsi</label>
        <textarea name="deskripsi" class="w-full border-gray-300 rounded">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
    </div>
    <div class="mb-4">
        <label class="block mb-1 font-semibold">Harga Jual</label>
        <input type="number" step="0.01" name="harga_jual" value="{{ old('harga_jual', $menu->harga_jual ?? '') }}" class="w-full border-gray-300 rounded">
    </div>

    <label class="block mb-2 font-semibold">Resep (bahan yang dipakai)</label>
    <template x-for="(row, i) in rows" :key="i">
        <div class="flex gap-3 mb-2">
            <select :name="`reseps[${i}][bahan_id]`" x-model="row.bahan_id" class="flex-1 border-gray-300 rounded">
                <option value="">-- Pilih bahan --</option>
                @foreach ($bahans as $b)
                    <option value="{{ $b->id }}">{{ $b->nama }}</option>
                @endforeach
            </select>
            <input type="number" step="0.01" :name="`reseps[${i}][jumlah]`" x-model="row.jumlah" placeholder="Jumlah" class="w-32 border-gray-300 rounded">
            <button type="button" x-show="rows.length > 1" @click="rows.splice(i, 1)" class="text-red-600">Hapus</button>
        </div>
    </template>
    <button type="button" @click="rows.push({ bahan_id: '', jumlah: '' })" class="mb-6 text-blue-600">+ Tambah bahan</button>

    <div>
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
        <a href="{{ route('menu.index') }}" class="ml-3 text-gray-600">Batal</a>
    </div>
</div>