<?php require_once __DIR__ . '/_header_user.php'; ?>


<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles/lobby.css">
</head>
<body>
<div class="column" style="background-color: #228b22;">
    <button type="submit"
            onclick="window.location.href='login.php?rt=lobby/createGame';">napravi novu partiju</button>
    <br><br><br><br>
    <label style="color:white">unesi kod za pridruživanje</label><br><br>
    <input type="text"  id="id" name="id"><br><br>
    <button type="submit" name="join"
            onclick="window.location.href='login.php?rt=lobby/joinGameLobby';">Pridruži se!</button>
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