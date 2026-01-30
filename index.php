<?php
session_start();
// Detect login and user type for navbar logic
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_type = $is_logged_in && isset($_SESSION['user_type']) ? $_SESSION['user_type'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PG-Finder | Home</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">
        <img src="assets/images/logo.png" width="36" class="me-2" alt="PG-Finder">
        PG-FINDER 
      </a>
      <div class="d-flex">
        <?php if($is_logged_in): ?>
          <span class="navbar-text text-white fw-semibold me-3">
            Hello, <?php echo htmlspecialchars($user_name); ?>
          </span>
          <?php if($user_type === 'admin' || $user_type === 'staff'): ?>
            <!-- Dashboard/Seller Upload button only for sellers/admins; adjust link as needed -->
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

  <!-- Hero Section -->
  <section class="text-center bg-light py-5">
    <div class="container">
      <h1 class="display-5 fw-bold mb-3">Find Your Ideal PG Accommodation</h1>
      <p class="lead mb-4">Browse, search & shortlist the best Paying Guest stays in major Northeast cities and colleges.</p>
      <!-- Search Bar -->
      <form id="search-form" class="d-flex justify-content-center mb-4" action="pg-list.php" method="get">
        <input name="city" type="text" class="form-control w-50 rounded-start" placeholder="Enter city or college..." required list="city-datalist">
        <button class="btn btn-primary rounded-end px-4" type="submit">Search</button>
        <datalist id="city-datalist">
          <option value="Guwahati"><option value="Shillong"><option value="Imphal">
          <option value="Silchar"><option value="Dibrugarh"><option value="Jorhat">
        </datalist>
      </form>
    </div>
  </section>

  <!-- Professional City Cards Section -->
  <section class="container my-5">
    <h4 class="mb-4 fw-bold text-center">Browse by Popular Cities</h4>
    <div class="row g-4 justify-content-center">
      <div class="col-6 col-md-3">
        <a href="pg-list.php?city=Guwahati" class="text-decoration-none">
          <div class="card city-card shadow-sm border-0 text-center h-100">
            <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?fit=crop&w=400&q=80"
                 class="card-img-top rounded-top city-img" alt="Guwahati River View">
            <div class="card-body">
              <h5 class="card-title mb-1">Guwahati</h5>
              <p class="card-text small text-muted">Gateway of Assam</p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="pg-list.php?city=Silchar" class="text-decoration-none">
          <div class="card city-card shadow-sm border-0 text-center h-100">
            <img src="https://images.unsplash.com/photo-1519125323398-675f0ddb6308?fit=crop&w=400&q=80"
                 class="card-img-top rounded-top city-img" alt="Silchar">
            <div class="card-body">
              <h5 class="card-title mb-1">Silchar</h5>
              <p class="card-text small text-muted">Barak Valley Hub</p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="pg-list.php?city=Jorhat" class="text-decoration-none">
          <div class="card city-card shadow-sm border-0 text-center h-100">
            <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?fit=crop&w=400&q=80"
                 class="card-img-top rounded-top city-img" alt="Jorhat">
            <div class="card-body">
              <h5 class="card-title mb-1">Jorhat</h5>
              <p class="card-text small text-muted">Cultural Capital of Assam</p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="pg-list.php?city=Shillong" class="text-decoration-none">
          <div class="card city-card shadow-sm border-0 text-center h-100">
            <img src="https://images.unsplash.com/photo-1424746219973-8fe3bd07d8e3?fit=crop&w=400&q=80"
                 class="card-img-top rounded-top city-img" alt="Shillong">
            <div class="card-body">
              <h5 class="card-title mb-1">Shillong</h5>
              <p class="card-text small text-muted">Scotland of the East</p>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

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
</body>
</html>
