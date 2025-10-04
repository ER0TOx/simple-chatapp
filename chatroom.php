<!-- <?php

    session_start();

    if (!isset($_SESSION['username'])) {
        header('location: signup.php');
        exit();
    }

    require_once "database.php";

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
                <p>5/30</p>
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
            <div class="user">
                <div class="profile"></div>
                <div class="username">GOD</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">GOD</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">GOD</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">GOD</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">GOD</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">GOD</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">GOD</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">GOD</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">GOD</div>
            </div>
            <div class="user">
                <div class="profile"></div>
                <div class="username">GOD</div>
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
                    #1 Dummy
                </div>

            </div>
            <div class="message-group">

                
                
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
                <input type="text" placeholder="Message">

            </div>
        </div>
    </div>

    <script src="js/chatroom.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>