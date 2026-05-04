<?php
session_start();
if ($_SESSION['Role'] != 'Vendor') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Vendor Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h3 class="text-primary">Welcome Vendor</h3>
  <a href="add_advertisement.php" class="btn btn-success mt-2">Add New Flat</a>
  <a href="view_reviews.php" class="btn btn-info mt-2">View Reviews</a>
  <a href="logout.php" class="btn btn-danger mt-2">Logout</a>
</div>
</body>
</html>
