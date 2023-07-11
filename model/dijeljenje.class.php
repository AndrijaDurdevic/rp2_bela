<?php

class Dijeljenje {

    protected $rezultat; // rezultat[0], rezultat[1]
    protected $spil; //tip Spil
    protected $spil_odigrane; //ovo ce bit za bolju implementciju spila karata
    protected $auzmes; //auzmes[0], auzmes[1] bool ko je napravio auzmes
    protected $igraci; //Igrac[4]
    protected $adut; //t,k,h,p
    protected $naPotezu; //0-3 za koj igrac je na potezu
    protected $zvanja; //int na kraju partije se zbraja rezultatu(treba pamtiti jer se mora potvrditi)
    //fje:
    //odigraj_dijeljenje(); //(djeljenje - )zvanje boje - zvanja - (bacanje karte) svako 8 puta
    //mjesanje karata moze ovdje
    function __construct($spil, $igraci, $mjesa){
        $this->rezultat = [];
        $this->rezultat[0] = 0;
        $this->rezultat[1] = 0;
        $this->spil = new Spil();
        $this -> spil_odigrane = new Spil();
        $this->auzmes = [];
        $this->auzmes[0] = false;
        $this->auzmes[1] = false;
        $this->igraci = $igraci;
        //KAK DA GA INICIJALIZIRAM? jos jedna varijabla? il nije bitno
        //$this -> adut;
        $this->naPotezu = $mjesa;
    }

    function __set($prop, $val) {
        if(property_exists($this, $prop)) $this->$prop = $val;
    }
}






?>