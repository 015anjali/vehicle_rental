<?php include 'config.php'; ?>
<h2>Available Vehicles</h2>
<?php
$result = $conn->query("SELECT * FROM vehicles WHERE status='available'");
while ($row = $result->fetch_assoc()) {
    echo $row['name'] . " - " . $row['model'] . " - $" . $row['price_per_day'] . " per day ";
    echo "<a href='book.php?id=" . $row['id'] . "'>Book Now</a><br>";
}
?>