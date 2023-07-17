<!DOCTYPE html>
<html>
<head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <link rel="stylesheet" href="styles/bela.css">
    <style>
        /* Additional CSS for textboxes and the div */
        .textbox {
            position: absolute;
            background-color: #fff;
            border-radius: 5px;
            border: 2px solid #000;
            font-size: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #000;
            width: 100px;
            height: 40px;
        }

        .textbox.top {
            left: 50%;
            top: 12%;
        }

        .textbox.right {
            top: 50%;
            right: 12%;
        }

        .textbox.left {
            top: 50%;
            left: 12%;
        }

        .textbox.bottom{
            bottom: 12%;
            left: 50%;
        }

        .custom-div {
            position: fixed;
            bottom: 2%;
            right: 2%;
            background-color: transparent;
            color: #fff;
            padding: 10px;
            border-radius: 5px;
            font-size: 16px;
        }
    </style>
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

<div class="bela-table" id="table">
    <div class="player" id="ally-hand"></div>
    <div class="you" id="your-hand"></div>
    <div class="player" id="opponent1"></div>
    <div class="player" id="opponent2"></div>
</div>

<!-- The textboxes -->
<div class="textbox top">Textbox 1</div>
<div class="textbox right">Textbox 2</div>
<div class="textbox bottom"><?php echo($_SESSION['username'])?></div>
<div class="textbox left">Textbox 4</div>

<!-- The custom div -->
<div class="custom-div">Custom Div</div>

<script src="JS/bela.js"></script>

</body>
</html>
