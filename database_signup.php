<?php

    session_start();
    require_once "database.php";

    $style = "\"color: rgb(255, 65, 65);font-size: .75rem;\"";
    $default_image_url = "https://images.unsplash.com/photo-1663465374413-83cba00bff6f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8cXVlc3Rpb24lMjBtYXJrfGVufDB8fDB8fHww";

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username)) {
        $_SESSION['error'] = "<p style=$style>Username is empty</p>";
        header("location: signup.php");
        exit();
    }
    else if (empty($password)) {
        $_SESSION['error'] = "<p style=$style>Password is empty</p>";
        header("location: signup.php");
        exit();
    }
    else {

        try {
            $check = $db->prepare("SELECT * FROM user WHERE username = :username");
            $check->bindParam(":username", $username);
            $check->execute();
            $row = $check->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $_SESSION['error'] = "<p style=$style>This username is already exists</p>";
                header("location: signup.php");
                exit();
            }

            $pwh = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO user(username,nickname,password,image) VALUES(:username,:username,:password,:image)");
            $stmt->bindParam(":username", $username);
            $stmt->bindParam(":password", $pwh);
            $stmt->bindParam(":image", $default_image_url);
            $stmt->execute();

            $check->execute();
            $row = $check->fetch(PDO::FETCH_ASSOC);

            /* Save profile */
            $_SESSION['username'] = $row['username'];
            $_SESSION['nickname'] = $row['nickname'];
            $_SESSION['userid'] = $row['userid'];
            $_SESSION['image'] = $row['image'];

            unset($_SESSION['error']);
            header("location: index.php");
            exit();
        }
        catch(Exception $e) {
            die("ERROR: " . $e->getMessage());
        }

    }

?>