<?php
require_once __DIR__ . '/spil.class.php';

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

    //novi red tablice:
        //trebamo proslijedit
        $j_id = $this->id;  //id(int)
        $j_na_potezu = 1; //na_potezu(int)
        $j_mjesa = 0; //mjesa(int)
        $j_imena_igraca = json_encode($this->igraci);  //imena(array string)
        $j_rezultat = json_encode($this->rezultat);    //rezultat(array int)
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
			$st = $db->prepare( 'INSERT INTO games (id, na_potezu, mjesa, imena_igraca, rezultat, zvanja, karte_na_stolu, karte_0, karte_1, karte_2, karte_3) VALUES (:id, :na_potezu, :mjesa, :imena_igraca, :rezultat, :zvanja, :karte_na_stolu, :karte_0, :karte_1, :karte_2, :karte_3)' );

			$st->execute( array('id' => $j_id, 'na_potezu' => $j_na_potezu, 'mjesa' => $j_mjesa, 'imena_igraca' => $j_imena_igraca, 'rezultat' => $j_rezultat, 'zvanja' => $j_zvanja, 'karte_na_stolu' => $j_karte_na_stolu, 'karte_0' => $j_karte_0, 'karte_1' => $j_karte_1, 'karte_2' => $j_karte_2, 'karte_3' => $j_karte_3) );
		}
		catch( PDOException $e ) { exit( "PDO error [games]: " . $e->getMessage() ); }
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