<?php
$host = "localhost";
$db = "todo";
$user = "root";
$pass = "dbNAIpazz";

$basepath = dirname(__DIR__);

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

?>
