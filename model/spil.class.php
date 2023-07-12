<?php
require_once __DIR__ . "/karte.class.php";

// nasljeduje Karte, konstruktor ubacuje odmah sve moguce karte
class Spil extends Karte
{
    // u Karte
    // protected $karte; // Karta[32] neka permutacija

    // novi spil, sve karte po redu
    function __construct()
    {
        $this->karte = [];
        $boje = array("t", "p", "k", "h");
        foreach ($boje as $boja) {
            for ($i = 0; $i < 8; $i++) {
                $novaKarta = new Karta($boja, $i);
                array_push($this->karte, $novaKarta); // Corrected the array_push() usage
            }
        }
    }

    function __set($prop, $val)
    {
        if (property_exists($this, $prop)) $this->$prop = $val;
    }
}
?>
