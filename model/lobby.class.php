<?php

class Lobby implements JsonSerializable{

    protected $id;
    protected $broj_igraca;
    protected $imena_igraca;

    //fje:
    //dohvati sliku
    //

    function __construct($id){
        $this->id = $id;
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT id, broj_igraca, imena_igraca FROM lobby WHERE id=:id' );
            $st->execute( array( 'id' => $id ) );
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }

        $row = $st->fetch();

        if( $row === false )
            exit("trebali bi imat ovaj lobby vec alociran");
        $this->broj_igraca = $row['broj_igraca'];
        $this->imena_igraca = [];   //ne treba brijem
        $this->imena_igraca = json_decode($row['imena_igraca']);    //rezultat(array int)

        $html = '<table style="left: 1100px; top: 100px">';
        $html .= "<tr><td>\"broj igraca:\"</td><td>" . $this->broj_igraca . "</td></tr>";
        $html .= "</table>";

        echo $html;
    }

    function __set($prop, $val) {
        if(property_exists($this, $prop)) $this -> $prop = $val;
    }
    public function jsonSerialize() {

        $vars = get_object_vars($this);
        return $vars;
    }

    function addPlayerToLobby(){
        $this->imena_igraca[$this->broj_igraca] = $_SESSION['username'];
        $imena_igraca = json_encode($this->imena_igraca);
        try {
            $db = DB::getConnection();
            $st = $db->prepare('UPDATE lobby SET imena_igraca = :imena_igraca, broj_igraca = broj_igraca + 1 WHERE id = :id');
            $st->execute(array('imena_igraca' => $imena_igraca, 'id' => $this->id));
        } catch (PDOException $e) {
            exit("PDO error [update lobby]: " . $e->getMessage());
        }
    }

    static function isPlayerInLobby($username, $id) {
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT imena_igraca FROM lobby WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit('PDO error ' . $e->getMessage());
        }

        $row = $st->fetch();

        if ($row === false)
            return false;

        $imena_igraca = json_decode($row['imena_igraca']);

        foreach ($imena_igraca as $igrac) {
            if ($igrac == $username)
                return true;
        }

        return false;
    }


    public static function isGameAvailableToJoin($id){
        //dohvati redak i ako postoji provjeri brojnost
        //mutex ?!
        try
		{
			$db = DB::getConnection();
			$st = $db->prepare( 'SELECT * FROM lobby WHERE id=:id' );
			$st->execute( array( 'id' => $id ) );
		}
		catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }

		$row = $st->fetch();

		if( $row === false )
			return false;
        if($row['broj_igraca'] >= 4) return false;

        return true;
    }

    //dohvaca u db igra imena_igraca(tamo su uredeni po timovima)
    public static function getTeams($id){
		try
		{
			$db = DB::getConnection();
			$st = $db->prepare( 'SELECT imena_igraca FROM games WHERE id=:id' );
			$st->execute( array( 'id' => $id ) );
		}
		catch( PDOException $e ) { exit("trebao bi postojati redak s ovim id-em"); }

		$row = $st->fetch();
		if( $row === false )
			return null;
		else
			return json_decode($row['imena_igraca']);
    }

    static function getPublicGames()
    {
        try {
            $db = DB::getConnection();
            
            $st = $db->prepare("
                SELECT games.id, lobby.broj_igraca
                FROM games
                JOIN lobby ON games.id = lobby.id
                WHERE games.game_type = :gameType AND games.faza = :faza AND lobby.broj_igraca < 4
            ");
            
            $st->execute(array('gameType' => 1, 'faza' => 0));
        } catch (PDOException $e) {
            // Handle the exception
            // For example, you can log the error or display an error message
            echo "Error: " . $e->getMessage();
        }
        

        $result = $st->fetchAll(PDO::FETCH_ASSOC);
        if ($result === false)
            return null;

        // $igre = [];
        // foreach ($result as $row) {
        //     $imena_igraca = json_decode($row['imena_igraca']);
        //     $broj_igraca = 0;
        //     foreach($imena_igraca as $ime){
        //         if($ime != '-') $broj_igraca++;
        //     }
        //     $novaIgra = [];
        //     $novaIgra['id'] = $row['id'];
        //     $novaIgra['broj_igraca'] = $broj_igraca;
        //     $igre[] = $novaIgra;
        // }
        return $result;
    }

}