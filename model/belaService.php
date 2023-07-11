<?php

require_once __DIR__ . '/../app/database/db.class.php';

class belaService
{
    function getAllUsers( )
    {
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT id, username, password_hash FROM dz2_users' );
            $st->execute();
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }

        $arr = array();
        while( $row = $st->fetch() )
        {
            $arr[] = new User( $row['id'], $row['username'], $row['password_hash'] );
            echo '<ul style="list-style-type:none;">';
        }
        return $arr;
    }
}