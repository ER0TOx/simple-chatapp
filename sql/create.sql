CREATE DATABASE simple_chat_app;
USE simple_chat_app;

CREATE TABLE user(
    userid INT AUTO_INCREMENT NOT NULL,
    username VARCHAR(255) NOT NULL,
    nickname VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    image TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY(userid)
);

CREATE TABLE chatroom(
    chatroomid INT AUTO_INCREMENT NOT NULL,
    ownerid INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    maximum INT NOT NULL,
    public BOOLEAN,
    password VARCHAR(255),
    image TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY(chatroomid),
    FOREIGN KEY(ownerid) REFERENCES user(userid) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE chat(
    chatid INT AUTO_INCREMENT NOT NULL,
    chatroomid INT NOT NULL,
    userid INT NOT NULL,
    message TEXT NOT NULL,
    chated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY(chatid),
    FOREIGN KEY(chatroomid) REFERENCES chatroom(chatroomid) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY(userid) REFERENCES user(userid) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE chatroom_members(
    chatroomid INT NOT NULL,
    userid INT NOT NULL,
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'left', 'banned') DEFAULT 'active',

    PRIMARY KEY(chatroomid,userid),
    FOREIGN KEY(chatroomid) REFERENCES chatroom(chatroomid) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY(userid) REFERENCES user(userid) ON DELETE CASCADE ON UPDATE CASCADE
);