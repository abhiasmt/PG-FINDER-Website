<?php
// ---------- PG-Finder Database Connection and Utilities ----------

// ------------- CONFIG SECTION (edit these for your hosting) -------------
$DB_HOST = 'localhost';
$DB_NAME = 'pgfinder';       // Your database name
$DB_USER = 'root';
$DB_PASS = '';


// ------------- PDO Connection -------------
try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER, $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Production: log error, show user-friendly page. For dev, show error or die.
    die("Database connection failed: " . $e->getMessage());
}

// ------------- UTILITY FUNCTIONS -------------

/**
 * Escape (htmlspecialchars) for safe output in HTML.
 * Usage: echo esc($val);
 */
function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Check if a user is admin (seller/owner) or staff
 */
function is_admin() {
    return (isset($_SESSION['user_type']) && in_array($_SESSION['user_type'], ['admin', 'staff']));
}

/**
 * Get current logged-in user ID or return null
 */
function current_user_id() {
    return isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;
}

/**
 * Get current user type (user/admin/staff)
 */
function current_user_type() {
    return isset($_SESSION['user_type']) ? $_SESSION['user_type'] : null;
}

?>
