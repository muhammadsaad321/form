<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "aptech");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Form handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO users_info (name, email, mobile, address, message) 
            VALUES ('$name', '$email', '$mobile', '$address', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<div style='color: green;'>Data inserted successfully!</div>";
    } else {
        echo "<div style='color: red;'>Error: " . mysqli_error($conn) . "</div>";
    }
}

mysqli_close($conn);
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Information Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h2 class="text-center">User Information Form</h2>
  <form method="POST" class="p-3 border rounded bg-light">
    
    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email Address</label>
      <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Mobile Number</label>
      <input type="tel" name="mobile" class="form-control" placeholder="03XX-XXXXXXX" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Address</label>
      <input type="text" name="address" class="form-control" placeholder="Enter your address">
    </div>

    <div class="mb-3">
      <label class="form-label">Message</label>
      <textarea name="message" class="form-control" placeholder="Write your message..." rows="3"></textarea>
    </div>

    <button type="submit" class="btn btn-primary w-100">Submit</button>
  </form>
</div>
</body>
</html>
