<?php
require_once __DIR__ . '/../model/belaService.class.php';

//ovo bi mozda trebalo nakrcat umjesto login.php
class LoginController
{

    public function logout()
    {
        session_unset();
        session_destroy();
        header( 'Location: login.php' );
        exit();
    }
    function index(){
        if(isset($_SESSION['username']))
        {
            $name = $_SESSION['username'];
            // $user = $ls->getUserByUsername($name);
            // $userId = $user->id;
            // $myQuacks = array();
            // $myQuacks = $ls->getAllQuacksByUser($userId);
            require_once __DIR__ . '/../view/lobby.php';
        }
    }
    function return(){
        if(isset($_SESSION['id'])) unset($_SESSION['id']);
        if(isset($_SESSION['username'])) unset($_SESSION['username']);
        require_once __DIR__ . '/../view/login_index.php';
    }
    public function signup()
    {
        $ls = new belaService();
        $title = 'Create account';
        if (!isset($_POST['username']) || !isset($_POST['password']) || !isset($_POST['email'])) {
            require_once __DIR__ . '/../view/registration_index.php';
        }
        else if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['email'])) {
            $error = 'Please enter your username, password and email.';
            require_once __DIR__ . '/../view/registration_index.php';
        }
        else if (!preg_match('/^[A-Za-z]{3,10}$/', $_POST['username'])) {
            $error = 'Username should be between 3 and 10 letters long.';
            require_once __DIR__ . '/../view/registration_index.php';
        }
        else if (strlen($_POST['password']) < 3) {
            $error = 'Password should be at least 3 characters long.';
            require_once __DIR__ . '/../view/registration_index.php';
        }
        else if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $error = 'Email address is not valid.';
            require_once __DIR__ . '/../view/registration_index.php';
        }
        else{
            if($ls->getUserByUsername($_POST['username'])){
                $error = 'Sorry, that username already exists. Please try with another one.';
                require_once __DIR__ . '/../view/registration_index.php';
            }
            else{
                // Dodaj novog korisnika u bazu. Prvo mu generiraj random string od 10 znakova za registracijski link.
                $reg_seq = '';
                for( $i = 0; $i < 20; ++$i )
                    $reg_seq .= chr( rand(0, 25) + ord( 'a' ) ); // Zalijepi slučajno odabrano slovo

                $ls->addUser($_POST['username'], $_POST['password'], $_POST['email'], $reg_seq);

                // Sad mu još pošalji mail
                $to       = $_POST['email'];
                $subject  = 'Registration mail';
                $message  = 'Dear ' . $_POST['username'] . "!\nClick on this link to finish your registration process: ";
                $message .= 'http://' . $_SERVER['SERVER_NAME'] . htmlentities(dirname($_SERVER['PHP_SELF'])) . '/register.php?niz=' . $reg_seq . "\n";
                $headers  = 'From: rp2@studenti.math.hr' . "\r\n" .
                    'Reply-To: rp2@studenti.math.hr' . "\r\n" .
                    'X-Mailer: PHP/' . phpversion();

                $isOK = mail($to, $subject, $message, $headers);

                if (!$isOK)
                    exit('Error: couldn\'t send email. (Run on rp2 server.)');

                $message = 'We have sent a verification email to ' . $_POST['email'] . '. Check the email to finish your registration.';
                require_once __DIR__ . '/../view/login_index.php';
            }
        }
    }

};
