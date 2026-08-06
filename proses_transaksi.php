<?php
include 'koneksi.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || empty($input['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
    exit;
}

$cart   = $input['cart'];
$cash   = $input['cash'];
$userId = $_SESSION['user_id'];

$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += ($item['price'] * $item['qty']);
}

$pajak      = $subtotal * 0.11;
$grandTotal = $subtotal + $pajak;
$kembalian  = $cash - $grandTotal;
$noFaktur   = "INV/" . date('YmdHis');

$queryTrx = mysqli_query($koneksi, "INSERT INTO transactions (no_faktur, user_id, subtotal, pajak, grand_total, bayar, kembalian) 
    VALUES ('$noFaktur', '$userId', '$subtotal', '$pajak', '$grandTotal', '$cash', '$kembalian')");

if ($queryTrx) {
    $trxId = mysqli_insert_id($koneksi);

    foreach ($cart as $item) {
        $prodId   = (is_numeric($item['id']) && $item['id'] < 1000000000) ? $item['id'] : 0;
        $name     = mysqli_real_escape_string($koneksi, $item['name']);
        $price    = $item['price'];
        $qty      = $item['qty'];
        $itemSub  = $price * $qty;

        mysqli_query($koneksi, "INSERT INTO transaction_details (transaction_id, product_id, nama_produk, harga, qty, subtotal_item) 
            VALUES ('$trxId', '$prodId', '$name', '$price', '$qty', '$itemSub')");

        if ($prodId > 0) {
            mysqli_query($koneksi, "UPDATE products SET stok = stok - $qty WHERE id = '$prodId'");
        }
    }

    echo json_encode(['success' => true, 'transaction_id' => $trxId]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($koneksi)]);
}
?>