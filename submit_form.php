
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Your form processing code here
} else {
    echo "Invalid Request Method";
}

    include 'dstore.php'; // Your database connection file

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $conn->real_escape_string($_POST['name']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $email = $conn->real_escape_string($_POST['email']);
        $message = $conn->real_escape_string($_POST['message']);

        // Store message in the database
        $sql = "INSERT INTO contacts (name, phone, email, message) VALUES ('$name', '$phone', '$email', '$message')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Message saved successfully!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "'); window.location.href='index.php';</script>";
        }

        $conn->close();
    }
?>


