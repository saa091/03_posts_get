<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Data Mahasiswa (GET)</title>
</head>
<body>
    <h2>Hasil Data Mahasiswa</h2>
    <?php
    // Pastikan semua data dikirim
    if (
        isset($_GET['nama']) &&
        isset($_GET['nim']) &&
        isset($_GET['tempat']) &&
        isset($_GET['tanggal']) &&
        isset($_GET['alamat']) &&
        isset($_GET['jk']) &&
        isset($_GET['sekolah']) &&
        isset($_GET['nilai'])
    ) {
        $nama = $_GET['nama'];
        $nim = $_GET['nim'];
        $tempat = $_GET['tempat'];
        $tanggal = $_GET['tanggal'];
        $alamat = $_GET['alamat'];
        $jk = $_GET['jk'];
        $sekolah = $_GET['sekolah'];
        $nilai = $_GET['nilai'];

        echo "Nama Mahasiswa : <b>$nama</b><br>";
        echo "NIM Mahasiswa : <b>$nim</b><br>";
        echo "Tempat Lahir : <b>$tempat</b><br>";
        echo "Tanggal Lahir : <b>$tanggal</b><br>";
        echo "Alamat Rumah : <b>$alamat</b><br>";
        echo "Jenis Kelamin : <b>$jk</b><br>";
        echo "Asal Sekolah : <b>$sekolah</b><br>";
        echo "Nilai UAN : <b>$nilai</b><br>";
    } else {
        echo "Silakan isi form terlebih dahulu.";
    }
    ?>
</body>
</html>
