<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    <div class="bg-white p-6 rounded-2xl shadow flex justify-between">
        <div>
            <p class="text-gray-500 text-sm">TOTAL INVENTARIS</p>
            <h1 class="text-3xl font-bold">{{ $totalInventaris }}</h1>
        </div>
        <div class="text-blue-500 text-3xl">📦</div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow flex justify-between">
        <div>
            <p class="text-gray-500 text-sm">MENUNGGU VERIFIKASI</p>
            <h1 class="text-3xl font-bold">{{ $menunggu }}</h1>
        </div>
        <div class="text-orange-500 text-3xl">⏳</div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow flex justify-between">
        <div>
            <p class="text-gray-500 text-sm">DIPINJAM</p>
            <h1 class="text-3xl font-bold">{{ $dipinjam }}</h1>
        </div>
        <div class="text-blue-400 text-3xl">👤</div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow flex justify-between">
        <div>
            <p class="text-gray-500 text-sm">PEMINJAMAN SELESAI</p>
            <h1 class="text-3xl font-bold">{{ $selesai }}</h1>
        </div>
        <div class="text-green-500 text-3xl">✅</div>
    </div>

</div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
