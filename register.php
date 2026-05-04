<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role    = $_POST['role'];
    $address = $_POST['address'];
    $phone   = $_POST['phone'];

    $stmt = $conn->prepare("INSERT INTO User (Name, Email_ID, Password, Role, Address, Phone) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $password, $role, $address, $phone);

    if ($stmt->execute()) {
        echo "<script>alert('Registered Successfully! Please login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Error: Could not register.');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register | Flat Rental</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card p-4 mx-auto" style="max-width:500px;">
    <h3 class="text-center text-primary">Register</h3>
    <form method="POST">
      <input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>
      <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
      <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
      <select name="role" class="form-control mb-2" required>
        <option value="">Select Role</option>
        <option value="Vendor">Vendor</option>
        <option value="Tenant">Tenant</option>
      </select>
      <input type="text" name="address" class="form-control mb-2" placeholder="Address" required>
      <input type="text" name="phone" class="form-control mb-2" placeholder="Phone Number" required>
      <button class="btn btn-success w-100">Register</button>
    </form>
    <p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p>
  </div>
</div>
</body>
</html>
