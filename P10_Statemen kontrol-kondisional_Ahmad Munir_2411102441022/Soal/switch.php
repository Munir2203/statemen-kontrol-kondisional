<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Soal 4: Hari dalam Bulan</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        h3 { color: #005A9C; }
    </style>
</head>
<body>

    <h2>Pengecek Jumlah Hari (Bulan Ini)</h2>

    <?php
    $bulan_ini = date('F');
    $tahun_ini = (int)date('Y');
    $jumlah_hari = 0;

    switch ($bulan_ini) {
        case "Januari":
        case "Maret":
        case "Mei":
        case "Juli":
        case "Agustus":
        case "Oktober":
        case "Desember":
            $jumlah_hari = 31;
            break;

        case "April":
        case "Juni":
        case "September":
        case "November":
            $jumlah_hari = 30;
            break;

        case "Februari":
            if (($tahun_ini % 4 == 0 && $tahun_ini % 100 != 0) || ($tahun_ini % 400 == 0)) {
                $jumlah_hari = 29; 
            } else {
                $jumlah_hari = 28; 
            }
            break;
    }

    echo "<h3>Bulan saat ini adalah: $bulan_ini $tahun_ini</h3>";
    echo "<h3>Jumlah hari di bulan $bulan_ini adalah $jumlah_hari hari.</h3>";
    ?>

</body>
</html>