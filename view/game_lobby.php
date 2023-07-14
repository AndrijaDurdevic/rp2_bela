<?php require_once __DIR__ . '/_header_user.php'; ?>



<!DOCTYPE html>
<html>
<head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js">  </script>
    <link rel="stylesheet" href="styles/game_lobby.css">
</head>
<body>
<script src="JS/game_lobby.js"></script>
<p>
    <?php echo $_SESSION['id'];?>
</p>
<table>
    <td>
        <div class="container">
<<<<<<< HEAD
            <div class="inner-container1" id="team1" onclick="joinTeam0())">
=======
            <div class="inner-container1" id="team1" onclick="sendData('team2')">
>>>>>>> b2a0aa140a37665c85c22ccf1d1bbcd5729c44cc
                <h1>tim 1</h1>
            </div>
        </div>
    </td>
    <td>
        <div class="container">
<<<<<<< HEAD
            <div class="inner-container2" id="team2" onclick="joinTeam1())">
=======
            <div class="inner-container2" id="team2" onclick="sendData('team2')">
>>>>>>> b2a0aa140a37665c85c22ccf1d1bbcd5729c44cc
                <h1>tim 2</h1>
            </div>
        </div>
    </td>
</table>
</body>
</html>

<?php require_once __DIR__ . '/_footer_user.php'; ?>
