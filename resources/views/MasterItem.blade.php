<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Master Item') }}
        </h2>
    </x-slot>


    <div class="flex space-x-4 mt-10">
        {{-- kolom crud kiri --}}
        <div class="ml-60 py-5 position-absolute bg-gray-100 dark:bg-gray-700 p-4 w-1/4 h-1/4 rounded-lg shadow">
            <!-- Main content -->

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <!-- Content for the main area -->
                <form action="{{ route('master.item') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="item_name" class="block text-gray-700 dark:text-gray-200 font-semibold mb-2">Nama
                            Item</label>
                        <input type="text" name="item_name" id="item_name"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-200"
                            required>
                    </div>
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-md">Tambah
                        Item</button>
            </div>
        </div>

        {{-- kolom daftar kategori kolom kanan --}}
        <div class="ml-100 py-5 position-relative bg-gray-100 dark:bg-gray-700 p-4 w-2/4 h-auto rounded-lg shadow">
            <!-- Main content -->
            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <!-- area table -->
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                Nama Item
                            </th>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider border border-gray-200 "
                                scope="col">
                                Harga Item
                            </th>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                Stok Item
                            </th>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- 1 data -->
                        <tr class="text-align-left">
                            <th class="text-center py-4 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                Item 1
                            </th>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                Rp 10.000
                            </td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                100
                            </td>
                            <td class="text-center py-4 whitespace-nowrap">
                                <div class="flex space-x-2 justify-center align-center">
                                    <button
                                        class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-1 px-2 rounded-md">Edit</button>
                                    <button
                                        class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-2 rounded-md">Del</button>
                                </div>
                            </td>
                        </tr>
                        <!-- 2 data -->
                        <tr class="text-align-left">
                            <th class="text-center py-4 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                Item 2
                            </th>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                Rp 10.000
                            </td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto text-align-left border border-gray-200">
                                100
                            </td>
                            <td class="text-center py-4 whitespace-nowrap">
                                <div class="flex space-x-2 justify-center align-center">
                                    <button
                                        class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-1 px-2 rounded-md">Edit</button>
                                    <button
                                        class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-2 rounded-md">Del</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</x-app-layout>
