<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Soal 1: Tahun Kabisat</title>
</head>
<body>

    <h2>Form Pengecek Tahun Kabisat</h2>
    <form method="POST">
        Masukkan Tahun:
        <input type="number" name="tahun" required>
        <button type="submit">Cek</button>
    </form>

    <hr>

    <?php
    // Hanya jalankan jika form sudah disubmit
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Ambil data tahun dari form
        $tahun = (int)$_POST['tahun'];

        // Logika Pengecekan Tahun Kabisat
        if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
            echo "<h3>Hasil: Tahun $tahun adalah TAHUN KABISAT.</h3>";
        } else {
            echo "<h3>Hasil: Tahun $tahun BUKAN tahun kabisat.</h3>";
        }
    }
    ?>

</body>
</html>