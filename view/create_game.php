<?php require_once __DIR__ . '/_header_user.php'; ?>


<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles/all.css">
</head>
<body>
<div class="container">
    <form>
        <p>
            <input type="radio" id="duplo" name="radio" value="duplo">
            <label for="duplo">duplo</label>
        </p>
        <p>
            <input type="radio" id="obicno" name="radio" value="obicno">
            <label for="obicno">obicno</label>
        </p>

        <p>
            <label for="dropdown">igra se do:</label>
            <select id="max_bodovi" name="max_bodovi">
                <option value="501">501</option>
                <option value="701">701</option>
                <option value="1001">1001</option>
            </select>

            <label for="dropdown">max pobjeda:</label>
            <select id="max_pobjeda" name="max_bodovi">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
            </select>
        </p>

        <button type="button" onclick="//funkcija">NAPRAVI!</button>
    </form>
</div>
</body>
</html>
