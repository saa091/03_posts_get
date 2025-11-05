<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Perhitungan Saldo Akhir</title>
</head>
<body>
    <h2>Hasil Perhitungan Saldo Akhir</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $saldo_awal = $_POST['saldo_awal'];
        $bunga = $_POST['bunga'];
        $bulan = $_POST['bulan'];

        // Proses perhitungan saldo akhir
        $saldo_akhir = $saldo_awal;
        for ($i = 1; $i <= $bulan; $i++) {
            $saldo_akhir += ($saldo_akhir * ($bunga / 100));
        }

        echo "<p>Saldo Awal: Rp " . number_format($saldo_awal, 0, ',', '.') . "</p>";
        echo "<p>Bunga per Bulan: " . $bunga . "%</p>";
        echo "<p>Lama: " . $bulan . " bulan</p>";
        echo "<hr>";
        echo "<p><b>Saldo Akhir: Rp " . number_format($saldo_akhir, 0, ',', '.') . "</b></p>";
    } else {
        echo "<p>Data tidak ditemukan. Silakan isi form terlebih dahulu.</p>";
    }
    ?>

    <p><a href="proses_saldo.html">← Kembali ke Form</a></p>
</body>
</html>
