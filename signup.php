<?php
session_start();
require_once 'db.php';

// For displaying errors or success feedback
$user_error = $admin_error = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Determine which form was submitted
    if (isset($_POST['register_user'])) {
        // User registration
        $name = trim($_POST['user-fullname'] ?? '');
        $email = trim($_POST['user-email'] ?? '');
        $phone = trim($_POST['user-phone'] ?? '');
        $password = $_POST['user-password'] ?? '';

        // Server-side validation
        if (!$name || !$email || !$password) {
            $user_error = "All required fields must be filled.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $user_error = "Enter a valid email address.";
        } elseif (strlen($password) < 6) {
            $user_error = "Password must be at least 6 characters.";
        } else {
            // Check for existing
            $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
            $check->execute([$email]);
            if ($check->fetch()) {
                $user_error = "An account with this email already exists.";
            } else {
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                $ins = $pdo->prepare("INSERT INTO users (name,email,phone,password_hash,user_type) VALUES (?,?,?,?,?)");
                $ins->execute([$name, $email, $phone, $password_hash, 'user']);
                // Optionally log the user in:
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['user_name'] = $name;
                $_SESSION['user_type'] = "user";
                header("Location: dashboard.php");
                exit;
            }
        }
    } elseif (isset($_POST['register_admin'])) {
        // Admin/PG-seller registration
        $name = trim($_POST['admin-name'] ?? '');
        $email = trim($_POST['admin-email'] ?? '');
        $phone = trim($_POST['admin-phone'] ?? '');
        $password = $_POST['admin-password'] ?? '';
        $pg_name = trim($_POST['pg-name'] ?? '');
        $pg_address = trim($_POST['pg-address'] ?? '');
        $role = $_POST['admin-role'] ?? '';

        if (!$name || !$email || !$phone || !$password || !$pg_name || !$pg_address || !$role) {
            $admin_error = "All fields must be filled.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $admin_error = "Enter a valid email address.";
        } elseif (strlen($password) < 6) {
            $admin_error = "Password must be at least 6 characters.";
        } else {
            // Check for existing
            $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
            $check->execute([$email]);
            if ($check->fetch()) {
                $admin_error = "An account with this email already exists.";
            } else {
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                $ins = $pdo->prepare("INSERT INTO users (name,email,phone,password_hash,user_type,pg_name,pg_address) VALUES (?,?,?,?,?,?,?)");
                $ins->execute([$name, $email, $phone, $password_hash, $role, $pg_name, $pg_address]);
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['user_name'] = $name;
                $_SESSION['user_type'] = $role;
                header("Location: dashboard.php");
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | PG-Finder</title>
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

  <div class="container d-flex align-items-center justify-content-center" style="min-height: 83vh;">
    <div class="col-12 col-sm-9 col-md-7 col-lg-5">
      <div class="card shadow border-0 p-4 my-5">
        <div class="text-center mb-4">
          <img src="assets/images/logo1.png" class="mb-2" alt="Register Illustration" width="80" height="80" style="object-fit:cover;">
          <h3 class="fw-bold mb-1">Create Your Account</h3>
        </div>
        <ul class="nav nav-pills mb-3 justify-content-center" id="registerTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="user-tab" data-bs-toggle="pill" data-bs-target="#user-register" type="button" role="tab" aria-controls="user-register" aria-selected="true">
              <i class="bi bi-person me-1"></i>User
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="admin-tab" data-bs-toggle="pill" data-bs-target="#admin-register" type="button" role="tab" aria-controls="admin-register" aria-selected="false">
              <i class="bi bi-building me-1"></i>PG Seller/Admin
            </button>
          </li>
        </ul>
        <div class="tab-content" id="registerTabContent">
          <!-- User Registration Form -->
          <div class="tab-pane fade show active" id="user-register" role="tabpanel" aria-labelledby="user-tab">
            <form method="POST" autocomplete="on">
              <div class="mb-3">
                <label for="user-fullname" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="user-fullname" name="user-fullname" required placeholder="Your Name" value="<?php echo htmlspecialchars($_POST['user-fullname'] ?? ''); ?>">
              </div>
              <div class="mb-3">
                <label for="user-email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="user-email" name="user-email" required placeholder="you@email.com" value="<?php echo htmlspecialchars($_POST['user-email'] ?? ''); ?>">
              </div>
              <div class="mb-3">
                <label for="user-phone" class="form-label">Mobile Number</label>
                <input type="tel" class="form-control" id="user-phone" name="user-phone" placeholder="10-digit mobile" value="<?php echo htmlspecialchars($_POST['user-phone'] ?? ''); ?>">
              </div>
              <div class="mb-3">
                <label for="user-password" class="form-label">Password</label>
                <input type="password" class="form-control" id="user-password" name="user-password" required placeholder="Create password">
              </div>
              <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" name="register_user">Register as User</button>
              <?php if ($user_error): ?>
                <div class="text-danger text-center small my-2"><?php echo htmlspecialchars($user_error); ?></div>
              <?php endif; ?>
            </form>
            <div class="text-center mt-2 small">
              Already have an account? <a href="login.php" class="link-primary">Sign in</a>
            </div>
          </div>
          <!-- Admin/PG Seller Registration Form -->
          <div class="tab-pane fade" id="admin-register" role="tabpanel" aria-labelledby="admin-tab">
            <form method="POST" autocomplete="on">
              <div class="mb-3">
                <label for="admin-name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="admin-name" name="admin-name" required placeholder="Your Name" value="<?php echo htmlspecialchars($_POST['admin-name'] ?? ''); ?>">
              </div>
              <div class="mb-3">
                <label for="admin-email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="admin-email" name="admin-email" required placeholder="you@email.com" value="<?php echo htmlspecialchars($_POST['admin-email'] ?? ''); ?>">
              </div>
              <div class="mb-3">
                <label for="admin-phone" class="form-label">Mobile Number</label>
                <input type="tel" class="form-control" id="admin-phone" name="admin-phone" required placeholder="10-digit mobile" value="<?php echo htmlspecialchars($_POST['admin-phone'] ?? ''); ?>">
              </div>
              <div class="mb-3">
                <label for="admin-password" class="form-label">Password</label>
                <input type="password" class="form-control" id="admin-password" name="admin-password" required placeholder="Create password">
              </div>
              <div class="mb-3">
                <label for="pg-name" class="form-label">PG/Hostel Name</label>
                <input type="text" class="form-control" id="pg-name" name="pg-name" required placeholder="Your PG Name" value="<?php echo htmlspecialchars($_POST['pg-name'] ?? ''); ?>">
              </div>
              <div class="mb-3">
                <label for="pg-address" class="form-label">PG Address</label>
                <input type="text" class="form-control" id="pg-address" name="pg-address" required placeholder="Full Address" value="<?php echo htmlspecialchars($_POST['pg-address'] ?? ''); ?>">
              </div>
              <div class="mb-3">
                <label for="admin-role" class="form-label">Role</label>
                <select class="form-select" id="admin-role" name="admin-role" required>
                  <option value="">Select...</option>
                  <option value="admin" <?php if(!empty($_POST['admin-role']) && $_POST['admin-role']=='admin') echo 'selected'; ?>>Admin (PG Seller/Manager)</option>
                  <option value="staff" <?php if(!empty($_POST['admin-role']) && $_POST['admin-role']=='staff') echo 'selected'; ?>>Staff</option>
                </select>
              </div>
              <button type="submit" class="btn btn-success w-100 py-2 fw-semibold" name="register_admin">Register as Seller/Admin</button>
              <?php if ($admin_error): ?>
                <div class="text-danger text-center small my-2"><?php echo htmlspecialchars($admin_error); ?></div>
              <?php endif; ?>
            </form>
            <div class="text-center mt-2 small">
              Already have an account? <a href="login.php" class="link-primary">Sign in</a>
            </div>
          </div>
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
