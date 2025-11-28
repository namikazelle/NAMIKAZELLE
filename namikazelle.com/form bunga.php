<h2>Form Bunga</h2>

<form action="" method="post">
    <table>
        <tr>
            <td>Nama Bunga</td>
            <td><input type="text" name="nama_bunga" required></td>
        </tr>

        <tr>
            <td>Jenis Bunga</td>
            <td><input type="text" name="jenis_bunga" required></td>
        </tr>

        <tr>
            <td>Harga</td>
            <td><input type="number" name="harga" required></td>
        </tr>

        <tr>
            <td></td>
            <td><input type="submit" name="proses" value="Simpan Data"></td>
        </tr>
    </table>
</form>

<?php
include 'koneksi.php';

if (isset($_POST['proses'])) {
    // 1. Ambil data dari form
    // (Kita tidak perlu ambil kode_bunga karena dia otomatis/Auto Increment)
    $nama   = $_POST['nama_bunga'];
    $jenis  = $_POST['jenis_bunga'];
    $harga  = $_POST['harga'];

    // 2. Query Insert
    // Perhatikan: Kolom kode_bunga tidak ditulis karena akan terisi sendiri
    $query = "INSERT INTO bunga (nama_bunga, jenis_bunga, harga) VALUES ('$nama', '$jenis', '$harga')";

    // 3. Eksekusi dan Cek Error
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data bunga berhasil disimpan!'); window.location.href='tampilbunga.php';</script>";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
}
?>