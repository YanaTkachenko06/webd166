<?php
// Chapter 13: Confirm a deletion before deleting with POST.
define('TITLE', 'Delete a Quote');
include 'templates/header.html';
if (!is_administrator()) {
    echo '<h2>Access Denied</h2><p class="error">Please log in.</p>';
    include 'templates/footer.html';
    exit;
}
require 'includes/db_connect.php';
$id = filter_var($_POST['id'] ?? $_GET['id'] ?? null, FILTER_VALIDATE_INT);
$message = '';
$row = false;
if ($id !== false && $id !== null && $id > 0) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = mysqli_prepare($dbc, 'DELETE FROM quotes WHERE id = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        if (mysqli_stmt_affected_rows($stmt) === 1) {
            $message = 'The quotation was deleted.';
        } else {
            $message = 'No quotation was deleted.';
        }
        mysqli_stmt_close($stmt);
    } else {
        $stmt = mysqli_prepare($dbc, 'SELECT id, quote, source FROM quotes WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }
}
?>
<h2>Delete a Quotation</h2>
<?php if ($message !== ''): ?>
    <p role="status"><?= escape_html($message) ?></p><p><a href="view_quotes.php">Return to all quotes</a></p>
<?php elseif ($row): ?>
    <p>Are you sure you want to delete this quote?</p>
    <blockquote><?= nl2br(escape_html($row['quote'])) ?></blockquote>
    <p>&mdash; <?= escape_html($row['source']) ?></p>
    <form action="delete_quote.php" method="post">
        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
        <button type="submit">Yes, Delete This Quote</button>
        <a href="view_quotes.php">Cancel</a>
    </form>
<?php else: ?>
    <p class="error">Quotation not found or invalid ID.</p>
<?php endif; ?>
<?php mysqli_close($dbc); include 'templates/footer.html'; ?>
