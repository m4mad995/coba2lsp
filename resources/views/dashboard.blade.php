<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold text-center mb-4 py-4 text-white">RINGKASAN DATA KASIR</h1>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white p-4 rounded-lg shadow mx-auto items-center w-full text-center">
                    <h3 class="text-md font-semibold text-gray-700">Total Kategori</h3>
                    <p class="text-3xl font-black mt-4 text-black-800 truncate">{{ $totalKategori }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow mx-auto items-center w-full text-center">
                    <h3 class="text-md font-semibold text-gray-700">Total stok</h3>
                    <p class="text-3xl font-black mt-4 text-black-800 truncate">{{ $totalItem}}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow mx-auto items-center w-full text-center">
                    <h3 class="text-md font-semibold text-gray-700">Total Transaksi</h3>
                    <p class="text-3xl font-black mt-4 text-black-800 truncate">{{ $totalTransaksi; }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow mx-auto items-center w-full text-center">
                    <h3 class="text-md font-semibold text-gray-700">Total Pendapatan</h3>
                    <p class="text-3xl font-black mt-4 text-green-500 truncate">Rp
                        {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                </div>
            </div>
            <div class="py-5 bg-gray-100 dark:bg-gray-800 p-4 h-auto w-full max-full mx-auto rounded-lg shadow">
                <span class="text-lg font-semibold text-gray-300">Stok Menipis</span>
                <div class="pt-3">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                    scope="col">
                                    Nama Item
                                </th>
                                <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                    scope="col">
                                    Stok
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!-- 1 data -->
                            @forelse ($stokMenipis as $item)
                                <tr class="">
                                    <th
                                        class="text-center py-4 whitespace-nowrap overflow-x-auto border border-gray-200">
                                        <span class="text-gray-700 font-light">{{ $item->name }}</span </th>
                                    <td
                                        class="text-center py-4 whitespace-nowrap overflow-x-auto border border-red-200">
                                        <span class="text-red-500 font-bold">{{ $item->stock }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr class="text-center">
                                    <td colspan="5" class="text-muted">
                                        <svg class="mx-auto mb-2 text-gray-400" width="48" height="48"
                                            fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path
                                                d="M20 26V22m0 0V18m0 4h.008M12 26h.016M28 26h.016M20 18a8 8 0 100 16 8 8 0 000-16z" />
                                        </svg>
                                        <p class="font-medium text-gray-400">Belum ada produk</p>
                                        <p class="text-sm text-gray-400 pb-4">Klik tombol di atas untuk menambahkan
                                            produk baru.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
