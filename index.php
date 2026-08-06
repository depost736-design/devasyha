<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$query_produk = mysqli_query($koneksi, "SELECT * FROM products WHERE stok > 0");
$total_produk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM products"));
$total_trx    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM transactions"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kasir - Depoo POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .page-fade { animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col font-sans">

    <div id="loader" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 flex items-center justify-center transition-opacity duration-300">
        <div class="flex flex-col items-center gap-3">
            <div class="w-12 h-12 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
            <p class="text-white font-bold text-xs tracking-widest uppercase">Memuat Sistem Kasir...</p>
        </div>
    </div>

    <header class="bg-white border-b px-6 py-3 flex justify-between items-center sticky top-0 z-30 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-blue-600 text-white font-black rounded-xl flex items-center justify-center">D</div>
            <h2 class="font-extrabold text-sm text-slate-800">Depoo POS System</h2>
        </div>
        <div class="flex items-center gap-4 text-xs font-bold">
            <span>Kasir: <span class="text-blue-600"><?= $_SESSION['nama'] ?></span></span>
            <a href="logout.php" class="px-3 py-1.5 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-100 transition">Keluar</a>
        </div>
    </header>

    <div class="flex-1 flex flex-col md:flex-row">
        <aside class="w-full md:w-64 bg-slate-900 text-slate-400 p-4 space-y-2 text-xs font-semibold">
            <a href="index.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-slate-800 text-white">🛒 Kasir (POS)</a>
            <a href="produk.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-800 transition">📦 Kelola Produk</a>
            <a href="user.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-800 transition">👥 Kelola User</a>
            <a href="riwayat.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-800 transition">📜 Riwayat Transaksi</a>
        </aside>

        <main class="flex-1 p-6 page-fade space-y-6">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white p-4 rounded-2xl border shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400 font-bold">Total Jenis Produk</p>
                        <h4 class="text-xl font-black text-slate-800"><?= $total_produk ?> Item</h4>
                    </div>
                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center font-bold text-lg">📦</div>
                </div>
                <div class="bg-white p-4 rounded-2xl border shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400 font-bold">Total Transaksi Selesai</p>
                        <h4 class="text-xl font-black text-slate-800"><?= $total_trx ?> Transaksi</h4>
                    </div>
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-lg">💳</div>
                </div>
            </div>

            

                    <div class="space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <h3 class="text-xs font-bold text-slate-500 uppercase">Pilih Dari Katalog Produk</h3>
                            
                            <div class="relative w-full sm:w-64">
                                <input type="text" id="searchProduct" onkeyup="filterProducts()" placeholder="🔍 Cari nama barang..." class="w-full pl-8 pr-3 py-1.5 border bg-white rounded-xl text-xs outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition shadow-sm">
                                <span class="absolute left-2.5 top-2 text-slate-400 text-xs">🔍</span>
                            </div>
                        </div>

                        <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <?php while($p = mysqli_fetch_assoc($query_produk)): ?>
                                <div class="product-card bg-white p-3 rounded-2xl border shadow-sm hover:border-blue-500 cursor-pointer transition active:scale-95" 
                                     data-name="<?= strtolower(addslashes($p['nama_produk'])) ?>"
                                     onclick="addToCart(<?= $p['id'] ?>, '<?= addslashes($p['nama_produk']) ?>', <?= $p['harga'] ?>)">
                                    <p class="font-bold text-xs text-slate-800 product-title"><?= $p['nama_produk'] ?></p>
                                    <p class="text-[11px] font-extrabold text-blue-600 mt-1">Rp <?= number_format($p['harga'],0,',','.') ?></p>
                                    <p class="text-[9px] text-slate-400">Stok: <?= $p['stok'] ?></p>
                                </div>
                            <?php endwhile; ?>
                        </div>

                        <div id="noProductMsg" class="hidden text-center py-8 text-xs text-slate-400 bg-white rounded-2xl border">
                            Barang tidak ditemukan
                        </div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl border shadow-sm flex flex-col justify-between h-[550px]">
                    <div>
                        <div class="flex justify-between items-center border-b pb-3 mb-3">
                            <h3 class="font-bold text-sm text-slate-800">Keranjang Belanja</h3>
                            <button onclick="clearCart()" class="text-xs text-rose-500 font-semibold hover:underline">Kosongkan</button>
                        </div>
                        <div id="cartContainer" class="space-y-2 overflow-y-auto max-h-[200px]">
                            <p class="text-xs text-slate-400 text-center py-8">Keranjang masih kosong</p>
                        </div>
                    </div>

                    <div class="border-t pt-3 space-y-2 bg-slate-50 -mx-4 -mb-4 p-4 rounded-b-2xl">
                        <div class="flex justify-between text-xs"><span>Subtotal</span><span id="txtSubtotal" class="font-bold">Rp 0</span></div>
                        <div class="flex justify-between text-xs"><span>Pajak (PPN 11%)</span><span id="txtTax" class="font-bold">Rp 0</span></div>
                        <div class="flex justify-between text-sm font-extrabold text-blue-900 border-t pt-2"><span>Grand Total</span><span id="txtGrandTotal">Rp 0</span></div>
                        
                        <div class="pt-2 space-y-1">
                            <label class="text-[10px] font-bold text-slate-500 uppercase">Uang Bayar (Rp)</label>
                            <input type="number" id="inputCash" oninput="calculate()" placeholder="0" class="w-full p-2 border rounded-xl text-xs font-bold text-right outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div class="flex justify-between text-xs font-bold text-emerald-700">
                            <span>Kembalian:</span><span id="txtChange">Rp 0</span>
                        </div>

                        <button onclick="submitCheckout()" class="w-full py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl shadow-lg transition text-xs mt-2 active:scale-95">
                            💳 Selesaikan & Simpan Transaksi
                        </button>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
        window.addEventListener('load', () => {
            document.getElementById('loader').classList.add('opacity-0', 'pointer-events-none');
        });

        // FUNGSI PENCARIAN BARANG
        function filterProducts() {
            let keyword = document.getElementById('searchProduct').value.toLowerCase();
            let cards = document.querySelectorAll('.product-card');
            let visibleCount = 0;

            cards.forEach(card => {
                let name = card.getAttribute('data-name');
                if (name.includes(keyword)) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Tampilkan pesan jika tidak ada produk yang cocok
            let noMsg = document.getElementById('noProductMsg');
            if (visibleCount === 0) {
                noMsg.classList.remove('hidden');
            } else {
                noMsg.classList.add('hidden');
            }
        }

        let cart = [];

        function addToCart(id, name, price) {
            let item = cart.find(i => i.id === id);
            if (item) { item.qty++; } 
            else { cart.push({ id, name, price, qty: 1 }); }
            renderCart();
        }

        function addManualItem() {
            let name = document.getElementById('qName').value;
            let price = parseFloat(document.getElementById('qPrice').value);
            let qty = parseInt(document.getElementById('qQty').value);

            if (!name || isNaN(price) || isNaN(qty) || qty <= 0) return alert('Data barang tidak valid!');
            
            cart.push({ id: Date.now(), name, price, qty });
            document.getElementById('qName').value = '';
            document.getElementById('qPrice').value = '';
            document.getElementById('qQty').value = '1';
            renderCart();
        }

        function updateQty(id, delta) {
            let item = cart.find(i => i.id === id);
            if (!item) return;
            item.qty += delta;
            if (item.qty <= 0) cart = cart.filter(i => i.id !== id);
            renderCart();
        }

        function clearCart() { cart = []; renderCart(); }

        function renderCart() {
            let container = document.getElementById('cartContainer');
            if (cart.length === 0) {
                container.innerHTML = `<p class="text-xs text-slate-400 text-center py-8">Keranjang masih kosong</p>`;
            } else {
                container.innerHTML = cart.map(i => `
                    <div class="flex justify-between items-center bg-white p-2 rounded-xl border text-xs">
                        <div>
                            <p class="font-bold text-slate-800">${i.name}</p>
                            <p class="text-[10px] text-slate-400">Rp ${i.price.toLocaleString('id-ID')} x ${i.qty}</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <button onclick="updateQty(${i.id}, -1)" class="w-5 h-5 bg-slate-200 rounded font-bold">-</button>
                            <span class="font-bold px-1">${i.qty}</span>
                            <button onclick="updateQty(${i.id}, 1)" class="w-5 h-5 bg-slate-200 rounded font-bold">+</button>
                        </div>
                    </div>
                `).join('');
            }
            calculate();
        }

        function calculate() {
            let subtotal = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);
            let tax = subtotal * 0.11;
            let grandTotal = subtotal + tax;
            let cash = parseFloat(document.getElementById('inputCash').value) || 0;
            let change = cash - grandTotal;

            document.getElementById('txtSubtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('txtTax').innerText = 'Rp ' + tax.toLocaleString('id-ID');
            document.getElementById('txtGrandTotal').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
            document.getElementById('txtChange').innerText = 'Rp ' + (change > 0 ? change.toLocaleString('id-ID') : '0');

            return { subtotal, tax, grandTotal, cash, change };
        }

        function submitCheckout() {
            if (cart.length === 0) return alert('Keranjang belanja kosong!');
            let { grandTotal, cash } = calculate();
            if (cash < grandTotal) return alert('Uang bayar masih kurang!');

            fetch('proses_transaksi.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ cart, cash })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Transaksi Berhasil!');
                    window.location.href = 'detail_transaksi.php?id=' + data.transaction_id;
                } else {
                    alert('Gagal menyimpan transaksi: ' + data.message);
                }
            });
        }
    </script>
</body>
</html>