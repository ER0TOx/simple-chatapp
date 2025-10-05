<?php
    header('Content-Type: application/json');
    $roomid = isset($_POST['roomid']) ? $_POST['roomid'] : '';
    $lastid = isset($_POST['lastid']) ? $_POST['lastid'] : '';

    require_once 'database.php';

    $status = [
        'ok' => true,
        'message' => '',
        'name' => '',
        'data' => []
    ];

    try {

        $stmt = $db->prepare('SELECT * FROM chat INNER JOIN user ON chat.userid = user.userid WHERE chatroomid = :chatroomid AND chatid > :lastid;');
        $stmt->bindParam(':chatroomid', $roomid);
        $stmt->bindParam(':lastid', $lastid);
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