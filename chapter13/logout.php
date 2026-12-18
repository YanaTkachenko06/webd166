<?php
// Chapter 13: Log out by removing the administrator session value.
require_once 'includes/functions.php';
unset($_SESSION['administrator']);
session_regenerate_id(true);
define('TITLE', 'Logout');
include 'templates/header.html';
?>
<h2>Logged Out</h2>
<p>You are now logged out.</p>
<?php include 'templates/footer.html'; ?>
