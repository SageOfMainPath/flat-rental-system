<?php
include 'db.php';
session_start();
if (!isset($_SESSION['User_ID']) || $_SESSION['Role']!='Vendor') {
  header("Location: login.php"); exit;
}
$rev = $conn->query("SELECT Review_ID, Rating, Review_text, Review_Image FROM Review ORDER BY Review_ID DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Reviews</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h3 class="text-primary mb-3">Latest Reviews</h3>
  <div class="row">
  <?php while($r=$rev->fetch_assoc()){ ?>
    <div class="col-md-4 mb-3">
      <div class="card p-3">
        <strong>Rating:</strong> <?php echo $r['Rating']; ?>/5
        <p class="mt-2"><?php echo htmlspecialchars($r['Review_text']); ?></p>
        <?php if(!empty($r['Review_Image'])){ ?>
          <img src="uploads/<?php echo $r['Review_Image']; ?>" class="img-fluid rounded">
        <?php } ?>
      </div>
    </div>
  <?php } ?>
  </div>
  <a href="dashboard_vendor.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
