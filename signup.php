<?php

    session_start();
    require_once "database.php";

    unset($_SESSION['username']);
    unset($_SESSION['nickname']);
    unset($_SESSION['userid']);
    unset($_SESSION['image']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Chatapp</title>
    <link rel="stylesheet" href="style/register.css">
</head>
<body>
    
    <div class="signup-group">
        <div class="header">Sign up</div>
        <form action="database_signup.php" method="post">
            <div class="signup-form-input">
                <input type="text" name="username" id="username" placeholder="Username" required>
                <ion-icon name="person-circle"></ion-icon>
            </div>
            <div class="signup-form-input">
                <input type="password" name="password" id="password" placeholder="Password" required>  
                <ion-icon name="key"></ion-icon>  
            </div>
            <div class="signup-remember">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember me</label>
            </div>

            <!-- Notification -->
            <?php if (isset($_SESSION['error'])) { ?>
                <div class="notify">
                    <?php
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                    ?>
                    
                </div>
            <?php } ?>

            <div class="signup-form-input-submit">
                <span class="signup-input-submit">
                    <input type="submit" value="Create an account" id="submit">
                </span>
            </div>
        </form>
        <div class="goto-login">
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>

    <script src="js/theme-load-regis.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>