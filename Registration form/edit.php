<?php include('db.php'); ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM registrations WHERE id=$id");
$data = $result->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $workshop_topic = $_POST['workshop_topic'];
    $college = $_POST['college'];

    $sql = "UPDATE registrations SET 
            name='$name', email='$email', phone='$phone',
            workshop_topic='$workshop_topic', college='$college'
            WHERE id=$id";
    if($conn->query($sql)){
        header("Location: view.php");
    } else {
        echo "Error updating record.";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Record</title></head>
<body>
  <h2>Edit Registration</h2>
  <form method="POST">
    <input type="text" name="name" value="<?php echo $data['name']; ?>" required><br>
    <input type="email" name="email" value="<?php echo $data['email']; ?>" required><br>
    <input type="text" name="phone" value="<?php echo $data['phone']; ?>" required><br>
    <input type="text" name="workshop_topic" value="<?php echo $data['workshop_topic']; ?>" required><br>
    <input type="text" name="college" value="<?php echo $data['college']; ?>" required><br>
    <button type="submit" name="update">Update</button>
  </form>
</body>
</html>
