<?php

    session_start();
    require_once "database.php";

    $image_default = 'https://plus.unsplash.com/premium_photo-1720032304972-1f1142e73253?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y2hhdCUyMGFwcHxlbnwwfHwwfHx8MA%3D%3D';

    $name = $_POST['chatroom-name'] ?? '';
    $ispublic = $_POST['access'] ?? '';
    $password = $_POST['chatroom-password'] ?? '';
    $image = $_POST['chatroom-image-url'] ?? $image_default;
    $max = $_POST['chatroom-max'] ?? '';
    $desc = $_POST['chatroom-desc'] ?? '';

    if ($ispublic == 'public')
        $ispublic = 1;
    else
        $ispublic = 0;

    if (empty($name)) {
        $_SESSION['error'] = 'Name is empty';
        header('location: create.php');
        exit();
    }
    else if (!$ispublic && empty($password)) {
        $_SESSION['error'] = 'Password is empty';
        header('location: create.php');
        exit();
    }
    else if (empty($max)) {
        $_SESSION['error'] = 'Maximum is empty';
        header('location: create.php');
        exit();
    }
    else {

        try {
            $check = $db->prepare('SELECT * FROM chatroom WHERE name = :name');
            $check->bindParam(':name', $name);
            $check->execute();
            $row = $check->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $_SESSION['error'] = 'This chatroom name is already used';
                header('location: create.php');
                exit();
            }

            $chatroom = $db->prepare('INSERT INTO chatroom(ownerid,name,maximum,public,password,image,description) VALUES(:ownerid,:name,:maximum,:public,:password,:image,:description)');
            $chatroom->bindParam(':ownerid', $_SESSION['userid']);
            $chatroom->bindParam(':name', $name);
            $chatroom->bindParam(':maximum', $max);
            $chatroom->bindParam(':public', $ispublic);
            $chatroom->bindParam(':password', $password);
            $chatroom->bindParam(':image', $image);
            $chatroom->bindParam(':description', $desc);
            $chatroom->execute();
            
            unset($_SESSION['error']);
            header('location: index.php');
            exit();

        }
        catch(Exception $e) {
            die('ERROR: ' . $e->getMessage());
        }

    }

?>