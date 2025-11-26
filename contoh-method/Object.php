<?php
include "MainMethod.php";

$kalsel = new MainMethod();

//mengisi nilai attributes
$kalsel->jumlahpenduduk = 150;
$kalsel->luas = 150;
//memanggil method 
$kalsel->print();
