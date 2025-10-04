<?php

    session_start();
    require_once 'database.php';

    $name = trim($_POST['chatroom-name'] ?? '');
    $password = $_POST['chatroom-password'];

    if (empty($name)) {
        $_SESSION['error'] = 'Name is empty';
        header('location: join.php');
        exit();
    }
    else {

        try {

            $check = $db->prepare('SELECT * FROM chatroom WHERE name = :name');
            $check->bindParam(':name', $name);
            $check->execute();
            $row = $check->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                if ($row['public']) {
                    /* Something here */
                    header('location: chatroom.php?id='. $row['chatroomid']);
                    exit();
                }

                if (empty($password)) {
                    $_SESSION['error'] = 'Password is empty';
                    header('location: join.php');
                    exit();
                }

                /* if (password_verify($password, $row['password'])) { */
                if ($password === $row['password']) {
                    /* Something here */
                    header('location: chatroom.php?id='. $row['chatroomid']);
                    exit();
                }
                else {
                    $_SESSION['error'] = 'Password is invalid';
                    header('location: join.php');
                    exit();
                }
                
            }
            else {  
                $_SESSION['error'] = 'This room is not exists';
                header('location: join.php');
                exit();
            }

        }
        catch(Exception $e) {
            die('ERROR: ' . $e->getMessage());
        }

    }

?>