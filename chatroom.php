<?php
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
?>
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
        </div>
        <div class="chat-group">
            <div class="title">
                <a href="index.php" id="leave">Leave</a>
                <div class="chatroom-name">
                    <?php echo '#'. $roomid . ' '. $room_data['name']; ?>
                </div>
            </div>
            <div class="message-group">
                <div id="tools-popup">
                    <button id="auto-chat">Autocomplete</button>
                    <button id="summarize">Summarize</button>
                </div>
                <div id="change-msg">
                    <p id="change-desc"></p>
                    <button id="remove-msg">Remove</button>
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
        const change_box = document.getElementById('change-msg');
        let selectedMessageBox = null;
        let selectedChatId = null;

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

        function addMessage(msg, name, time, align, chatid) {
            const messageGroup = document.querySelector('.message-group');
            const msgbox = document.createElement('div');
            msgbox.classList.add('message-box');
            msgbox.classList.add(align);
            msgbox.dataset.chatid = chatid;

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

            msgbox.addEventListener('contextmenu', e => {
                e.preventDefault();
                if (align === 'right' && msgbox.contains(e.target)) {
                    selectedMessageBox = msgbox;
                    selectedChatId = chatid;
                    change_box.classList.add('show');
                    const changeDesc = document.getElementById('change-desc');
                    changeDesc.innerText = `Delete: ${chatid}`;
                } else {
                    change_box.classList.remove('show');
                    selectedMessageBox = null;
                    selectedChatId = null;
                }
            });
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
                            addMessage(item['message'], item['nickname'], item['chated_at'], 'right', item['chatid']);
                        } else {
                            addMessage(item['message'], item['nickname'], item['chated_at'], 'left', item['chatid']);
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

        const userGroup = document.querySelector('.user-group');
        function addUser(name, imgurl, role) {
            const userbox = document.createElement('div');
            userbox.classList.add('user');
            let tag;
            if (role == 'owner') {
                userbox.classList.add('owner');
                tag = document.createElement('span');
                tag.classList.add('owner-tag');
                tag.innerText = '(Owner)';
            }

            const profileimg = document.createElement('span');
            profileimg.classList.add('profile');
            profileimg.style.background = `url("${imgurl}")`;
            profileimg.style.backgroundSize = 'cover';
            profileimg.style.backgroundPosition = 'center';

            const username = document.createElement('span');
            username.classList.add('username');
            username.innerText = name;

            userbox.appendChild(profileimg);
            userbox.appendChild(username);
            if (role == 'owner') userbox.appendChild(tag);

            userGroup.appendChild(userbox);
        }

        function loadUser() {
            const fdata = new FormData();
            fdata.append('roomid', <?php echo $roomid; ?>);
            fdata.append('userid', <?php echo $userid; ?>);
            fdata.append('action', 'load');

            fetch('database_member.php', {
                method: 'POST',
                body: fdata
            })
            .then(response => response.json())
            .then(data => {
                userGroup.innerHTML = '';
                const max = document.createElement('div');
                max.classList.add('user-status');
                const p_tag = document.createElement('p');
                p_tag.innerText = `${data.data.length}/${data.data[0]['maximum']}`;
                max.appendChild(p_tag);
                userGroup.appendChild(max);
                userGroup.appendChild(document.createElement('hr'));

                data.data.forEach(item => {
                    let role = '';
                    if (<?php echo $userid; ?> == item['ownerid'])
                        role = 'owner';
                    if (item['status'] == 'active') {
                        addUser(item['nickname'], item['userimage'], role);
                    }
                });
            })
            .catch(error => {
                console.log(error);
            });
        }

        function joinRoom() {
            const fdata = new FormData();
            fdata.append('roomid', <?php echo $roomid; ?>);
            fdata.append('userid', <?php echo $userid; ?>);
            fdata.append('action', 'active');

            fetch('database_member.php', {
                method: 'POST',
                body: fdata
            })
            .then(response => response.json())
            .then(data => {})
            .catch(error => {
                console.log(error);
            });
        }

        function leftRoom() {
            const fdata = new FormData();
            fdata.append('roomid', <?php echo $roomid; ?>);
            fdata.append('userid', <?php echo $userid; ?>);
            fdata.append('action', 'left');
            navigator.sendBeacon('database_member.php', fdata);
        }

        window.addEventListener('load', joinRoom);
        window.addEventListener('beforeunload', leftRoom);

        loadUser();
        setInterval(loadUser, 2000);

        const btn_tools = document.getElementById('tools');
        const tools_popup = document.getElementById('tools-popup');

        btn_tools.addEventListener('click', () => {
            tools_popup.classList.toggle('show');
        });

        document.addEventListener('click', (e) => {
            if (!btn_tools.contains(e.target) && !tools_popup.contains(e.target)) {
                tools_popup.classList.remove('show');
            }
            if (!e.target.closest('.message-box') && !change_box.contains(e.target)) {
                change_box.classList.remove('show');
                selectedMessageBox = null;
                selectedChatId = null;
            }
        });

        document.addEventListener('contextmenu', (e) => {
            if (!e.target.closest('.message-box') && !change_box.contains(e.target)) {
                change_box.classList.remove('show');
                selectedMessageBox = null;
                selectedChatId = null;
            }
        });

        const btn_tools_automsg = document.getElementById('auto-chat');
        const btn_tools_summarize = document.getElementById('summarize');

        btn_tools_automsg.addEventListener('click', (e) => {
            tools_popup.classList.remove('show');

            ai_autocomplete()
            .then(result => {
                message.value += result;
            })
            .catch(error => {
                console.log(error);
            });
        });

        btn_tools_summarize.addEventListener('click', (e) => {
            tools_popup.classList.remove('show');
            ai_summarize()
            .then(result => {
                DBmessage(result);
            })
            .catch(error => {
                console.log(error);
            });
        });

        async function ai_summarize() {
            try {
                const response = await fetch('database_loadallmessage.php?roomid=<?php echo $roomid; ?>');
                const msg = await response.json();
                let prompt = 'สรุปบทสนทนาต่อไปนี้ให้เรียบง่ายเป็นภาษาไทย\n\n';
                msg.data.forEach(item => {
                    prompt += `${item['nickname']}: ${item['message']}\n`;
                });

                const fdata = new FormData();
                fdata.append('prompt', prompt);

                const ai = await fetch('ai.php', {
                    method: 'POST',
                    body: fdata
                });

                const result = await ai.json();
                return result.ai_response;
            }
            catch(error) {
                console.log(`ERROR: ${error}`);
            }
        }
        async function ai_autocomplete() {
            try {
                const response = await fetch('database_loadallmessage.php?roomid=<?php echo $roomid; ?>');
                const msg = await response.json();
                let prompt = 'ต่อไปนี้คุณต้องสวมบทบาทเป็น <?php echo $_SESSION['nickname']; ?> ให้คุณต่อบททนาดังต่อไปนี้ ตอบกลับโดยมีแต่ข้อความไม่ต้องเอาชื่อนี้มาใส่หน้าข้อความและข้อความมีความเรียบง่ายและเหมาะสม\n\n';
                msg.data.forEach(item => {
                    prompt += `${item['nickname']}: ${item['message']}\n`;
                });

                const fdata = new FormData();
                fdata.append('prompt', prompt);

                const ai = await fetch('ai.php', {
                    method: 'POST',
                    body: fdata
                });

                const result = await ai.json();
                return result.ai_response;
            }
            catch(error) {
                console.log(`ERROR: ${error}`);
            }
        }

        const btn_remove_msg = document.getElementById('remove-msg');
        btn_remove_msg.addEventListener('click', () => {
            if (selectedChatId && selectedMessageBox) {
                const fdata = new FormData();
                fdata.append('chatid', selectedChatId);
                fdata.append('userid', <?php echo $userid; ?>);

                fetch('database_deletemessage.php', {
                    method: 'POST',
                    body: fdata
                })
                .then(response => response.json())
                .then(data => {
                    if (data.ok) {
                        selectedMessageBox.remove();
                        change_box.classList.remove('show');
                        selectedMessageBox = null;
                        selectedChatId = null;
                    } else {
                        console.log('Error deleting message:', data.message);
                    }
                })
                .catch(error => {
                    console.log('Error:', error);
                });
            }
        });

    </script>
    <script src="js/theme-load-regis.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>