<?php

class Igra {

    protected $igra_pobjeda; // 3 ako se igra na tri pobjede
    protected $rezultat; // rezultat[0], rezultat[1]
    protected $spil; //tip Spil
    protected $partija_pobjeda; // 501, 701, 1001
    protected $dupla; //bool jel se pise +2 ako protivnik ima < 501
    protected $igraci; //Igrac[4]

    //fje:
    //odigraj_partiju();

    function __construct(){
        $this->igra_pobjeda = 2;
        $this->rezultat = [];
        $this->rezultat[0] = 0;
        $this->rezultat[1] = 0;
        $this->spil = new Spil();
        $this->partija_pobjeda = 1001;
        $this->dupla = false;
        $this->igraci = [];
    }

    function __set($prop, $val) {

        if(property_exists($this, $prop)) $this -> $prop = $val;
    }
}






?>