<?php
// Chapter 13: Basic classroom login with PHP sessions.
// Local learning example only: the fixed demonstration login is NOT production authentication.
require_once 'includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    // Demonstration values only. Do not reuse a personal password here.
    if ($email === 'admin@example.com' && $password === 'classdemo') {
        session_regenerate_id(true);
        $_SESSION['administrator'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Email or password did not match.';
    }
}
define('TITLE', 'Login');
include 'templates/header.html';
?>
<h2>Administrator Login</h2>
<?php if ($error !== ''): ?><p class="error"><?= escape_html($error) ?></p><?php endif; ?>
<?php if (is_administrator()): ?>
    <p>You are logged in.</p>
<?php else: ?>
<form action="login.php" method="post">
    <p><label for="email">Email</label><input id="email" type="email" name="email" required></p>
    <p><label for="password">Password</label><input id="password" type="password" name="password" required></p>
    <button type="submit">Log In</button>
</form>
<?php endif; ?>
<?php include 'templates/footer.html'; ?>
