<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$query_riwayat = mysqli_query($koneksi, "SELECT t.*, u.nama as kasir FROM transactions t JOIN users u ON t.user_id = u.id ORDER BY t.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi - Depoo POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col font-sans">

    <header class="bg-white border-b px-6 py-3 flex justify-between items-center">
        <h2 class="font-extrabold text-sm">Depoo POS System</h2>
        <a href="index.php" class="text-xs font-bold text-blue-600 hover:underline">← Kembali ke Kasir</a>
    </header>

    <main class="p-6 space-y-4 max-w-5xl mx-auto w-full">
        <h3 class="font-bold text-base text-slate-800">Riwayat Transaksi Penjualan</h3>
        <div class="bg-white rounded-2xl border overflow-hidden shadow-sm">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-100 border-b font-bold">
                    <tr>
                        <th class="p-3">No. Faktur</th>
                        <th class="p-3">Waktu</th>
                        <th class="p-3">Kasir</th>
                        <th class="p-3">Grand Total</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query_riwayat)): ?>
                        <tr class="border-b hover:bg-slate-50">
                            <td class="p-3 font-mono font-bold text-blue-600"><?= $row['no_faktur'] ?></td>
                            <td class="p-3 text-slate-500"><?= $row['created_at'] ?></td>
                            <td class="p-3 font-semibold"><?= $row['kasir'] ?></td>
                            <td class="p-3 font-bold">Rp <?= number_format($row['grand_total'],0,',','.') ?></td>
                            <td class="p-3 text-center">
                                <a href="detail_transaksi.php?id=<?= $row['id'] ?>" class="px-3 py-1 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-500 transition">📄 Detail / Struk</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>