<?php
    header('Content-Type: application/json');
    require_once 'database.php';

    $roomid = isset($_POST['roomid']) ? $_POST['roomid'] : '';
    $userid = isset($_POST['userid']) ? $_POST['userid'] : '';
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    $sendback = [
        'ok' => true,
        'message' => '',
        'data' => []
    ];
    
    try {

        if ($action == 'load') {

            $stmt = $db->prepare('
                SELECT
                user.userid,
                user.username,
                user.nickname,
                user.image AS userimage,
                
                chatroom.chatroomid,
                chatroom.image AS roomimage,
                chatroom.maximum,

                chatroom_members.* 
                FROM chatroom_members
                INNER JOIN user ON chatroom_members.userid = user.userid
                INNER JOIN chatroom ON chatroom_members.chatroomid = chatroom.chatroomid
                WHERE chatroom_members.chatroomid = :chatroomid AND chatroom_members.status = \'active\'
            ');
            $stmt->bindParam(':chatroomid', $roomid);
            $stmt->execute();
            $sendback['data'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $sendback['message'] = 'Load successfully';
            
        }
        else if ($action == 'active') {
            $stmt = $db->prepare('SELECT * FROM chatroom_members WHERE userid = :userid AND chatroomid = :chatroomid');
            $stmt->bindParam(':userid', $userid);
            $stmt->bindParam(':chatroomid', $roomid);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) { /* UPDATE */
                $stmt = $db->prepare('UPDATE chatroom_members SET status = \'active\' WHERE userid = :userid AND chatroomid = :chatroomid');
                $stmt->bindParam(':userid', $userid);
                $stmt->bindParam(':chatroomid', $roomid);
                $stmt->execute();
                $sendback['message'] = 'UPDATE success';
            }
            else { /* INSERT */
                $stmt = $db->prepare('INSERT INTO chatroom_members(chatroomid,userid,status) VALUES(:chatroomid,:userid,\'active\')');
                $stmt->bindParam(':userid', $userid);
                $stmt->bindParam(':chatroomid', $roomid);
                $stmt->execute();
                $sendback['message'] = 'INSERT success';
            }
        }
        else if ($action == 'left') {
            $stmt = $db->prepare('UPDATE chatroom_members SET status = \'left\' WHERE userid = :userid');
            $stmt->bindParam(':userid', $userid);
            $stmt->execute();
            $sendback['message'] = 'Left successfully';
        }
        else
            $sendback['message'] = 'None';
    }
    catch(Exception $e) {
        $sendback['ok'] = false;
        $sendback['message'] = 'ERROR: '. $e->getMessage();
    }

    echo json_encode($sendback);
?>