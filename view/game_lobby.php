<?php require_once __DIR__ . '/_header_user.php'; ?>


<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../styles/all.css">
    <style>
        .container {
            top: 90px;
            height: 100%;
            width: 950px;
            height: 220px;
            display: inline;
            background-color: #228B22FF;
            border-radius: 10px;
        }

        .inner-container1 {
            display: inline-block;
            width: 450px;
            height: 200px;
            background-color: #006400;
            margin: 10px;
            text-align: center;
            border-radius: 10px;
        }

        .inner-container1:hover {
            background: #686803;
            transition: background-color 0.5s ease;
        }

        .inner-container2 {
            display: inline-block;
            width: 450px;
            height: 200px;
            background-color: #006400;
            margin: 10px;
            text-align: center;
            border-radius: 10px;
        }
        .inner-container2:hover {
            background: #650202;
            transition: background-color 0.5s ease;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="inner-container1" id="team1">
        <h1>tim 1</h1>
    </div>
    <div class="inner-container2" id="team2">
        <h1>tim 2</h1>
    </div>
</div>
</body>
</html>
