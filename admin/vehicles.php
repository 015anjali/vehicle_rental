<?php include '../config.php'; session_start(); if (!isset($_SESSION['admin'])) { die("Admin only!"); } ?>
<h2>Vehicle Management</h2>
<form method="POST">
    Name: <input type="text" name="name" required>
    Model: <input type="text" name="model" required>
    Price per day: <input type="number" step="0.01" name="price" required>
    <button type="submit" name="add">Add Vehicle</button>
</form>
<?php
if (isset($_POST['add'])) {
    $name = $_POST['name']; $model = $_POST['model']; $price = $_POST['price'];
    $conn->query("INSERT INTO vehicles (name, model, price_per_day) VALUES ('$name','$model','$price')");
}
$result = $conn->query("SELECT * FROM vehicles");
while ($row = $result->fetch_assoc()) {
    echo $row['id'].": ".$row['name']." - ".$row['model']." - $".$row['price_per_day']." - ".$row['status']." ";
    echo "<a href='vehicles.php?delete=".$row['id']."'>Delete</a><br>";
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM vehicles WHERE id=$id");
    header("Location: vehicles.php");
}
?>