<?php

// Manualno inicijaliziramo bazu ako već nije.
require_once 'db.class.php';

$db = DB::getConnection();

$has_tables = false;

try
{
	$st = $db->prepare( 
		"SHOW TABLES LIKE: users"
	);

	$st->execute( array( 'tblname' => 'users' ) );
	if( $st->rowCount() > 0 )
		$has_tables = true;

	// $st->execute( array( 'tblname' => 'games' ) );
	// if( $st->rowCount() > 0 )
	// 	$has_tables = true;
}
catch( PDOException $e ) { exit( "PDO error [show tables]: " . $e->getMessage() ); }


if( $has_tables )
{
	exit( 'Tablice users / games već postoje. Obrišite ih pa probajte ponovno.' );
}


try
{
	$st = $db->prepare( 
		'CREATE TABLE IF NOT EXISTS users (' .
		'id int NOT NULL PRIMARY KEY AUTO_INCREMENT,' .
		'username varchar(50) NOT NULL,' .
		'password_hash varchar(255) NOT NULL,'.
		'email varchar(50) NOT NULL,' .
		'registration_sequence varchar(20) NOT NULL,' .
		'has_registered int)'
	);

	$st->execute();
}
catch( PDOException $e ) { exit( "PDO error [create users]: " . $e->getMessage() ); }

echo "Napravio tablicu users.<br />";

// try
// {
// 	$st = $db->prepare( 
// 		'CREATE TABLE IF NOT EXISTS games (' .
// 		'id_user int NOT NULL,' .
// 		'id_followed_user int NOT NULL)'
// 	);

// 	$st->execute();
// }
// catch( PDOException $e ) { exit( "PDO error [create dz2_follows]: " . $e->getMessage() ); }

// echo "Napravio tablicu dz2_follows.<br />";

// Ubaci neke korisnike unutra
try
{
	$st = $db->prepare( 'INSERT INTO users(username, password_hash, email, registration_sequence, has_registered) VALUES (:username, :password, \'a@b.com\', \'abc\', \'1\')' );

	$st->execute( array( 'username' => 'branac', 'password' => password_hash( 'tesla', PASSWORD_DEFAULT ) ) );
	$st->execute( array( 'username' => 'marko', 'password' => password_hash( 'lebron', PASSWORD_DEFAULT ) ) );
	$st->execute( array( 'username' => 'jaki', 'password' => password_hash( 'saozjaitko', PASSWORD_DEFAULT ) ) );
	$st->execute( array( 'username' => 'dras', 'password' => password_hash( 'gras', PASSWORD_DEFAULT ) ) );
}
catch( PDOException $e ) { exit( "PDO error [insert users]: " . $e->getMessage() ); }

echo "Ubacio u tablicu users.<br />";


?> 
