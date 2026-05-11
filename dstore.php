<?php
    $host = 'localhost';
    $username = 'root';
    $password = ''; // Leave blank for XAMPP
    $database = 'nagamaagency';

    $conn = new mysqli($host, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>



