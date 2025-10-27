<!DOCTYPE html>
<html>
<head>
    
</head>
<body>

<?php

echo "Hallo semuanya!"; 

$teks = "Ini tes"; 
echo $teks;
$angka = 88;
echo $angka;


$teks = "Hallo semuanya!"; 
$teks2= "12345"; 
echo $teks . " " .$teks2;


echo strlen("Hallo semuanya!"); 


echo strpos("Hallo semuanya!","semua"); 


$nama[0] = "Joko"; 
$nama[1] = "Parto"; 
$nama[2] = "Jono"; 
echo $nama[1]." dan ".$nama[2]." adalah tetangga Pak ".$nama[0];


$umur = array("Joko"=>33, "Parto"=>35, "Jono"=>29);
echo "umur Pak Joko adalah ".$umur["Joko"] 
echo "umur Pak Parto adalah ".$umur["Parto"] 
echo "umur Pak Jono adalah ".$umur["Jono"];


$keluarga = array ( "Joko"=>array ( "Jojon", "Joni", "Joana" ), 
"Parto"=>array ( "Parmi" ), "Warto"=>array ( "Warman", "Warno", "Warmin" ) );
echo $keluarga["Joko"][2] ." adalah anggota keluarga Joko";


$d=date("D"); 
if ($d=="Sat") 
{ 
echo "Hallo!<br />"; 
echo "Selamat berakhir pekan! "; 
echo "Sampai jumpa di hari Senin!"; 
} 


$d=date("D"); 
if ($d=="Sat") 
echo "Selamat berakhri pekan!"; 
elseif ($d=="Sun") 
echo "Semoga hari Minggu anda menyenangkan!"; 
else 
echo "Semoga hari anda menyenangkan!";


$x = 2; 
switch ($x) 
{ 
case 1: echo "Angka 1"; 
break; 
case 2: echo "Angka 2"; 
break; 
case 3: echo "Angka 3"; 
break; 
default:echo "Bukan angka antara 1 sampai 3"; 
} 


$i=1; 
while($i<=5) 
{ echo "Angka " . $i . "<br />";
$i++; 
} 


$i=0; 
do 
{ 
$i++; 
echo "Angka " . $i . "<br />"; 
} 
while ($i<5);


for ($i=1; $i<=5; $i++) 
{ 
echo "Hello World!<br />"; 
} 


$arr=array("satu", "dua", "tiga"); 
foreach ($arr as $nilai) 
{ 
echo "Nilai: " . $nilai . "<br />"; 
} 

function tulisNama() 
{ 
echo "Merapi"; 
} 
tulisNama();

?>


</body>
</html>
