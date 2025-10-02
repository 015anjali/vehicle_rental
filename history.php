<?php include 'config.php'; session_start(); ?>
<?php
$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT v.name, v.model, b.start_date, b.end_date, b.status 
                        FROM bookings b 
                        JOIN vehicles v ON b.vehicle_id=v.id 
                        WHERE b.user_id='$user_id'");
while ($row = $result->fetch_assoc()) {
    echo $row['name'] . " (" . $row['model'] . ") - " . $row['start_date'] . " to " . $row['end_date'] . " - " . $row['status'] . "<br>";
}
?>