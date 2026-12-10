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
           <form method="GET" action="{{ route('master.transaction') }}" class="mb-4">
            {{-- <input type="text" name="search" value="{{ request('search') }}" placeholder="cari id transaksi atau nama kasir"> --}}
            <div class="flex items-center">
                <input type="text" name="search" placeholder="cari id transaksi atau nama kasir" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-200"
                    value="{{ request('search') }}">
                <button type="submit" 
                class="ml-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-md">Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('master.transaction') }}" class="ml-2 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-md">reset</a>
                @endif
            </div>
           </form>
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
                        @forelse ($transactions as $transaction )
                            <tr>
                               <td class="text-center py-4 whitespace-nowrap border border-gray-200">TRX - {{ $transaction->id }}</td>
                               <td class="text-center py-4 whitespace-nowrap border border-gray-200">{{$transaction->User->name ?? '-'}}</td>
                               <td class="text-center py-4 whitespace-nowrap border border-gray-200">{{$transaction->date}}</td>
                               <td class="text-center py-4 whitespace-nowrap border border-gray-200">Rp. {{number_format($transaction->total, 0, ',' , '.')}}</td> 
                               <td class="text-center py-4 whitespace-nowrap border border-gray-200">Rp. {{number_format($transaction->pay_total, 0, ',' , '.')}}</td>
                               <td class="text-center py-4 whitespace-nowrap border border-gray-200">
                                <a href="{{ route('StrukPage', $transaction->id) }}" class="px-2 py-2 w-full rounded-md bg-blue-500 hover:bg-blue-700 text-white font-md justify-center text-center">lihat struk</a>
                               </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-6 text-gray-400">Belum ada transaksi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>
        </div>

    </div>

</div>

</x-app-layout>
