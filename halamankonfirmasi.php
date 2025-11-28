<?php
session_start();

// Ambil data
$nama  = $_GET['nama'] ?? null;
$total = $_GET['total'] ?? null;
$produk = $_SESSION['last_order'] ?? null;

// Jika data tidak ada
if (!$nama || !$total) {
    echo "<div style='font-family:Arial;background:#f7f7f7;height:100vh;display:flex;justify-content:center;align-items:center;'>
            <div style='background:white;padding:20px;border-radius:10px;width:320px;text-align:center;
                        box-shadow:0 4px 12px rgba(231, 28, 221, 0.1);'>
                <h3 style='color:red;margin:0 0 10px;'>❌ Data tidak ditemukan</h3>
                <p>Anda belum melakukan checkout.</p>
                <a href='daftarproduk.php' style='display:inline-block;padding:8px 15px;background:#3498db;color:#fff;border-radius:6px;text-decoration:none;'>Kembali</a>
            </div>
          </div>";
    exit;
}

// Tampilan konfirmasi
echo "
<div style='font-family:Arial;background:#f6f0ff;height:100vh;display:flex;justify-content:center;align-items:center;'>
    <div style='background:white;width:360px;padding:20px;border-radius:12px;text-align:center;
                box-shadow:0 4px 15px rgba(174, 17, 189, 0.1);'>

        <h3 style='margin:0 0 10px;color:#6a0dad;'>🎉 Konfirmasi Pesanan</h3>
        <p style='margin:0;'>Terima kasih, <b>$nama</b>!</p>

        <div style='margin:15px auto;width:110px;height:110px;border-radius:10px;overflow:hidden;border:1px solid #eee;'>
";
?>