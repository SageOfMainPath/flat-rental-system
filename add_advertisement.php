<?php
include 'db.php';
session_start();

if (!isset($_SESSION['User_ID']) || $_SESSION['Role'] != 'Vendor') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title    = $_POST['title'];
    $location = $_POST['location'];
    $desc     = $_POST['description'];
    $rent     = $_POST['rent'];
    $advance  = $_POST['advance'];
    $date     = date('Y-m-d');

    $img = '';
    if (!empty($_FILES['image']['name'])) {
        $ext    = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img    = uniqid() . '.' . $ext;
        $target = "uploads/" . $img;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $stmt = $conn->prepare("INSERT INTO Advertisement (Title, Location, Description, Date_of_Post, Rent_per_month, Advance_Payment) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssdd", $title, $location, $desc, $date, $rent, $advance);

    if ($stmt->execute()) {
        echo "<script>alert('Advertisement added successfully!'); window.location='dashboard_vendor.php';</script>";
    } else {
        echo "<script>alert('Error: Could not add advertisement.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Flat | Vendor</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h3 class="text-primary mb-4">Add New Advertisement</h3>
  <form method="POST" enctype="multipart/form-data" class="card p-4 shadow">
    <div class="mb-3">
      <label>Title</label>
      <input type="text" name="title" class="form-control" placeholder="e.g. Sunny 2BHK in Dhanmondi" required>
    </div>
    <div class="mb-3">
      <label>Location</label>
      <input type="text" name="location" class="form-control" placeholder="e.g. Dhanmondi, Dhaka" required>
    </div>
    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control" placeholder="Describe the flat..." required></textarea>
    </div>
    <div class="mb-3">
      <label>Rent per month (&#2547;)</label>
      <input type="number" name="rent" class="form-control" min="0" step="0.01" required>
    </div>
    <div class="mb-3">
      <label>Advance payment (&#2547;)</label>
      <input type="number" name="advance" class="form-control" min="0" step="0.01" required>
    </div>
    <div class="mb-3">
      <label>Upload Image</label>
      <input type="file" name="image" class="form-control" accept="image/*" required>
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-success">Add Flat</button>
      <a href="dashboard_vendor.php" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
</body>
</html>
