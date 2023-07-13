<?php require_once __DIR__ . '/_header_user.php'; ?>


<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="/styles/all.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #006400;
            box-sizing: border-box;
        }


        .column {
            float: left;
            width: 50%;
            padding: 10px;
            text-align: center;
        }

        input[type="text"] {
            width: 50%;
            padding: 5px;
            margin-bottom: 10px;
            border-radius: 20%;
            background-color: #006400;
            color: white;
        }

        table {
            width: 100%;
            border: 1px solid black;
            color: white;
        }

        .name {
            width: 70%;
            border: 1px solid black;
        }

        .players {
            width: 30%;
            border: 1px solid black;
        }
    </style>
</head>
<body>
<div class="column" style="background-color: #228b22;">
    <button type="submit" name="napraviNovu"
            onclick="window.location.href='login.php?rt=lobby/createGame';">napravi novu partiju</button>
    <br><br><br><br>
    <label for="kod" style="color:white">unesi kod za pridruživanje</label><br><br>
    <input type="text"  id="id" name="id"><br><br>
    <button type="submit" name="join"
            onclick="window.location.href='login.php?rt=lobby/joinGame';">Pridruži se!</button>
</div>
<div class="column">
    <table>
        <tr>
        <td class="name">ime igre</td>
        <td class="players">broj igrača</td>
        </tr>
    </table>
</div>
</body>
</html>