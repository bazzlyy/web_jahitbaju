<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Pembelian</title>

<style>
body {
    margin: 0;
    min-height: 100vh;
    font-family: Arial, sans-serif;
    background-image: url('backgroundjahit.jpg');
    background-size: cover;
    background-position: center;
}

body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    z-index: -1;
}

/* CARD GLASS */
.card {
    width: 600px;
    margin: 70px auto;
    padding: 25px;
    background: rgba(255,255,255,0.25);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.35);
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    animation: fadeUp 0.8s ease;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

td {
    padding: 10px;
    border-bottom: 1px solid rgba(0,0,0,0.2);
}

.total {
    font-weight: bold;
    color: #52de77;
}

/* BUTTON */
a {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    background: #4f46e5;
    color: white;
    padding: 8px 16px;
    border-radius: 6px;
}

a:hover {
    background: #4338ca;
}
</style>
</head>

<body>

<?php
$namaPelanggan = $_POST['namapelanggan'];
$namaBaju = $_POST['namabaju'];
$jumlah = $_POST['jumlah'];
$jenisBahan = $_POST['jenisbahan'];
$size = $_POST['size'];

if ($jenisBahan == "Katun") $harga = 50000;
elseif ($jenisBahan == "Satin") $harga = 70000;
elseif ($jenisBahan == "Denim") $harga = 80000;
elseif ($jenisBahan == "Sutra") $harga = 120000;
else $harga = 0;

$totalHarga = $harga * $jumlah;

$diskonPersen = 0;
if ($jumlah >= 100) $diskonPersen = 50;
elseif ($jumlah >= 40) $diskonPersen = 20;
elseif ($jumlah >= 20) $diskonPersen = 10;

$diskon = $totalHarga * ($diskonPersen / 100);
$totalBayar = $totalHarga - $diskon;
?>

<div class="card">
    <h2>Detail Pembelian</h2>

    <table>
        <tr><td>Nama Pelanggan</td><td><?= $namaPelanggan ?></td></tr>
        <tr><td>Nama Baju</td><td><?= $namaBaju ?></td></tr>
        <tr><td>Jenis Bahan</td><td><?= $jenisBahan ?></td></tr>
        <tr><td>Ukuran (Size)</td><td><?= $size ?></td></tr>
        <tr><td>Harga / Baju</td><td>Rp <?= number_format($harga,0,',','.') ?></td></tr>
        <tr><td>Jumlah</td><td><?= $jumlah ?></td></tr>
        <tr><td>Total Harga</td><td>Rp <?= number_format($totalHarga,0,',','.') ?></td></tr>
        <tr><td>Diskon</td><td><?= $diskonPersen ?>%</td></tr>
        <tr class="total"><td>Total Bayar</td><td>Rp <?= number_format($totalBayar,0,',','.') ?></td></tr>
    </table>

    <a href="formjahit.php">⬅ Kembali ke Form</a>
</div>

</body>
</html>
