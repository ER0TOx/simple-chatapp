<?php
    header('Content-Type: application/json');
    session_start();

    $default_imgurl = 'https://plus.unsplash.com/premium_photo-1711987238385-fc2a6736fdb4?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8ZGVmYXVsdCUyMHByb2ZpbGV8ZW58MHx8MHx8fDA%3D';

    $nickname = isset($_POST['new_nickname']) ? trim($_POST['new_nickname']) : '';
    $imgurl = isset($_POST['new_imgurl']) ? trim($_POST['new_imgurl']) : '';

    if (empty($imgurl))
        $imgurl = $default_imgurl;
    
    $status = [
        'ok' => true,
        'message' => ''
    ];

    require_once 'database.php';

    if (empty($nickname)) {
        $status['ok'] = false;
        $status['message'] = 'Nickname is empty ';
    }
    else {
        try {
            
            $stmt = $db->prepare('UPDATE user SET nickname = :nickname, image = :image WHERE userid = :userid');
            $stmt->bindParam(':nickname', $nickname);
            $stmt->bindParam(':image', $imgurl);
            $stmt->bindParam(':userid', $_SESSION['userid']);
            $stmt->execute();

            $_SESSION['nickname'] = $nickname;
            $_SESSION['image'] = $imgurl;

            $status['message'] = 'Successfully changed!';
        }
        catch(Exception $e) {
            $status['ok'] = false;
            $status['message'] = $e->getMessage();
        }
    }


    echo json_encode($status);
?>