<?php
session_start();
require 'function/registerFunction.php';

if (isset($_SESSION["login"])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST["register"])) {
    $result = register($_POST);

  if ($result > 0) {
        echo "<script>
                  alert('User baru berhasil ditambahkan!');
                  document.location.href = 'login.php';
              </script>";
    } elseif (is_array($result)) {
        $errors = $result;
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <div class="d-flex justify-content-center align-items-center vh-100">
      <div class="card shadow-lg p-4" style="width: 24rem;">
        <div class="card-body">
          <h3 class="card-title text-center mb-3">Register</h3>
          <p class="text-center text-muted">Please input your credentials</p>
          <form action="" method="POST">
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" class="form-control <?= isset($errors['username']) ? 'is-invalid' : ''; ?>" id="username" name="username" value="<?= isset($_POST['username']) ? $_POST['username'] : ''; ?>" require>
              <div class="invalid-feedback">
                <?= isset($errors['username']) ? $errors['username'] : ''; ?>
              </div>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?= isset($_POST['email']) ? $_POST['email'] : ''; ?>" require>
              <div class="invalid-feedback">
                <?= isset($errors['email']) ? $errors['email'] : ''; ?>
              </div>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : ''; ?>" id="password" name="password" require>
              <div class="invalid-feedback">
                <?= isset($errors['password']) ? $errors['password'] : ''; ?>
              </div>
            </div>
            <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
            <p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p>
          </form>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
