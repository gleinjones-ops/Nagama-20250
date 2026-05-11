<?php
    // Connect to the database
    $conn = new mysqli("localhost", "root", "", "nagamaagency");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $query = "SELECT * FROM properties WHERE status = 'sale'";
    $result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Properties for Sale</title>
</head>
<body>
    <h1>Properties for Sale</h1>
    <div>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div>
                <h2><?php echo $row['title']; ?></h2>
                <p><?php echo $row['description']; ?></p>
                <p>Price: Ksh <?php echo $row['price']; ?></p>
            </div>
        <?php } ?>
    </div>
</body>
</html>
