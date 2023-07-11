<?php

class Partija implements JsonSerializable{

    protected $partija_pobjeda; // 501, 701, 1001
    protected $rezultat; // rezultat[0], rezultat[1]
    protected $spil; //tip Spil
    //da je bas dobra simulacija bi imali dva spila kao talon za svaki(sluzilo bi samo za simulirat odrzavanja poretka karata)
    protected $spil_odigrane; //ovo ce bit za bolju implementciju spila karata
    protected $igraci; //string ime[4]

    //fje:
    //odigraj_dijeljenje(); //instancira dijeljenje koje uzima spil i vraca izmjenjen
    //mjesanje karata u djeljenju
    function __construct($partija_pobjeda, $spil, $igraci){
        $this->partija_pobjeda = $partija_pobjeda; // oni iz igre
        $this->rezultat = [];
        $this->rezultat[0] = 0;
        $this->rezultat[1] = 0;
        $this->spil = $spil;
        $this -> spil_odigrane = new Spil();
        $this->igraci = $igraci;
        $this->mjesa = 0;
    }

    function __set($prop, $val) {
        if(property_exists($this, $prop)) $this->$prop = $val;
    }
    public function jsonSerialize() {

        $vars = get_object_vars($this);
        return $vars;
    }

}






?>