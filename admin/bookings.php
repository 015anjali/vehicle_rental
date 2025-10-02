<?php include '../config.php'; session_start(); if (!isset($_SESSION['admin'])) { die("Admin only!"); } ?>
<h2>All Bookings</h2>
<?php
$result = $conn->query("SELECT b.id, u.name as user, v.name as vehicle, b.start_date, b.end_date, b.status 
                        FROM bookings b 
                        JOIN users u ON b.user_id=u.id 
                        JOIN vehicles v ON b.vehicle_id=v.id");
while ($row = $result->fetch_assoc()) {
    echo "Booking ID: ".$row['id']." | User: ".$row['user']." | Vehicle: ".$row['vehicle']." | Dates: ".$row['start_date']." to ".$row['end_date']." | Status: ".$row['status']."<br>";
}
?>