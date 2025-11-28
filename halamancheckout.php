<?php
session_start();
require 'config.php';

// ==============================
// CEK KERANJANG
// ==============================
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    echo "
    <div style='width:400px;margin:80px auto;padding:25px;text-align:center;
        background:white;border-radius:12px;box-shadow:0 0 10px rgba(0,0,0,0.2);'>
        
        <h2 style='color:#dc3545;'>Keranjang Kosong</h2>

        <a href='daftarproduk.php' style='
            display:inline-block;margin-top:10px;padding:10px 20px;
            background:#007bff;color:#fff;text-decoration:none;
            border-radius:6px;'>
            Kembali ke Produk
        </a>
    </div>";
    exit;
}

// ==============================
// HITUNG TOTAL BELANJA
// ==============================
$totalBelanja = 0;
foreach ($_SESSION['cart'] as $item) {
    $totalBelanja += $item['price'] * $item['quantity'];
}

// ==============================
// KETIKA TOMBOL PESAN DIKLIK
// ==============================
if (isset($_POST['pesan'])) {

    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $email  = $_POST['email'];
    $metode = $_POST['pembayaran'];

    // Clear cart
    unset($_SESSION['cart']);

    // Redirect ke halaman konfirmasi
    header("Location: halamankonfirmasi.php?nama=" . urlencode($nama) . "&total=" . $totalBelanja);
    exit;
}

// ==============================
// TAMPILAN CHECKOUT
// ==============================

echo "

<div style='background:#f2f2f2;font-family:Arial;padding:40px 0;'>

    <div style='width:600px;margin:0 auto;padding:25px;background:white;
        border-radius:12px;box-shadow:0 0 10px rgba(0,0,0,0.2);'>

        <h2 style='text-align:center;color:#007bff;margin-bottom:10px;'>
            Checkout Pembelian
        </h2>

        <p style='font-size:18px;text-align:center;margin-bottom:25px;'>
            Total Belanja: <strong>Rp " . number_format($totalBelanja) . "</strong>
        </p>

        <form method='post' action='halamancheckout.php'>

            <label>Nama Lengkap:</label><br>
            <input type='text' name='nama' required
                style='width:100%;padding:8px;margin:8px 0;border-radius:6px;border:1px solid #aaa;'><br>

            <label>Alamat Pengiriman:</label><br>
            <textarea name='alamat' required
                style='width:100%;padding:8px;height:70px;margin:8px 0;
                border-radius:6px;border:1px solid #aaa;'></textarea><br>

            <label>Email:</label><br>
            <input type='email' name='email' required
                style='width:100%;padding:8px;margin:8px 0;border-radius:6px;border:1px solid #aaa;'><br>

            <label>Metode Pembayaran:</label><br>
            <select name='pembayaran' required
                style='width:100%;padding:8px;margin:8px 0;border-radius:6px;border:1px solid #aaa;'>
                <option value='Transfer Bank'>Transfer Bank</option>
                <option value='COD'>COD (Bayar di Tempat)</option>
                <option value='E-Wallet'>E-Wallet</option>
            </select><br><br>

            <button type='submit' name='pesan' style='
                background:#28a745;color:white;border:none;padding:12px;width:100%;
                border-radius:6px;font-size:16px;cursor:pointer;font-weight:bold;'>
                ✔ Pesan Sekarang
            </button>

        </form>

        <br>

        <a href='halamankeranjang.php' style='
            display:inline-block;text-align:center;width:100%;
            background:#ffc107;color:black;padding:10px;border-radius:6px;
            font-weight:bold;text-decoration:none;'>
            ⬅ Kembali ke Keranjang
        </a>

    </div>

</div>
";
?>
