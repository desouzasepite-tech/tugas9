<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM mobil WHERE id_mobil=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $merk = $_POST['merk_mobil'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];
    $tahun = $_POST['tahun_pembuatan'];
    $rangka = $_POST['nomor_rangka'];

    $query = "UPDATE mobil SET merk_mobil='$merk', stok='$stok', kategori='$kategori',
          tahun_pembuatan='$tahun', nomor_rangka='$rangka' WHERE id_mobil=$id";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Mobil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-800 via-blue-900 to-blue-950 min-h-screen text-white flex items-center justify-center">
<div class="w-full max-w-lg bg-white rounded-lg shadow-xl p-8 text-gray-800">
    <h2 class="text-2xl font-bold mb-6 text-center text-yellow-600">Ubah Mobil</h2>
    <form method="post" class="space-y-4">
        <div>
            <label class="block font-semibold mb-1">Merk Mobil</label>
            <input type="text" name="merk_mobil" value="<?= $row['merk_mobil']; ?>" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">Stok</label>
            <input type="number" name="stok" value="<?= $row['stok']; ?>" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">Kategori</label>
            <input type="text" name="kategori" value="<?= $row['kategori']; ?>" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
        </div>
        <div>
    <label class="block font-semibold mb-1">Tahun Pembuatan</label>
    <input type="number" name="tahun_pembuatan" value="<?= $row['tahun_pembuatan']; ?>" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
</div>
<div>
    <label class="block font-semibold mb-1">Nomor Rangka</label>
    <input type="text" name="nomor_rangka" value="<?= $row['nomor_rangka']; ?>" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
</div>
        <div class="flex justify-between mt-6">
            <button type="submit" name="update" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">Update</button>
            <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">Kembali</a>
        </div>
    </form>
</div>
</body>
</html>
