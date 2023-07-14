<?php require_once __DIR__ . '/_header_user.php'; ?>


    <!DOCTYPE html>
    <html>
    <head>
        <link rel="stylesheet" href="styles/lobby.css">
    </head>
    <body>
    <table>
        <tr>
            <td>
                <div class="container">
                    <button type="submit"
                            onclick="window.location.href='login.php?rt=lobby/createGameLobby';">napravi novu
                        partiju
                    </button>
                    <br><br><br><br>
                    <label style="color:white">unesi kod za pridruživanje</label><br><br>
                    <form method="post" action="login.php?rt=lobby/joinGameLobby">
                        <input type="text" name="id"><br><br>
                        <input type="submit" value="join" name="join">
                    </form>
                    <!-- <form method="POST" action="login?rt=lobby/joinGameLobby.php">
                        <input type="text"  id="id" name="id"><br><br>
                        <button type="submit" name="join"
                                onclick="window.location.href='login.php?rt=lobby/joinGameLobby';">Pridruži se!</button>
                    </form> -->
                </div>
            </td>
            <td>
                <div class="container">
                    <table>
                        <tr>
                            <td class="name">id igre</td>
                            <td class="players">broj igrača</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>
    </body>
    </html>

<?php require_once __DIR__ . '/_footer_user.php'; ?>