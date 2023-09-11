<?php
require_once __DIR__ . '/spil.class.php';
require_once __DIR__ . '/dijeljenje.class.php';
require_once __DIR__ . '/karta.class.php';

class Igra implements JsonSerializable{

    protected $igra_pobjeda; // 3 ako se igra na tri pobjede
    protected $rezultat; // rezultat[0], rezultat[1] , 2:1
    //protected $spil; //tip Spil
    protected $partija_pobjeda; // 501, 701, 1001
    protected $dupla; //bool jel se pise +2 ako protivnik ima < 501
    protected $imena_igraca; //string ime[4]
    protected $id;
    protected $faza;


    //fje:
    //odigraj_partiju();
    //load($id); bazu podataka
    //dodaj_igraca()

    function __construct($game_type = 0, $dupla = 1, $max_bodova = 1001, $max_pobjeda = 2, $id = -1){
    
        if($id == -1)
        {
            $this->igra_pobjeda = 2;
            $this->faza = 0;
            $this->rezultat = [];
            $this->rezultat[0] = 0;
            $this->rezultat[1] = 0;
            //$this->spil = new Spil();
            $this->partija_pobjeda = 1001;
            $this->dupla = false;
            $this->imena_igraca = array('-','-','-','-');

            $this->id = 0;
            do {
                $this->id = rand(100000, 999999);
            } while ( $this->gameExists($this->id) === true);

                //novi red tablice games:
            //trebamo proslijedit
            $j_id = $this->id;  //id(int)
            $j_faza = $this->faza;
            $j_game_type = $game_type;
            $j_dupla = $dupla;
            $j_max_bodova = $max_bodova;
            $j_max_pobjeda = $max_pobjeda;
            $j_na_potezu = 1; //na_potezu(int)
            $j_game_type = 1; //1 - public, 0 - private
            $j_mjesa = 0; //mjesa(int)
            $auzmes = [];   //zvanja(array int)
            $auzmes[0] = 0;
            $auzmes[1] = 0;
            $j_auzmes = json_encode($auzmes);
            $j_na_zvanju = 0; //na_zvanju(int)
            $j_adut = '-';
            $j_imena_igraca = json_encode($this->imena_igraca);  //imena(array string)
            $j_rezultat_igre = json_encode($this->rezultat);    //rezultat(array int)
            $rezultat_partije = [];   //zvanja(array int)
            $rezultat_partije[0] = 0;
            $rezultat_partije[1] = 0;
            $j_rezultat_partije = json_encode($rezultat_partije);   //zvanja(array int)
            $rezultat_djeljenja = [];   //zvanja(array int)
            $rezultat_djeljenja[0] = 0;
            $rezultat_djeljenja[1] = 0;
            $j_rezultat_djeljenja = json_encode($rezultat_djeljenja);   //zvanja(array int)
            $zvanja = [];   //zvanja(array int)
            $zvanja[0] = 0;
            $zvanja[1] = 0;
            $j_zvanja = json_encode($zvanja);   //zvanja(array int)
            $karte_na_stolu = array_fill(0, 4, null);   //karte_na_stolu(array Karte)
            $j_karte_na_stolu = json_encode($karte_na_stolu);
            $karte_0 = [];   //karte_0(array Karte)
            $j_karte_0 = json_encode($karte_0);
            $karte_1 = [];   //karte_1(array Karte)
            $j_karte_1 = json_encode($karte_1);
            $karte_2 = [];   //karte_2(array Karte)
            $j_karte_2 = json_encode($karte_2);
            $karte_3 = [];   //karte_3(array Karte)
            $j_karte_3 = json_encode($karte_3);
            try
            {
                $db = DB::getConnection();
                $st = $db->prepare( 'INSERT INTO games (id, faza, game_type, dupla, max_bodova, max_pobjeda, na_potezu, mjesa, auzmes, na_zvanju, adut, imena_igraca, rezultat_igre, rezultat_partije, rezultat_djeljenja, zvanja, karte_na_stolu, karte_0, karte_1, karte_2, karte_3) VALUES (:id, :faza, :game_type, :dupla, :max_bodova, :max_pobjeda, :na_potezu, :mjesa, :auzmes, :na_zvanju, :adut, :imena_igraca, :rezultat_igre, :rezultat_partije, :rezultat_djeljenja, :zvanja, :karte_na_stolu, :karte_0, :karte_1, :karte_2, :karte_3)' );

                $st->execute( array('id' => $j_id, 'faza'=>$j_faza, 'game_type'=>$j_game_type, 'dupla'=>$j_dupla, 'max_bodova'=>$j_max_bodova, 'max_pobjeda'=>$j_max_pobjeda, 'na_potezu' => $j_na_potezu, 'mjesa' => $j_mjesa, 'auzmes' => $j_auzmes, 'na_zvanju' => $j_na_zvanju, 'adut' => $j_adut, 'imena_igraca' => $j_imena_igraca, 'rezultat_igre' => $j_rezultat_igre, 'rezultat_partije' => $j_rezultat_partije, 'rezultat_djeljenja' => $j_rezultat_djeljenja, 'zvanja' => $j_zvanja, 'karte_na_stolu' => $j_karte_na_stolu, 'karte_0' => $j_karte_0, 'karte_1' => $j_karte_1, 'karte_2' => $j_karte_2, 'karte_3' => $j_karte_3) );
            }
            catch( PDOException $e ) { exit( "PDO error [games]: " . $e->getMessage() ); }

                //novi red tablice lobby:
            //trebamo proslijedit
            $j_id = $this->id;  //id(int)
            $j_broj_igraca = 0; //mjesa(int)
            $j_imena_igraca = json_encode($this->imena_igraca);

            try
            {
                $db = DB::getConnection();
                $st = $db->prepare( 'INSERT INTO lobby (id, broj_igraca, imena_igraca) VALUES (:id, :broj_igraca, :imena_igraca)' );

                $st->execute( array('id' => $j_id, 'broj_igraca'=>$j_broj_igraca, 'imena_igraca' => $j_imena_igraca));
            }
            catch( PDOException $e ) { exit( "PDO error [lobby]: " . $e->getMessage() ); }
        }
        else    //dobili smo neki legitimni id
        {
            $this->id = $id;

            try
            {
                $db = DB::getConnection();
                $st = $db->prepare( 'SELECT id, faza, imena_igraca, rezultat_igre FROM games WHERE id=:id' );
                $st->execute( array( 'id' => $id ) );
            }
            catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }
    
            $row = $st->fetch();

            if( $row === false )
                exit("trebali bi imat ovu igru vec alociranu");

            $this->faza = $row['faza'];
            $this->imena_igraca = [];
            $this->rezultat = [];
            $this->imena_igraca = json_decode($row['imena_igraca']);  //imena(array string)
            $this->rezultat = json_decode($row['rezultat_igre']);    //rezultat(array int)
        }
    }

    function getIgraci(){
        return $this->imena_igraca;
    }
    function getId(){
        return $this->id;
    }

    function gameExists($id){
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT id FROM games WHERE id=:id' );
            $st->execute( array( 'id' => $id ) );
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }

        $row = $st->fetch();
        if( $row === false )
            return false;
        else
            return true;
    }

    function __set($prop, $val){
        if(property_exists($this, $prop)) $this -> $prop = $val;
    }
    public function jsonSerialize(){

        $vars = get_object_vars($this);
        return $vars;
    }
    public function addPlayerToTeam($ime, $tim) {
        if ($this->faza > 0) return false;
        $uspio_ubaciti = false;
    
        // Ovisno koj je tim, provjeravamo prvo manju pa vecu poziciju
        for ($i = $tim; $i < 4; $i += 2) {
            if ($this->imena_igraca[$i] == '-') {
                $this->imena_igraca[$i] = $ime;
                $uspio_ubaciti = true;
                break;
            }
        }
    
        if (!$uspio_ubaciti) return false;
    
        // Ako su sad sve pozicije popunjene, igra može početi
        $this->faza = 1;
        for ($i = 0; $i < 4; $i++) {
            if ($this->imena_igraca[$i] == '-') {
                $this->faza = 0;
                break;
            }
        }
    
        $j_faza = $this->faza;
        $j_imena_igraca = json_encode($this->imena_igraca);
    
        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE games SET faza = :faza, imena_igraca = :imena_igraca WHERE id = :id');
            $st->execute(array('faza' => $j_faza, 'imena_igraca' => $j_imena_igraca, 'id' => $this->id));
        } catch (PDOException $e) {
            exit("PDO error [update lobby]: " . $e->getMessage());
        }
    
        return true;
    }
    

    public function removePlayerFromGame($username){
        if($this->faza > 0) return false;
        $uspio_maknuti = false;
        for($i = 0; $i < 4; $i++){
            if($this->imena_igraca[$i] == $username){
                if($i > 1){
                    $this->imena_igraca[$i] = '-';
                    $uspio_maknuti = true;
                }
                else{
                    $this->imena_igraca[$i] = $this->imena_igraca[$i + 2];
                    $this->imena_igraca[$i + 2] = '-';
                    $uspio_maknuti = true;
                }
            }
        }
        if(!$uspio_maknuti) return false;

        $j_imena_igraca = json_encode($this->imena_igraca);
        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE games SET imena_igraca = :imena_igraca WHERE id = :id');
            $st->execute(array('imena_igraca' => $j_imena_igraca, 'id' => $this->id));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }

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

    static function getGame($id){
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT * FROM games WHERE id=:id' );
            $st->execute( array( 'id' => $id ) );
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }
    
        $row = $st->fetch();
        if( $row === false )
            return null;

        return $row;
    }

    static function getFazeInGame($id){
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT faza FROM games WHERE id=:id' );
            $st->execute( array( 'id' => $id ) );
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }
    
        $row = $st->fetch();
        if( $row === false )
            return null;

        return $row['faza'];
    }

    static function leaveGame($id, $username){
        Igra::leaveStartedGame($id, $username);
        Igra::leaveLobby($id, $username);
    }

    static function leaveLobby($id, $username){
        //dohvati imena igraca iz lobbija
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT broj_igraca, imena_igraca FROM lobby WHERE id=:id' );
            $st->execute( array( 'id' => $id ) );
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }
    
        $row = $st->fetch();
        if( $row === false )
            return false;
        //jedini igrac pa izbrisi retke u bazama
        if($row['broj_igraca'] == 1){
            try {
                $st = $db->prepare('DELETE FROM lobby WHERE id = :id');
                $st->execute(array('id' => $id));
                $st = $db->prepare('DELETE FROM games WHERE id = :id');
                $st->execute(array('id' => $id));
            } catch (PDOException $e) {
                exit("PDO error [update lobby]: " . $e->getMessage());
            }
            return;
        }

        $igraci = json_decode($row['imena_igraca']);
        for($i = 0; $i < 4; $i++){
            if($igraci[$i] == $username){
                for($j = $i; $j < 3; $j++){
                    $igraci[$j] = $igraci[$j + 1];
                }
                $igraci[3] = '-';
                break;
            }
        }
        $igraci = json_encode($igraci);
        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE lobby SET imena_igraca = :imena_igraca, broj_igraca = broj_igraca - 1 WHERE id = :id');
            $st->execute(array('imena_igraca' => $igraci, 'id' => $id));
        } catch (PDOException $e) {
            exit("PDO error [update lobby]: " . $e->getMessage());
        }
        
    }
    static function leaveStartedGame($id, $username){
        //dohvati imena igraca iz lobbija
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT imena_igraca FROM games WHERE id=:id' );
            $st->execute( array( 'id' => $id ) );
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }
    
        $row = $st->fetch();
        if( $row === false )
            return false;

        $igraci = json_decode($row['imena_igraca']);
        for($i = 0; $i < 4; $i++){
            if($igraci[$i] == $username){
                $igraci[$i] = '-';
            }
        }
        $igraci = json_encode($igraci);
        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE games SET imena_igraca = :imena_igraca WHERE id = :id');
            $st->execute(array('imena_igraca' => $igraci, 'id' => $id));
        } catch (PDOException $e) {
            exit("PDO error [update games]: " . $e->getMessage());
        }
    }
}

?>