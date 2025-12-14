<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - FoodInHand</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="d-flex align-items-center justify-content-center" style="min-height:70vh;">
    <div class="container" style="max-width:480px;">
      <h2 class="mb-3 text-center">Login</h2>
    <?php if (!empty($_GET['registered'])): ?>
      <div class="alert alert-success">Registration successful. Please login.</div>
    <?php endif; ?>
    <form method="post" action="login_process.php">
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="form-group mt-3">
        <button class="btn btn-primary" type="submit">Login</button>
        <a href="signup.php" class="btn btn-link">Create account</a>
      </div>
    </form>
    </div>
  </div>
</body>
</html>
