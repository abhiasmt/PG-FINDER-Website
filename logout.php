<?php
session_start();
session_unset();     // Removes all session variables
session_destroy();   // Destroys the session
header("Location: index.php"); // or you can use login.php if you want
exit;
?>
