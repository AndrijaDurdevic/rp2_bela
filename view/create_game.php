<?php require_once __DIR__ . '/_header_user.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles/all.css">
</head>
<body>
<form method="post" action="index.php?rt=lobby/createGameLobby">
    <table>
        <tr>
            <td>
                <div class=container>
                    <p style="color: white; margin: auto 10px">ako tim izađe prije nego je protivnik došao<br><br>
                        do 501 broji se kao dupla pobjeda</p>
                    <p style="color: white; margin: auto 10px">
                        <input type="radio" id="dupla0" name="dupla" value="0" checked="checked">
                        <label for="dupla0">za jedan</label>
                        <input type="radio" id="dupla1" name="dupla" value="1">
                        <label for="dupla1">duplo</label>
                    </p>
                </div>
            </td>
            <td>
                <div class=container>
                    <p style="color: white; margin: auto 10px"> Hoće li partija biti javna ili privatna(samo preko
                        koda)</p>
                    <p style="color: white; margin: auto 10px">
                        <input type="radio" id="privatnost1" name="privatnost" value="1" checked="checked">
                        <label for="privatnost1">javna</label>

                        <input type="radio" id="privatnost0" name="privatnost" value="0">
                        <label for="privatnost0">privatna</label>
                    </p>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="container">
                    <p style="color: white; margin: auto 10px">
                        <label for="max_bodova">igra se do:</label>
                        <select id="max_bodova" name="max_bodova">
                            <option value="501">501</option>
                            <option value="701">701</option>
                            <option value="1001">1001</option>
                        </select>
                    </p>
                </div>
            </td>
            <td>
                <div class="container">
                    <p style="color: white; margin: auto 10px">
                        <label for="max_pobjeda">max pobjeda:</label>
                        <select id="max_pobjeda" name="max_pobjeda">
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                        </select>
                    </p>
                </div>
            </td>
        </tr>
    </table>
    <br><br>
    <input type="submit" value="Napravi!" name="napravi">
</form>
</body>
</html>

<?php require_once __DIR__ . '/_footer_user.php'; ?>
