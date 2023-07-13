<?php require_once __DIR__ . '/_header_user.php'; ?>


<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #006400;
        }

        * {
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

        button {
            width: 50%%;
            padding: 10px;
            background-color: #006400;
            color: white;
            border: none;
            cursor: pointer;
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
    <?php
    if (array_key_exists('napraviNovu', $_POST)) {
        napraviNovuIgru();
        function napraviNovuIgru()
        {
            header('Location: view/create_game.php');
        }
    }
    ?>
    <form method="post" action="login.php">
        <button type="submit" name="napraviNovu">napravi novu partiju</button>
        <br><br><br><br>
        <label for="kod" style="color:white">unesi kod za pridruživanje</label><br><br>
        <input type="text"><br><br>
        <button type="submit">Pridruži se!</button>
    </form>
</div>
<div class="column">
    <table>
        <th>
        <td class="name">ime igre</td>
        <td class="players">broj igrača</td>
        </th>
    </table>
</div>
</body>
</html>