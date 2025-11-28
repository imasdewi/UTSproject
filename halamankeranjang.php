<?php
session_start();
require 'config.php'; // supaya data gambar & produk ada

echo "<h2>Keranjang Belanja</h2>";

if (empty($_SESSION['cart'])) {
    echo "<p>Keranjang masih kosong.</p>";
    echo "<a href='daftarproduk.php'>Belanja Produk</a>";
    exit;
}

echo "
<table border='1' cellpadding='8' cellspacing='0'>
    <tr>
        <th>Gambar</th>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>
";

$totalBelanja = 0;

foreach ($_SESSION['cart'] as $id => $item) {

    $subTotal = $item['price'] * $item['quantity'];
    $totalBelanja += $subTotal;

    echo "
    <tr>
        <td><img src='{$item['image']}' width='80'></td>
        <td>{$item['name']}</td>
        <td>Rp " . number_format($item['price']) . "</td>

        <td>
            <a href='update_cart.php?id={$id}&aksi=kurang'> - </a>
            &nbsp; {$item['quantity']} &nbsp;
            <a href='update_cart.php?id={$id}&aksi=tambah'> + </a>
        </td>

        <td>Rp " . number_format($subTotal) . "</td>

        <td>
            <a href='update_cart.php?id={$id}&aksi=hapus' 
               style='color:red;'>Hapus</a>
        </td>
    </tr>
    ";
}

echo "
</table>

<h3>Total Belanja : Rp " . number_format($totalBelanja) . "</h3>

<br>
<a href='daftarproduk.php'>Tambah Produk</a> |
<a href='halamancheckout.php'>Checkout</a>
";
?>

