<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alfamart POS System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number] { 
        -moz-appearance: textfield; 
    }
</style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="min-h-screen">
    <!-- Header -->
    <header class="bg-green-400 text-white p-4 shadow-md">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-4">
                <h1 class="text-2xl font-bold">ALFAMART POS SYSTEM</h1>
            </div>
            <div class="flex items-center gap-6">
                <span class="text-sm">Tanggal: {{ now()->format('d-m-Y') }}</span>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-user"></i>
                    <span>Kasir: {{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm hover:underline">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mx-4 mt-4" role="alert">
            <p class="font-bold">Sukses!</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mx-4 mt-4" role="alert">
            <p class="font-bold">Error!</p>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <!-- Main Content -->
    <!-- FORM DIMULAI DI SINI: Action mengarah ke route('kasir.store') -->
    <form method="POST" action="{{ route('kasir.store') }}" id="posForm">
        @csrf
        
        <div class="flex p-4 gap-4">
            <!-- Left Side - Product Table -->
            <div class="flex-1">
                <!-- Search Bar -->
                <div class="bg-white p-4 rounded-lg shadow mb-4">
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <i class="fa-solid fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input 
                                type="text" 
                                id="searchInput"
                                placeholder="Masukkan kode item atau nama..." 
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400"
                            >
                        </div>
                        <button 
                            type="button"
                            onclick="searchProduct()"
                            class="bg-green-400 text-white px-6 py-2 rounded-lg hover:bg-green-500"
                        >
                            Cari
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-green-400 text-white">
                            <tr>
                                <th class="p-3 text-left">No</th>
                                <th class="p-3 text-left">Kode Item</th>
                                <th class="p-3 text-left">Nama Item</th>
                                <th class="p-3 text-left">Harga</th>
                                <th class="p-3 text-left">Qty</th>
                                <th class="p-3 text-left">Subtotal</th>
                                <th class="p-3 text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody id="cartTableBody">
                            <!-- Items will be added here by JS -->
                        </tbody>
                    </table>
                </div>

                <!-- Add Item Button -->
                <div class="mt-4">
                    <button 
                        type="button"
                        onclick="clearCart()"
                        class="w-full border-2 border-dashed border-gray-400 text-gray-600 py-3 rounded-lg hover:border-green-400 hover:text-green-600"
                    >
                        <i class="fa-solid fa-plus"></i> TAMBAH ITEM
                    </button>
                </div>
            </div>

            <!-- Right Side - Payment Summary -->
            <div class="w-80">
                <div class="bg-white p-4 rounded-lg shadow mb-4">
                    <h3 class="font-bold text-green-700 mb-3 border-b pb-2">RINGKASAN BAYAR</h3>
                    
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span>Total Item</span>
                            <span id="totalItem">0</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span id="subtotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Diskon</span>
                            <div class="flex items-center gap-2">
                                <input 
                                    type="number" 
                                    id="diskonPercent"    
                                    value="0" 
                                    min="0" 
                                    max="100"             
                                    class="w-20 px-2 py-1 border rounded text-right"
                                    oninput="calculateTotal()"
                                >
                                <span>%</span>
                            </div>
                        </div>
                        <div class="flex justify-between font-bold text-lg border-t pt-2 mt-2">
                            <span>Total</span>
                            <span id="total">Rp 0</span>
                        </div>
                    </div>
                </div>

                <!-- Total Bayar -->
                <div class="bg-green-400 p-4 rounded-lg shadow mb-4">
                    <h3 class="font-bold text-white text-xl text-center">TOTAL BAYAR</h3>
                    <p class="text-3xl font-bold text-white text-center mt-2" id="totalBayar">Rp 0</p>
                </div>

                <!-- Uang Diterima -->
                <div class="bg-white p-4 rounded-lg shadow mb-4">
                    <label class="block text-sm font-bold mb-2">UANG DITERIMA</label>
                    <input 
                        type="number" 
                        id="uangDiterima" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-right text-xl font-bold focus:border-green-400 focus:outline-none"
                        oninput="calculateKembalian()"
                    >
                </div>

                <!-- Kembalian -->
                <div class="bg-white p-4 rounded-lg shadow mb-4">
                    <label class="block text-sm font-bold mb-2">KEMBALIAN</label>
                    <div class="w-full px-4 py-3 bg-gray-100 rounded-lg text-right text-xl font-bold text-green-600" id="kembalian">
                        Rp 0
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white p-4 rounded-lg shadow mb-4">
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input 
                                type="radio" 
                                name="payment_method" 
                                value="tunai" 
                                checked
                                class="w-4 h-4 text-green-400"
                                onchange="updatePaymentMethod()"
                            >
                            <span>Tunai</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input 
                                type="radio" 
                                name="payment_method" 
                                value="non_tunai" 
                                class="w-4 h-4 text-green-400"
                                onchange="updatePaymentMethod()"
                            >
                            <span>Non Tunai</span>
                        </label>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="space-y-2">
                    <!-- Tombol Submit Form -->
                    <button 
                        type="submit"
                        class="w-full bg-green-400 text-white py-3 rounded-lg font-bold hover:bg-green-500"
                    >
                        <i class="fa-solid fa-print"></i> Cetak Struk
                    </button>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- HIDDEN INPUTS (Data yang dikirim ke Server) -->
        <!-- ========================================== -->
        <input type="hidden" name="items" id="hiddenItems">
        <input type="hidden" name="diskon" id="hiddenDiskon">
        <input type="hidden" name="uang_diterima" id="hiddenUangDiterima">
        <input type="hidden" name="payment_method" id="hiddenPaymentMethod" value="tunai">
        
    </form>
</div>

<script>
    let products = @json($products);
    let cart = [];

    function searchProduct() {
        const searchTerm = document.getElementById('searchInput').value.trim().toLowerCase();
        if (!searchTerm) return;

        const found = products.find(p => 
            p.kode_item.toLowerCase().includes(searchTerm) || 
            p.nama_item.toLowerCase().includes(searchTerm)
        );
        
        if (found) {
            addToCart(found);
            document.getElementById('searchInput').value = '';
        } else {
            alert('Produk tidak ditemukan!');
        }
    }

    function addToCart(product) {
        const existing = cart.find(item => item.product_id === product.id);
        if (existing) {
            existing.qty++;
            existing.subtotal = existing.qty * parseFloat(existing.harga);
        } else {
            cart.push({
                product_id: product.id,
                kode_item: product.kode_item,
                nama_item: product.nama_item,
                harga: parseFloat(product.harga),
                qty: 1,
                subtotal: parseFloat(product.harga)
            });
        }
        renderCart();
    }

    function renderCart() {
        const tbody = document.getElementById('cartTableBody');
        tbody.innerHTML = '';
        
        cart.forEach((item, index) => {
            const row = document.createElement('tr');
            row.className = 'border-b hover:bg-gray-50';
            row.innerHTML = `
                <td class="p-3">${index + 1}</td>
                <td class="p-3">${item.kode_item}</td>
                <td class="p-3">${item.nama_item}</td>
                <td class="p-3">${formatRupiah(item.harga)}</td>
                <td class="p-3">
                    <input type="number" value="${item.qty}" min="1" 
                        class="w-16 px-2 py-1 border rounded text-center" 
                        onchange="updateQty(${index}, this.value)">
                </td>
                <td class="p-3">${formatRupiah(item.subtotal)}</td>
                <td class="p-3">
                    <button type="button" onclick="removeItem(${index})" 
                        class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                        Hapus
                    </button>
                </td>
            `;
            tbody.appendChild(row);
        });
        calculateTotal();
    }

    function updateQty(index, qty) {
        const val = parseInt(qty);
        if (val > 0) {
            cart[index].qty = val;
            cart[index].subtotal = val * cart[index].harga;
            renderCart();
        }
    }

    function removeItem(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function clearCart() {
        cart = [];
        renderCart();
    }

    function calculateTotal() {
        // Hitung subtotal dari cart (pastikan angka, bukan string)
        const subtotal = cart.reduce((sum, item) => {
            return sum + (parseFloat(item.subtotal) || 0);
        }, 0);
        
        let diskonPercent = parseFloat(document.getElementById('diskonPercent').value) || 0;
        diskonPercent = Math.min(Math.max(diskonPercent, 0), 100);
        
        const diskon = (subtotal * diskonPercent) / 100;
        const total = subtotal - diskon;
        
        document.getElementById('totalItem').textContent = cart.length;
        document.getElementById('subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('total').textContent = formatRupiah(total);
        document.getElementById('totalBayar').textContent = formatRupiah(total);
        
        calculateKembalian();
    }

    function calculateKembalian() {
        const totalText = document.getElementById('total').textContent.replace(/[^0-9]/g, '');
        const total = parseFloat(totalText.replace(/\./g, '')) || 0;
        const uangDiterima = parseFloat(document.getElementById('uangDiterima').value) || 0;
        const kembalian = uangDiterima - total;
        
        document.getElementById('kembalian').textContent = kembalian > 0 ? formatRupiah(kembalian) : 'Rp 0';
    }

    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Submit form handler
    document.getElementById('posForm').addEventListener('submit', function(e) {
        if (cart.length === 0) {
            e.preventDefault();
            alert('Keranjang masih kosong!');
            return;
        }

        const totalText = document.getElementById('total').textContent.replace(/[^0-9]/g, '');
        const total = parseFloat(totalText.replace(/\./g, '')) || 0;
        const uang = parseFloat(document.getElementById('uangDiterima').value) || 0;

        if (uang < total) {
            e.preventDefault();
            alert('Uang diterima kurang!');
            return;
        }

        document.getElementById('hiddenItems').value = JSON.stringify(cart);
        document.getElementById('hiddenDiskon').value = document.getElementById('diskonPercent').value;
        document.getElementById('hiddenUangDiterima').value = uang;
        document.getElementById('hiddenPaymentMethod').value = document.querySelector('input[name="payment_method"]:checked').value;
    });

    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchProduct();
        }
    });
</script>

</body>
</html>