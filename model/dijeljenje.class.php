<?php
require_once __DIR__ . '/karte.class.php';
require_once __DIR__ . '/spil.class.php';


class Dijeljenje implements JsonSerializable{

    // protected $faza;
    // protected $rezultat; // rezultat[0], rezultat[1]
    // protected $spil; //tip Spil
    // protected $spil_odigrane; //ovo ce bit za bolju implementciju spila karata
    // protected $auzmes; //auzmes[0], auzmes[1] bool ko je napravio auzmes
    // protected $igraci; //string ime[4]
    // protected $karte; //Karte[4][8] (karte od svakog igraca, nakon mjesanja postavit)
    // protected $naStolu; //Karte[4] na stolu
    // protected $adut; //t,k,h,p
    // protected $naPotezu; //0-3 za koj igrac je na potezu
    // protected $zvanja; //int na kraju partije se zbraja rezultatu(treba pamtiti jer se mora potvrditi)
    //fje:
    //odigraj_dijeljenje(); //(djeljenje - )zvanje boje - zvanja - (bacanje karte) svako 8 puta
    function __construct(){
        // try
        // {
        //     $db = DB::getConnection();
        //     $st = $db->prepare( 'SELECT id, faza, imena_igraca, rezultat_igre FROM games WHERE id=:id' );
        //     $st->execute( array( 'id' => $id ) );
        // }
        // catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }

        // $row = $st->fetch();

        // if( $row === false )
        //     exit("trebali bi imat ovu igru vec alociranu");

        // $this->faza = $row['faza'];
        // $this->imena_igraca = [];
        // $this->rezultat = [];
        // $this->imena_igraca = json_decode($row['imena_igraca']);  //imena(array string)
        // $this->rezultat = json_decode($row['rezultat_igre']);    //rezultat(array int)

        //ne znam kak poslozit ovo, jel uopce trebamo atribute klase? mozda samo static funkcije i kog briga
        //ima previse podataka da se pazi na sve stalno inace


        // $this->faza;
        // $this->rezultat = [];
        // $this->rezultat[0] = 0;
        // $this->rezultat[1] = 0;
        // $this->spil = $spil;
        // $this -> spil_odigrane = new Spil();
        // $this->auzmes = [];
        // $this->auzmes[0] = false;
        // $this->auzmes[1] = false;
        // $this->igraci = $igraci;
        // //KAK DA GA INICIJALIZIRAM? jos jedna varijabla? il nije bitno
        // //$this -> adut;
        // $this->naPotezu = $mjesa;
    }

    function __set($prop, $val) {
        if(property_exists($this, $prop)) $this->$prop = $val;
    }
    public function jsonSerialize() {
        $vars = get_object_vars($this);
        return $vars;
    }

    //mislim da se odvdje drze samo static funkcije za hendlanje dijeljenja
    static function dohvati_stanje($id){
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT faza, na_potezu, mjesa, imena_igraca, karte_na_stolu FROM games WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit('PDO error ' . $e->getMessage());
        }
        
        $row = $st->fetch(PDO::FETCH_ASSOC); // Specify fetch mode as PDO::FETCH_ASSOC
        if ($row === false) {
            return null;
        }
        $row['imena_igraca'] = json_decode($row['imena_igraca']);
        $row['karte_na_stolu'] = json_decode($row['karte_na_stolu']);
        return $row;
        
    }

    static function getKarteNaStolu($id){
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT karte_na_stolu FROM games WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit('PDO error ' . $e->getMessage());
        }

        $row = $st->fetch(PDO::FETCH_ASSOC); // Specify fetch mode as PDO::FETCH_ASSOC
        if ($row === false) {
            return null;
        }
        $row['imena_igraca'] = json_decode($row['imena_igraca']);
        return $row;

    }

    static function getZvanja($id){
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT karte_0, karte_1, karte_2, karte_3, mjesa FROM games WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit('PDO error ' . $e->getMessage());
        }
        
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if ($row === false) {
            return null;
        }
        $karte_igraca = [];
        for($i = 0; $i < 4; $i++){
            $karte_igraca[$i] = json_decode($row['karte_'.$i], true);
        }

        //sada imamo array karata
        //trebamo provjeravat prvo tko ima najvece zvanje
        $zvanja = []; //array(array(array(karte), vrijednost))
        //za svakog provjeravamo jel ima redom 4 ista DECKA(4), DEVETKI(2), i onda provjeravamo ostale (3,5,6,7)
        //ako nema nista od toga provjeravamo karte s desna na lijevo (sortirane su silazno) za najduzi niz u istoj boji 
        //spremamo po redu od najveceg do najmanjeg zvanja
        //prodi po svim igracima i skuzi ko ima najbolje zvanje

        
        for($i = 0; $i < 4; $i++){
            $tempZvanje = [];
            $broj = 0;
            //4 DECKA
            for($j = 0; $j < 7; $j++){
                if($karte_igraca[$i][$j]['vrijednost'] == 4){
                     $broj++;
                     $tempZvanje[] = $karte_igraca[$i][$j];
                }
            }
            if($broj == 4){
                $zvanje = [];
                $zvanje['vrijednost'] = 200;
                $zvanje['karte'] = $tempZvanje;
                $zvanja[$i][] = $zvanje;
            }
            $tempZvanje = [];
            $broj = 0;
            //4 DEVETKE
            for($j = 0; $j < 7; $j++){
                if($karte_igraca[$i][$j]['vrijednost'] == 2){
                     $broj++;
                     $tempZvanje[] = $karte_igraca[$i][$j];
                }
            }
            if($broj == 4){
                $zvanje = [];
                $zvanje['vrijednost'] = 150;
                $zvanje['karte'] = $tempZvanje;
                $zvanja[$i][] = $zvanje;
            }
            //4 iste ostale(deset-as)
            for($k = 3; $k < 8; $k++){
                if($k == 4) continue;

                $tempZvanje = [];
                $broj = 0;
                for($j = 0; $j < 7; $j++){
                    if($karte_igraca[$i][$j]['vrijednost'] == $k){
                         $broj++;
                         $tempZvanje[] = $karte_igraca[$i][$j];
                    }
                }
                if($broj == 4){
                    $zvanje = [];
                    $zvanje['vrijednost'] = 100;
                    $zvanje['karte'] = $tempZvanje;
                    $zvanja[$i][] = $zvanje;
                }
            }

            // sada smo (nadam se) nasli ako netko ima 4 iste
            // ostalo je provjeriti tko ima karte za redom
            // boduju se 20(3 za redom), 50(4 za redom), 100(5 za redom)
            // pet je najvise ali cemo nastaviti traziti da vidimo jel ima belot
            
            //sortirane pa mozemo provjeravat po redu
            $tempZvanje = [];
            for($j = 0; $j < 7; $j++){
                if(count($tempZvanje) == 0){
                    $tempZvanje[] = $karte_igraca[$i][$j];
                    continue;
                }
                if($karte_igraca[$i][$j]['boja'] == end($tempZvanje)['boja'] && $karte_igraca[$i][$j]['vrijednost'] == end($tempZvanje)['vrijednost'] + 1){
                    $tempZvanje[] = $karte_igraca[$i][$j];
                    continue;
                }
                else if(count($tempZvanje) >= 3){
                    $zvanje = [];
                    if(count($tempZvanje) == 3) $zvanje['vrijednost'] = 20;
                    if(count($tempZvanje) == 4) $zvanje['vrijednost'] = 50;
                    if(count($tempZvanje) >= 4 && count($tempZvanje) <= 7 ) $zvanje['vrijednost'] = 100;
                    if(count($tempZvanje) == 8) $zvanje['vrijednost'] = 1001;
                    $zvanje['karte'] = $tempZvanje;
                    $zvanja[$i][] = $zvanje;

                    $tempZvanje = [];
                    $tempZvanje[] = $karte_igraca[$i][$j];
                }
                else{
                    $tempZvanje = [];
                    $tempZvanje[] = $karte_igraca[$i][$j]; 
                }
            }
            //ako smo izasli s nizom
            if(count($tempZvanje) >= 3){
                $zvanje = [];
                if(count($tempZvanje) == 3) $zvanje['vrijednost'] = 20;
                if(count($tempZvanje) == 4) $zvanje['vrijednost'] = 50;
                if(count($tempZvanje) >= 4 && count($tempZvanje) <= 7 ) $zvanje['vrijednost'] = 100;
                if(count($tempZvanje) == 8) $zvanje['vrijednost'] = 1001;
                $zvanje['karte'] = $tempZvanje;
                $zvanja[$i][] = $zvanje;
            }
        }

        //treba jos provjeriti koj tim ima najvecu vrijednost
        $najveca_vrijednost_0 = [];
        $najveca_vrijednost_0['igrac'] = '-1';
        $najveca_vrijednost_0['vrijednost'] = 0;

        foreach($zvanja[0] as $zv){
            if($najveca_vrijednost_0['vrijednost'] < $zv['vrijednost']){
                $najveca_vrijednost_0['vrijednost'] = $zv['vrijednost'];
                $najveca_vrijednost_0['igrac'] = 0;
            }
        }
        foreach($zvanja[2] as $zv){
            if($najveca_vrijednost_0['vrijednost'] < $zv['vrijednost']){
                $najveca_vrijednost_0['vrijednost'] = $zv['vrijednost'];
                $najveca_vrijednost_0['igrac'] = 2;
            }
        }

        $najveca_vrijednost_1 = [];
        $najveca_vrijednost_1['igrac'] = '-1';
        $najveca_vrijednost_1['vrijednost'] = 0;

        foreach($zvanja[1] as $zv){
            if($najveca_vrijednost_1['vrijednost'] < $zv['vrijednost']){
                $najveca_vrijednost_1['vrijednost'] = $zv['vrijednost'];
                $najveca_vrijednost_1['igrac'] = 1;
            }
        }
        foreach($zvanja[3] as $zv){
            if($najveca_vrijednost_1['vrijednost'] < $zv['vrijednost']){
                $najveca_vrijednost_1['vrijednost'] = $zv['vrijednost'];
                $najveca_vrijednost_1['igrac'] = 3;
            }
        }

        //potvrdena kriva rijec
        $potvrdena_zvanja = [];

        //sada smo skuzili tko ima najvece zvanje(samo jedan tim smije pozvati)
        if($najveca_vrijednost_1['vrijednost'] > $najveca_vrijednost_0['vrijednost']){
            $potvrdena_zvanja[0] = [];
            $potvrdena_zvanja[2] = [];
            $potvrdena_zvanja[1] = $zvanja[1];
            $potvrdena_zvanja[3] = $zvanja[3];
        }
        else if($najveca_vrijednost_0['vrijednost'] > $najveca_vrijednost_1['vrijednost']){
            $potvrdena_zvanja[1] = [];
            $potvrdena_zvanja[3] = [];
            $potvrdena_zvanja[0] = $zvanja[0];
            $potvrdena_zvanja[2] = $zvanja[2];
        }
        else if($najveca_vrijednost_0['vrijednost'] == 0){
            $potvrdena_zvanja[1] = [];
            $potvrdena_zvanja[3] = [];
            $potvrdena_zvanja[0] = [];
            $potvrdena_zvanja[2] = [];
        }
        else{
            //nadi sljedeceg na redu nakon mjesanja
            $sljedeci = $row['mjesa'];
            for($p = 0; $p < 4; $p++){
                $sljedeci = ($sljedeci + 1) % 4;
                if($sljedeci == $najveca_vrijednost_0['igrac']){
                    $potvrdena_zvanja[1] = [];
                    $potvrdena_zvanja[3] = [];
                    $potvrdena_zvanja[0] = $zvanja[0];
                    $potvrdena_zvanja[2] = $zvanja[2];
                    break;
                }
                if($sljedeci == $najveca_vrijednost_1['igrac']){
                    $potvrdena_zvanja[0] = [];
                    $potvrdena_zvanja[2] = [];
                    $potvrdena_zvanja[1] = $zvanja[1];
                    $potvrdena_zvanja[3] = $zvanja[3];
                    break;
                }
            }
        }
        // foreach($potvrdena_zvanja as $zvanje){
        //     $zvanje = json_encode($potvrdena_zvanja);
        // }
        return $potvrdena_zvanja;
        
    }

    static function getPlayerCards($id){
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT faza, imena_igraca, karte_0, karte_1, karte_2, karte_3, adut FROM games WHERE id=:id' );
            $st->execute( array( 'id' => $id ) );
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }
    
        $row = $st->fetch();
        if( $row === false )
            return null;

        return $row;
    }

    static function nextOnTurn($id){
        $trenutni = Dijeljenje::getCurrentOnTurn($id);
        $sljedeci = ($trenutni + 1) % 4;
        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE games SET na_potezu = :na_potezu WHERE id = :id');
            $st->execute(array('na_potezu' => $sljedeci));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }
    
        return true;
    }

    static function getCurrentOnTurn($id){
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT na_potezu FROM games WHERE id=:id' );
            $st->execute( array( 'id' => $id ) );
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }
    
        $row = $st->fetch();
        if( $row === false )
            return null;

        return $row['na_potezu'];
    }

    static function getAdut($id){
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT adut FROM games WHERE id=:id' );
            $st->execute( array( 'id' => $id ) );
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }
    
        $row = $st->fetch();
        if( $row === false )
            return null;

        return $row['adut'];
    }

    static function dealCards($id, $karte) {
        $br_igraca = 4;
        $nacin_djeljenja = [3, 3, 2]; // prvo djelimo 3 karte pa 3 pa 2
        $igraci = array_fill(0, $br_igraca, []); // Initialize empty arrays for each player
    
        //dohvati ko je na redu / ko mjesa
        $na_redu = Dijeljenje::getCurrentOnTurn($_SESSION['id']);
        $adut = Dijeljenje::getAdut($_SESSION['id']);

        foreach ($nacin_djeljenja as $karta_za_podjelit) {
            for ($i = 0; $i < 4; $i++) {
                for ($j = 0; $j < $karta_za_podjelit; $j++) {
                    $igraci[$na_redu][] = array_pop($karte);
                }
                $na_redu = ($na_redu + 1) % $br_igraca;
            }
        }

        // Sort only the first 6 cards in each player's hand
        for ($i = 0; $i < $br_igraca; $i++) {
            $sortedPart = array_slice($igraci[$i], 0, 6);
            $sortedPart = Karte::sortCardsInHand($sortedPart, $adut);
            $unsortedPart = array_slice($igraci[$i], 6);
            $igraci[$i] = array_merge($sortedPart, $unsortedPart);
        }
        $j_karte_0 = json_encode($igraci[0]);
        $j_karte_1 = json_encode($igraci[1]);
        $j_karte_2 = json_encode($igraci[2]);
        $j_karte_3 = json_encode($igraci[3]);
        //takoder prelazimo u sljedecu fazu(fazu 2 - podjeljeno 6 karata, zvanje)

        //postavi u bazu
        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE games SET karte_0 = :karte_0, karte_1 = :karte_1, karte_2 = :karte_2, karte_3 = :karte_3, faza = 2 WHERE id = :id');
            $st->execute(array('karte_0' => $j_karte_0, 'karte_1' => $j_karte_1, 'karte_2' => $j_karte_2, 'karte_3' => $j_karte_3, 'id' => $id));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }
    }

    static function setAdut($id, $username, $adut) {
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT imena_igraca, karte_0, karte_1, karte_2, karte_3 FROM games WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit('PDO error ' . $e->getMessage());
        }
    
        //nadi tko je pozvao
        $row = $st->fetch();
        if ($row === false) {
            return null;
        }
        $imena_igraca = json_decode($row['imena_igraca']);
        $na_zvanju = 0;
        for($na_zvanju = 0; $na_zvanju < 4; $na_zvanju++){
            if($imena_igraca[$na_zvanju] == $username){
                break;
            }
        }

        $karte_0 = json_decode($row['karte_0'], true);
        $karte_1 = json_decode($row['karte_1'], true);
        $karte_2 = json_decode($row['karte_2'], true);
        $karte_3 = json_decode($row['karte_3'], true);
        //sortiraj karte prema adutu
        $j_karte_0 = json_encode(Karte::resortCardsInHand($karte_0, $adut));
        $j_karte_1 = json_encode(Karte::resortCardsInHand($karte_1, $adut));
        $j_karte_2 = json_encode(Karte::resortCardsInHand($karte_2, $adut));
        $j_karte_3 = json_encode(Karte::resortCardsInHand($karte_3, $adut));

        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE games SET adut = :adut, na_potezu = (mjesa + 1) % 4, faza = 3, na_zvanju = :na_zvanju, karte_0 = :karte_0, karte_1 = :karte_1, karte_2 = :karte_2, karte_3 =:karte_3 WHERE id = :id');
            $st->execute(array('adut' => $adut, 'id' => $id, 'na_zvanju' => $na_zvanju, 'karte_0' => $j_karte_0, 'karte_1' => $j_karte_1, 'karte_2' => $j_karte_2, 'karte_3' => $j_karte_3));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }
    }

    static function throwCard($id, $index_karte, $username) {
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT na_potezu, adut, auzmes, na_zvanju, karte_0, karte_1, karte_2, karte_3, karte_na_stolu, imena_igraca FROM games WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit('PDO error ' . $e->getMessage());
        }
    
        $row = $st->fetch();
        if ($row === false) {
            return null;
        }
        $imena_igraca = json_decode($row['imena_igraca']);
        $index_igraca = 0;
        for($index_igraca = 0; $index_igraca < 4; $index_igraca++){
            if($imena_igraca[$index_igraca] == $username){
                break;
            }
        }
        $tim_igraca = $index_igraca % 2;
        $ime_karata = 'karte_' . $index_igraca;
        $karte_igraca = json_decode($row[$ime_karata]);
        $karte_na_stolu = json_decode($row['karte_na_stolu']);

        //provjeri je li legalan potez
        $stari_auzmes = json_decode($row['auzmes'], true);
        $auzmes = $stari_auzmes[$tim_igraca];
        if($karte_na_stolu[($index_igraca + 3) % 4] != null && $auzmes == 0){
            $prvi_bacio = ($index_igraca + 3) % 4;
            for($prvi_bacio = ($index_igraca + 3) % 4; $karte_na_stolu[$prvi_bacio] != null; $prvi_bacio = ($prvi_bacio + 3) % 4){
                if($prvi_bacio == $index_igraca) break;//ovo realno ne treba
            }
            $prvi_bacio = ($prvi_bacio + 1) % 4;

            $dozvoljeni_potezi = Karte::isLegalCard(json_decode($row[$ime_karata], true), json_decode($row['karte_na_stolu'], true), $row['adut'], $prvi_bacio, $row['na_potezu']);
            $auzmes = 1;
            foreach($dozvoljeni_potezi as $dozvoljeni_index){
                if($dozvoljeni_index == $index_karte){
                    $auzmes = 0;
                    break;
                }
            }
        }
        $novi_auzmes = [];
        //drugi tim ostaje isti
        if($tim_igraca == 0){
            $novi_auzmes[] = $auzmes;
            $novi_auzmes[] = $stari_auzmes[($tim_igraca + 1) % 2];
            $j_auzmes = json_encode($novi_auzmes);
        }
        else{
            $novi_auzmes[] = $stari_auzmes[($tim_igraca + 1) % 2];
            $novi_auzmes[] = $auzmes;
            $j_auzmes = json_encode($novi_auzmes);
        }
        //stavi kartu na stol
        $karte_na_stolu[$index_igraca] = $karte_igraca[$index_karte];
        //izbrisi kartu iz ruke
        for($j = $index_karte; $j < count($karte_igraca) - 1; $j++){
            $karte_igraca[$j] = $karte_igraca[$j+1];
        }
        array_pop($karte_igraca);

        $row[$ime_karata] = json_encode($karte_igraca);
        $row['karte_na_stolu'] = json_encode($karte_na_stolu);

        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE games SET na_potezu = (na_potezu + 1) % 4, auzmes = :auzmes, karte_na_stolu = :karte_na_stolu, karte_0 = :karte_0, karte_1 = :karte_1, karte_2 = :karte_2, karte_3 = :karte_3 WHERE id = :id');
            $st->execute(array('auzmes' => $j_auzmes, 'karte_na_stolu' => $row['karte_na_stolu'], 'karte_0' => $row['karte_0'], 'karte_1' => $row['karte_1'], 'karte_2' => $row['karte_2'], 'karte_3' => $row['karte_3'], 'id' => $id));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }
    }
    static function callAuzmes($id) {
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT max_bodova, max_pobjeda, na_potezu, auzmes, rezultat_igre, rezultat_partije, rezultat_djeljenja FROM games WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit('PDO error ' . $e->getMessage());
        }
    
        //nadi tko je pozvao
        $row = $st->fetch();
        if ($row === false) {
            return null;
        }
        //sad mozemo dobrom timu pribrojati bodove
        $rezultat_djeljenja = json_decode($row['rezultat_djeljenja']);
        $rezultat_partije = json_decode($row['rezultat_partije']);
        //saznaj tim od igraca koji je zvao
        $tim_koji_je_pozvao = $row['na_potezu'] % 2;
        $auzmes = json_decode($row['auzmes']);
        if($auzmes[($tim_koji_je_pozvao + 1) % 2] == 1){
            $rezultat_partije[$tim_koji_je_pozvao] += 162;
            //TODO dodat zvanja
        }
        else{
            $rezultat_partije[($tim_koji_je_pozvao + 1) % 2] += 162;
            //TODO dodat zvanja
        }
        $rezultat_djeljenja = [];
        $rezultat_djeljenja[] = 0;
        $rezultat_djeljenja[] = 0;
        $rezultat_djeljenja = json_encode($rezultat_djeljenja);
        //ako je netko dosegao maksimalni rezultat, treba i zvrsit partiju
        $kraj_partije = false;
        $kraj_igre = false;
        $rezultat_igre = json_decode($row['rezultat_igre']);
        if($rezultat_partije[0] > $rezultat_partije[1]){
            if($rezultat_partije[0] >= $row['max_bodova']){
                $kraj_partije = true;
                $rezultat_igre[0] = $rezultat_igre[1] + 1;
                if($rezultat_igre[0]  == $row['max_pobjeda']){
                    $kraj_igre = true;
                }
                $rezultat_partije[0] = 0;
                $rezultat_partije[1] = 0;
            }
        }
        else if($rezultat_partije[1] >= $row['max_bodova']){
            $kraj_partije = true;
            $rezultat_igre[1] = $rezultat_igre[1] + 1;
            if($rezultat_igre[1]  == $row['max_pobjeda']){
                $kraj_igre = true;
            }
            $rezultat_partije[0] = 0;
            $rezultat_partije[1] = 0;
        }
        $rezultat_partije = json_encode($rezultat_partije);
        //provjerit je li to bila odlucujuca partija
        $rezultat_igre = json_encode($rezultat_igre);

        //ako tim koj je zvao nema vise, svi bodovi idu drugom
        $adut = '-';
        $auzmes = [];
        $auzmes[] = 0;
        $auzmes[] = 0;
        $auzmes = json_encode($auzmes);
        $karte = json_encode([]);

        try {
            $karte_na_stolu = json_encode(array_fill(0, 4, null));
            $db = DB::getConnection();
            //ne treba mjenjati na_zvanju brijem
            $st = $db->prepare('UPDATE games SET faza = 5, na_potezu = (mjesa + 2) % 4, mjesa = (mjesa + 1) % 4, auzmes = :auzmes, adut = :adut, karte_na_stolu = :karte_na_stolu, karte_0 = :karte_0, karte_1 = :karte_1, karte_2 = :karte_2, karte_3 = :karte_3, rezultat_igre = :rezultat_igre, rezultat_partije = :rezultat_partije, rezultat_djeljenja = :rezultat_djeljenja WHERE id = :id');
            $st->execute(array('id' => $id, 'auzmes' => $auzmes, 'adut' => $adut, 'karte_na_stolu' => $karte_na_stolu, 'karte_0' => $karte, 'karte_1' => $karte, 'karte_2' => $karte, 'karte_3' => $karte, 'rezultat_igre' => $rezultat_igre, 'rezultat_partije' => $rezultat_partije, 'rezultat_djeljenja' => $rezultat_djeljenja));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }
        if($kraj_igre == false){
            $spil = new Spil();
            $karte = Karte::shuffleCards($spil->getKarte());
            Dijeljenje::dealCards($_SESSION['id'], $karte);
        }
    }
    static function endDealing($id) {
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT max_bodova, karte_na_stolu, na_zvanju, adut, rezultat_igre, rezultat_partije, rezultat_djeljenja FROM games WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit('PDO error ' . $e->getMessage());
        }
    
        //nadi tko je pozvao
        $row = $st->fetch();
        if ($row === false) {
            return null;
        }
        $najjaca_karta_index = Karte::findStrongestCard(json_decode($row['karte_na_stolu'], true), $row['adut'], $row['na_zvanju']);
        $tim_najjaceg = $najjaca_karta_index % 2;
        //sad znamo ko je bacio najjacu kartu, treba jos i izbrojat karte
        $points = Karte::countCards(json_decode($row['karte_na_stolu'], true), $row['adut']);

        //sad mozemo dobrom timu pribrojati bodove
        $rezultat_djeljenja = json_decode($row['rezultat_djeljenja']);
        $rezultat_djeljenja[$tim_najjaceg] += $points; 
        //zadnji stih +10
        $rezultat_djeljenja[$tim_najjaceg] += 10; 
        //sad racunamo rezultat partije      
        $rezultat_partije = json_decode($row['rezultat_partije']);
        //ako je zvao tim koj ima vise pribrajaju se normalno
        if($rezultat_djeljenja[$row['na_zvanju'] % 2] > $rezultat_djeljenja[($row['na_zvanju'] + 1) % 2]){
            $rezultat_partije[0] += $rezultat_djeljenja[0];
            $rezultat_partije[1] += $rezultat_djeljenja[1];
            //TODO dodat zvanja(treba i neke uvjete o postignutim stihovima -- problem s praznim stihovima)
        }
        else{
            $rezultat_partije[($row['na_zvanju'] + 1) % 2] += $rezultat_djeljenja[0];
            $rezultat_partije[($row['na_zvanju'] + 1) % 2] += $rezultat_djeljenja[1];
            //TODO dodat zvanja(treba i neke uvjete o postignutim stihovima -- problem s praznim stihovima)
        }
        $rezultat_djeljenja = [];
        $rezultat_djeljenja[] = 0;
        $rezultat_djeljenja[] = 0;
        $rezultat_djeljenja = json_encode($rezultat_djeljenja);
        //ako je netko dosegao maksimalni rezultat, treba i zvrsit partiju
        $kraj_partije = false;
        $rezultat_igre = json_decode($row['rezultat_igre']);
        if($rezultat_partije[0] > $rezultat_partije[1]){
            if($rezultat_partije[0] >= $row['max_bodova']){
                $kraj_partije = true;
                $rezultat_igre[0]++;
                $rezultat_partije[0] = 0;
                $rezultat_partije[1] = 0;
            } 
        }
        else if($rezultat_partije[1] >= $row['max_bodova']){
            $kraj_partije = true;
            $rezultat_igre[1]++;
            $rezultat_partije[0] = 0;
            $rezultat_partije[1] = 0;
        }
        $rezultat_partije = json_encode($rezultat_partije);
        $rezultat_igre = json_encode($rezultat_igre);

        //ako tim koj je zvao nema vise, svi bodovi idu drugom
        $adut = '-';
        $auzmes = [];
        $auzmes[] = 0;
        $auzmes[] = 0;
        $auzmes = json_encode($auzmes);

        try {
            $karte_na_stolu = json_encode(array_fill(0, 4, null));
            $db = DB::getConnection();
            //ne treba mjenjati na_zvanju brijem
            $st = $db->prepare('UPDATE games SET faza = 5, na_potezu = (mjesa + 2) % 4, mjesa = (mjesa + 1) % 4, auzmes = :auzmes, adut = :adut, karte_na_stolu = :karte_na_stolu, rezultat_igre = :rezultat_igre, rezultat_partije = :rezultat_partije, rezultat_djeljenja = :rezultat_djeljenja WHERE id = :id');
            $st->execute(array('id' => $id, 'auzmes' => $auzmes, 'adut' => $adut, 'karte_na_stolu' => $karte_na_stolu, 'rezultat_igre' => $rezultat_igre, 'rezultat_partije' => $rezultat_partije, 'rezultat_djeljenja' => $rezultat_djeljenja));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }
        if($kraj_partije == false){
            $spil = new Spil();
            $karte = Karte::shuffleCards($spil->getKarte());
            Dijeljenje::dealCards($_SESSION['id'], $karte);
        }
    }
    static function endCircle($id) {
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT na_zvanju, adut, rezultat_djeljenja, karte_na_stolu FROM games WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit('PDO error ' . $e->getMessage());
        }
    
        //nadi tko je pozvao
        $row = $st->fetch();
        if ($row === false) {
            return null;
        }
        $karte_na_stolu = json_decode($row['karte_na_stolu'], true);
        $na_potezu = Karte::findStrongestCard($karte_na_stolu, $row['adut'], $row['na_zvanju']);
        $tim_najjaceg = $na_potezu % 2;
        //sad znamo ko je bacio najjacu kartu, treba jos i izbrojat karte
        $points = Karte::countCards($karte_na_stolu, $row['adut']);

        //sad mozemo dobrom timu pribrojati bodove
        $rezultat_djeljenja = json_decode($row['rezultat_djeljenja']);
        $rezultat_djeljenja[$tim_najjaceg] += $points; 
        $rezultat_djeljenja = json_encode($rezultat_djeljenja);

        try {
            $karte_na_stolu = json_encode(array_fill(0, 4, null));
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE games SET na_potezu = :na_potezu, karte_na_stolu = :karte_na_stolu, rezultat_djeljenja = :rezultat_djeljenja WHERE id = :id');
            $st->execute(array('id' => $id, 'na_potezu' => $na_potezu, 'karte_na_stolu' => $karte_na_stolu, 'rezultat_djeljenja' => $rezultat_djeljenja));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }
    }
    
    static function nextGame($id) {
        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE games SET na_potezu = (na_potezu + 1) % 4 WHERE id = :id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }
    }

}
    
?>