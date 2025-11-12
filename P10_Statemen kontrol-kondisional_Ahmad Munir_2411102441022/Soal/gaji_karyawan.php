<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Soal 2: Upah Karyawan</title>
</head>
<body>

    <h2>Form Hitung Upah Karyawan</h2>
    <form method="POST">
        Jumlah Jam Kerja Seminggu:
        <input type="number" name="jam_kerja" required>
        <button type="submit">Hitung Upah</button>
    </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $jam_kerja = (int)$_POST['jam_kerja'];
        $total_upah = 0;

        $tarif_normal = 2000;
        $tarif_lembur = 3000;
        $batas_jam_normal = 48;

        if ($jam_kerja <= $batas_jam_normal) {
            // Perhitungan tanpa lembur
            $total_upah = $jam_kerja * $tarif_normal;
        } else {
            // Perhitungan dengan lembur
            $upah_normal = $batas_jam_normal * $tarif_normal;
            $jam_lembur = $jam_kerja - $batas_jam_normal;
            $upah_lembur = $jam_lembur * $tarif_lembur;
            
            $total_upah = $upah_normal + $upah_lembur;
        }

        // Format angka sebagai mata uang
        $upah_terformat = "Rp " . number_format($total_upah, 0, ',', '.');
        
        echo "<h3>Jumlah Jam Kerja: $jam_kerja jam</h3>";
        echo "<h3>Total Upah Anda: $upah_terformat</h3>";
    }
    ?>

</body>
</html>