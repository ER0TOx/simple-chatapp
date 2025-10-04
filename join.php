<?php

    session_start();

    if (!isset($_SESSION['username'])) {
        header('location: signup.php');
        exit();
    }

    require_once "database.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Chatapp</title>
    <link rel="stylesheet" href="style/landscape.css">
    <link rel="stylesheet" href="style/form.css">
</head>
<body>
    
    <div class="navbar-group">
        <div class="navbar-title">Simple Chatapp</div>
        <ul class="navbar-list">
            <li>
                <a href="index.php">Home</a>
            </li>
            <li>
                <a href="create.php">Create</a>
            </li>
            <li>
                <a href="#">Join</a>
            </li>
            <li>
                <button id="change-theme"><ion-icon name="sunny"></ion-icon></button>
            </li>
        </ul>
        <div class="navbar-sign">
            <a href="signup.php">Sign Up</a>
        </div>
    </div>

    <div class="header-group">
        <div class="header-head">Direct Join</div>
        <div class="header-article">Direct join with chatroom name and password (Optional)</div>
    </div>

    <div class="create-chatroom">
        <form action="database_join.php" method="post">
            <div class="create-input">
                <input type="text" name="chatroom-name" placeholder="Name" required>
            </div>
            <div class="create-input">
                <input type="password" name="chatroom-password" placeholder="Password">
            </div>
            <div class="create-input create-submit blue">
                <input type="submit" value="Join" name="chatroom-submit" id="chatroom-submit" class="blue">
            </div>
        </form>

        <div class="alert">
            <?php
                if (isset($_SESSION['error'])) {
                    echo "<p>". $_SESSION['error'] ."</p>";
                    unset($_SESSION['error']);
                }
            ?>
        </div>
    </div>

    <script src="js/navbar.js"></script>
    <script src="js/theme-load.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>