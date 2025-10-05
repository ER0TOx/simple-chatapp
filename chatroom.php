<!-- <?php

    session_start();

    if (!isset($_SESSION['userid'])) {
        header('location: signup.php');
        exit();
    }
    
    $roomid = isset($_GET['id']) ? intval($_GET['id']) : 0 ;
    $userid = isset($_SESSION['userid']) ? intval($_SESSION['userid']) : 0;

    if ($roomid == 0 || $userid == 0) {
        header('location: index.php');
        exit();
    }

    require_once "database.php";

    try{
        $stmt = $db->prepare('SELECT * FROM chatroom WHERE chatroomid = :roomid');
        $stmt->bindParam(':roomid', $roomid);
        $stmt->execute();

        $room_data = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    catch (Exception $e) {
        die('ERROR: '. $e->getMessage());
    }


?> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Chatapp</title>
    <link rel="stylesheet" href="style/chatroom.css">
</head>
<body>
    
    <div class="chatroom">
        <div class="user-group">
            
            <div class="user-status">
                <p><?php echo '.../'. $room_data['maximum']; ?></p>
            </div>
            <hr>
            <div class="user owner">
                <span class="profile"></span>
                <span class="username">Exma</span>
                <span class="owner-tag">(Owner)</span>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">XYJoy</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">Jojo</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">Sigma</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">GOD</div>
            </div>

        </div>
        <div class="chat-group">
            <div class="title">
                
                <a href="index.php" id="leave">Leave</a>
                <div class="chatroom-name">
                    <?php echo '#'. $roomid . ' '. $room_data['name']; ?>
                </div>

            </div>
            <div class="message-group">

                
                
                <!-- 
                <div class="message-box left">
                    <span class="username-message">XYJoy</span>
                    <span class="message">Hello world</span>
                    <span class="time">12:30</span>
                </div>
            
                <div class="message-box right">
                    <span class="username-message">Exma</span>
                    <span class="message">Lorem ipsum dolor sit amet.</span>
                    <span class="time">12:35</span>
                </div>

                <div class="message-box middle">
                    <span class="message-mid">GOD has joined the server</span>
                    <span class="time">12:38</span>
                </div> 
                -->
                
                <!-- AI TOOLS -->
                 <div id="tools-popup">
                    <button id="auto-chat">Autocomplete</button>
                    <button id="summarize">Summarize</button>
                 </div>

            </div>
            <div class="chat-input">

                <div id="tools">
                    <ion-icon name="sparkles"></ion-icon>
                </div>
                <input type="text" placeholder="Message" id="input-message">

            </div>
        </div>
    </div>

    <script>
        const message = document.getElementById('input-message');

        function DBmessage(value) {
            const fdata = new FormData();
            const roomid = <?php echo $roomid; ?>;
            const userid = <?php echo $userid; ?>;

            fdata.append('roomid', roomid);
            fdata.append('userid', userid);
            fdata.append('msg', value);

            fetch('database_inputmessage.php', {
                method: 'POST',
                body: fdata
            })
            .catch(error => {
                console.log(error);
            });
        }

        message.addEventListener('keyup', e => {
            if (e.key === 'Enter' && message.value.length > 0) {
                DBmessage(message.value);
                message.value = '';
            }
        });

        function addMessage(msg, name, time, align) {
            const messageGroup = document.querySelector('.message-group');
    
            const msgbox = document.createElement('div');
            msgbox.classList.add('message-box');
            msgbox.classList.add(align);
            
            if (align !== 'middle') {
                const usermsg = document.createElement('span');
                usermsg.classList.add('username-message');
                usermsg.innerText = name;
                msgbox.appendChild(usermsg);
            }
            
            const message = document.createElement('span');
            message.classList.add('message');
            message.innerText = msg;
            msgbox.appendChild(message);
            
            const msgtime = document.createElement('span');
            msgtime.classList.add('time');
            msgtime.innerText = time;
            msgbox.appendChild(msgtime);

            messageGroup.appendChild(msgbox);
            
            messageGroup.scrollTop = messageGroup.scrollHeight;
        }

        let lastid = 0;
        function loadMessage() {
            const fdata = new FormData();
            fdata.append('roomid', <?php echo $roomid; ?>);
            fdata.append('lastid', lastid);

            fetch('database_loadmessage.php', {
                method: 'POST',
                body: fdata
            })
            .then(response => response.json())
            .then(data => {

                if (data.ok && data.data.length > 0) {
                    data.data.forEach(item => {

                        if (item['userid'] == <?php echo $userid; ?>) {
                            addMessage(item['message'], item['nickname'], item['chated_at'], 'right');
                        }
                        else {
                            addMessage(item['message'], item['nickname'], item['chated_at'], 'left');
                        }

                        if (item['chatid'] > lastid) {
                            lastid = item['chatid'];
                        }
                    });
                }

            })
            .catch(error => {
                console.log(error);
            });


        }

        loadMessage();
        setInterval(loadMessage, 1000);
    </script>

    <script src="js/chatroom.js"></script>
    <script src="js/theme-load-regis.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>