<?php
$namaLengkap = $_POST['nama'];
$tempatLahir = $_POST['tempatlahir'];
$tanggalLahir = $_POST['tanggal'];
$bulanLahir = $_POST['bulan'];
$tahunLahir = $_POST['tahun'];
$alamatRumah = $_POST['alamat'];
$jenisKelamin = $_POST['jenis_kelamin'];
$asalSekolah = $_POST['sekolah'];
$nilaiUan = $_POST['nilaiuan'];

echo "<p>Terima Kasih" .$namaLengkap."Sudah mengisi form pendaftaran";
echo "<table>";
echo "<tr><td>Nama Anda</td><td>:</td><td>".$namaLengkap."</td></tr>";
echo "<tr><td>Tempat Lahir</td><td>:</td><td>".$tempatLahir."</td></tr>";
echo "<tr><td>Tanggal Lahir</td><td>:</td><td>".$tanggalLahir."-".$bulanLahir."-".$tahunLahir."</td></tr>";
echo "<tr><td>Jenis Kelamin</td><td>:</td><td>".$jenisKelamin."</td></tr>";
echo "<tr><td>Asal Sekolah</td><td>:</td><td>".$asalSekolah."</td></tr>";
echo "<tr><td>Nilai UAN</td><td>:</td><td>".$nilaiUan."</td></tr>";
echo "</table>";

?>