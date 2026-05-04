<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Flat Rental System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container text-center mt-5">
  <h1 class="text-primary fw-bold">🏠 Flat Rental System</h1>
  <p class="lead text-secondary">Find or advertise flats easily in Bangladesh</p>
  <form action="search.php" method="GET" class="mt-4">
    <input type="text" name="q" class="form-control w-50 mx-auto" placeholder="Search e.g. '2 room near hospital'" required>
    <button class="btn btn-primary mt-3">Search</button>
  </form>
  <div class="mt-4">
    <a href="login.php" class="btn btn-outline-dark mx-2">Login</a>
    <a href="register.php" class="btn btn-outline-secondary mx-2">Register</a>
  </div>
</div>
</body>
</html>
