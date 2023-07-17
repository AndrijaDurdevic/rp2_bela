<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bela</title>
    <link rel="stylesheet" href="styles/_header_user.css">
</head>

<body>
<footer class="footer1">
    <button onclick="izadiULobby()">Natrag</button>
</footer>
<script>
    function izadiULobby() {
        window.location.href = 'index.php?rt=lobby/natrag';
        $.ajax({
            url: "index.php?rt=game/izadiIzPartije",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                //pickAdut();
                console.log(response.object);
            }
        })
    }
</script>
</body>
</html>
<br>