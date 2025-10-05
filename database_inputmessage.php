<?php
    header('Content-Type: application/json');

    $roomid = $_POST['roomid'];
    $userid = $_POST['userid'];
    $msg = $_POST['msg'];

    require_once 'database.php';

    $status = [
        'ok' => true,
        'message' => ''
    ];

    try{
        $stmt = $db->prepare('INSERT INTO chat(chatroomid,userid,message) VALUES(:chatroomid,:userid,:message)');
        $stmt->bindParam(':chatroomid', $roomid);
        $stmt->bindParam(':userid', $userid);
        $stmt->bindParam(':message', $msg);
        $stmt->execute();

        $status['message'] = 'Successfully';
    }
    catch(Exception $e) {
        $status['ok'] = false;
        $status['message'] = 'ERROR: '. $e->getMessage();
    }

    echo json_encode($status);
?>