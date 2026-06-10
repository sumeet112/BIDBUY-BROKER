<?php
function getDB() {
    $host = 'localhost';
    $dbname = 'house_brokerage';
    $username = 'root';
    $password = ''; // Update if you have a password
    try {
        $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $db;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}
?>