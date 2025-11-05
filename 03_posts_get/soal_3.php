<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pendaftaran</title>
</head>
<body>
    <?php
    $nama = $_POST['nama'];
    $tempat = $_POST['tempat'];
    $tgl = $_POST['tgl'];
    $bln = $_POST['bln'];
    $thn = $_POST['thn'];
    $alamat = $_POST['alamat'];
    $jk = $_POST['jk'];
    $sekolah = $_POST['sekolah'];
    $nilai = $_POST['nilai'];

    echo "<h2>Terima kasih <b>$nama</b> sudah mengisi form pendaftaran.</h2>";
    echo "<p>Nama Lengkap : $nama</p>";
    echo "<p>Tempat Lahir : $tempat</p>";
    echo "<p>Tanggal Lahir : $tgl - $bln - $thn</p>";
    echo "<p>Alamat Rumah : $alamat</p>";
    echo "<p>Jenis Kelamin : $jk</p>";
    echo "<p>Asal Sekolah : $sekolah</p>";
    echo "<p>Nilai UAN : $nilai</p>";
    ?>
</body>
</html>
