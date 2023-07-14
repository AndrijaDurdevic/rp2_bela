<?php
require_once __DIR__ . '/spil.class.php';

class Igra implements JsonSerializable{

    protected $igra_pobjeda; // 3 ako se igra na tri pobjede
    protected $rezultat; // rezultat[0], rezultat[1] , 2:1
    //protected $spil; //tip Spil
    protected $partija_pobjeda; // 501, 701, 1001
    protected $dupla; //bool jel se pise +2 ako protivnik ima < 501
    protected $igraci; //string ime[4]
    protected $id;


    //fje:
    //odigraj_partiju();
    //load($id); bazu podataka
    //dodaj_igraca()

    function __construct($game_type = 0, $dupla = 1, $max_bodova = 1001, $max_pobjeda = 2, $id = -1){
    
        if($id == -1)
        {
            $this->igra_pobjeda = 2;
            $this->rezultat = [];
            $this->rezultat[0] = 0;
            $this->rezultat[1] = 0;
            //$this->spil = new Spil();
            $this->partija_pobjeda = 1001;
            $this->dupla = false;
            $this->igraci = [];

            $this->id = 0;
            do {
                $this->id = rand(100000, 999999);
            } while ( $this->game_exists($this->id) === true);

                //novi red tablice games:
            //trebamo proslijedit
            $j_id = $this->id;  //id(int)
            $j_game_type = $game_type;
            $j_dupla = $dupla;
            $j_max_bodova = $max_bodova;
            $j_max_pobjeda = $max_pobjeda;
            $j_na_potezu = 1; //na_potezu(int)
            $j_game_type = 1; //1 - public, 0 - private
            $j_mjesa = 0; //mjesa(int)
            $j_auzmes = 0; //auzmes(int)
            $j_imena_igraca = json_encode($this->igraci);  //imena(array string)
            $j_rezultat_igre = json_encode($this->rezultat);    //rezultat(array int)
            $rezultat_partije = [];   //zvanja(array int)
            $j_rezultat_partije = json_encode($rezultat_partije);   //zvanja(array int)
            $rezultat_djeljenja = [];   //zvanja(array int)
            $j_rezultat_djeljenja = json_encode($rezultat_djeljenja);   //zvanja(array int)
            $zvanja = [];   //zvanja(array int)
            $j_zvanja = json_encode($zvanja);   //zvanja(array int)
            $karte_na_stolu = [];   //karte_na_stolu(array Karte)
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
                $st = $db->prepare( 'INSERT INTO games (id, game_type, dupla, max_bodova, max_pobjeda, na_potezu, mjesa, auzmes, imena_igraca, rezultat_igre, rezultat_partije, rezultat_djeljenja, zvanja, karte_na_stolu, karte_0, karte_1, karte_2, karte_3) VALUES (:id, :game_type, :dupla, :max_bodova, :max_pobjeda, :na_potezu, :mjesa, :auzmes, :imena_igraca, :rezultat_igre, :rezultat_partije, :rezultat_djeljenja, :zvanja, :karte_na_stolu, :karte_0, :karte_1, :karte_2, :karte_3)' );

                $st->execute( array('id' => $j_id, 'game_type'=>$j_game_type, 'dupla'=>$j_dupla, 'max_bodova'=>$j_max_bodova, 'max_pobjeda'=>$j_max_pobjeda, 'na_potezu' => $j_na_potezu, 'mjesa' => $j_mjesa, 'auzmes' => $j_auzmes, 'imena_igraca' => $j_imena_igraca, 'rezultat_igre' => $j_rezultat_igre, 'rezultat_partije' => $j_rezultat_partije, 'rezultat_djeljenja' => $j_rezultat_djeljenja, 'zvanja' => $j_zvanja, 'karte_na_stolu' => $j_karte_na_stolu, 'karte_0' => $j_karte_0, 'karte_1' => $j_karte_1, 'karte_2' => $j_karte_2, 'karte_3' => $j_karte_3) );
            }
            catch( PDOException $e ) { exit( "PDO error [games]: " . $e->getMessage() ); }

                //novi red tablice lobby:
            //trebamo proslijedit
            $j_id = $this->id;  //id(int)
            $j_broj_igraca = 0; //mjesa(int)
            $j_imena_igraca = json_encode($this->igraci);

            try
            {
                $db = DB::getConnection();
                $st = $db->prepare( 'INSERT INTO lobby (id, broj_igraca, imena_igraca) VALUES (:id, :broj_igraca, :imena_igraca)' );

                $st->execute( array('id' => $j_id, 'broj_igraca'=>$j_broj_igraca, 'imena_igraca' => $j_imena_igraca));
            }
            catch( PDOException $e ) { exit( "PDO error [games]: " . $e->getMessage() ); }

        }
        else    //dobili smo neki legitimni id
        {
            $this->id = $id;

            try
            {
                $db = DB::getConnection();
                $st = $db->prepare( 'SELECT id, imena_igraca, rezultat_igre FROM games WHERE id=:id' );
                $st->execute( array( 'id' => $id ) );
            }
            catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }
    
            $row = $st->fetch();

            if( $row === false )
                exit("trebali bi imat ovu igru vec alociranu");

            $this->igraci = [];
            $this->rezultat = [];
            $this->igraci = json_decode($row['imena_igraca']);  //imena(array string)
            $this->rezultat = json_decode($row['rezultat_igre']);    //rezultat(array int)


            //OVAJ KOD CE BIT BITAN ZA UBACIVANJE PODATAKA U KLASU
            // $data = json_decode($json, true);

            // $class = new Whatever();
            // foreach ($data as $key => $value) $class->{$key} = $value;

            //TODO ZAVRSI OVAJ KONSTRUKTOR


        }
    }

    function getIgraci(){
        return $this->igraci;
    }
    function getId(){
        return $this->id;
    }



    //jos jedan konstrktor za ulazak u postojecu igru
    // function __construct($id){
    //     //obrnuto, treba dohvatiti podatke i postaviti ih u clanice
    //     // try
    //     //     {
    //     //         $db = DB::getConnection();
    //     //         $st = $db->prepare( 'SELECT id FROM games WHERE id=:id' );
    //     //         $st->execute( array( 'id' => $id ) );
    //     //     }
    //     //     catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }

    //     //     $row = $st->fetch();
    //     //     if( $row === false )
    //     //         return false;
    //     //     else
    //     //         return true;
    //     // }



    //     $this->igra_pobjeda = 2;
    //     $this->rezultat = [];
    //     $this->rezultat[0] = 0;
    //     $this->rezultat[1] = 0;
    //     //$this->spil = new Spil();
    //     $this->partija_pobjeda = 1001;
    //     $this->dupla = false;
    //     $this->igraci = [];

    //     //nadi s randomom neki 6 znamenkast broj koj ne postoji u tablici
    //     $this->id = 0;

    // //novi red tablice:
    //     //trebamo proslijedit
    //     $j_id = $this->id;  //id(int)
    //     $j_na_potezu = 1; //na_potezu(int)
    //     $j_mjesa = 0; //mjesa(int)
    //     $j_imena_igraca = json_encode($this->igraci);  //imena(array string)
    //     $j_rezultat_igre = json_encode($this->rezultat);    //rezultat(array int)
    //     $rezultat_partije = [];   //zvanja(array int)
    //     $j_rezultat_partije = json_encode($rezultat_partije);   //zvanja(array int)
    //     $rezultat_djeljenja = [];   //zvanja(array int)
    //     $j_rezultat_djeljenja = json_encode($rezultat_djeljenja);   //zvanja(array int)
    //     $zvanja = [];   //zvanja(array int)
    //     $j_zvanja = json_encode($zvanja);   //zvanja(array int)
    //     $karte_na_stolu = [];   //karte_na_stolu(array Karte)
    //     $j_karte_na_stolu = json_encode($karte_na_stolu);
    //     $karte_0 = [];   //karte_0(array Karte)
    //     $j_karte_0 = json_encode($karte_0);
    //     $karte_1 = [];   //karte_1(array Karte)
    //     $j_karte_1 = json_encode($karte_1);
    //     $karte_2 = [];   //karte_2(array Karte)
    //     $j_karte_2 = json_encode($karte_2);
    //     $karte_3 = [];   //karte_3(array Karte)
    //     $j_karte_3 = json_encode($karte_3);
	// 	try
	// 	{
	// 		$db = DB::getConnection();
	// 		$st = $db->prepare( 'INSERT INTO games (id, na_potezu, mjesa, imena_igraca, rezultat_igre, rezultat_partije, rezultat_djeljenja, zvanja, karte_na_stolu, karte_0, karte_1, karte_2, karte_3) VALUES (:id, :na_potezu, :mjesa, :imena_igraca, :rezultat, :zvanja, :karte_na_stolu, :karte_0, :karte_1, :karte_2, :karte_3)' );

	// 		$st->execute( array('id' => $j_id, 'na_potezu' => $j_na_potezu, 'mjesa' => $j_mjesa, 'imena_igraca' => $j_imena_igraca, 'rezultat_igre' => $j_rezultat_igre, 'rezultat_partije' => $j_rezultat_partije, 'rezultat_djeljenja' => $j_rezultat_djeljenja, 'zvanja' => $j_zvanja, 'karte_na_stolu' => $j_karte_na_stolu, 'karte_0' => $j_karte_0, 'karte_1' => $j_karte_1, 'karte_2' => $j_karte_2, 'karte_3' => $j_karte_3) );
	// 	}
	// 	catch( PDOException $e ) { exit( "PDO error [games]: " . $e->getMessage() ); }
    //     }

    function game_exists($id){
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
    function dodaj_igraca($ime){
        if(count($this->igraci) > 4) return false;
        array_push($this->igraci, $ime);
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
        //u konstruktoru se stvara redak u tablici
        //tu treba dohvatit (vjvr podjelit ovo na vise fja)
    }

    function save(){
        //azurirat
        //vjvr isto podjelit u vise(nisam siguran sad)
    }
}






?>