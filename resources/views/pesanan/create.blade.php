<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Pesanan</h2>
    </x-slot>
    @php
        $menuData = $menus->map(fn ($m) => ['id' => $m->id, 'harga' => (float) $m->harga_jual, 'hpp' => (float) $m->hpp])->values();
    @endphp
    <div class="py-8" x-data="{
        menus: @js($menuData),
        items: [{ menu_id: '', jumlah: 1 }],
        find(id) { return this.menus.find(m => m.id == id) },
        total() { return this.items.reduce((s, i) => s + (this.find(i.menu_id)?.harga ?? 0) * i.jumlah, 0) },
        hpp() { return this.items.reduce((s, i) => s + (this.find(i.menu_id)?.hpp ?? 0) * i.jumlah, 0) },
        rp(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID') }
    }">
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
                <form method="POST" action="{{ route('pesanan.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block mb-1 font-semibold">Pelanggan</label>
                        <select name="pelanggan_id" class="w-full border-gray-300 rounded">
                            <option value="">-- Pilih pelanggan --</option>
                            @foreach ($pelanggans as $pl)
                                <option value="{{ $pl->id }}" @selected(old('pelanggan_id') == $pl->id)>{{ $pl->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1 font-semibold">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="w-full border-gray-300 rounded">
                    </div>

                    <label class="block mb-1 font-semibold">Item Menu</label>
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex gap-2 mb-2">
                            <select :name="`items[${index}][menu_id]`" x-model="item.menu_id" class="flex-1 border-gray-300 rounded">
                                <option value="">-- Pilih menu --</option>
                                @foreach ($menus as $m)
                                    <option value="{{ $m->id }}">{{ $m->nama }} (Rp {{ number_format($m->harga_jual, 0, ',', '.') }})</option>
                                @endforeach
                            </select>
                            <input type="number" min="1" :name="`items[${index}][jumlah]`" x-model.number="item.jumlah" class="w-24 border-gray-300 rounded">
                            <button type="button" @click="items.splice(index, 1)" x-show="items.length > 1" class="text-red-600 px-2">Hapus</button>
                        </div>
                    </template>
                    <button type="button" @click="items.push({ menu_id: '', jumlah: 1 })" class="mb-4 text-blue-600">+ Tambah item</button>

                    <div class="mb-4 p-3 bg-gray-100 rounded text-sm">
                        <div>Total: <span x-text="rp(total())"></span></div>
                        <div>HPP: <span x-text="rp(hpp())"></span></div>
                        <div class="font-semibold">Margin: <span x-text="rp(total() - hpp())"></span></div>
                    </div>

                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
                    <a href="{{ route('pesanan.index') }}" class="ml-3 text-gray-600">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>