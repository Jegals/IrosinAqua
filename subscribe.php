<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "irosinaqua_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['submit'])) {
    $email = $_POST['email_address'];

    $stmt = $conn->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)");
    $stmt->bind_param("s", $email);

    if($stmt->execute()) {
        echo "<script>alert('Salamat! Subscribed ka na sa Irosin Aqua. '); window.location.href='index.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>