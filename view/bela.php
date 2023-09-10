<?php require_once __DIR__ . '/_header_user.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <link rel="stylesheet" href="styles/bela.css">
</head>
<body id="body">
<div class="scoreboard">
    <table id="score-table">
        <tr>
            <th>Mi</th>
            <th>Vi</th>
        </tr>
        <tr>
            <td id="mi">0</td>
            <td id="vi">0</td>
        </tr>
    </table>
    <table id="DEBUG-table"></table>
</div>

<div class="bela-table" id="table">
    <div class="player" id="ally-hand"></div>
    <div class="player" id="opponent1"></div>
    <div class="player" id="opponent2"></div>
    <div class="you" id="your-hand"></div>
    <div class="karte-na-stolu" id="karte-na-stolu">
        <table>
            <tbody>
            <tr>
                <td></td>
                <td id="top"></td>
                <td></td>
            </tr>
            <tr>
                <td id="left"></td>
                <td></td>
                <td id="right"></td>
            </tr>
            <tr>
                <td></td>
                <td id="bot"></td>
                <td></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>

<div id="top-adut" class="top-adut">
    <div class="textbox top" id="ally-name"></div>
</div>
<div id="left-adut" class="left-adut">
    <div class="textbox right" id="enemy-rt"></div>
</div>
<div id="right-adut" class="right-adut">
    <div class="textbox bottom" id="you"><?php echo($_SESSION['username']) ?></div>
</div>
<div id="bot-adut" class="bot-adut">
    <div class="textbox left" id="enemy-lt"></div>
</div>


<div class="auzmis-button" id="auzmis">
    <button>auzmis</button>
</div>

<div class="custom-div" id="adut-box"></div>

<script src="JS/bela.js"></script>

</body>
</html>

<?php require_once __DIR__ . '/_footer_user.php'; ?>

