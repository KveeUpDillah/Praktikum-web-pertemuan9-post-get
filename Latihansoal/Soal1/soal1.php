<?php
$saldoAwal = $_POST['saldo'];
$bunga = $_POST['bunga'];
$bulan = $_POST['bulan'];
$saldoAkhir = $saldoAwal * (1 + $bunga * $bulan);
echo "Saldo akhir setelah ".$bulan." bulan adalah : Rp. ".$saldoAkhir. ",-";
?>