<?php

    session_start();
    require_once "database.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Chatapp</title>
    <link rel="stylesheet" href="style/landscape.css">
</head>
<body>
    
    <div class="navbar-group">
        <div class="navbar-title">Simple Chatapp</div>
        <ul class="navbar-list">
            <li>
                <a href="#">Home</a>
            </li>
            <li>
                <a href="create.php">Create</a>
            </li>
            <li>
                <a href="join.php">Join</a>
            </li>
            <li>
                <button id="change-theme"><ion-icon name="sunny"></ion-icon></button>
            </li>
        </ul>
        <div class="navbar-sign">
            <a href="signup.php">Sign Up</a>
        </div>
    </div>

    <div class="content">
        <div class="header-group">
            <div class="header-head">Easy Fast Creative</div>
            <div class="header-article">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quis corrupti amet earum, et officiis, praesentium, soluta harum minima facere tempora atque est sit! Deserunt aspernatur culpa deleniti molestias, facere cumque?</div>
        </div>

        <div class="search-group" action="database_search.php" method="post">
            <div class="search">
                <div class="search-icon">
                    <span>
                        <ion-icon name="search"></ion-icon>
                    </span>    
                </div>
                <input type="text" name="search" id="search-input" placeholder="Search chatrooms...">
            </div>
            <div class="search-option">
                <div class="search-option-input">
                    <input type="radio" name="access" value="all" id="search-option-radio-all" checked>
                    <label for="search-option-radio-all">All</label>
                </div>
                <div class="search-option-input">
                    <input type="radio" name="access" value="public" id="search-option-radio-public">
                    <label for="search-option-radio-public">Public</label>
                </div>
                <div class="search-option-input">    
                    <input type="radio" name="access" value="private" id="search-option-radio-private">
                    <label for="search-option-radio-private">Private</label>
                </div>
            </div>
        </div>

        <!-- <?php

                /* For chatroom */
                if (isset($_SESSION['search'])){
                    $__search = '%'.$_SESSION['search'].'%';
                    $cards = $db->prepare('SELECT * FROM chatroom WHERE name LIKE :name');
                    $cards->bindParam(':name', $__search);
                    unset($_SESSION['search']);
                    unset($_SESSION['search-access']);
                }
                else
                    $cards = $db->prepare('SELECT * FROM chatroom');
                $cards->execute();
                $allcards = $cards->fetchAll(PDO::FETCH_ASSOC);

                $charoom_count = $cards->rowCount();
                
                /* For user chatroom */
                $cards = $db->prepare('SELECT * FROM chatroom WHERE ownerid = :userid');
                $cards->bindParam(':userid', $_SESSION['userid']);
                $cards->execute();

                $my_chatroom_count = $cards->rowCount();
            

        ?> -->

        <div class="chatroom-group">
            <!-- <div class="myrooms">
                <div class="ct-text myrooms-text">
                    <span>My chatrooms</span>
                    <span></span>
                </div>

                <div class="ct-card-group">
                    
                    
                    <div class="ct-cards chatrooms-card">
                        <div class="room-image"></div>
                        <div class="room-title room-text">Dummy</div>
                        <div class="room-description room-text">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Dicta unde eaque voluptatum corrupti eum, cupiditate tenetur dolorum est quia at libero nam quam quasi ipsa impedit atque non eveniet neque.</div>
                        <div class="room-status">
                            <span class="room-status-access room-status-public">Public</span>
                            <span class="room-status-id">#1</span>
                            <span class="room-status-count">0/30</span>
                        </div>
                    </div>

                </div>
            </div> -->

            <div class="chatrooms">
                <div class="ct-text chatrooms-text">
                    <span>Chatrooms</span>
                    <span>0</span>
                </div>
                <!-- Chatroom cards -->
                <div class="ct-card-group">


                    
                </div>
            </div>
        </div>
    </div>

    <div class="footer-group">
        
    </div>
    
    <script src="search.js"></script>
    <script src="js/card.js"></script>
    <script src="js/navbar.js"></script>
    <script src="js/theme-load.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>