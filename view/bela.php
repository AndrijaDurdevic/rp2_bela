<?php require_once __DIR__ . '/_header_user.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <link rel="stylesheet" href="styles/bela.css">
</head>
<body>
<div class="scoreboard">
    <table id="score-table">
        <tr>
            <th>Mi</th>
            <th>Vi</th>
        </tr>
    </table>
</div>
<!-- Name boxes outside of the table -->
<div class="name-box">Player 1</div>
<div class="name-box">Player 2</div>
<div class="name-box">Player 3</div>
<div class="name-box">Player 4</div>

<div class="bela-table" id="table">
    <div class="player" id="ally-hand"></div>
    <div class="you" id="your-hand"></div>
    <div class="player" id="opponent1"></div>
    <div class="player" id="opponent2"></div>
</div>
<script src="JS/bela.js"></script>

</body>
</html>

<?php require_once __DIR__ . '/_footer_user.php'; ?>
