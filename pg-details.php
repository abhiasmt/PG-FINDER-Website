<?php
session_start();
require_once 'db.php'; // Your PDO connection file

// GET PG ID from URL
$pgid = isset($_GET['pgid']) ? intval($_GET['pgid']) : 0;

// If no PG ID, redirect or show error
if (!$pgid) {
    header("Location: index.php");
    exit;
}

// Fetch the PG (hostel) details
$stmt = $pdo->prepare("SELECT * FROM pgs WHERE id = ?");
$stmt->execute([$pgid]);
$pg = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pg) {
    echo "<h2 class='text-center mt-5'>PG not found.</h2>";
    exit;
}

// Fetch testimonials for the PG (if you have such a table, adjust as needed)
$tstmt = $pdo->prepare("SELECT * FROM testimonials WHERE pg_id = ? ORDER BY created_at DESC LIMIT 3");
$tstmt->execute([$pgid]);
$testimonials = $tstmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare amenities as an array
$amenities = !empty($pg['amenities']) ? explode(',', $pg['amenities']) : [];
// Prepare images
$images = [];
foreach (['img1', 'img2', 'img3'] as $key) {
    if (!empty($pg[$key])) $images[] = $pg[$key];
}
if (empty($images)) $images[] = 'assets/images/default-pg.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($pg['name']); ?> | PG Details | PG-Finder</title>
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
      <div class="d-flex">
        <?php if (isset($_SESSION['user_id'])): ?>
          <span class="navbar-text text-white fw-semibold me-3">
            Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
          </span>
          <?php if ($_SESSION['user_type'] === 'admin' || $_SESSION['user_type'] === 'staff'): ?>
            <a class="btn btn-outline-light mx-2" href="seller-upload.php">Upload New PG</a>
          <?php endif; ?>
          <a class="btn btn-light text-primary" href="logout.php">Logout</a>
        <?php else: ?>
          <a class="btn btn-outline-light mx-2" href="login.php">Login</a>
          <a class="btn btn-light text-primary" href="signup.php">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- Breadcrumbs -->
  <div class="container mt-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="pg-list.php?city=<?php echo urlencode($pg['city']); ?>"><?php echo htmlspecialchars($pg['city']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($pg['name']); ?></li>
      </ol>
    </nav>
  </div>

  <!-- PG Content -->
  <div class="container my-4">
    <div class="row gy-4">
      <!-- Images Carousel -->
      <div class="col-md-7">
        <div id="pgCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
          <div class="carousel-inner rounded-4 shadow">
            <?php foreach ($images as $i => $img): ?>
              <div class="carousel-item<?php if($i == 0) echo ' active'; ?>">
                <img src="<?php echo htmlspecialchars($img); ?>" class="d-block w-100" alt="PG Image <?php echo $i+1; ?>">
              </div>
            <?php endforeach; ?>
          </div>
          <?php if (count($images) > 1): ?>
          <button class="carousel-control-prev" type="button" data-bs-target="#pgCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#pgCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
          <?php endif; ?>
        </div>
        <!-- Amenities & Details -->
        <div class="row g-4">
          <div class="col-12 col-md-6">
            <h6 class="fw-bold mb-2">Amenities</h6>
            <ul class="list-group list-group-flush mb-2">
              <?php foreach ($amenities as $am): ?>
                <li class="list-group-item px-0 py-1"><?php echo htmlspecialchars(trim($am)); ?></li>
              <?php endforeach; ?>
              <?php if (empty($amenities)): ?>
                <li class="list-group-item px-0 py-1 text-muted">No amenities listed.</li>
              <?php endif; ?>
            </ul>
          </div>
          <div class="col-12 col-md-6">
            <h6 class="fw-bold mb-2">About</h6>
            <p class="small mb-1"><?php echo htmlspecialchars($pg['desc']); ?></p>
            <h6 class="fw-bold mb-1 mt-3">Address</h6>
            <p class="small mb-0"><?php echo htmlspecialchars($pg['address']); ?></p>
          </div>
        </div>
      </div>
      <!-- Summary & Interaction -->
      <div class="col-md-5">
        <div class="card shadow city-card border-0 p-2">
          <div class="card-body">
            <h3 class="fw-bold mb-1" id="pg-name"><?php echo htmlspecialchars($pg['name']); ?></h3>
            <span class="badge <?php echo $pg['available'] ? 'bg-success' : 'bg-danger'; ?> mb-2">
              <?php echo $pg['available'] ? 'Available' : 'Full'; ?>
            </span>
            <div class="mb-2">
              <span class="fw-semibold">₹<?php echo number_format($pg['rent']); ?></span>
              <span class="text-muted">/ month</span>
              <span class="mx-3"><i class="bi bi-star-fill text-warning"></i> <?php echo htmlspecialchars($pg['rating']); ?></span>
            </div>
            <!-- Interactions -->
            <div class="d-flex align-items-center mb-3">
              <button class="btn btn-outline-danger heart-btn me-2" title="Mark as Interested" <?php if(!isset($_SESSION['user_id'])) echo 'disabled'; ?> >
                <i class="bi bi-heart"></i>
              </button>
              <span class="interested-count text-danger"><?php echo (int)$pg['users_interested']; ?> Interested</span>
            </div>
            <!-- Testimonials -->
            <h6 class="fw-bold mt-3 mb-2">Recent Testimonials</h6>
            <?php if($testimonials): ?>
              <?php foreach($testimonials as $t): ?>
                <div class="border rounded p-2 bg-light small mb-2">
                  "<?php echo htmlspecialchars($t['testimonial']); ?>"<br>
                  <span class="fw-semibold">– <?php echo htmlspecialchars($t['name']); ?></span>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="border rounded p-2 bg-light small mb-2">No testimonials yet.</div>
            <?php endif; ?>

            <a href="pg-booking.php?pgid=<?php echo $pg['id']; ?>" class="btn btn-success btn-lg w-100 mt-4 book-now-btn">
              <i class="bi bi-calendar-check me-2"></i>Book Now
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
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
