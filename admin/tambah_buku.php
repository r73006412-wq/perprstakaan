<?php
session_start();
include '../koneksi.php';

if (isset($_POST['submit'])) {

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    $nama_baru = NULL;
    
    // Cek apakah menggunakan placeholder atau upload foto
    if (!empty($_POST['foto_placeholder'])) {
        // Gunakan placeholder
        $nama_baru = $_POST['foto_placeholder'];
    } else {
        // Upload foto custom
        $nama_file = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];

        if ($nama_file != "") {
            // rename biar tidak bentrok
            $nama_baru = time() . "_" . $nama_file;
            move_uploaded_file($tmp, "../assets/img/" . $nama_baru);
        }
    }

    // INSERT FIX
    mysqli_query($koneksi, "INSERT INTO buku 
    (judul, penulis, penerbit, tahun_terbit, stok, foto) 
    VALUES 
    ('$judul','$penulis','$penerbit','$tahun','$stok','$nama_baru')");

    header("location:buku.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Buku</title>
<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
<style>
    .preview-image {
        max-width: 100%;
        max-height: 300px;
        border: 2px solid #ddd;
        border-radius: 5px;
        margin-top: 10px;
        display: none;
    }
</style>
</head>
<body>

<div class="d-flex">

<?php include 'sidebar.php'; ?>

<div class="container mt-4">

<h3>Tambah Buku</h3>

<a href="dashboard.php" class="btn btn-secondary mb-2">← Dashboard</a>

<div class="card p-4" style="max-width: 600px;">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
    <label class="form-label">Judul Buku</label>
    <input type="text" name="judul" class="form-control" placeholder="Masukkan judul buku" required>
</div>

<div class="mb-3">
    <label class="form-label">Penulis</label>
    <input type="text" name="penulis" class="form-control" placeholder="Nama penulis">
</div>

<div class="mb-3">
    <label class="form-label">Penerbit</label>
    <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit">
</div>

<div class="mb-3">
    <label class="form-label">Tahun Terbit</label>
    <input type="number" name="tahun" class="form-control" placeholder="Contoh: 2020" min="1900" max="2099">
</div>

<div class="mb-3">
    <label class="form-label">Stok Buku</label>
    <input type="number" name="stok" class="form-control" placeholder="Jumlah stok" required min="0">
</div>

<div class="mb-3">
    <label class="form-label">Foto Buku</label>
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Pilih Gambar Placeholder atau Upload Foto</label>
            <select id="placeholderSelect" class="form-select mb-2">
                <option value="">-- Atau upload foto sendiri --</option>
                <option value="placeholder_book_1.svg">Placeholder Biru (Standar)</option>
                <option value="placeholder_book_2.svg">Placeholder Coklat (Sastra)</option>
                <option value="placeholder_book_3.svg">Placeholder Hijau (Pendidikan)</option>
                <option value="placeholder_book_4.svg">Placeholder Ungu (Inspirasi)</option>
            </select>
            <small class="text-muted d-block">Atau upload gambar custom Anda di bawah</small>
        </div>
    </div>
    
    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Upload Foto Custom</label>
            <input type="file" name="foto" id="fotoInput" class="form-control" accept="image/*">
            <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB)</small>
        </div>
        <div class="col-md-4">
            <label class="form-label">Preview</label>
            <img id="previewImage" class="preview-image" alt="Preview">
        </div>
    </div>
    <input type="hidden" name="foto_placeholder" id="fotoPlaceholder" value="">
</div>

<div class="d-flex gap-2">
    <button name="submit" type="submit" class="btn btn-success">Simpan</button>
    <a href="buku.php" class="btn btn-primary">Data Buku</a>
</div>

</form>

</div>

</div>
</div>

<script>
// Handle placeholder selection
document.getElementById('placeholderSelect').addEventListener('change', function(e) {
    const placeholderFile = e.target.value;
    const preview = document.getElementById('previewImage');
    const fotoInput = document.getElementById('fotoInput');
    const fotoPlaceholder = document.getElementById('fotoPlaceholder');
    
    if (placeholderFile) {
        preview.src = '../assets/img/' + placeholderFile;
        preview.style.display = 'block';
        fotoPlaceholder.value = placeholderFile;
        fotoInput.value = ''; // Clear file input
    } else {
        preview.style.display = 'none';
        fotoPlaceholder.value = '';
    }
});

// Handle custom file upload
document.getElementById('fotoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('previewImage');
    const placeholderSelect = document.getElementById('placeholderSelect');
    const fotoPlaceholder = document.getElementById('fotoPlaceholder');
    
    if (file) {
        // Validasi ukuran file (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            e.target.value = '';
            preview.style.display = 'none';
            return;
        }
        
        // Validasi tipe file
        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar!');
            e.target.value = '';
            preview.style.display = 'none';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(event) {
            preview.src = event.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
        
        // Reset placeholder selection
        placeholderSelect.value = '';
        fotoPlaceholder.value = '';
    } else {
        preview.style.display = 'none';
    }
});
</script>

</body>
</html>