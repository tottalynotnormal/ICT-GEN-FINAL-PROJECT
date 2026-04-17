<!DOCTYPE html>
<html>
<head>
    <title>Mustard Website</title>
</head>
<body>

<h1>Contact Mustard</h1>

<form action="save.php" method="POST">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <textarea name="message" placeholder="Message" required></textarea><br><br>
    <button type="submit">Send</button>
</form>

<br>
<a href="view.php">View Messages</a>

</body>
</html>