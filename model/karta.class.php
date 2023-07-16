<?php

class Karta implements JsonSerializable{

    protected $boja; //t,k,h,p
    protected $vrijednost; //0(7),...7(as)
    protected $slika; //[oznaka][boja][ekstenzija]

    //fje:
    //dohvati sliku
    //

    function __construct($boja, $vrijednost){
        $this->boja = $boja;
        $this->vrijednost = $vrijednost;
        if($vrijednost < 3) $this->slika = (string)($vrijednost+7).$boja.".jpg";
        else switch($vrijednost){
            case 3:
                $this->slika = "x".$boja.".jpg";
                break;
            case 4:
                $this->slika = "j".$boja.".jpg";
                break;
            case 5:
                $this->slika = "b".$boja.".jpg";
                break;
            case 6:
                $this->slika = "k".$boja.".jpg";
                break;
            case 7:
                $this->slika = "a".$boja.".jpg";
        }
    }

    function __set($prop, $val) {
        if(property_exists($this, $prop)) $this -> $prop = $val;
    }
    public function jsonSerialize() {

        $vars = get_object_vars($this);
        return $vars;
    }

    function getBoja(){
        return $this->boja;
    }
    function getVrijednost(){
        return $this->vrijednost;
    }
}