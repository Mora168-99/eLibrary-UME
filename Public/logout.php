
<?php
session_start();

// Clear all session data
$_SESSION = [];

// Destroy the login session
session_destroy();

// Return to homepage
header('Location: /eLibrary-UME/index.php');
exit;
