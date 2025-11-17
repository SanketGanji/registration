<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>View Registrations</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Registered Participants</h2>
  <a href="index.php">← Add New</a>
  <table border="1">
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Topic</th><th>College</th><th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM registrations ORDER BY id DESC");
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['workshop_topic']}</td>
            <td>{$row['college']}</td>
            <td>
              <a href='edit.php?id={$row['id']}'>Edit</a> |
              <a href='delete.php?id={$row['id']}' onclick='return confirm(\"Delete this record?\")'>Delete</a>
            </td>
        </tr>";
    }
    ?>
  </table>
</body>
</html>
