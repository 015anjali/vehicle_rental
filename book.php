<?php include 'config.php'; session_start(); ?>
<?php
if (!isset($_SESSION['user_id'])) { die("Login first! <a href='login.php'>Login</a>"); }

$vehicle_id = $_GET['id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $start = $_POST['start'];
    $end = $_POST['end'];
    $user_id = $_SESSION['user_id'];

    $conn->query("INSERT INTO bookings (user_id, vehicle_id, start_date, end_date) 
                  VALUES ('$user_id','$vehicle_id','$start','$end')");
    $conn->query("UPDATE vehicles SET status='booked' WHERE id='$vehicle_id'");
    echo "Booked successfully! <a href='history.php'>View History</a>";
}
?>
<form method="POST">
    Start Date: <input type="date" name="start" required><br>
    End Date: <input type="date" name="end" required><br>
    <button type="submit">Book</button>
</form>