<?php
session_start();
require_once 'db.php'; // DB connection as per previous example

// Inputs from search/city-icon-click:
$q    = trim($_GET['q'] ?? '');
$city = trim($_GET['city'] ?? '');

$where = '';
$params = [];
$title = 'All PGs';

// If search
if ($q !== '') {
    $title = 'Search results for: ' . htmlspecialchars($q);
    $where = "WHERE name LIKE ? OR city LIKE ? OR college LIKE ? OR address LIKE ? OR CAST(rent AS CHAR) LIKE ?";
    $search_term = '%' . $q . '%';
    $params = [$search_term, $search_term, $search_term, $search_term, $search_term];
}
// If city icon click
elseif ($city !== '') {
    $title = 'PGs in ' . htmlspecialchars($city);
    $where = "WHERE city = ?";
    $params = [$city];
}
else {
    $title = "Browse PGs";
}

// Query results from DB
$stmt = $pdo->prepare("SELECT * FROM pgs $where ORDER BY rating DESC, rent ASC");
$stmt->execute($params);
$pgs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $title; ?> | PG-Finder</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
<!-- Navbar (repeat as in index) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">
      <img src="assets/images/logo.png" width="36" class="me-2" alt="PG-Finder">
      PG-FINDER 
    </a>
    <div class="d-flex">
      <?php if(isset($_SESSION['user_id'])): ?>
        <span class="navbar-text text-white fw-semibold me-3">
          Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        </span>
        <?php if($_SESSION['user_type']=='admin' || $_SESSION['user_type']=='staff'): ?>
        <a class="btn btn-outline-light mx-2" href="seller-upload.php">Dashboard</a>
        <?php endif; ?>
        <a class="btn btn-light text-primary" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="btn btn-outline-light mx-2" href="login.php">Login</a>
        <a class="btn btn-light text-primary" href="signup.php">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <?php if($city) echo '<li class="breadcrumb-item active">' . htmlspecialchars($city) . '</li>'; ?>
      <?php if($q) echo '<li class="breadcrumb-item active">' . htmlspecialchars($q) . '</li>'; ?>
    </ol>
  </nav>
  <h2 class="fw-bold mb-2"><?php echo $title; ?></h2>
</div>

<!-- PG Cards List -->
<div class="container pb-5">
  <div class="row" id="pg-card-list">
    <?php if(empty($pgs)): ?>
      <div class="col-12 text-center py-5 text-muted">No PG found for your search.</div>
    <?php endif; ?>
    <?php foreach($pgs as $pg): ?>
      <div class="col-md-4 mb-4">
        <div class="card pg-card shadow border-0 h-100">
          <img src="<?php echo htmlspecialchars($pg['img1'] ?: 'assets/images/default-pg.jpg'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($pg['name']); ?>">
          <div class="card-body">
            <h5 class="card-title mb-2"><?php echo htmlspecialchars($pg['name']); ?></h5>
            <div class="mb-2">
              <span class="badge <?php echo $pg['available'] ? 'bg-success' : 'bg-danger'; ?>">
                <?php echo $pg['available'] ? 'Available' : 'Full'; ?>
              </span>
            </div>
            <div class="mb-2 fs-6">
              <span class="fw-semibold text-success">₹<?php echo number_format($pg['rent']); ?></span>
              <span class="text-muted ms-2">/month</span>
              <span class="float-end text-warning">
                <i class="bi bi-star-fill"></i> <?php echo htmlspecialchars($pg['rating']); ?>
              </span>
            </div>
            <div class="mb-2 small text-muted">
              <?php echo htmlspecialchars($pg['address']); ?>
              <?php if($pg['college']) echo " | Near " . htmlspecialchars($pg['college']); ?>
            </div>
            <div class="mb-2 small">
              <strong>Amenities:</strong> <?php echo htmlspecialchars($pg['amenities']); ?>
            </div>
            <div class="d-flex align-items-center">
              <a href="pg-details.php?pgid=<?php echo $pg['id']; ?>" class="btn btn-outline-primary btn-sm me-2">View</a>
              <button class="btn btn-link heart-btn p-0" title="Mark as interested" <?php if(!isset($_SESSION['user_id'])) echo 'disabled'; ?>>
                <i class="bi bi-heart"></i> <span class="interested-count"><?php echo (int)$pg['users_interested']; ?></span>
              </button>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</body>
</html>
