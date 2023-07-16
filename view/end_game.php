<?php require_once __DIR__ . '/_header_user.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Transparent Background with Textboxes</title>
    <style>
        body {
            /* Set the background color with transparency */
            background-color: rgba(0, 0, 0, 0.5); /* 0.5 means 50% transparency */
            margin: 0;
            height: 100vh; /* Make sure the body takes the full viewport height */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.8); /* 0.8 means 80% transparency */
            padding: 20px;
            border-radius: 10px;
        }

        .textbox {
            width: 200px;
            padding: 10px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
    </style>
</head>
<body>
<div class="container">
    <input type="text" class="textbox" placeholder="Textbox 1">
    <p>
        jakov
    </p>
    <input type="text" class="textbox" placeholder="Textbox 2">
    <p>car</p>
</div>
</body>
</html>

<?php require_once __DIR__ . '/_footer_user.php'; ?>
