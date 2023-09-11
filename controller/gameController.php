<?php
require_once __DIR__ . '/../model/igra.class.php';
require_once __DIR__ . '/../model/spil.class.php';
require_once __DIR__ . '/../model/karta.class.php';
require_once __DIR__ . '/../model/partija.class.php';
require_once __DIR__ . '/../model/dijeljenje.class.php';
require_once __DIR__ . '/../model/igra.class.php';
require_once __DIR__ . '/../model/message.class.php';

class GameController
{
    //faze igre
    //prvo se djele karte(6)
    //redom igraci zovu boju
    //neka animacija za zvanja(komp sam prepoznaje ko ima zvanje)
        //(mislim da bi se moglo i prek long poolinga)(selektiras karte pa onda posaljes zahtjev)(mozda kasnije implementirat)
    //podjele se jos dvije karte
    //ako nisi na redu preko long poolinga cekaj svoj red ako jesi na redu baci kartu
    //ako je netko bacio cetvrtu kartu 
    //preko long poolinga odigraj 9. krug da svi dobe zadnju bacenu kartu
    //djeljenje je zavrsilo, azuriraj tablicu
    //ako nije kraj partije ponavljaj
    //ako je kraj partije azuriraj tablicu, ako je kraj igre prekini


    //ova klasa zapravo ima samo index i ajax upite

    function index(){
        $this->podijeliKarte();
        if(isset($_SESSION['username'])){
            require_once __DIR__ . '/../view/bela.php';
        }
    }

    function podijeliKarte(){
        if(Igra::getFazeInGame($_SESSION['id']) > 1) return;
        //ako je faza igre > 1, return
        //napravi novi spil karata, promjesaj ga, podjeli
        $spil = new Spil();
        $karte = Karte::shuffleCards($spil->getKarte());
        Dijeljenje::dealCards($_SESSION['id'], $karte);
    }

    function initGame() {
        $game_info = Igra::getGame($_SESSION['id']);
        $player_game_info = [];
    
        $player_game_info['faza'] = $game_info['faza'];
        $player_game_info['dupla'] = $game_info['dupla'];
        $player_game_info['max_bodova'] = $game_info['max_bodova'];
        $player_game_info['max_pobjeda'] = $game_info['max_pobjeda'];
        $player_game_info['na_potezu'] = $game_info['na_potezu'];
        $player_game_info['mjesa'] = $game_info['mjesa'];
        //$player_game_info['auzmes'] = $game_info['auzmes'];
        $player_game_info['na_zvanju'] = $game_info['na_zvanju'];
        $player_game_info['adut'] = $game_info['adut'];
        $player_game_info['imena_igraca'] = json_decode($game_info['imena_igraca']);
        $player_game_info['rezultat_igre'] = json_decode($game_info['rezultat_igre']);
        $player_game_info['rezultat_partije'] = json_decode($game_info['rezultat_partije']);
        $player_game_info['rezultat_djeljenja'] = json_decode($game_info['rezultat_djeljenja']);
        $player_game_info['zvanja'] = json_decode($game_info['zvanja']);
        $player_game_info['karte_stol'] = json_decode($game_info['karte_na_stolu']);
        $player_game_info['username'] = $_SESSION['username'];
    
        $index = 0;
        for($index = 0; $index<4; $index++){
            if($player_game_info['imena_igraca'][$index] == $_SESSION['username'])
                break;
        }
        if ($index < 4) {
            $index_igraca = "karte_".$index;
            //faze (nece bit ovdje dok je u 0) 1(djeljenje),2(zvanje)
            if ($player_game_info['faza'] < 3) {
                $sve_karte = json_decode($game_info[$index_igraca]);
                // samo 6 karata
                $player_game_info['karte_igrac'] = array_slice($sve_karte, 0, 6);
            } else {
                $player_game_info['karte_igrac'] = json_decode($game_info[$index_igraca]);
            }
    
            $message = "neka poruka";
            echo json_encode(new Message($player_game_info, $message));
        } else {
            echo json_encode(new Message(null, "Nema korisnika u igri."));
        }
    }
    
    function awaitAdut(){
        // $stari_raspored = Lobby::dohvati_raspored_igraca($_SESSION['id']);
        //dohvacamo faza, na_potezu, mjesa, imena_igraca
        $staro_stanje = Dijeljenje::dohvati_stanje($_SESSION['id']);
        $index_igraca = 0;
        for($index_igraca = 0; $index_igraca < 4; $index_igraca++){
            if($staro_stanje['imena_igraca'][$index_igraca] == $_SESSION['username'])
                break;
        }
        if($index_igraca == 4) return; //PROBLEM - nema igraca u partiji
        // $promjena = false;
        while(true) {
            $novo_stanje = Dijeljenje::dohvati_stanje($_SESSION['id']);
            if($novo_stanje['faza'] != 2){
                $message = sprintf("netko je pozvao boju pozvao)");
                echo json_encode(new Message($novo_stanje, $message));
                return;
            }
            if($novo_stanje['na_potezu'] == $index_igraca){
                $message = sprintf("igrac na redu za zvanje");
                echo json_encode(new Message($novo_stanje, $message));
                return;
            }
            usleep(100000);
        }
    }

    function awaitPotez(){
        //dohvacamo faza, na_potezu, mjesa, imena_igraca
        $staro_stanje = Dijeljenje::dohvati_stanje($_SESSION['id']);
        $index_igraca = 0;
        for($index_igraca = 0; $index_igraca < 4; $index_igraca++){
            if($staro_stanje['imena_igraca'][$index_igraca] == $_SESSION['username'])
                break;
        }
        if($index_igraca == 4) return; //PROBLEM - nema igraca u partiji
        // $promjena = false;
        while(true) {
            $novo_stanje = Dijeljenje::dohvati_stanje($_SESSION['id']);
            if($novo_stanje['faza'] != $staro_stanje['faza']){
                $message = sprintf("sve karte bacene i videne)");
                echo json_encode(new Message($novo_stanje, $message));
                return;
            }
            if($novo_stanje['na_potezu'] == $index_igraca){
                $message = sprintf("igrac na redu za bacanje");
                echo json_encode(new Message($novo_stanje, $message));
                return;
            }
            if($novo_stanje['na_potezu'] != $staro_stanje['na_potezu']){
                $message = sprintf("netko je bacio kartu");
                echo json_encode(new Message($novo_stanje, $message));
                return;
            }
            usleep(100000);
        }
    }

    function setPik(){
        $_POST['adut'] = 'p';
        $this->setAdut();
    }
    function setHerc(){
        $_POST['adut'] = 'h';
        $this->setAdut();
    }
    function setTref(){
        $_POST['adut'] = 't';
        $this->setAdut();
    }
    function setKaro(){
        $_POST['adut'] = 'k';
        $this->setAdut();
    }
    function setDalje(){
        $_POST['adut'] = '-';
        $this->setAdut();

    }
    function setAdut(){
        $adut = $_POST['adut'];
        //$igra = new Igra(-1, -1, -1, -1, $_SESSION['id']);
        if($adut != '-'){
        //ako je pozvan adut azuriraj na_redu = mjesa+1, faza = faza+1, adut = :adut
            Dijeljenje::setAdut($_SESSION['id'], $_SESSION['username'], $adut);
            $message = sprintf("postavio adut ".$adut);
            echo json_encode(new Message(null, $message));
        }
        else{
        //ako nije samo stavi na redu = na redu + 1 (modulo4)
            Dijeljenje::nextGame($_SESSION['id']);
            $message = sprintf("prebacio na sljedeceg igraca");
            echo json_encode(new Message(null, $message));
        }
        return;
    }

    //zeznuta shema:
    //provjeri koje tko ima najjacu kartu(kojem timu ide)
    //pogleda koji je adut pa izracuna bodove
    //isprazni stol
    //stavi sljedeceg na potez
    //AKO je zadnji krug:
    //zavrsi djeljenje(endDealing)
    function zavrsiKrug(){
        $game_info = Dijeljenje::getPlayerCards($_SESSION['id']);
        $player_game_info = [];
    
        $player_game_info['imena_igraca'] = json_decode($game_info['imena_igraca']);
        $index = 0;
        for($index = 0; $index<4; $index++){
            if($player_game_info['imena_igraca'][$index] == $_SESSION['username'])
                break;
        }
        $index_karta_igraca = "karte_".$index;
        $player_game_info['karte_igrac'] = json_decode($game_info[$index_karta_igraca]);
        if(count($player_game_info['karte_igrac']) == 0){
            Dijeljenje::endDealing($_SESSION['id']);
        }
        else{
            Dijeljenje::endCircle($_SESSION['id']);
        }
        $message = sprintf("skupili karte sa stola");
        echo json_encode(new Message(null, $message));
        return;
    }

    function zoviAuzmes(){
        //zavrsava partija i nekom idu svi bodovi
        //treba saznat koj tim je zvao i informacije o auzmesu
        //prema tome se dodjeljuju jednom timu svi bodovi
        //dodaj 1001 ako je prikladno
        //pozovi zavrsi djeljenje(mozda bolje sve to ovdje)
        Dijeljenje::callAuzmes($_SESSION['id']);
        $message = sprintf("auzmes pozvan");
        echo json_encode(new Message(null, $message));
    }

    function getHand() {
        $game_info = Dijeljenje::getPlayerCards($_SESSION['id']);
        $player_game_info = [];
    

        $player_game_info['faza'] = $game_info['faza'];
        $player_game_info['imena_igraca'] = json_decode($game_info['imena_igraca']);
    
        $index = 0;
        for($index = 0; $index<4; $index++){
            if($player_game_info['imena_igraca'][$index] == $_SESSION['username'])
                break;
        }
        if ($index < 4) {
            $index_igraca = "karte_".$index;
            //faze (nece bit ovdje dok je u 0) 1(djeljenje),2(zvanje)
            if ($player_game_info['faza'] < 3) {
                $sve_karte = json_decode($game_info[$index_igraca]);
                // samo 6 karata
                $player_game_info['karte_igrac'] = array_slice($sve_karte, 0, 6);
            } else {
                $player_game_info['karte_igrac'] = json_decode($game_info[$index_igraca]);
            }
    
            $message = "neka poruka";
            echo json_encode(new Message($player_game_info['karte_igrac'], $message));
        } else {
            echo json_encode(new Message(null, "Nema korisnika u igri."));
        }
    }

    public function getZvanja()
    {
        //vraca zvanja (array Karte), index (index igraca cije je zvanje)
        $zvanja = Dijeljenje::getZvanja($_SESSION['id']);
        $message = sprintf("dobili zvanja");
        echo json_encode(new Message($zvanja, $message));
    }

    public function bacenaKarta0(){
        $_POST['bacena_karta'] = 0;
        $this->bacenaKarta();
    }
    public function bacenaKarta1(){
        $_POST['bacena_karta'] = 1;
        $this->bacenaKarta();
    }
    public function bacenaKarta2(){
        $_POST['bacena_karta'] = 2;
        $this->bacenaKarta();
    }
    public function bacenaKarta3(){
        $_POST['bacena_karta'] = 3;
        $this->bacenaKarta();
    }
    public function bacenaKarta4(){
        $_POST['bacena_karta'] = 4;
        $this->bacenaKarta();
    }
    public function bacenaKarta5(){
        $_POST['bacena_karta'] = 5;
        $this->bacenaKarta();
    }
    public function bacenaKarta6(){
        $_POST['bacena_karta'] = 6;
        $this->bacenaKarta();
    }
    public function bacenaKarta7(){
        $_POST['bacena_karta'] = 7;
        $this->bacenaKarta();
    }
    public function bacenaKarta(){
        //komuniciraj s bazom     
        $index_karte = $_POST['bacena_karta'];
        //ako je pozvan adut azuriraj na_redu = mjesa+1, faza = faza+1, adut = :adut
        Dijeljenje::throwCard($_SESSION['id'], $index_karte, $_SESSION['username']);
        $message = sprintf("bacio kartu ".$index_karte);
        echo json_encode(new Message(null, $message));
        return;
    }
}

?>