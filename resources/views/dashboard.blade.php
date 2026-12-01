<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-center px-6 py-3 text-md font-bold text-black uppercase tracking-wider">
                                    Total Kategori
                                </th>
                                <th class="text-center px-6 py-3 text-md font-bold text-black uppercase tracking-wider">
                                    Total Item
                                </th>
                                <th class="text-center px-6 py-3 text-md font-bold text-black uppercase tracking-wider">
                                    Total Transaksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td class="text-center font-bold px-6 py-4 whitespace-nowrap text-md">
                                    10
                                </td>
                                <td class="text-center font-bold px-6 py-4 whitespace-nowrap text-md">
                                    20
                                </td>
                                <td class="text-center font-bold px-6 py-4 whitespace-nowrap text-md">
                                    30
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div> --}}

            <h1 class="text-4xl font-bold text-center mb-4 py-4 text-white">RINGKASAN DATA KASIR</h1>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white p-4 rounded-lg shadow mx-auto items-center w-full text-center">
                    <h3 class="text-md font-semibold text-gray-700">Total Kategori</h3>
                        <p class="text-3xl font-black mt-4">10</p>
                    </div>
                <div class="bg-white p-4 rounded-lg shadow mx-auto items-center w-full text-center">
                    <h3 class="text-md font-semibold text-gray-700">Total Item</h3>
                    <p class="text-3xl font-black mt-4">20</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow mx-auto items-center w-full text-center">
                    <h3 class="text-md font-semibold text-gray-700">Total Transaksi</h3>
                    <p class="text-3xl font-black mt-4">30</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
