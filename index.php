<?php
    include 'dstore.php'; // This should work now

    // Fetch Featured Properties
    $properties = $conn->query("SELECT * FROM properties ORDER BY date_added DESC LIMIT 3");

    // Fetch Testimonials
    $testimonials = $conn->query("SELECT * FROM testimonials ORDER BY date_posted DESC LIMIT 3");

    // Fetch Latest Blog Posts
    $blogs = $conn->query("SELECT * FROM blog ORDER BY date_posted DESC LIMIT 3");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nagama Agency - Home</title>
</head>
<body>
    <h1>Welcome to Nagama Agency</h1>

    <h2>Featured Properties</h2>
    <?php while($row = $properties->fetch_assoc()): ?>
        <div>
            <h3><?php echo $row['title']; ?></h3>
            <p><?php echo $row['description']; ?></p>
            <p>Price: Ksh <?php echo $row['price']; ?></p>
            <p>Location: <?php echo $row['location']; ?></p>
            <hr>
        </div>
    <?php endwhile; ?>

    <h2>Testimonials</h2>
    <?php while($row = $testimonials->fetch_assoc()): ?>
        <div>
            <p><?php echo $row['message']; ?></p>
            <p>Rating: <?php echo $row['rating']; ?>/5</p>
            <hr>
        </div>
    <?php endwhile; ?>

    <h2>Latest Blog Posts</h2>
    <?php while($row = $blogs->fetch_assoc()): ?>
        <div>
            <h3><?php echo $row['title']; ?></h3>
            <p><?php echo $row['content']; ?></p>
            <hr>
        </div>
    <?php endwhile; ?>

    <?php $conn->close(); ?>

    <h2>Contact Us</h2>
<form action="contact_process.php" method="POST">
    <label for="name">Name:</label>
    <input type="text" name="name" required><br><br>

    <label for="email">Email:</label>
    <input type="email" name="email" required><br><br>

    <label for="message">Message:</label><br>
    <textarea name="message" rows="5" required></textarea><br><br>

    <input type="submit" value="Send Message">
</form>

</body>
</html>

