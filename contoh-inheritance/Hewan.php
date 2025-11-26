<?php
class Hewan
{
    public function bergerak()
    {
        echo "Bergerak\n";
    }
    public function bersuara()
    {
        echo "Bersuara\n";
    }
}

class Kucing extends Hewan
{
    // Menambahkan metode bersuara khusus untuk Kucing
    public function bersuara()
    {
        echo "Meong\n"; // Kucing bersuara "Meong"
    }

    // Menambahkan metode khusus untuk kucing
    public function tidur()
    {
        echo "Kucing tidur\n";
    }
}

$hewan = new Hewan();
$hewan->bergerak(); // Output: Bergerak
$hewan->bersuara(); // Output: Bersuara

echo "<br>";

$kucing = new Kucing();
$kucing->bergerak(); // Output: Bergerak
$kucing->bersuara(); // Output: Meong
$kucing->tidur();    // Output: Kucing tidur
