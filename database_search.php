<?php
    header('Content-Type: application/json');
    
    require_once 'database.php';
    
    $query = isset($_POST['query']) ? trim($_POST['query']) : '' ;
    $searchstr = '%'. $query .'%';
    
    $stmt = $db->prepare('SELECT * FROM chatroom WHERE name LIKE :name');
    $stmt->bindParam(':name', $searchstr);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($result);
?>