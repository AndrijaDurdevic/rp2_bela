<?php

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
            $st = $db->prepare('SELECT faza, na_potezu, mjesa, imena_igraca FROM games WHERE id=:id');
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

    // static function dohvati_karte_igrac($id, $username){
    //     try {
    //         $db = DB::getConnection();
    //         $st = $db->prepare('SELECT faza, na_potezu, mjesa, imena_igraca FROM games WHERE id=:id');
    //         $st->execute(array('id' => $id));
    //     } catch (PDOException $e) {
    //         exit('PDO error ' . $e->getMessage());
    //     }
        
    //     $row = $st->fetch(PDO::FETCH_ASSOC); // Specify fetch mode as PDO::FETCH_ASSOC
    //     if ($row === false) {
    //         return null;
    //     }
    //     $row['imena_igraca'] = json_decode($row['imena_igraca']);
    //     return $row;
        
    // }

    static function dohvati_karte_igrac($id){
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT faza, imena_igraca, karte_0, karte_1, karte_2, karte_3 FROM games WHERE id=:id' );
            $st->execute( array( 'id' => $id ) );
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }
    
        $row = $st->fetch();
        if( $row === false )
            return null;

        return $row;
    }

    static function sljedeci_na_potezu($id){
        $trenutni = Dijeljenje::dohvati_trenutnog_na_potezu($id);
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

    static function dohvati_trenutnog_na_potezu($id){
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

    static function dohvati_adut($id){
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

    static function podijeliKarte($id, $karte) {
        $br_igraca = 4;
        $nacin_djeljenja = [3, 3, 2]; // prvo djelimo 3 karte pa 3 pa 2
        $br_karata = 32; //ne treba brijem
        $igraci = array_fill(0, $br_igraca, []); // Initialize empty arrays for each player
    
        //dohvati ko je na redu / ko mjesa
        $na_redu = Dijeljenje::dohvati_trenutnog_na_potezu($_SESSION['id']);
        $adut = Dijeljenje::dohvati_adut($_SESSION['id']);

        foreach ($nacin_djeljenja as $karta_za_podjelit) {
            for ($i = 0; $i < 4; $i++) {
                for ($j = 0; $j < $karta_za_podjelit; $j++) {
                    $igraci[$na_redu][] = array_pop($karte);
                }
                $na_redu = ($na_redu + 1) % $br_igraca;
            }
        }

        //postavi u bazu
        $j_karte_0 = json_encode(Karte::posloziKarte($igraci[0], $adut));
        $j_karte_1 = json_encode(Karte::posloziKarte($igraci[1], $adut));
        $j_karte_2 = json_encode(Karte::posloziKarte($igraci[2], $adut));
        $j_karte_3 = json_encode(Karte::posloziKarte($igraci[3], $adut));
        //takoder prelazimo u sljedecu fazu(fazu 2 - podjeljeno 6 karata, zvanje)

        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE games SET karte_0 = :karte_0, karte_1 = :karte_1, karte_2 = :karte_2, karte_3 = :karte_3, faza = 2 WHERE id = :id');
            $st->execute(array('karte_0' => $j_karte_0, 'karte_1' => $j_karte_1, 'karte_2' => $j_karte_2, 'karte_3' => $j_karte_3, 'id' => $id));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }
    }

    static function postaviAdut($id, $adut){
        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE games SET adut = :adut, na_potezu = (mjesa + 1) % 4, faza = 3 WHERE id = :id');
            $st->execute(array('adut' => $adut, 'id' => $id));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }
    }
    static function sljedeci_igra($id){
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