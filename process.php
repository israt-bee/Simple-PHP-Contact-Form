<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = ($_POST["name"]);
    $email = ($_POST["email"]);
    $message = ($_POST["message"]);

    if (empty($name) || empty($email) || empty($message)) {
        echo "All fields are required!";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
        exit;
    }

    
    echo "<h2>Message Sent Successfully!</h2>";
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Message: " . htmlspecialchars($message);
}
?>
