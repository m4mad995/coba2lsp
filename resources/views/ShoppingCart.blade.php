<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="flex space-x-4 mt-10 justify-center">
        {{-- tabel list barang yg ada di keranjang (kolom kiri) --}}

        <div class="ml-100 py-5 position-relative bg-gray-100 dark:bg-gray-700 p-4 w-3/4 max-w-4xl h-auto rounded-lg shadow">
            <div class="font-normal text-normal mb-2 text-left text-gray-300 mb-2 flex justify-between items-center">
                <span class="text-lg text-gray-300">Daftar Barang</span>
                <div class="">
                    <input type="text" placeholder="Cari Barang..."
                        class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500 placeholder:font-light placeholder:text-gray-400 dark:placeholder:text-normal font-normal text-gray-900">
                    <select
                        class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500 font-normal text-gray-900 ml-1">
                        <option value="">Semua</option>
                        <option value="kategori-1">Kategori 1</option>
                        <option value="kategori-2">Kategori 2</option>
                        <option value="kategori-3">Kategori 3</option>
                        <option value="kategori-4">Kategori 4</option>
                    </select>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <!-- area table -->
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                Pilih
                            </th>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                Nama Item
                            </th>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider border border-gray-200 "
                                scope="col">
                                Harga satuan
                            </th>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                Stok
                            </th>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                Total Harga Item
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- 1 data -->
                        <tr class="text-align-left">
                            <th
                                class="text-center py-4 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                <input type="checkbox" name="item1" value="item1">
                            </th>
                            <th
                                class="text-center py-4 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                Item 1
                            </th>
                            <td
                                class="text-center py-4 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                Rp 10.000
                            </td>
                            <td
                                class="text-center py-4 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                100
                            </td>
                            <td
                                class="text-center py-4 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                Rp 1.000.000
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        {{-- kolom total harga dan tombol checkout (kolom kanan) --}}

        <div class="ml-100 py-5 position-relative bg-gray-100 dark:bg-gray-700 p-4 w-1/4 h-auto rounded-lg shadow">
            <div
                class="font-semibold text-lg mb-2 text-left text-grey-300 dark:text-gray-300 pb-2 border-b border-gray-300">
                Ringkasan Pesanan
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow mb-4">
                <div class="flex justify-between items-center mb-2">
                    <table class="min-w-full divide-y divide-gray-200 bg-white p-2 rounded-sm">
                        <thead clsass="bg-gray-50">
                            <tr class="text-center">
                                <th class="text-gray-500 font-light tracking-wider font-medium text-xs border border-grey-200 py-1 "
                                    scope="col">Produk</th>
                                <th class="text-gray-500 font-light tracking-wider font-medium text-xs border border-grey-200 py-1 "
                                    scope="col">Jumlah</th>
                                <th class="text-gray-500 font-light tracking-wider font-medium text-xs border border-grey-200 py-1 "
                                    scope="col">Total</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr class="text-center">
                                <td
                                    class="py-2 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                    Item 1</td>
                                <td
                                    class="py-2 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                    <div class="flex items-center justify-center gap-1">
                                        <button
                                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-1 px-2 rounded-l">
                                            -
                                        </button>
                                        <input type="number" value="1" min="1"
                                            class="w-10 px-2 py-1 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500 text-center no-spinners">
                                        <style>
                                            /* Remove number input spinners */
                                            input[type=number]::-webkit-inner-spin-button,
                                            input[type=number]::-webkit-outer-spin-button {
                                                -webkit-appearance: none;
                                                margin: 0;
                                            }

                                            input[type=number] {
                                                -moz-appearance: textfield;
                                            }
                                        </style>
                                        <button
                                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-1 px-2 rounded-r">
                                            +
                                        </button>
                                    </div>
                                </td>
                                <td
                                    class="py-2 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                    Rp 1.000.000</td>
                            </tr>
                    </table>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-300 font-semibold">Total Harga:</span>
                    <span class="text-gray-300 font-bold">Rp 1.000.000</span>
                </div>
                <div class="mb-2">
                    <span class="text-gray-500 font-semibold">Nominal Bayar</span>
                    <br>
                    <input type="text" placeholder="Rp. 1.000.000"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500">
                </div>
                <button type="submit"
                    class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-md w-full hover:bg-green-600">Checkout</button>
            </div>
        </div>
    </div>
</x-app-layout>
