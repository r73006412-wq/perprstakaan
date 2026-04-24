<?php
session_start();
include '../koneksi.php';

// cek login
if (!isset($_SESSION['id_user'])) {
    header("location:../login.php");
    exit;
}

// ambil id
$id_pinjam = $_GET['id'];
$id_user   = $_SESSION['id_user'];

// validasi: pastikan data milik user yang login
$cek = mysqli_query($koneksi, "
    SELECT * FROM peminjaman 
    WHERE id_pinjam = '$id_pinjam' 
    AND id_user = '$id_user'
");

if (mysqli_num_rows($cek) == 0) {
    echo "Data tidak ditemukan!";
    exit;
}

// update status jadi dikembalikan
mysqli_query($koneksi, "
    UPDATE peminjaman 
    SET status = 'dikembalikan',
        tanggal_kembali = CURDATE()
    WHERE id_pinjam = '$id_pinjam'
");

// redirect balik
header("location:status.php");
exit;
?>