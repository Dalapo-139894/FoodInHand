<?php
require_once 'db.php';
// Signup form
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Signup - FoodInHand</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="d-flex align-items-center justify-content-center" style="min-height:70vh;">
    <div class="container" style="max-width:480px;">
      <h2 class="mb-3 text-center">Create an account</h2>
    <form method="post" action="register.php">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="form-group mt-3">
        <button class="btn btn-primary" type="submit">Signup</button>
        <a href="login.php" class="btn btn-link">Already have an account?</a>
      </div>
    </form>
    </div>
  </div>
</body>
</html>
