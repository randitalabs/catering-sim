<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Pelanggan</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('pelanggan.update', $pelanggan) }}">
                    @method('PUT')
                    @include('pelanggan._form')
                    <x-primary-button>Perbarui</x-primary-button>
                    <a href="{{ route('pelanggan.index') }}" class="ml-3 text-sm text-gray-600">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>