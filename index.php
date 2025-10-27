<!DOCTYPE html>
<html>
<head>
    <title>Tabel Kecamatan Sleman</title>
    <style>
        body {font-family: "Times New Roman", serif;}
        /* bingkai luar tabel */
        .table-wrapper {border: 1px solid black; /* garis luar tebal */
            display: inline-block;
            padding: 2px;
            margin: 30px; }
        table {border-collapse: separate; /* biar kotak tiap sel terpisah */
            border-spacing: 2px;
            width: 400px;}
        th, td {border: 1px solid black; /* kotak tiap sel */
            padding: 5px 10px; }
        th {  text-align: center;
            font-weight: bold;}
        caption {  font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;}
    </style>
</head>
<body>
<div class="table-wrapper">
<?php
// Array data kecamatan
$kecamatan = [
    ["1", "Moyudan"],
    ["2", "Minggir"],
    ["3", "Seyegan"],
    ["4", "Godean"],
    ["5", "Gamping"],
    ["6", "Mlati"],
    ["7", "Depok"],
    ["8", "Berbah"],
    ["9", "Prambanan"],
    ["10", "Kalasan"],
    ["11", "Ngemplak"],
    ["12", "Ngaglik"],
    ["13", "Sleman"],
    ["14", "Tempel"],
    ["15", "Turi"],
    ["16", "Pakem"],
    ["17", "Cangkringan"]
];

// Hitung jumlah data
$jumlah = count($kecamatan);

// Inisialisasi index
$i = 0;

// Cetak tabel
echo "<table>";

echo "<tr><th>No</th><th>Nama Kecamatan</th></tr>";

// Perulangan menggunakan do...while
do {
    echo "<tr>";
    echo "<td>{$kecamatan[$i][0]}</td>";
    echo "<td>{$kecamatan[$i][1]}</td>";
    echo "</tr>";
    $i++;
} while ($i < $jumlah);

echo "</table>";
?>
</div>
</body>
</html>
