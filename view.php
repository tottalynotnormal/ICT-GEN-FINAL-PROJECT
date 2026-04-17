<?php
include "config.php";

$result = mysqli_query($conn, "SELECT * FROM contacts");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Messages</title>
</head>
<body>

<h1>Messages</h1>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Message</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['message']}</td>
          </tr>";
}
?>

</table>

</body>
</html>