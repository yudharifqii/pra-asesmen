<?php
class DataProvinsi
{
    //disini membuat attribute
    public $namaProvinsi;
    public $namaIbuKota;
    public $luas;
    public $jumlahPenduduk;

    //ini method
    public function create()
    {
        echo "INSERT INTO provinsi VALUES(
        '$this->namaProvinsi',
        '$this->namaIbuKota',
        $this->luas,
        $this->jumlahPenduduk
        )";
    }
    public function read()
    {
        echo "SELECT * FROM provinsi";
    }

    public function update()
    {
        echo "UPDATE provinsi SET
        namaProvinsi = '$this->namaProvinsi',
        namaIbuKota = '$this->namaIbuKota',
        luas =  $this->luas,
        JumlahPenduduk =$this->jumlahPenduduk
        WHERE  namaProvinsi = '$this->namaProvinsi'
        ";
    }
    public function delete()
    {
        echo "DELETE FROM provinsi WHERE namaProvinsi = '$this->namaProvinsi'";
    }

    public function print()
    {
        echo "INI DATA PROVINSI";
        echo "<br>";
        echo "Nama Provinsi: " . $this->namaProvinsi;
        echo "<br>";
        echo "Nama Ibu Kota: " . $this->namaIbuKota;
        echo "<br>";
        echo "Luas: " . $this->luas;
        echo "<br>";
        echo "Jumlah Penduduk: " . $this->jumlahPenduduk;
        echo "<br>";
    }
}
