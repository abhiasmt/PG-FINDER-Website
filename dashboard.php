<?php
session_start();
require_once 'db.php';

// Check: Only allow admins/staff (i.e. PG "owners")
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['admin','staff'])) {
    header("Location: login.php");
    exit;
}
$owner_id = $_SESSION['user_id'];

// Fetch profile (optional, for display)
$stmt = $pdo->prepare("SELECT name, email FROM users WHERE id=?");
$stmt->execute([$owner_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch all PGs uploaded by this owner
$pgs = [];
$pstmt = $pdo->prepare("SELECT id, name FROM pgs WHERE created_by=?");
$pstmt->execute([$owner_id]);
while ($row = $pstmt->fetch(PDO::FETCH_ASSOC)) {
    $pgs[$row['id']] = $row['name'];
}

// Fetch all bookings for PGs owned by this user
$bookings = [];
if ($pgs) {
    $placeholders = implode(',', array_fill(0, count($pgs), '?'));
    $bstmt = $pdo->prepare("SELECT b.*, u.name AS user_name, u.email AS user_email, p.name AS pg_name 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        JOIN pgs p ON b.pg_id = p.id 
        WHERE b.pg_id IN ($placeholders)
        ORDER BY b.created_at DESC");
    $bstmt->execute(array_keys($pgs));
    while ($row = $bstmt->fetch(PDO::FETCH_ASSOC)) {
        $bookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PG-Finder | Owner Dashboard</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">
      <img src="assets/images/logo.png" class="me-2" alt="PG-Finder" height="48"> PG-Finder
    </a>
    <div class="ms-auto d-flex">
      <!-- Add the Seller Upload button here -->
      <a class="btn btn-outline-light mx-2" href="seller-upload.php">
        <i class="bi bi-plus-circle me-1"></i>Upload New PG
      </a>
      <a class="btn btn-outline-light mx-2" href="logout.php">Logout</a>
    </div>
  </div>
</nav>


  <div class="container py-5">
    <h2 class="fw-bold mb-4 text-center">My PG Bookings</h2>
    <div class="mb-3"><strong>Owner:</strong> <?php echo htmlspecialchars($user['name']); ?> (<?php echo htmlspecialchars($user['email']); ?>)</div>
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead>
          <tr>
            <th>PG Name</th>
            <th>Booked By</th>
            <th>Email</th>
            <th>Room</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Status</th>
            <th>Booked At</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($bookings): foreach ($bookings as $b): ?>
          <tr>
            <td><?php echo htmlspecialchars($b['pg_name']); ?></td>
            <td><?php echo htmlspecialchars($b['user_name']); ?></td>
            <td><?php echo htmlspecialchars($b['user_email']); ?></td>
            <td><?php echo htmlspecialchars($b['room_type']); ?></td>
            <td><?php echo htmlspecialchars(date('M d, Y', strtotime($b['checkin_date']))); ?></td>
            <td><?php echo htmlspecialchars(date('M d, Y', strtotime($b['checkout_date']))); ?></td>
            <td>
              <?php if($b['status'] == 'Confirmed'): ?>
                <span class="badge bg-success">Confirmed</span>
              <?php elseif($b['status'] == 'Cancelled'): ?>
                <span class="badge bg-danger">Cancelled</span>
              <?php else: ?>
                <span class="badge bg-secondary"><?php echo htmlspecialchars($b['status']); ?></span>
              <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars(date('M d, Y h:iA', strtotime($b['created_at']))); ?></td>
            <td>
              <!-- Owners/admins can mark as Confirmed/Cancelled if desired -->
              <?php if($b['status'] == 'Pending'): ?>
                <form method="post" action="update-booking-status.php" style="display:inline;">
                  <input type="hidden" name="booking_id" value="<?php echo (int)$b['id']; ?>">
                  <input type="hidden" name="action" value="confirm">
                  <button type="submit" class="btn btn-success btn-sm mb-1">Confirm</button>
                </form>
                <form method="post" action="update-booking-status.php" style="display:inline;">
                  <input type="hidden" name="booking_id" value="<?php echo (int)$b['id']; ?>">
                  <input type="hidden" name="action" value="cancel">
                  <button type="submit" class="btn btn-danger btn-sm mb-1">Cancel</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="9" class="text-center text-muted">No bookings yet for your PGs.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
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
