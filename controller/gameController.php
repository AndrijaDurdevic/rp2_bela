<?php
require_once __DIR__ . '/../model/igra.class.php';
require_once __DIR__ . '/../model/spil.class.php';
require_once __DIR__ . '/../model/karta.class.php';
require_once __DIR__ . '/../model/partija.class.php';
require_once __DIR__ . '/../model/igra.class.php';

class GameController
{
    //po jedna metoda za sve bitnije faze(trenutke igre)
    function index(){
        require_once __DIR__ . '/../view/lobby.html';
    }

    //djeljenje
    
    //zvanje aduta
    
    //zvanje
    
    //potez
    
    //cekaj potez

    //baza se poziva kad trazimo stanje igre
    //uvijek trazimo samo one podatke koje korisnik smije vidjeti(u bazi ih je vise)
}


?>