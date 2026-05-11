<?php
    // Connect to the database
    $conn = new mysqli("localhost", "root", "", "nagamaagency");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $query = "SELECT * FROM properties WHERE status = 'rent'";
    $result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Properties to Let</title>
</head>
<body>
    <h1>Properties to Let</h1>
    <div>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div>
                <h2><?php echo $row['title']; ?></h2>
                <p><?php echo $row['description']; ?></p>
                <p>Rent: Ksh <?php echo $row['price']; ?></p>
            </div>
        <?php } ?>
    </div>
</body>
</html>
