<?php
include "Main.php";

$kalsel = new MainGetSet();
$kaltim = new MainGetSet();
$kalut = new MainGetSet();
$kalbar = new MainGetSet();

//mengisi nilai attributes
$kalsel->setJumlahPenduduk(150000000);
$kalsel->setLuas(1500000);
$kalsel->print();
