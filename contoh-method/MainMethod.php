<?php
class MainMethod
{
    //ini attributes
    public $jumlahpenduduk;
    public $luas;

    public function print()
    {
        echo "Jumlah Penduduk " . $this->jumlahpenduduk;
        echo "<br>";
        echo "Luas " . $this->luas;
    }
}
