@csrf
<div class="mb-4">
    <x-input-label for="nama" value="Nama Pelanggan" />
    <x-text-input id="nama" name="nama" class="block w-full mt-1" :value="old('nama', $pelanggan->nama ?? '')" required />
    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
</div>
<div class="mb-4">
    <x-input-label for="telepon" value="Telepon" />
    <x-text-input id="telepon" name="telepon" class="block w-full mt-1" :value="old('telepon', $pelanggan->telepon ?? '')" />
    <x-input-error :messages="$errors->get('telepon')" class="mt-2" />
</div>
<div class="mb-4">
    <x-input-label for="alamat" value="Alamat" />
    <textarea id="alamat" name="alamat" rows="3" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
</div>