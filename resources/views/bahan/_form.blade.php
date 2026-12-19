@csrf
@php
    $fields = [
        'nama' => ['Nama Bahan', 'text'],
        'satuan' => ['Satuan (kg, liter, pcs)', 'text'],
        'stok' => ['Stok', 'number'],
        'stok_minimum' => ['Stok Minimum', 'number'],
        'harga_satuan' => ['Harga Satuan (Rp)', 'number'],
    ];
@endphp
@foreach ($fields as $name => [$label, $type])
    <div class="mb-4">
        <x-input-label :for="$name" :value="$label" />
        <x-text-input :id="$name" :name="$name" :type="$type" step="any" class="block w-full mt-1" :value="old($name, $bahan->$name ?? '')" required />
        <x-input-error :messages="$errors->get($name)" class="mt-2" />
    </div>
@endforeach