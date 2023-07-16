<?php

require_once __DIR__ . '/../app/database/db.class.php';

require_once __DIR__ . '/user.class.php';
class belaService
{
	function getUserByUsername( $username )
	{
		try
		{
			$db = DB::getConnection();
			$st = $db->prepare( 'SELECT * FROM users WHERE username=:username' );
			$st->execute( array( 'username' => $username ) );
		}
		catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }

		$row = $st->fetch();
		if( $row === false )
			return null;
		else
			return $row;
	}

    function has_registered($username)
    {
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'SELECT has_registered FROM users WHERE username=:username' );
            $st->execute( array( 'username' => $username ) );
        }
        catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }

        $row = $st->fetch();
        if( $row === false )
            return null;
        else
            return $row['has_registered'];
    }

    function getRegSeqCount($sequence)
    {
        $db = DB::getConnection();

        try
        {
            $st = $db->prepare( 'SELECT * FROM users WHERE registration_sequence=:registration_sequence' );
            $st->execute( array( 'registration_sequence' => $sequence ) );
        }
        catch( PDOException $e ) { exit( 'Greška u bazi: ' . $e->getMessage() ); }

        $row = $st->fetch();
        return $st->rowCount();
    }

    function addUser($username, $password, $email, $reg_seq)
    {
        try
        {
            $db = DB::getConnection();
            $st = $db->prepare( 'INSERT INTO users(username, password_hash, email, registration_sequence, has_registered) VALUES (:username, :password_hash, :email, :reg_seq, 0)' );

            $st->execute( array( 'username' => $username, 'password_hash' => password_hash( $password, PASSWORD_DEFAULT ), 'email' => $email, 'reg_seq' => $reg_seq ) );
        }
        catch( PDOException $e ) { exit( "PDO error [insert users]: " . $e->getMessage() ); }
    }
	// function getUserByUsername( $username )
	// {
	// 	try
	// 	{
	// 		$db = DB::getConnection();
	// 		$st = $db->prepare( 'SELECT id, username, password_hash, inappropriate FROM imdb_users WHERE username=:username' );
	// 		$st->execute( array( 'username' => $username ) );
	// 	}
	// 	catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }

	// 	$row = $st->fetch();
	// 	if( $row === false )
	// 		return null;
	// 	else
	// 		return new User( $row['id'], $row['username'], $row['password_hash'], $row['inappropriate'] );
	// }

    function updateUserReg($sequence)
    {
        $db = DB::getConnection();

        try
        {
            $st = $db->prepare( 'UPDATE users SET has_registered=1 WHERE registration_sequence=:registration_sequence' );
            $st->execute( array( 'registration_sequence' => $sequence ) );
        }
        catch( PDOException $e ) { exit( 'Greška u bazi: ' . $e->getMessage() ); }
    }

    static function getPublicGames()
    {

        try {
            $db = DB::getConnection();
            $st = $db->prepare("SELECT id, imena_igraca FROM games WHERE game_type = :gameType");
            $st->execute(array('gameType' => 1));

            return $st->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            exit('PDO Error: ' . $e->getMessage());
        }
        $row = $st->fetch();
        if ($row === false)
            return null;
        else
            return json_decode($row['id']);

    }
}