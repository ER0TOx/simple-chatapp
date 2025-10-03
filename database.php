<?php
    require __DIR__ . "/vendor/autoload.php";
    try {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();
    } catch(Exception $e) {
        die('ERROR: ' . $e->getMessage());
    }

    $servername = $_ENV['DB_SERVER'];
    $username = $_ENV['DB_NAME'];
    $password = $_ENV['DB_PASSWORD'];
    $dbname = $_ENV['DB_DATABASE'];

    try{
        $db = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        #echo "Successfully!";
    }catch(PDOException $e) {
        #echo $e->getMessage();
        die('ERROR: '. $e->getMessage());
    }

?>