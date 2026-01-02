<?php
require_once 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

class Connect {
    static function connectToDB(){
        $dsn = "mysql:dbname=unity_care_db;host=localhost";
        $conn = new PDO($dsn, 'root', $_ENV["DBPASS"]);
        return $conn;
    }
}

$conn = Connect::connectToDB();