<?php
class MainGetSet
{
    //ini attributes
    private $jumlahpenduduk;
    private $luas;

    public function setJumlahPenduduk($jumlahpenduduk)
    {
        $this->jumlahpenduduk = $jumlahpenduduk;
    }

    public function getJumlahPenduduk()
    {
        return $this->jumlahpenduduk;
    }

    public function setLuas($luas)
    {
        $this->luas = $luas;
    }

    public function getLuas()
    {
        return $this->luas;
    }

    public function print()
    {
        echo "Jumlah Penduduk " . $this->getJumlahPenduduk();
        echo "<br>";
        echo "Luas " . $this->getLuas();
    }
}
