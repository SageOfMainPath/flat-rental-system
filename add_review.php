<?php
include 'db.php';
session_start();

if (!isset($_SESSION['User_ID']) || $_SESSION['Role'] != 'Tenant') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = (int)$_POST['rating'];
    $review = $_POST['review'];

    $img = '';
    if (!empty($_FILES['image']['name'])) {
        $ext    = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img    = uniqid() . '.' . $ext;
        $target = "uploads/" . $img;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $stmt = $conn->prepare("INSERT INTO Review (Rating, Review_text, Review_Image) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $rating, $review, $img);

    if ($stmt->execute()) {
        echo "<script>alert('Review added successfully!'); window.location='dashboard_tenant.php';</script>";
    } else {
        echo "<script>alert('Error: Could not add review.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Review | Tenant</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h3 class="text-primary mb-4">Add a Review</h3>
  <form method="POST" enctype="multipart/form-data" class="card p-4 shadow">
    <div class="mb-3">
      <label>Rating (1 to 5)</label>
      <input type="number" name="rating" class="form-control" min="1" max="5" required>
    </div>
    <div class="mb-3">
      <label>Your Review</label>
      <textarea name="review" class="form-control" placeholder="Write your review here..." required></textarea>
    </div>
    <div class="mb-3">
      <label>Upload Review Image (optional)</label>
      <input type="file" name="image" class="form-control" accept="image/*">
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary">Submit Review</button>
      <a href="dashboard_tenant.php" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
</body>
</html>
