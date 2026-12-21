<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Jumlah Pesanan</div>
                    <div class="text-2xl font-bold">{{ $jumlah }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Omzet</div>
                    <div class="text-2xl font-bold">Rp {{ number_format($omzet, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total HPP</div>
                    <div class="text-2xl font-bold">Rp {{ number_format($hpp, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Margin</div>
                    <div class="text-2xl font-bold {{ $margin < 0 ? 'text-red-600' : 'text-green-600' }}">
                        Rp {{ number_format($margin, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>