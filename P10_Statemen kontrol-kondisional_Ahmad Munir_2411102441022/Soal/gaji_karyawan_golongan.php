<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Soal 3: Upah Berdasarkan Golongan</title>
</head>
<body>

    <h2>Form Hitung Upah Karyawan (Golongan)</h2>
    <form method="POST">
        <p>
            Jumlah Jam Kerja Seminggu:
            <input type="number" name="jam_kerja" required>
        </p>
        <p>
            Pilih Golongan:
            <select name="golongan" required>
                <option value="">--Pilih Golongan--</option>
                <option value="A">Golongan A</option>
                <option value="B">Golongan B</option>
                <option value="C">Golongan C</option>
                <option value="D">Golongan D</option>
            </select>
        </p>
        <button type="submit">Hitung Upah</button>
    </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $jam_kerja = (int)$_POST['jam_kerja'];
        $golongan = $_POST['golongan'];
        
        $upah_per_jam = 0;
        $total_upah = 0;
        $tarif_lembur_per_jam = 3000; 
        $batas_jam_normal = 48;

        switch ($golongan) {
            case 'A':
                $upah_per_jam = 4000;
                break;
            case 'B':
                $upah_per_jam = 5000;
                break;
            case 'C':
                $upah_per_jam = 6000;
                break;
            case 'D':
                $upah_per_jam = 7500;
                break;
            default:
                echo "Golongan tidak valid.";
                exit; 
        }

        if ($jam_kerja <= $batas_jam_normal) {
            $total_upah = $jam_kerja * $upah_per_jam;
        } else {
            $upah_normal = $batas_jam_normal * $upah_per_jam;
            $jam_lembur = $jam_kerja - $batas_jam_normal;
            $upah_lembur = $jam_lembur * $tarif_lembur_per_jam;
            
            $total_upah = $upah_normal + $upah_lembur;
        }

        $upah_terformat = "Rp " . number_format($total_upah, 0, ',', '.');
        
        echo "<h3>Golongan: $golongan (Tarif: Rp $upah_per_jam/jam)</h3>";
        echo "<h3>Jumlah Jam Kerja: $jam_kerja jam</h3>";
        echo "<h3>Total Upah Anda: $upah_terformat</h3>";
    }
    ?>

</body>
</html>