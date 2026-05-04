<?php
session_start();
if ($_SESSION['Role'] != 'Tenant') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Tenant Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h3 class="text-primary">Welcome Tenant</h3>
  <a href="search.php" class="btn btn-info mt-2">Search Flats</a>
  <a href="add_review.php" class="btn btn-warning mt-2">Add Review</a>
  <a href="logout.php" class="btn btn-danger mt-2">Logout</a>
</div>
</body>
</html>
