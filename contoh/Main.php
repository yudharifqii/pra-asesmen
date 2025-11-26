<?php
include "DataProvinsi.php";

//membuat object namaObject = namaClass
$kalimantanSelatan = new DataProvinsi();

$kalimantanSelatan->namaProvinsi = "Kalimantan Selatan";
$kalimantanSelatan->namaIbuKota = "Banjarbaru";
$kalimantanSelatan->luas = 123;
$kalimantanSelatan->jumlahPenduduk = 123;
$kalimantanSelatan->print();
var_dump($kalimantanSelatan);
