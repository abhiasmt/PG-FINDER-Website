<?php
session_start();
require_once 'db.php';

$errMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errMsg = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errMsg = "Enter a valid email address.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            // Login success, set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type']; // make sure this line exists
            header("Location: index.php");
            exit;
        } else {
            $errMsg = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | PG-Finder</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap & Custom CSS -->
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">
        <img src="assets/images/logo.png" class="me-2" alt="PG-Finder" height="48">
        PG-Finder
      </a>
    </div>
  </nav>
  <!-- Login Form Section -->
  <div class="container d-flex align-items-center justify-content-center" style="min-height: 83vh;">
    <div class="col-12 col-sm-9 col-md-6 col-lg-4">
      <div class="card shadow border-0 p-4 my-5">
        <div class="text-center mb-4">
          <img src="assets/images/logo1.png" class="mb-2" alt="Login Illustration" width="80" height="80" style="object-fit:cover;">
          <h3 class="fw-bold mb-1">Sign in to PG-Finder</h3>
        </div>
        <form method="POST" autocomplete="on">
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" name="email" required placeholder="you@email.com" autofocus>
          </div>
          <div class="mb-2">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required placeholder="Enter your password">
          </div>
          <div class="mb-3 d-flex justify-content-between align-items-center">
            <div>
              <input class="form-check-input" type="checkbox" id="remember">
              <label class="form-check-label small" for="remember">Remember me</label>
            </div>
            <a href="forgot-password.php" class="link-primary small">Forgot password?</a>
          </div>
          <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-2">Login</button>
          <?php if ($errMsg): ?>
            <div class="text-danger text-center small mb-0" style="min-height:20px;"><?php echo htmlspecialchars($errMsg); ?></div>
          <?php endif; ?>
        </form>
        <div class="text-center mt-2 small">
          Don't have an account? <a href="signup.php" class="link-primary">Register here</a>
        </div>
      </div>
    </div>
  </div>
  <!-- Footer -->
  <footer class="bg-light text-center py-3 border-top">
    <div>
      <span>Popular Cities: </span>
      <a href="pg-list.php?city=Guwahati">Guwahati</a> |
      <a href="pg-list.php?city=Shillong">Shillong</a> |
      <a href="pg-list.php?city=Imphal">Imphal</a> |
      <a href="pg-list.php?city=Silchar">Silchar</a>
    </div>
    <div class="mt-1">© 2024 PG-Finder. All rights reserved.</div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
