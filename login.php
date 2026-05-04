<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM User WHERE Email_ID = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row['Password'])) {
            $_SESSION['User_ID'] = $row['User_ID'];
            $_SESSION['Role'] = $row['Role'];

            if ($row['Role'] == 'Vendor') {
                header("Location: dashboard_vendor.php");
            } else {
                header("Location: dashboard_tenant.php");
            }
            exit;
        }
    }
    echo "<script>alert('Invalid email or password');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login | Flat Rental</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card p-4 mx-auto" style="max-width:400px;">
    <h3 class="text-center text-primary">Login</h3>
    <form method="POST">
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <p class="text-center mt-3">Don't have an account? <a href="register.php">Register</a></p>
  </div>
</div>
</body>
</html>
