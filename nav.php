<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigasi</title>
    <style>
        body{
            margin: 0;
            font-family: Arial;
            background: white;
        }
        .nav{
            background: #333;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #444;
        }
        .logo{
            color: white;
            font-size: 22px;
            font-weight: bold;
        }
        .menu{
            display: flex;
            gap: 15px;
        }
        .menu a{
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 3px;
        }
        .menu a:hover{
            background: #444;
        }
        .logout{
            background: #dc3545;
        }
    </style>
</head>
<body>
    <div class="nav">
        <div class="logo"><a href="index.php" style="color: white; text-decoration: none;">TodoList</a></div>
        <div class="menu">
            <a href="profil.php">Profil</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>
</body>
</html>