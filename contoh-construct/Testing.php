<?php
class Testing
{

    public $namaProvinsi;
    public $jumlahPenduduk;
    public $luas;

    //disini membuat construct
    public function __construct($namaProvinsi, $jumlahPenduduk, $luas)
    {
        $this->namaProvinsi = $namaProvinsi;
        $this->jumlahPenduduk = $jumlahPenduduk;
        $this->luas = $luas;
    }

    public function tampil()
    {
        echo "Nama Provinsi " . $this->namaProvinsi . " Jumlah Penduduk " . $this->jumlahPenduduk . " Luas " . $this->luas;
    }
}

$kalsel = new Testing("Kalimantan Selatan", 120, 120);
$kalsel->tampil();
