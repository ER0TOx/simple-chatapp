<?php

    session_start();
    require_once "database.php";

    $style = "\"color: rgb(255, 65, 65);font-size: .75rem;\"";

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username)) {
        $_SESSION['error'] = "<p style=$style>Username is empty</p>";
        header("location: login.php");
        exit();
    }
    else if (empty($password)) {
        $_SESSION['error'] = "<p style=$style>Password is empty</p>";
        header("location: login.php");
        exit();
    }
    else{
        try {

            $stmt = $db->prepare("SELECT * FROM user WHERE username = :username");
            $stmt->bindParam(":username", $username);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                if ($row['username'] == $username) {
                    if (password_verify($password, $row['password'])) {

                        /* Save profile */
                        $_SESSION['username'] = $username;
                        $_SESSION['nickname'] = $row['nickname'];
                        $_SESSION['userid'] = $row['userid'];
                        $_SESSION['image'] = $row['image'];

                        header("location: index.php");
                        exit();
                    }
                    else {
                        $_SESSION['error'] = "<p style=$style>Invalid password</p>";
                        header("location: login.php");
                        exit();    
                    }
                }
                else {
                    $_SESSION['error'] = "<p style=$style>Invalid username</p>";
                    header("location: login.php");
                    exit();
                }
            }

        }
        catch (Exception $e) {
            die("ERROR: " . $e->getMessage());
        }
    }

?>