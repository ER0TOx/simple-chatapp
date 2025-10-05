<?php if(!isset($_SESSION['userid'])) { ?>
            
        <div class="navbar-sign">
            <a href="signup.php">Sign Up</a>
        </div>
    <?php } else { ?>
        <?php
            $profile_styleimg = 'background: url(\''. $_SESSION['image'] .'\'); background-size: cover; background-position: center;';    
        ?>
        <div class="navbar-profile">
            <div id="profile-img" style="<?php echo $profile_styleimg; ?>"></div>
            <button id="profile"><?php echo $_SESSION['nickname']; ?></button>
        </div>
        <div class="navbar-profile-edit">
            <p>id: <?php echo $_SESSION['userid']; ?></p>
            <p>username: <?php echo $_SESSION['username']; ?></p>
            <hr>
            <input type="text" id="profile-new-nickname" placeholder="Nickname" value="<?php echo $_SESSION['nickname'] ?>">
            <input type="text" id="profile-new-img" placeholder="Profile Image url" value="<?php echo $_SESSION['image'] ?>">
            <button id="profile-change">Change</button>
            <p id="alert"></p>
            <hr>
            <button id="profile-logout">Log out</button>
        </div>
        
<?php } ?>