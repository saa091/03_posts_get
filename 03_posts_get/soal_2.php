<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pecahan Uang</title>
</head>
<body>
    <h2>Hasil Pecahan Uang</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $jumlah = $_POST['jumlah_uang'];

        // Daftar pecahan yang tersedia
        $pecahan = [100000, 50000, 20000, 5000, 100, 50];
        $hasil = [];

        $sisa = $jumlah;

        // Hitung banyaknya tiap pecahan
        foreach ($pecahan as $uang) {
            $hasil[$uang] = intdiv($sisa, $uang);
            $sisa = $sisa % $uang;
        }

        echo "<p>Jumlah uang: Rp " . number_format($jumlah, 0, ',', '.') . "</p>";
        echo "<hr>";
        echo "<h3>Rincian Pecahan:</h3>";
        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>Pecahan</th><th>Banyaknya</th></tr>";

        foreach ($hasil as $pec => $jumlah_pecahan) {
            echo "<tr>";
            echo "<td>Rp " . number_format($pec, 0, ',', '.') . "</td>";
            echo "<td>" . $jumlah_pecahan . "</td>";
            echo "</tr>";
        }

        echo "</table>";

        echo "<p><b>Sisa uang yang tidak bisa dipecah:</b> Rp " . number_format($sisa, 0, ',', '.') . "</p>";
    } else {
        echo "<p>Data tidak ditemukan. Silakan isi form terlebih dahulu.</p>";
    }
    ?>

    <p><a href="proses_pecahan.html">← Kembali ke Form</a></p>
</body>
</html>
