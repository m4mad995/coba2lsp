<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Master Transaction') }}
        </h2>
    </x-slot>    

<div class="justify-center align-center mt-10 items-center ">
    <div class="py-5 bg-gray-100 dark:bg-gray-700 p-4 h-auto w-full max-w-5xl mx-auto rounded-lg shadow">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
           <!-- area table -->
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-center px-6 py-3 text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                ID Transaksi
                            </th>
                            <th class="text-center px-6 py-3 text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                Nama Kasir
                            </th>
                            <th class="text-center px-6 py-3 text-xs font-medium text-gray-500 tracking-wider border border-gray-200 "
                                scope="col">
                                Tanggal
                            </th>
                            <th class="text-center px-6 py-3 text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                Total
                            </th>
                            <th class="text-center px-6 py-3 text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                Bayar
                            </th>
                            <th class="text-center px-6 py-3 text-xs font-medium text-gray-500 tracking-wider border border-gray-200"
                                scope="col">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- 1 data -->
                        <tr class="">
                            <th class="text-center py-4 whitespace-nowrap overflow-x-auto border border-gray-200">
                                TRX 001
                            </th>
                            <th class="text-center py-4 whitespace-nowrap overflow-x-auto border border-gray-200">
                                budi
                            </th>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto border border-gray-200">
                                12-12-2026 07.56
                            </td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto border border-gray-200">
                                Rp 1.000.000
                            </td>
                            <td class="text-center py-4 whitespace-nowrap border border-gray-200">
                                Rp 1.000.000
                            </td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto border border-gray-200">
                                <a href="{{ route('StrukPage') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-sm py-1 px-2 rounded">Lihat Struk</a>
                            </td>
                        </tr>
                       
                    </tbody>
                </table>
        </div>

    </div>

</div>

</x-app-layout>
