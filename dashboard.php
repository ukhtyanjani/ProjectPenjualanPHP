<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// Array produk
$kode_barang = ["BRG001", "BRG002", "BRG003", "BRG004", "BRG005"];
$nama_barang = ["Kopi Hitam", "Kopi Susu", "Teh Manis", "Coklat Panas", "Air Mineral"];
$harga_barang = [15000, 20000, 10000, 18000, 5000];

// Array hasil pembelian
$beli = [];
$jumlah = [];
$total = [];
$grandtotal = 0;

// Simulasi pembelian acak
for ($i = 0; $i < count($kode_barang); $i++) {
    $beli[$i] = $nama_barang[$i];
    $jumlah[$i] = rand(1, 5);
    $total[$i] = $harga_barang[$i] * $jumlah[$i];
    $grandtotal += $total[$i];
}

// Hitung diskon
if ($grandtotal < 50000) {
    $diskon = 0.05 * $grandtotal;
    $persen = 5;
} elseif ($grandtotal <= 100000) {
    $diskon = 0.10 * $grandtotal;
    $persen = 10;
} else {
    $diskon = 0.15 * $grandtotal;
    $persen = 15;
}

$total_akhir = $grandtotal - $diskon;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - POLGAN MART</title>
    <style>
        body { font-family: Arial; background: #fafafa; padding: 20px; }
        table { border-collapse: collapse; width: 80%; margin: 20px auto; background: white; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: maroon; color: white; }
        h1 { text-align: center; color: maroon; }
        .logout { text-align: center; margin-bottom: 20px; }
        a { color: white; background: maroon; padding: 8px 15px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>-- POLGAN MART --</h1>
    <div class="logout">
        <p>Halo, <b><?= $_SESSION['username']; ?></b>! <a href="logout.php">Logout</a></p>
    </div>

    <table>
        <tr>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Jumlah Beli</th>
            <th>Total</th>
        </tr>

        <?php foreach ($kode_barang as $i => $kode) : ?>
        <tr>
            <td><?= $kode; ?></td>
            <td><?= $nama_barang[$i]; ?></td>
            <td>Rp <?= number_format($harga_barang[$i], 0, ',', '.'); ?></td>
            <td><?= $jumlah[$i]; ?></td>
            <td>Rp <?= number_format($total[$i], 0, ',', '.'); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3 style="text-align:center">
        Total Belanja: Rp <?= number_format($grandtotal, 0, ',', '.'); ?><br>
        Diskon (<?= $persen; ?>%): Rp <?= number_format($diskon, 0, ',', '.'); ?><br>
        <b>Total Bayar: Rp <?= number_format($total_akhir, 0, ',', '.'); ?></b>
    </h3>
</body>
</html>
