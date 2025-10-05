<?php
    header('Content-Type: application/json');
    
    require_once 'database.php';
    
    $query = isset($_POST['query']) ? trim($_POST['query']) : '' ;
    $searchstr = '%'. $query .'%';
    
    $stmt = $db->prepare('
        SELECT 
        c.*,
        COALESCE(COUNT(cm.userid), 0) AS user_count
        FROM chatroom c
        LEFT JOIN chatroom_members cm ON c.chatroomid = cm.chatroomid AND cm.status = \'active\'
        WHERE c.name LIKE :name
        GROUP BY c.chatroomid
        ORDER BY c.chatroomid DESC
    ');
    $stmt->bindParam(':name', $searchstr);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($result);
?>