<!DOCTYPE html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bela</title>
    <style>
        .header {
            display: flex;
            padding: 20px;
            align-items: center;
            justify-content: space-between;
            background-color: transparent;
            padding: 20px;
            color: #fff;
        }

        .headline {
            font-size: 28px;
            margin-bottom: 10px;
            width: 50%;
        }

        .cta-button {
            padding: 10px 20px;
            background-color: #ff5500;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 18px;
            cursor: pointer;
        }

        .cta-button:hover {
            background-color: #ff7744;
        }
    </style>
</head>

<body>
<header class="header">
    <h1 class="headline">welcome <?php echo $_SESSION['username']; ?> !</h1>
    <button class="cta-button"
            onclick="window.location.href='login.php?rt=login/logout';">Logout</button>
</header>
</body>
</html>
<br>
