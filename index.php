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
                <ion-icon name="create-outline"></ion-icon>
                <a href="#">Create</a>
            </li>
            <li>
                <ion-icon name="enter-outline"></ion-icon>
                <a href="#">Join</a>
            </li>
            <li>
                <ion-icon name="person-circle-outline"></ion-icon>
                <a href="#">Profile</a>
            </li>
            <li>
                <button id="change-theme"><ion-icon name="sunny"></ion-icon></button>
            </li>
        </ul>
        <div class="navbar-sign">
            <ion-icon name="log-out-outline"></ion-icon>
            <a href="#">Sign Up</a>
        </div>
    </div>

    <div class="header-group">
        <div class="header-head">Easy Fast Creative</div>
        <div class="header-article">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quis corrupti amet earum, et officiis, praesentium, soluta harum minima facere tempora atque est sit! Deserunt aspernatur culpa deleniti molestias, facere cumque?</div>
    </div>

    <div class="search-group">
        <div class="search">
            <div class="search-icon">
                <span>
                    <ion-icon name="search"></ion-icon>
                </span>    
            </div>
            <input type="text" id="search-input" placeholder="Search chatrooms...">
        </div>
    </div>

    <div class="chatroom-group">
        <div class="myrooms">
            <div class="ct-text myrooms-text">
                <span>My chatrooms</span>
                <span>0</span>
            </div>
            <!-- My chatroom cards -->
            <div class="ct-card-group">
                <div class="ct-cards chatrooms-card">
                    <div class="room-image"></div>
                    <div class="room-title room-text">Dummy</div>
                    <div class="room-description room-text">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Dicta unde eaque voluptatum corrupti eum, cupiditate tenetur dolorum est quia at libero nam quam quasi ipsa impedit atque non eveniet neque.</div>
                    <div class="room-status">
                        <span class="room-status-access room-status-public">Public</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="chatrooms">
            <div class="ct-text chatrooms-text">
                <span>Chatrooms</span>
                <span>0</span>
            </div>
            <!-- Chatroom cards -->
            <div class="ct-card-group">
                <div class="ct-cards chatrooms-card">
                    <div class="room-image"></div>
                    <div class="room-title room-text">Dummy</div>
                    <div class="room-description room-text">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Dicta unde eaque voluptatum corrupti eum, cupiditate tenetur dolorum est quia at libero nam quam quasi ipsa impedit atque non eveniet neque.</div>
                    <div class="room-status">
                        <span class="room-status-access room-status-public">Public</span>
                    </div>
                </div>
                <div class="ct-cards chatrooms-card">
                    <div class="room-image"></div>
                    <div class="room-title room-text">Dummy</div>
                    <div class="room-description room-text">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Dicta unde eaque voluptatum corrupti eum, cupiditate tenetur dolorum est quia at libero nam quam quasi ipsa impedit atque non eveniet neque.</div>
                    <div class="room-status">
                        <span class="room-status-access room-status-public">Public</span>
                    </div>
                </div>
                <div class="ct-cards chatrooms-card">
                    <div class="room-image"></div>
                    <div class="room-title room-text">Dummy</div>
                    <div class="room-description room-text">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Dicta unde eaque voluptatum corrupti eum, cupiditate tenetur dolorum est quia at libero nam quam quasi ipsa impedit atque non eveniet neque.</div>
                    <div class="room-status">
                        <span class="room-status-access room-status-public">Public</span>
                    </div>
                </div>
                <div class="ct-cards chatrooms-card">
                    <div class="room-image"></div>
                    <div class="room-title room-text">Dummy</div>
                    <div class="room-description room-text">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Dicta unde eaque voluptatum corrupti eum, cupiditate tenetur dolorum est quia at libero nam quam quasi ipsa impedit atque non eveniet neque.</div>
                    <div class="room-status">
                        <span class="room-status-access room-status-public">Public</span>
                    </div>
                </div>
                <div class="ct-cards chatrooms-card">
                    <div class="room-image"></div>
                    <div class="room-title room-text">Dummy</div>
                    <div class="room-description room-text">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Dicta unde eaque voluptatum corrupti eum, cupiditate tenetur dolorum est quia at libero nam quam quasi ipsa impedit atque non eveniet neque.</div>
                    <div class="room-status">
                        <span class="room-status-access room-status-public">Public</span>
                    </div>
                </div>
                <div class="ct-cards chatrooms-card">
                    <div class="room-image"></div>
                    <div class="room-title room-text">Dummy</div>
                    <div class="room-description room-text">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Dicta unde eaque voluptatum corrupti eum, cupiditate tenetur dolorum est quia at libero nam quam quasi ipsa impedit atque non eveniet neque.</div>
                    <div class="room-status">
                        <span class="room-status-access room-status-public">Public</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-group">
        
    </div>


    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>