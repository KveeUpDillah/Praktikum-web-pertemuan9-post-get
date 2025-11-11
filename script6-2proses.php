<html>
<head>
    <title>Menhitung komisi salesman</title>
</head>
<body>
    <h1>Menghitung komisi salesman</h1>
    <?php
    $nilaiJual = $_POST['penjualan']; //Membaca nilai penjualan
    $prosenKomisi = $_POST['komisi']; //Membaca nilai presentase komisi

    $komisi = $nilaiJual * $prosenKomisi / 100; //Hitung komisi berdasarkan prosen komisi

    echo "<p>Nilai Penjualan Salesman : Rp. ".$nilaiJual."</p>"; // menampilkan nilai penjualan salesman
    echo "<p>Prosentase Komisi : ".$prosenKomisi."%</p>"; // menampilkan nilai presentase komisi salesman
    echo "<p>Komisi yang didapat salesman adalah Rp. ".$komisi."</p>"; // menampilkan hasil perhitungan komisi
    ?>
</body>
</html>