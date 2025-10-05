<?
    header('Content-Type: application/json');

    require_once 'database.php';

    $roomid = isset($_GET['roomid']) ? $_GET['roomid'] : '';

    $stmt = $db->prepare('SELECT chatroomid,COUNT(userid) AS count FROM chatroom_members GROUP BY chatroomid WHERE chatroomid = :chatroomid');
    $stmt->bindParam(':chatroomid', $roomid);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode($row);
?>