<?php
session_start();
require_once 'db.php'; // uses $pdo as your PDO connection

$successMsg = $errorMsg = "";
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = trim($_POST['pg-name'] ?? '');
    $rent = intval($_POST['pg-rent'] ?? 0);
    $phone = trim($_POST['pg-phone'] ?? '');
    $address = trim($_POST['pg-address'] ?? '');
    $city = trim($_POST['pg-city'] ?? '');
    $sharing = isset($_POST['pg-sharing']) ? implode(", ", $_POST['pg-sharing']) : '';
    $amenities = isset($_POST['pg-amenities']) ? implode(", ", $_POST['pg-amenities']) : '';
    $desc = trim($_POST['pg-desc'] ?? '');
    $created_by = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;
    $images = [];
    $upload_dir = __DIR__ . "/uploads/"; // absolute server path
    $img_paths = []; // will store browser/external paths e.g. 'uploads/filename.jpg'

    // Ensure uploads folder exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (isset($_FILES['pg-photo']) && $_FILES['pg-photo']['name'][0] != "") {
        for ($i=0; $i < count($_FILES['pg-photo']['name']) && $i<3; $i++) {
            $tmp_name = $_FILES['pg-photo']['tmp_name'][$i];
            $ext = strtolower(pathinfo($_FILES['pg-photo']['name'][$i], PATHINFO_EXTENSION));
            if ($tmp_name && in_array($ext, ['jpg','jpeg','png','gif','webp','bmp'])) {
                $filename = 'pg_' . time() . '_' . mt_rand(1000,99999) . '.' . $ext;
                $dest = $upload_dir . $filename;
                $browser_path = 'uploads/' . $filename; // store relative path for DB and <img src>
                if (move_uploaded_file($tmp_name, $dest)) {
                    $img_paths[] = $browser_path;
                }
            }
        }
    }

    if(!$name || !$rent || !$phone || !$address || !$city || empty($img_paths)) {
        $errorMsg = "All fields and at least one photo are required!";
    } else {
        $sql = "INSERT INTO pgs (name, rent, phone, address, city, sharing, amenities, description, img1, img2, img3, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $res = $stmt->execute([
            $name, $rent, $phone, $address, $city, $sharing, $amenities, $desc,
            $img_paths[0] ?? null, $img_paths[1] ?? null, $img_paths[2] ?? null, $created_by
        ]);
        if ($res) {
            $successMsg = "PG Listing Uploaded Successfully! It is now live on listing page.";
            header("Location: pg-list.php?city=" . urlencode($city));
            exit;
        } else {
            $errorMsg = "Failed to save listing. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PG Upload | PG-Finder</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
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
      <div class="ms-auto d-flex">
        <?php if(isset($_SESSION['user_id'])): ?>
            <a class="btn btn-light text-primary" href="logout.php">Logout</a>
        <?php else: ?>
            <a class="btn btn-outline-light mx-2" href="login.php">Login</a>
            <a class="btn btn-light text-primary" href="signup.php">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-7">
        <div class="card shadow border-0 p-4">
          <h3 class="fw-bold mb-4 text-center">Upload Your PG Listing</h3>
          <?php if ($errorMsg): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMsg); ?></div>
          <?php elseif ($successMsg): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($successMsg); ?></div>
          <?php endif; ?>
          <form id="pg-upload-form" action="" method="post" enctype="multipart/form-data" autocomplete="on">
            <div class="mb-3">
              <label for="pg-photo" class="form-label">PG Photos <span class="text-muted small">(multiple allowed)</span></label>
              <input class="form-control" type="file" id="pg-photo" name="pg-photo[]" multiple accept="image/*" required>
            </div>
            <div class="mb-3">
              <label for="pg-name" class="form-label">PG/Hostel Name</label>
              <input type="text" class="form-control" id="pg-name" name="pg-name" required>
            </div>
            <div class="mb-3">
              <label for="pg-rent" class="form-label">Monthly Rent (₹)</label>
              <input type="number" class="form-control" id="pg-rent" name="pg-rent" required min="1000">
            </div>
            <div class="mb-3">
              <label for="pg-phone" class="form-label">Contact Phone Number</label>
              <input type="tel" class="form-control" id="pg-phone" name="pg-phone" required pattern="[0-9]{10}">
            </div>
            <div class="mb-3">
              <label for="pg-address" class="form-label">Full Address</label>
              <textarea class="form-control" id="pg-address" name="pg-address" rows="2" required></textarea>
            </div>
            <div class="mb-3">
              <label for="pg-city" class="form-label">City</label>
              <input type="text" class="form-control" id="pg-city" name="pg-city" required>
            </div>
            <div class="mb-3">
              <label for="pg-sharing" class="form-label">Available Sharing Options</label>
              <select class="form-select" id="pg-sharing" name="pg-sharing[]" multiple required>
                <option value="Single">Single</option>
                <option value="Double">Double</option>
                <option value="Triple">Triple</option>
                <option value="Dormitory">Dormitory</option>
              </select>
              <div class="form-text">Hold Ctrl (Cmd on Mac) to select multiple.</div>
            </div>
            <div class="mb-3">
              <label for="pg-amenities" class="form-label">Amenities</label>
              <div class="row">
                <div class="col-6 col-md-4">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="WiFi" id="wifi" name="pg-amenities[]">
                    <label class="form-check-label" for="wifi">WiFi</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Power Backup" id="backup" name="pg-amenities[]">
                    <label class="form-check-label" for="backup">Power Backup</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Meals" id="meals" name="pg-amenities[]">
                    <label class="form-check-label" for="meals">Meals Included</label>
                  </div>
                </div>
                <div class="col-6 col-md-4">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Toilet" id="toilet" name="pg-amenities[]">
                    <label class="form-check-label" for="toilet">Toilet</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Parking" id="parking" name="pg-amenities[]">
                    <label class="form-check-label" for="parking">Parking</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Housekeeping" id="housekeeping" name="pg-amenities[]">
                    <label class="form-check-label" for="housekeeping">Housekeeping</label>
                  </div>
                </div>
                <div class="col-6 col-md-4">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="AC" id="ac" name="pg-amenities[]">
                    <label class="form-check-label" for="ac">Air Conditioning</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Power Supply" id="powersupply" name="pg-amenities[]">
                    <label class="form-check-label" for="powersupply">24x7 Power Supply</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Common TV" id="tv" name="pg-amenities[]">
                    <label class="form-check-label" for="tv">Common TV</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label for="pg-desc" class="form-label">Short Description</label>
              <textarea class="form-control" id="pg-desc" name="pg-desc" rows="2" maxlength="200"></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Submit Listing</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <footer class="bg-light text-center py-3 border-top mt-5">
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
