<?php
include 'db.php';
$search = $_GET['q'] ?? '';
$like = "%$search%";
$stmt = $conn->prepare("SELECT * FROM Advertisement WHERE Title LIKE ? OR Description LIKE ? OR Location LIKE ?");
$stmt->bind_param("sss", $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Search | Flat Rental</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3 class="text-primary mb-3">Search Results for "<?php echo htmlspecialchars($search); ?>"</h3>
  <a href="index.php" class="btn btn-outline-secondary mb-3">Back to Home</a>
  <div class="row">
  <?php while ($row = $result->fetch_assoc()) { ?>
    <div class="col-md-4 mb-3">
      <div class="card">
        <img src="uploads/<?php echo $row['A_ID']; ?>.jpg" class="card-img-top" onerror="this.src='assets/img/default.jpg';" style="height:200px;object-fit:cover;">
        <div class="card-body">
          <h5 class="card-title"><?php echo htmlspecialchars($row['Title']); ?></h5>
          <p><b>Location:</b> <?php echo htmlspecialchars($row['Location']); ?></p>
          <p><?php echo htmlspecialchars($row['Description']); ?></p>
          <p><b>Rent:</b> &#2547;<?php echo number_format($row['Rent_per_month'], 2); ?></p>
          <p><b>Advance:</b> &#2547;<?php echo number_format($row['Advance_Payment'], 2); ?></p>
        </div>
      </div>
    </div>
  <?php } ?>
  <?php if ($result->num_rows === 0) { ?>
    <div class="col-12"><p class="text-muted">No flats found matching your search.</p></div>
  <?php } ?>
  </div>
</div>
</body>
</html>
