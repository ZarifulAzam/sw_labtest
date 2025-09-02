<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'labtestDB';

try {
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    // echo "Connected successfully<br>";
} catch (Exception $e) {
    die('Connection failed: ' . $e->getMessage());
}

function pr($data = array()) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
}
?>