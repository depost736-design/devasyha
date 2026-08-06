<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

if (isset($_POST['tambah'])) {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
    mysqli_query($koneksi, "INSERT INTO products (nama_produk, harga, stok) VALUES ('$nama', '$harga', '$stok')");
    header("Location: produk.php");
}

if (isset($_POST['edit'])) {
    $id    = $_POST['id'];
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
    mysqli_query($koneksi, "UPDATE products SET nama_produk='$nama', harga='$harga', stok='$stok' WHERE id='$id'");
    header("Location: produk.php");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM products WHERE id='$id'");
    header("Location: produk.php");
}

$edit_data = null;
if (isset($_GET['edit_id'])) {
    $eid = $_GET['edit_id'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM products WHERE id='$eid'");
    $edit_data = mysqli_fetch_assoc($q_edit);
}

$produk = mysqli_query($koneksi, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk - Depoo POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col font-sans">
    <header class="bg-white border-b px-6 py-3 flex justify-between items-center">
        <h2 class="font-extrabold text-sm">Depoo POS System</h2>
        <a href="index.php" class="text-xs font-bold text-blue-600 hover:underline">← Kembali ke Kasir</a>
    </header>

    <main class="p-6 max-w-4xl mx-auto w-full space-y-6">
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <h3 class="font-bold text-xs mb-3"><?= $edit_data ? 'Form Edit Produk' : 'Form Tambah Produk Baru' ?></h3>
            <form method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                <?php if($edit_data): ?>
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>
                <input type="text" name="nama_produk" placeholder="Nama Produk" value="<?= $edit_data['nama_produk'] ?? '' ?>" required class="p-2 border rounded-xl text-xs outline-none focus:border-blue-500">
                <input type="number" name="harga" placeholder="Harga Satuan" value="<?= $edit_data['harga'] ?? '' ?>" required class="p-2 border rounded-xl text-xs outline-none focus:border-blue-500">
                <input type="number" name="stok" placeholder="Stok" value="<?= $edit_data['stok'] ?? '' ?>" required class="p-2 border rounded-xl text-xs outline-none focus:border-blue-500">
                <button type="submit" name="<?= $edit_data ? 'edit' : 'tambah' ?>" class="bg-blue-600 text-white font-bold rounded-xl text-xs py-2 hover:bg-blue-500 transition">
                    <?= $edit_data ? 'Update Produk' : '+ Simpan Produk' ?>
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border overflow-hidden shadow-sm">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-100 border-b font-bold">
                    <tr>
                        <th class="p-3">ID</th>
                        <th class="p-3">Nama Produk</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Stok</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = mysqli_fetch_assoc($produk)): ?>
                    <tr class="border-b hover:bg-slate-50">
                        <td class="p-3 font-mono"><?= $p['id'] ?></td>
                        <td class="p-3 font-bold"><?= $p['nama_produk'] ?></td>
                        <td class="p-3">Rp <?= number_format($p['harga'],0,',','.') ?></td>
                        <td class="p-3"><?= $p['stok'] ?></td>
                        <td class="p-3 text-center space-x-2">
                            <a href="produk.php?edit_id=<?= $p['id'] ?>" class="text-blue-600 font-bold hover:underline">Edit</a>
                            <a href="produk.php?hapus=<?= $p['id'] ?>" onclick="return confirm('Hapus produk ini?')" class="text-rose-600 font-bold hover:underline">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>