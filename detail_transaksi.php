<?php
include 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

// Ambil ID Transaksi dari URL
$id = $_GET['id'] ?? null;
if (!$id) { 
    header("Location: riwayat.php"); 
    exit; 
}

// Ambil Data Transaksi Utama
$qDetail = mysqli_query($koneksi, "SELECT t.*, u.nama as kasir FROM transactions t JOIN users u ON t.user_id = u.id WHERE t.id = '$id'");
$trx = mysqli_fetch_assoc($qDetail);

// Cek jika transaksi tidak ditemukan
if (!$trx) {
    echo "Data transaksi tidak ditemukan!";
    exit;
}

// Ambil Detail Barang Transaksi
$qItems = mysqli_query($koneksi, "SELECT * FROM transaction_details WHERE transaction_id = '$id'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi - Depoo POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body * { visibility: hidden; }
            #printableReceipt, #printableReceipt * { visibility: visible; }
            #printableReceipt { position: absolute; left: 0; top: 0; width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col font-sans items-center justify-center p-4">

    <div class="no-print mb-4 w-full max-w-sm flex justify-between items-center">
        <a href="riwayat.php" class="text-xs font-bold text-blue-600 hover:underline">← Kembali ke Riwayat</a>
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-xl text-xs font-bold shadow hover:bg-blue-500 transition">
            🖨️ Cetak Struk
        </button>
    </div>

    <div id="printableReceipt" class="bg-white p-6 rounded-2xl w-80 shadow-xl space-y-3 font-mono text-xs border">
        <div class="text-center border-b border-dashed pb-2">
            <h2 class="font-bold text-sm">DEPOO POS STORE</h2>
            <p class="text-[10px] text-slate-500">Jl. Raya Utama No. 123, Jakarta</p>
        </div>
        
        <div class="text-[10px] border-b border-dashed pb-2 space-y-1">
            <p>Faktur: <?= $trx['no_faktur'] ?></p>
            <p>Waktu : <?= $trx['created_at'] ?></p>
            <p>Kasir : <?= $trx['kasir'] ?></p>
        </div>

        <div class="space-y-1 border-b border-dashed pb-2">
            <?php while($item = mysqli_fetch_assoc($qItems)): ?>
                <div class="flex justify-between text-[10px]">
                    <span><?= $item['nama_produk'] ?> x<?= $item['qty'] ?></span>
                    <span>Rp <?= number_format($item['subtotal_item'],0,',','.') ?></span>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="space-y-1 text-right text-[10px]">
            <div class="flex justify-between"><span>Subtotal:</span><span>Rp <?= number_format($trx['subtotal'],0,',','.') ?></span></div>
            <div class="flex justify-between"><span>PPN 11%:</span><span>Rp <?= number_format($trx['pajak'],0,',','.') ?></span></div>
            <div class="flex justify-between font-bold text-xs"><span>TOTAL:</span><span>Rp <?= number_format($trx['grand_total'],0,',','.') ?></span></div>
            <div class="flex justify-between"><span>Bayar:</span><span>Rp <?= number_format($trx['bayar'],0,',','.') ?></span></div>
            <div class="flex justify-between"><span>Kembali:</span><span>Rp <?= number_format($trx['kembalian'],0,',','.') ?></span></div>
        </div>

        <div class="text-center text-[10px] text-slate-400 border-t border-dashed pt-2">
            <p>Terima Kasih Telah Berbelanja!</p>
        </div>
    </div>

</body>
</html>