<?php
    session_start();
    header('Content-Type: application/json');

    require_once "database.php";

    try {
        $chatid = isset($_POST['chatid']) ? intval($_POST['chatid']) : 0;
        $userid = isset($_POST['userid']) ? intval($_POST['userid']) : 0;

        if ($chatid == 0 || $userid == 0) {
            echo json_encode(['ok' => false, 'message' => 'Invalid chat ID or user ID']);
            exit();
        }

        // Verify that the message belongs to the user
        $stmt = $db->prepare('SELECT userid FROM chat WHERE chatid = :chatid');
        $stmt->bindParam(':chatid', $chatid);
        $stmt->execute();
        $message = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$message || $message['userid'] != $userid) {
            echo json_encode(['ok' => false, 'message' => 'Unauthorized or message not found']);
            exit();
        }

        // Delete the message
        $stmt = $db->prepare('DELETE FROM chat WHERE chatid = :chatid');
        $stmt->bindParam(':chatid', $chatid);
        $stmt->execute();

        echo json_encode(['ok' => true, 'message' => 'Message deleted successfully']);
    } catch (Exception $e) {
        echo json_encode(['ok' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
?>