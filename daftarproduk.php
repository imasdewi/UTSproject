<?php
session_start();
require 'config.php';

// Proses tambah keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $id = $_POST['product_id'];

    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = [
            'name' => $products[$id]['name'],
            'price' => $products[$id]['price'],
            'image' => $products[$id]['image'],
            'quantity' => 1
        ];
    } else {
        $_SESSION['cart'][$id]['quantity']++;
    }

    header("Location: halamankeranjang.php");
    exit;
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f7eaff;
    text-align: center;
}

.container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
}

.card {
    width: 180px;
    background: white;
    padding: 10px;
    border-radius: 8px;
    border: 2px solid #d58bf4;
    box-shadow: 0 0 6px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.05);
}

.card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 5px;
}

.card button {
    background-color: #b13bd6;
    color: white;
    border: none;
    padding: 6px 10px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 6px;
}

.card button:hover {
    background-color: #8a25ad;
}
</style>

<h2>Daftar Produk Makeup</h2>
<div class="container">
<?php foreach ($products as $id => $p): ?>
    <div class="card">
        <img src="<?= $p['image']; ?>" alt="produk">
        <strong><?= $p['name']; ?></strong><br>
        Rp <?= number_format($p['price']); ?><br>

        <form method="post">
            <input type="hidden" name="product_id" value="<?= $id ?>">
            <button type="submit">Tambah ke Keranjang</button>
        </form>
    </div>
<?php endforeach; ?>
</div>