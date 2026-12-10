<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Struk Transaksi') }}
        </h2>
    </x-slot>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 ">
            {{ session('success') }}
        </div>
    @endif

    <div class="py-12">
        <div class="mx-auto border border-gray-200 bg-white p-5 rounded-lg shadow max-w-md">
            <div class="border-b border-gray-200 mb-4 pb-2">
                <h1 class="text-2xl text-center pt-2">✅</h1>
                <h1 class="text-2xl font-bold text-center mb-1 py-2 text-black">TRANSAKSI BERHASIL</h1>
            </div>
            {{-- detail transaksi --}}
            <div class="bg-white p-2 border-b border-dashed border-gray-250">
                {{-- detail transaksi --}}
                <div class="text-left mb-4 font-bold text-md text-gray-900">
                    Detail Transaksi
                </div>
                <div class="bg-white flex">
                    <span class="w-40 shrink-0 font-light text-left">ID Transaksi</span>
                    <span class="w-4 shrink-0 text-center">:</span>
                    <span class="flex-1 text-left pl-2">TRX-{{ $transaction->id }}</span>
                </div>
                <div class="bg-white flex">
                    <span class="w-40 shrink-0 font-light text-left">Tanggal Transaksi</span>
                    <span class="w-4 shrink-0 text-center">:</span>
                    <span class="flex-1 text-left pl-2">{{ $transaction->date }}</span>
                </div>
                <div class="bg-white flex">
                    <span class="w-40 shrink-0 font-light text-left">Metode Transaksi</span>
                    <span class="w-4 shrink-0 text-center">:</span>
                    <span class="flex-1 text-left pl-2">Cash</span>
                </div>
            </div>

            {{-- detail item --}}
            <div class="bg-white p-2 border-b border-dashed border-gray-250">
                {{-- detail item --}}
                <div class="text-left mb-4 font-semibold text-md text-gray-900">
                    Detail Item
                </div>
                {{-- list item yg dibeli --}}
                @foreach ($transaction->transactionDetail as $detail ) 
                    <div class="bg-white flex item-start gap-2 mb-1">
                        <span class="w-40 shrink-0 font-light text-left"> {{ $detail->item->name }} (x{{ $detail->qty }})</span>
                        <span class="shrink-0 text-right">:</span>
                    <span class="flex-1 text-left pl-2">Rp {{ number_format($detail->subtotal, 0, ',' , '.') }}</span>
                    </div> 
                @endforeach
                {{-- <div class="bg-white flex">
                    <span class="w-32 shrink-0 font-light text-left">Item 1 (x100)</span>
                    <span class="w-4 shrink-0 pl-5 text-center">:</span>
                    <span class="pl-5 flex-1 text-left">Rp.1.000.0000</span>
                </div>
                <div class="bg-white flex">
                    <span class="w-32 shrink-0 font-light text-left">Item 2 (x100)</span>
                    <span class="w-4 shrink-0 pl-5 text-center">:</span>
                    <span class="pl-5 flex-1 text-left">Rp.1.000.0000</span>
                </div> --}}
            </div>

            {{-- total transaksi --}}
            <div class="bg-white p-2 text-center border-b border-dashed border-gray-250">
                <div class="text-left mb-4 font-semibold text-md text-gray-900">
                    Total Transaksi
                </div>
                <div class="bg-white flex">
                    <span class="w-40 shrink-0 font-light text-left">Total</span>
                    <span class="w-4 shrink-0 text-center">:</span>
                    <span class="flex-1 text-left pl-2">Rp. {{ number_format($transaction->total) }}</span>
                </div>
                <div class="bg-white flex">
                    <span class="w-40 shrink-0 font-light text-left">Tunai</span>
                    <span class="w-4 shrink-0 text-center">:</span>
                    <span class="flex-1 text-left pl-2">Rp. {{ number_format($transaction->pay_total) }}</span>
                </div>
                <div class="bg-white flex">
                    <span class="w-40 shrink-0 font-light text-left">Kembalian</span>
                    <span class="w-4 shrink-0 text-center">:</span>
                    <span class="flex-1 text-left pl-2">Rp. {{ number_format($transaction->pay_total - $transaction->total, 0, ',' , '.') }}</span>
                </div>
            </div>

            {{-- tombol print & lanjut transaksi lain --}}
            <div class="justify-center flex mt-4 flex gap-5">
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md" onclick="window.print()">
                    Print Struk
                </button>
                <button class="bg-gray-500 hover:bg-gray-700 text-white font-md py-2 px-4 rounded-md">
                    <a href="{{ route('shopping.cart') }}">lanjut transaksi lain</a>
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
