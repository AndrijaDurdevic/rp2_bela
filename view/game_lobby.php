<?php require_once __DIR__ . '/_header_user.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <link rel="stylesheet" href="styles/game_lobby.css">
</head>
<body>
<p>
    kod za pridruživanje: <?php echo $_SESSION['id'];?>
</p>
<table>
    <td>
        <div class="container">
            <div class="inner-container1" id="team1" onclick="pickedTeam(team1)">
                <h1>tim 1</h1>
            </div>
        </div>
    </td>
    <td>
        <div class="container">
            <div class="inner-container2" id="team2" onclick="pickedTeam(team2)">
                <h1>tim 2</h1>
            </div>
        </div>
    </td>
    <td>
        <button onclick="otvoriBelaHtml()">zapocni igru</button>
    </td>
</table>
<script src="JS/game_lobby.js"></script>
</body>
</html>

<?php require_once __DIR__ . '/_footer_user.php'; ?>
