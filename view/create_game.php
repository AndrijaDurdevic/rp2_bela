<?php require_once __DIR__ . '/_header_user.php'; ?>


<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles/all.css">
</head>
<body>
<div class="container">
    <form>
        <table>
            <tr>
                <td>
                    <p>
                        <input type="radio" id="duplo" name="radio" value="1">
                        <label for="duplo">duplo</label>
                    </p>
                    <p>
                        <input type="radio" id="obicno" name="radio" value="0">
                        <label for="obicno">za jedan</label>
                    </p>
                </td>
                <td>
                    <p>
                        <input type="radio" id="javna" name="privatnost" value="javna">
                        <label for="javna">javna</label>
                    </p>
                    <p>
                        <input type="radio" id="privatna" name="privatnost" value="privatna">
                        <label for="privatna">privatna</label>
                    </p>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="dropdown">igra se do:</label>
                    <select id="max_bodovi" name="max_bodovi">
                        <option value="501">501</option>
                        <option value="701">701</option>
                        <option value="1001">1001</option>
                    </select>
                </td>
                <td>
                    <label for="dropdown">max pobjeda:</label>
                    <select id="max_pobjeda" name="max_bodovi">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                    </select>
                </td>
            </tr>
        </table>
        <button type="button" onclick="//funkcija">NAPRAVI!</button>
    </form>
</div>
</body>
</html>

<?php require_once __DIR__ . '/_footer_user.php'; ?>
