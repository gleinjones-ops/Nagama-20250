<?php
    include 'dstore.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $message = $conn->real_escape_string($_POST['message']);

        // Insert message into database
        $sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";
        $email_sent = 0;
        $whatsapp_sent = 0;

        if ($conn->query($sql) === TRUE) {
            // ✅ Send Email Notification
            $to = "gleinjohn23@gmail.com"; // Replace with your email address
            $subject = "New Contact Message from Nagama Agency";
            $headers = "From: $email\r\n";
            $headers .= "Reply-To: $email\r\n";
            $headers .= "Content-type: text/html\r\n";

            $email_body = "
            <h2>New Message from $name</h2>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Message:</strong> $message</p>
            ";

            if (mail($to, $subject, $email_body, $headers)) {
                $email_sent = 1; // Mark email as sent
            }

            // ✅ Send WhatsApp Notification via UltraMsg
            $instanceId = "YOUR_INSTANCE_ID"; // Replace with your UltraMsg instance ID
            $token = "YOUR_API_KEY"; // Replace with your UltraMsg API key
            $phone = "254705871657"; // Your WhatsApp number (in international format)

            $whatsappMessage = "New message from: $name\nEmail: $email\nMessage: $message";

            $url = "https://api.ultramsg.com/$instanceId/messages/chat";
            $data = array(
                'token' => $token,
                'to' => $phone,
                'body' => $whatsappMessage
            );

            $options = array(
                'http' => array(
                    'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                    'method'  => 'POST',
                    'content' => http_build_query($data)
                )
            );

            $context  = stream_context_create($options);
            $result = file_get_contents($url, false, $context);

            if ($result) {
                $whatsapp_sent = 1; // Mark WhatsApp as sent
            }

            // Update the contacts table with sent status
            $update_sql = "UPDATE contacts SET whatsapp_sent = $whatsapp_sent, email_sent = $email_sent WHERE id = ".$conn->insert_id;
            $conn->query($update_sql);

            echo "Message sent successfully!";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $conn->close();
    }
?>

