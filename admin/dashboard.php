<?php session_start(); if (!isset($_SESSION['admin'])) { die("Admin only!"); } ?>
<h2>Admin Dashboard</h2>
<a href='vehicles.php'>Manage Vehicles</a><br>
<a href='bookings.php'>View Bookings</a><br>
<a href='../logout.php'>Logout</a>