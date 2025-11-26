<?php

// Parent class (Induk)
class Hewan
{
    protected $nama;

    // Constructor untuk menginisialisasi nama hewan
    public function __construct($nama)
    {
        $this->nama = $nama;
    }

    // Method untuk suara hewan, akan diimplementasikan oleh subclass
    public function suara()
    {
        // Method ini akan di-overridden oleh subclass
        return "Suara hewan tidak diketahui.";
    }
}

// Subclass (Anak)
class Kucing extends Hewan
{
    // Override method suara
    public function suara()
    {
        return $this->nama . " berkata: Meow!";
    }
}

// Subclass (Anak)
class Anjing extends Hewan
{
    // Override method suara
    public function suara()
    {
        return $this->nama . " berkata: Guk guk!";
    }
}

// Membuat objek dari subclass
$kucing = new Kucing("Tom");
$anjing = new Anjing("Buddy");

// Menampilkan suara masing-masing hewan
echo $kucing->suara();  // Output: Tom berkata: Meow!
echo "<br>";
echo $anjing->suara();  // Output: Buddy berkata: Guk guk!
