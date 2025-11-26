<?php
//membuat class
class Mahasiswa
{

    //membuat attributes
    private $nim;
    private $nama;
    private $jk;
    private $email;
    private $telepon;

    //membuat construct
    public function __construct($nim, $nama, $jk, $email, $telepon)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->jk = $jk;
        $this->email = $email;
        $this->telepon = $telepon;
    }

    //membuat method setter dan getter
    public function setNim($nim)
    {
        $this->nim = $nim;
    }
    public function getNim()
    {
        return $this->nim;
    }
    public function setNama($nama)
    {
        $this->nama = $nama;
    }
    public function getNama()
    {
        return $this->nama;
    }
    public function setJk($jk)
    {
        $this->jk = $jk;
    }
    public function getJk()
    {
        return $this->jk;
    }
    public function setEmail($email)
    {
        $this->email = $email;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function setTelepon($telepon)
    {
        $this->telepon = $telepon;
    }
    public function getTelepon()
    {
        return $this->telepon;
    }


    //membuat method print
    public function print()
    {
        echo "NIM: " . $this->getNim(), "<br>",
        "Nama: " . $this->getNama(), "<br>",
        "Jenis Kelamin: " . $this->getJk(), "<br>",
        "Email: " . $this->getEmail(), "<br>",
        "Telepon: " . $this->getTelepon();
    }
}
