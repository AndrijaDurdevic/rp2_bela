<?php

class Lobby implements JsonSerializable
{

    protected $id;
    protected $broj_igraca;
    protected $imena_igraca;

    //fje:
    //dohvati sliku
    //

    function __construct($id)
    {
        $this->id = $id;
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT id, broj_igraca, imena_igraca FROM lobby WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit('PDO error ' . $e->getMessage());
        }

        $row = $st->fetch();

        if ($row === false)
            exit("trebali bi imat ovaj lobby vec alociran");
        $this->broj_igraca = $row['broj_igraca'];
        $this->imena_igraca = [];   //ne treba brijem
        $this->imena_igraca = json_decode($row['imena_igraca']);    //rezultat(array int)
    }

    function __set($prop, $val)
    {
        if (property_exists($this, $prop)) $this->$prop = $val;
    }

    public function jsonSerialize()
    {

        $vars = get_object_vars($this);
        return $vars;
    }

    function dodajIgraca()
    {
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

    static function isInLobby($username, $id)
    {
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


    public static function isAvailable($id)
    {
        //dohvati redak i ako postoji provjeri brojnost
        //mutex ?!
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT * FROM lobby WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit('PDO error ' . $e->getMessage());
        }

        $row = $st->fetch();

        if ($row === false)
            return false;
        if ($row['broj_igraca'] >= 4) return false;

        return true;
    }

    //dohvaca u db igra imena_igraca(tamo su uredeni po timovima)
    public static function dohvati_raspored_igraca($id)
    {
        try {
            $db = DB::getConnection();
            $st = $db->prepare('SELECT imena_igraca FROM games WHERE id=:id');
            $st->execute(array('id' => $id));
        } catch (PDOException $e) {
            exit("trebao bi postojati redak s ovim id-em");
        }

        $row = $st->fetch();
        if ($row === false)
            return null;
        else
            return json_decode($row['imena_igraca']);
    }

    public function getPublicGames($gameType)
    {

        try {
            $db = DB::getConnection();
            $st = $db->prepare("SELECT id FROM games WHERE game_type = :gameType");
            $st->execute(array('game_type' => $gameType));

            return $st->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            exit('PDO Error: ' . $e->getMessage());
        }

    }

}