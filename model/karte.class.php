<?php
require_once __DIR__ . "/karta.class.php";

//ova klasa predstavlja neki niz karata
class Karte implements JsonSerializable {

    protected $karte; //Karta[32] neka permutacija

    //fje:
    //omogucit dodavanje na vrh(push)

    function __construct($karte){
        $this->karte = [];
        foreach($karte as $karta){
            $this->karte.array_push($karta);
        }
    }
    function __set($prop, $val) {
        if(property_exists($this, $prop)) $this -> $prop = $val;
    }
    public function __get( $property ) {
        
        if( property_exists( $this, $property ) )
        return $this->$property;
    }
    function getKarte(){
        return $this->karte;
    }
    //poslozi karte u ruci
    function posloziKarte($karte, $zvanje){
    }
    function promjesajKarte() {
        $brKarata = count($this->karte); //zapravo uvijek mjesamo cijeli spil znaci = 32
        $brParticija = rand(10, 15);
        
        // Generate random unique edges
        $granice = [];
        while (count($granice) < $brParticija) {
            $granica = rand(0, $brKarata);
            if (!in_array($granica, $granice)) {
                $granice[] = $granica;
            }
        }
        sort($granice);
        
        // Partition the array based on the edges
        $particije = [];
        $pocetak = 0;
        foreach ($granice as $granica) {
            $particije[] = array_slice($this->karte, $pocetak, $granica - $pocetak);
            $pocetak = $granica;
        }
        $particije[] = array_slice($this->karte, $pocetak);
        
        // Randomly permute the partitions
        shuffle($particije);
        
        // Flatten the partitions back into a single array
        $this->karte = array_merge(...$particije);
    }

    //vjvr nece trebati:
    static function promjesaj($karte) {
        $brKarata = count($karte); //zapravo uvijek mjesamo cijeli spil znaci = 32
        $brParticija = rand(10, 15);
        
        // Generate random unique edges
        $granice = [];
        while (count($granice) < $brParticija) {
            $granica = rand(0, $brKarata);
            if (!in_array($granica, $granice)) {
                $granice[] = $granica;
            }
        }
        sort($granice);
        
        // Partition the array based on the edges
        $particije = [];
        $pocetak = 0;
        foreach ($granice as $granica) {
            $particije[] = array_slice($karte, $pocetak, $granica - $pocetak);
            $pocetak = $granica;
        }
        $particije[] = array_slice($karte, $pocetak);
        
        // Randomly permute the partitions
        shuffle($particije);
        
        // Flatten the partitions back into a single array
        $promjesaneKarte = array_merge(...$particije);
        
        return $promjesaneKarte;
    }
    
    public function jsonSerialize() {

        $vars = get_object_vars($this);
        return $vars;
    }
}

?>