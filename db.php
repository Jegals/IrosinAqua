<?php
$host = 'localhost';
$dbname = 'irosinaqua_db'; 
$username = 'root'; // default xampp username
$password = ''; // default xampp password is empty

// create connection using MySQLi
$conn = new mysqli($host, $username, $password, $dbname);

// check connection
if($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>