<?php
session_start();
include 'koneksi.php';

// Data buku baru
$judul = "Ayo Belajar Coding";
$penulis = "Dwi";
$penerbit = "Eko";
$tahun = 2020;
$stok = 6;
$foto = "ayo_belajar_coding.svg";

// Cek apakah buku sudah ada
$cek = mysqli_query($koneksi, "SELECT * FROM buku WHERE judul='$judul'");

if (mysqli_num_rows($cek) > 0) {
    echo "✓ Buku '<strong>$judul</strong>' sudah ada di database.";
} else {
    // INSERT buku baru
    $insert = mysqli_query($koneksi, "INSERT INTO buku 
    (judul, penulis, penerbit, tahun_terbit, stok, foto) 
    VALUES 
    ('$judul','$penulis','$penerbit','$tahun','$stok','$foto')");
    
    if ($insert) {
        echo "✓ Buku '<strong>$judul</strong>' berhasil ditambahkan!<br>";
        echo "Detail:<br>";
        echo "- Penulis: $penulis<br>";
        echo "- Penerbit: $penerbit<br>";
        echo "- Tahun: $tahun<br>";
        echo "- Stok: $stok<br>";
        echo "- Foto: $foto<br><br>";
        echo "<a href='admin/buku.php'>Lihat Data Buku →</a>";
    } else {
        echo "✗ Gagal menambahkan buku: " . mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>
