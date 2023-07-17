<?php require_once __DIR__ . '/_header_user.php'; ?>


    <!DOCTYPE html>
    <html>
    <head>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
        <link rel="stylesheet" href="styles/lobby.css">
    </head>
    <body>
    <table>
        <tr>
            <td>
                <div class="container">
                    <button type="submit"
                            onclick="window.location.href='index.php?rt=lobby/createGame';">napravi novu
                        partiju
                    </button>
                    <br><br><br><br>
                    <label style="color:white; margin: 10px" >unesi kod za pridruživanje</label><br><br>
                    <form method="post" action="index.php?rt=lobby/joinGameLobby">
                        <input type="text" name="id"><br><br>
                        <input type="submit" value="join" name="join">
                    </form>
                    <!-- <form method="POST" action="login?rt=lobby/joinGameLobby.php">
                        <input type="text"  id="id" name="id"><br><br>
                        <button type="submit" name="join"
                                onclick="window.location.href='index.php?rt=lobby/joinGameLobby';">Pridruži se!</button>
                    </form> -->
                </div>
            </td>
            <td>
                <div class="container">
                    <table id="public-partije">
                        <tr>
                            <th class="name">id igre</th>
                            <th class="players">broj igrača</th>
                        </tr>
                    </table>
                </div>
                <div class="container">
                    <button onclick="openEndGame()"></button>
                </div>
            </td>
        </tr>
    </table>
    <script src="JS/lobby.js"></script>
    </body>
    </html>

