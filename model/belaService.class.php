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
			$st = $db->prepare( 'SELECT id, username, password_hash FROM users WHERE username=:username' );
			$st->execute( array( 'username' => $username ) );
		}
		catch( PDOException $e ) { exit( 'PDO error ' . $e->getMessage() ); }

		$row = $st->fetch();
		if( $row === false )
			return null;
		else
			return $row;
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
}