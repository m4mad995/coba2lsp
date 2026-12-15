<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 ">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors -> any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 ">
            @foreach ($errors->all() as $error )
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="flex space-x-4 mt-10 justify-center" x-data="{
        catalog: @js($catalog),
        page:1,
        perPage:10,
        cart: [],
        query: '',
        categoryId: '',
        get filtered() {
            return this.catalog.filter(i => {
                const cocokNama = i.name.toLowerCase().includes(this.query.toLowerCase());
                const cocokKat = !this.categoryId || i.category_id == this.categoryId;
                return cocokNama && cocokKat;
            });
        },
        get totalPages() {
            return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
        },
        get paged () {
            const start = (this.page - 1) * this.perPage;
            return this.filtered.slice(start, start + this.perPage);
        },
        init () {
            this.$watch('query', ()=> this.page = 1);
            this.$watch('categoryId', ()=> this.page = 1);
        },
        addToCart() {
            this.catalog.filter(i => i.checked).forEach(i => {
                if (!this.cart.find(c => c.id === i.id)) this.cart.push({ ...i, qty: 1 });
                i.checked = false;
            });
        },
        removeFromCart(id) { this.cart = this.cart.filter(c => c.id !== id); },
        total() { return this.cart.reduce((s, i) => s + i.price * i.qty, 0); }
    }">
        {{-- tabel list barang yg ada di keranjang (kolom kiri) --}}

        <div
            class="py-5 relative bg-gray-100 dark:bg-gray-700 p-4 w-3/4 max-w-4xl h-auto rounded-lg shadow">
            <div class="font-normal mb-2 text-left text-gray-300 flex justify-between items-center">
                <span class="text-lg text-gray-300">Daftar Barang</span>
                    <div class="">
                        <input type="text" placeholder="Cari Barang..." name="search" x-model="query"
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500 placeholder:font-light placeholder:text-gray-400 font-normal text-gray-900">
                        <select x-model="categoryId"
                            class="pl-3 pr-8 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500 font-normal text-gray-900 ml-1">
                            <option value="">Semua</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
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
                        <template x-for="item in paged" :key="item.id">
                            <tr>
                                <td class="text-center py-4 border border-gray-200">
                                    <input type="checkbox" x-model="item.checked">
                                </td>
                                <td class="text-center py-4 border border-gray-200" x-text="item.name"></td>
                                <td class="text-center py-4 border border-gray-200"
                                    x-text="'Rp ' + item.price.toLocaleString('id-ID')"></td>
                                <td class="text-center py-4 border border-gray-200" x-text="item.stock"></td>
                                <td class="text-center py-4 border border-gray-200"
                                    x-text="'Rp ' + (item.price * item.stock).toLocaleString('id-ID')"></td>
                            </tr>
                        </template>

                        <tr x-show="filtered.length === 0">
                            <td colspan="5" class="text-center py-4 text-gray-400">
                                tidak ada barang yang cocok
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div x-show="totalPages > 1" class="mt-3 flex items-center justify-between">
                    <button type="button" @click="page--" :disabled="page === 1" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed ">
                        sebelumnya
                    </button>
                    <span class="text-sm text-gray-400" x-text="'Halaman ' + page + ' dari ' + totalPages"></span>
                    <button type="button" @click="page++" :disabled="page === totalPages" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                        berikutnya
                    </button>
                </div> 
            </div>
            <button type="button" @click="addToCart()"
                class="mt-3 w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-md">
                Tambah ke Keranjang
            </button>
        </div>
        {{-- kolom total harga dan tombol checkout (kolom kanan) --}}

        <div class="py-5 relative bg-gray-100 dark:bg-gray-700 p-4 w-1/4 h-auto rounded-lg shadow">
            <div
                class="font-semibold text-lg mb-2 text-left text-gray-300 dark:text-gray-300 pb-2 border-b border-gray-300">
                Ringkasan Pesanan
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow mb-4">
                <div class="flex justify-between items-center mb-2">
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
                    <table class="min-w-full divide-y divide-gray-200 bg-white p-2 rounded-sm">
                        <thead class="bg-gray-50">
                            <tr class="text-center">
                                <th class="text-gray-500 font-light tracking-wider font-medium text-xs border border-gray-200 py-1 "
                                    scope="col">Produk</th>
                                <th class="text-gray-500 font-light tracking-wider font-medium text-xs border border-gray-200 py-1 "
                                    scope="col">Jumlah</th>
                                <th class="text-gray-500 font-light tracking-wider font-medium text-xs border border-gray-200 py-1 "
                                    scope="col">Total</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr class="text-center" x-show="cart.length === 0">
                                <td colspan="3" class="py-4 text-gray-400">Belum ada barang dipilih</td>
                            </tr>
                            <template x-for="item in cart" :key="item.id">
                                <tr class="text-center">
                                    <td class="py-2 border border-gray-200" x-text="item.name"></td>
                                    <td class="py-2 border border-gray-200">
                                        <div class="flex items-center justify-center gap-1">
                                            <button type="button"
                                                class="px-2 py-1 bg-gray-200 rounded-md hover:bg-gray-300"
                                                @click="item.qty = Math.max(1, item.qty - 1)">−</button>
                                            <input type="number" x-model.number="item.qty" min="1"
                                                class="w-12 text-center border border-gray-300 rounded-md">
                                            <button type="button"
                                                class="px-2 py-1 bg-gray-200 rounded-md hover:bg-gray-300"
                                                @click="item.qty++">+</button>
                                        </div>
                                    </td>
                                    <td class="py-2 border border-gray-200">
                                        <span x-text="'Rp ' + (item.price * item.qty).toLocaleString('id-ID')"></span>
                                        <button type="button" @click="removeFromCart(item.id)"
                                            class="text-red-500 hover:text-red-700 font-bold text-sm leading-none"
                                            title="Hapus dari keranjang">✕</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-300 font-semibold">Total Harga:</span>
                    <span class="text-gray-300 font-bold" x-text="'Rp ' + total().toLocaleString('id-ID')">Rp 0</span>
                </div>
                <form method="POST" action="{{ route('checkout') }}" @submit="cart.length    === 0 && $event.preventDefault()">
                    @csrf
                    <div class="mb-2">
                        <span class="text-gray-500 font-semibold">Nominal Bayar (RP)</span>
                        <br>
                        <input type="number" placeholder="Rp. 1.000" name="pay_total" min="0" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500">
                    </div>
                    <input type="hidden" name="cart" :value="JSON.stringify(cart)">
                    <button type="submit" :disabled="cart.length === 0"
                        class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-md w-full">Checkout</button>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
