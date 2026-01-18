<!DOCTYPE html>
<html>
<head>
    <title>Contact Form</title>
    <style>
        body { font-family: Arial; background-image: url('image.jpg'); background-size: cover; background-attachment: fixed; }
        h2 { color: white; }
        form { width: 350px; margin: auto; }
        input, textarea { width: 100%; padding: 8px; margin: 8px 0; }
        button { padding: 10px; background: green; color: white; border: none; }
       
    </style>
</head>
<body>

<h2 align ="center">Contact Us</h2>

<form action="process.php" method="POST">
    <input type="text" name="name" placeholder="Your Name" required>

    <input type="email" name="email" placeholder="Your Email" required>

    <textarea name="message" placeholder="Your Message" required></textarea>

    <button type="submit">Send Message</button>
</form>

</body>
</html>
