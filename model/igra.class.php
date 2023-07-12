<?php

class Igra implements JsonSerializable{

    protected $igra_pobjeda; // 3 ako se igra na tri pobjede
    protected $rezultat; // rezultat[0], rezultat[1] , 2:1
    protected $spil; //tip Spil
    protected $partija_pobjeda; // 501, 701, 1001
    protected $dupla; //bool jel se pise +2 ako protivnik ima < 501
    protected $igraci; //string ime[4]
    protected $id;

    /*
    struktura koju zelim imat u bazi:
        int id;
        int na_potezu;
        int mjesa;
        int zvanja;
        int[2] rezultat;
        //Spil spil_karata; //njih 32 //ak hocemo
        Karte na_stolu; //kak ih bacamo pune spil_karata ponovo(nije tak bitno)
        string[4] imena_igraca

        //jedino ovo je tajna pa cemo drzat zasebno
        Karte[4] karte_igraca; //! moraju bit zasebne
    */

    //fje:
    //odigraj_partiju();
    //load($id); bazu podataka
    //dodaj_igraca()

    function __construct(){
        $this->igra_pobjeda = 2;
        $this->rezultat = [];
        $this->rezultat[0] = 0;
        $this->rezultat[1] = 0;
        $this->spil = new Spil();
        $this->partija_pobjeda = 1001;
        $this->dupla = false;
        $this->igraci = [];
        $this->id = 0;
    }

    function __set($prop, $val){
        if(property_exists($this, $prop)) $this -> $prop = $val;
    }
    public function jsonSerialize(){

        $vars = get_object_vars($this);
        return $vars;
    }
    function dodaj_igraca($ime){
        if($this->igraci.count() > 4) return false;
        $this->igraci.array_push($ime);
        return true;
    }

    //0 - nema pobjede, 1 - pobjeda prvog tima, 2 - pobjeda drugog tima
    function pobjeda(){
        if($this->rezultat[0] >= 1001)
        {
            if($this->rezultat[1] >= $this->rezultat[0])
                return 2;
            else
                return 1;
        }
        if($this->rezultat[1] >= 1001)
        {
            return 2;
        }
        return 0;
    }

    function load(){
        
    }
}






?>