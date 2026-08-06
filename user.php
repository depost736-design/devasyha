<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

if (isset($_POST['tambah'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    mysqli_query($koneksi, "INSERT INTO users (username, password, nama, role) VALUES ('$username', '$password', '$nama', '$role')");
    header("Location: user.php");
}

if (isset($_POST['edit'])) {
    $id       = $_POST['id'];
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $role     = $_POST['role'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE users SET username='$username', nama='$nama', password='$password', role='$role' WHERE id='$id'");
    } else {
        mysqli_query($koneksi, "UPDATE users SET username='$username', nama='$nama', role='$role' WHERE id='$id'");
    }
    header("Location: user.php");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'");
    header("Location: user.php");
}

$edit_user = null;
if (isset($_GET['edit_id'])) {
    $eid = $_GET['edit_id'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$eid'");
    $edit_user = mysqli_fetch_assoc($q_edit);
}

$users = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola User - Depoo POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col font-sans">
    <header class="bg-white border-b px-6 py-3 flex justify-between items-center">
        <h2 class="font-extrabold text-sm">Depoo POS System</h2>
        <a href="index.php" class="text-xs font-bold text-blue-600 hover:underline">← Kembali ke Kasir</a>
    </header>

    <main class="p-6 max-w-4xl mx-auto w-full space-y-6">
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <h3 class="font-bold text-xs mb-3"><?= $edit_user ? 'Form Edit User' : 'Form Tambah User Baru' ?></h3>
            <form method="POST" class="grid grid-cols-1 sm:grid-cols-5 gap-2">
                <?php if($edit_user): ?>
                    <input type="hidden" name="id" value="<?= $edit_user['id'] ?>">
                <?php endif; ?>
                <input type="text" name="nama" placeholder="Nama Lengkap" value="<?= $edit_user['nama'] ?? '' ?>" required class="p-2 border rounded-xl text-xs outline-none focus:border-blue-500">
                <input type="text" name="username" placeholder="Username" value="<?= $edit_user['username'] ?? '' ?>" required class="p-2 border rounded-xl text-xs outline-none focus:border-blue-500">
                <input type="password" name="password" placeholder="<?= $edit_user ? 'Password (opsional)' : 'Password' ?>" <?= $edit_user ? '' : 'required' ?> class="p-2 border rounded-xl text-xs outline-none focus:border-blue-500">
                <select name="role" class="p-2 border rounded-xl text-xs outline-none focus:border-blue-500">
                    <option value="kasir" <?= ($edit_user['role'] ?? '') === 'kasir' ? 'selected' : '' ?>>Kasir</option>
                    <option value="admin" <?= ($edit_user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
                <button type="submit" name="<?= $edit_user ? 'edit' : 'tambah' ?>" class="bg-blue-600 text-white font-bold rounded-xl text-xs py-2 hover:bg-blue-500 transition">
                    <?= $edit_user ? 'Update User' : '+ Simpan User' ?>
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border overflow-hidden shadow-sm">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-100 border-b font-bold">
                    <tr>
                        <th class="p-3">ID</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Username</th>
                        <th class="p-3">Role</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = mysqli_fetch_assoc($users)): ?>
                    <tr class="border-b hover:bg-slate-50">
                        <td class="p-3 font-mono"><?= $u['id'] ?></td>
                        <td class="p-3 font-bold"><?= $u['nama'] ?></td>
                        <td class="p-3"><?= $u['username'] ?></td>
                        <td class="p-3 uppercase font-bold text-[10px] text-blue-600"><?= $u['role'] ?></td>
                        <td class="p-3 text-center space-x-2">
                            <a href="user.php?edit_id=<?= $u['id'] ?>" class="text-blue-600 font-bold hover:underline">Edit</a>
                            <a href="user.php?hapus=<?= $u['id'] ?>" onclick="return confirm('Hapus user ini?')" class="text-rose-600 font-bold hover:underline">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>