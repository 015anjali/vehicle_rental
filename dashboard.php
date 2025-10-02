<?php session_start(); if (!isset($_SESSION['user_id'])) { die("Login first! <a href='login.php'>Login</a>"); } ?>
<h2>Welcome User</h2>
<a href='index.php'>Search Vehicles</a><br>
<a href='history.php'>View Rental History</a><br>
<a href='logout.php'>Logout</a>