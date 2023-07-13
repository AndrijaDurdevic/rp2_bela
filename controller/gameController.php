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
        if(isset($_SESSION['username']))
        {
            // $name = $_SESSION['username'];
            // // $user = $ls->getUserByUsername($name);
            // // $userId = $user->id;
            // // $myQuacks = array();
            // // $myQuacks = $ls->getAllQuacksByUser($userId);
            // require_once __DIR__ . '/../view/lobby.php';
        }
    }

    function dijeljenje(){
        //pusta animaciju ako ju implementiramo, mozda cak i zabavne optimizacije mjesanja
        //prosljeduje prema zvanju aduta
    }
    
    //zvanje aduta
    function zvanje_aduta(){
        //treba znat ko je mjesao da zna je li obavezno zvanje
        //vraca boju ili x
    }
    
    //zvanje
    function zvanje(){
        //mode u kojem se selektiraju karte
        //treba posebna logika za slucaj kad postoji vise od jednog zvanja
        //prepoznaj kad je zvanje ostvareno i dopusti jos ocitavanja dok ne prestane bit zvanje
    }
    
    //potez
    function odradiPotez(){

    }

    
    //cekaj potez - preko long poolinga

    //baza se poziva kad trazimo stanje igre
    //uvijek trazimo samo one podatke koje korisnik smije vidjeti(u bazi ih je vise)
}


?>