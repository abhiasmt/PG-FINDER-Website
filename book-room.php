<?php
session_start();
require_once 'db.php'; // uses $pdo

// Protect: Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$pg_id = isset($_GET['pgid']) ? intval($_GET['pgid']) : 0;

// Fetch PG details (optional, for display)
$stmt = $pdo->prepare("SELECT id, name FROM pgs WHERE id = ?");
$stmt->execute([$pg_id]);
$pg = $stmt->fetch(PDO::FETCH_ASSOC);

$successMsg = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $room_type = trim($_POST['room_type']);
    $checkin = $_POST['checkin_date'];
    $checkout = $_POST['checkout_date'];

    // Validation (add more as needed)
    if (!$room_type || !$checkin || !$checkout) {
        $error = "All fields are required!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, pg_id, room_type, checkin_date, checkout_date, status, payment_mode) VALUES (?, ?, ?, ?, ?, 'Pending', 'Manual')");
        $stmt->execute([$user_id, $pg_id, $room_type, $checkin, $checkout]);
        header("Location: booking-success.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Room | PG-Finder</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">
        <img src="assets/images/logo.png" width="36" class="me-2" alt="PG-Finder">PG-FINDER
      </a>
      <div class="ms-auto">
        <a class="btn btn-light text-primary" href="logout.php">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container my-5">
    <div class="mx-auto" style="max-width: 450px;">
      <div class="card shadow border-0 p-4">
        <h3 class="fw-bold mb-3">Book Room</h3>
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
          <div class="mb-2">
            <label class="form-label">PG Name</label>
            <input type="text" readonly class="form-control-plaintext" value="<?php echo htmlspecialchars($pg['name'] ?? ''); ?>">
            <input type="hidden" name="pg_id" value="<?php echo $pg_id; ?>">
          </div>
          <div class="mb-2">
            <label>Room Type</label>
            <select name="room_type" class="form-control" required>
              <option value="">Select...</option>
              <option value="Single">Single</option>
              <option value="Double">Double</option>
              <option value="Triple">Triple</option>
            </select>
          </div>
          <div class="mb-2">
            <label>Check-In Date</label>
            <input type="date" name="checkin_date" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Check-Out Date</label>
            <input type="date" name="checkout_date" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-success w-100 mt-2">
            <i class="bi bi-calendar-check me-2"></i> Book Now
          </button>
        </form>
        <div class="small text-muted mt-2">
          *No online payment required. Pay accommodation/advance charges directly to the PG owner at check-in.
        </div>
      </div>
    </div>
  </div>

  <footer class="bg-light text-center py-3 mt-5 border-top">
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
