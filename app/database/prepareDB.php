<?php

// Manualno inicijaliziramo bazu ako već nije.
require_once 'db.class.php';

$db = DB::getConnection();

$has_tables = false;

try
{
	$st = $db->prepare( 
		"SHOW TABLES LIKE :tblname"
	);

	$st->execute( array( 'tblname' => 'users' ) );
	if( $st->rowCount() > 0 )
		$has_tables = true;

	$st->execute( array( 'tblname' => 'games' ) );
	if( $st->rowCount() > 0 )
		$has_tables = true;

	$st->execute( array( 'tblname' => 'lobby' ) );
	if( $st->rowCount() > 0 )
		$has_tables = true;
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

try
{
	//skoro sve su ajaxirane strukture
	//koj je zapravo red velicine tih struktura? moze se izracunat
	//treba pamtiti tri vrste bodova: u igri, u partiji, u djeljenju(zadnje se posebno drzi jer se moze past)
	//maksimalno se jedna partija odvija u nekom trenu u nekoj igri pa drzat na jednom mjestu
	//NEDOSTAJU: do kolko pobjeda se igra, do kolko se partija igra(sve iz postavki!!)
	$st = $db->prepare( 
		'CREATE TABLE IF NOT EXISTS games (' .
		'id int PRIMARY KEY,' .
		'faza int,' .
		'game_type int,' .
		'dupla int,' .
		'max_bodova int,' .
		'max_pobjeda int,' .
		'na_potezu int NOT NULL,' .
		'mjesa int NOT NULL,' .
		'auzmes int NOT NULL,' .
		'adut varchar(1) NOT NULL,' .
		'imena_igraca varchar(1000) NOT NULL,' .
		'rezultat_igre varchar(500) NOT NULL,' .
		'rezultat_partije varchar(500) NOT NULL,' .
		'rezultat_djeljenja varchar(500) NOT NULL,' .
		'zvanja varchar(500) NOT NULL,' .
		'karte_na_stolu varchar(500) NOT NULL,' .
		'karte_0 varchar(5000) NOT NULL,' .
		'karte_1 varchar(500) NOT NULL,' .
		'karte_2 varchar(500) NOT NULL,' .
		'karte_3 varchar(500) NOT NULL,'.
        'auzmis int NOT NULL,' .
        'igrac_koji_je_zvao int NOT NOT)'
	);
	//vidi kak se koristi i jel ima smisla izvadit na_potezu
	//javno stanje ima atribute:
		//string[4] imena
		//int mjesa
		//int[2] zvanja

	$st->execute();
}
catch( PDOException $e ) { exit( "PDO error [create games]: " . $e->getMessage() ); }

echo "Napravio tablicu games.<br />";


try
{
	$st = $db->prepare( 
		'CREATE TABLE IF NOT EXISTS lobby (' .
		'id int NOT NULL PRIMARY KEY AUTO_INCREMENT,' .
		'broj_igraca int,' .
		'imena_igraca varchar(1000) NOT NULL)'
	);

	$st->execute();
}
catch( PDOException $e ) { exit( "PDO error [create lobby]: " . $e->getMessage() ); }

echo "Napravio tablicu lobby.<br />";


// Ubaci neke korisnike unutra
try
{
	$st = $db->prepare( 'INSERT INTO users(username, password_hash, email, registration_sequence, has_registered) VALUES (:username, :password, \'a@b.com\', \'abc\', \'1\')' );

	$st->execute( array( 'username' => 'branac', 'password' => password_hash( 'tesla', PASSWORD_DEFAULT ) ) );
	$st->execute( array( 'username' => 'marko', 'password' => password_hash( 'lebron', PASSWORD_DEFAULT ) ) );
	$st->execute( array( 'username' => 'jaki', 'password' => password_hash( 'zdarki', PASSWORD_DEFAULT ) ) );
	$st->execute( array( 'username' => 'dras', 'password' => password_hash( 'gras', PASSWORD_DEFAULT ) ) );
	$st->execute( array( 'username' => 'frle', 'password' => password_hash( 'frle', PASSWORD_DEFAULT ) ) );
	$st->execute( array( 'username' => 'duda', 'password' => password_hash( 'duda', PASSWORD_DEFAULT ) ) );
}
catch( PDOException $e ) { exit( "PDO error [insert users]: " . $e->getMessage() ); }

echo "Ubacio u tablicu users.<br />";




// // Ubaci neke followere unutra (ovo nije baš pametno ovako raditi, preko hardcodiranih id-eva usera)
// try
// {
// 	$st = $db->prepare( 'INSERT INTO dz2_follows(id_user, id_followed_user) VALUES (:id1, :id2)' );

// 	$st->execute( array( 'id1' => '1', 'id2' => '2' ) ); // elon -> KingJames
// 	$st->execute( array( 'id1' => '2', 'id2' => '1' ) ); // KingJames -> elon
// 	$st->execute( array( 'id1' => '3', 'id2' => '1' ) ); // StephenCurry30 -> elon
//  	$st->execute( array( 'id1' => '1', 'id2' => '4' ) ); // elon -> billgates
// 	$st->execute( array( 'id1' => '4', 'id2' => '1' ) ); // billgates -> elon
// }
// catch( PDOException $e ) { exit( "PDO error [dz2_follows]: " . $e->getMessage() ); }

// echo "Ubacio u tablicu dz2_follows.<br />";
