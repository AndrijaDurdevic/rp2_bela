<?php

require_once __DIR__ . '/model/belaService.class.php';

session_start();

// fje koje pozivam --------------------------------------------------------------------------
function getRegSeqCount($sequence)
{
    $ls = new belaService();
    return $ls->getRegSeqCount($sequence);
}

function update($sequence)
{
    $ls = new belaService();
    $ls->updateUserReg($sequence);
}
//--------------------------------------------------------------------------------------------


// Ova skripta analizira $_GET['niz'] i u bazi postavlja has_registered=1 za onog korisnika koji ima taj niz.
// Jako je mala šansa da dvojica imaju isti.

if( !isset( $_GET['niz'] ) || !preg_match( '/^[a-z]{20}$/', $_GET['niz'] ) )
    exit( 'Nešto ne valja s nizom.' );

// Nađi korisnika s tim nizom u bazi
$count = getRegSeqCount($_GET['niz']);
if($count !== 1)
    exit( 'Taj registracijski niz ima ' . $count . 'korisnika, a treba biti točno 1 takav.' );
else
{
    // Sad znamo da je točno jedan takav. Postavi mu has_registered na 1.
    update($_GET['niz']);

    // Sve je uspjelo, zahvali mu na registraciji.
    $title = 'Information';
    require_once __DIR__ . '/view/register_success.php';
    exit();
}
