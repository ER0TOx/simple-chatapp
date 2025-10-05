<?php

    header('Content-Type: application/json');
    $roomid = isset($_GET['roomid']) ? $_GET['roomid'] : '';

    require_once 'database.php';

    $status = [
        'ok' => true,
        'message' => '',
        'name' => '',
        'data' => []
    ];

    try {

        $stmt = $db->prepare('SELECT * FROM chat INNER JOIN user ON chat.userid = user.userid WHERE chatroomid = :chatroomid ORDER BY chatid ASC');
        $stmt->bindParam(':chatroomid', $roomid);
        $stmt->execute();
        $status['data'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $status['message'] = 'Successfully';
    }
    catch(Exception $e) {
        $status['ok'] = false;
        $status['message'] = 'ERROR: '. $e->getMessage();
    }

    echo json_encode($status);
?>