<?php

class Lobby implements JsonSerializable{

    protected $id;
    protected $igraci;

    //fje:
    //dohvati sliku
    //

    function __construct($id){
        $this->id = $id;
        $this->igraci = [];
    }

    function __set($prop, $val) {
        if(property_exists($this, $prop)) $this -> $prop = $val;
    }
    public function jsonSerialize() {

        $vars = get_object_vars($this);
        return $vars;
    }

    public static function isAvailable($id){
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

}