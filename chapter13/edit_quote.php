<?php
// Chapter 13: Edit a quotation. IDs are validated as positive integers.
// Replace BADWORD (any capitalization) before saving a quotation.
define('TITLE', 'Edit a Quote');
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
        $quote = trim((string) ($_POST['quote'] ?? ''));
        $source = trim((string) ($_POST['source'] ?? ''));
        $favorite = isset($_POST['favorite']) ? 1 : 0;
        if ($quote !== '' && $source !== '') {
            // Filter the quotation before sending it to the prepared statement.
            $quote = preg_replace('/BADWORD/i', '*******', $quote);
            $query = 'UPDATE quotes SET quote = ?, source = ?, favorite = ? WHERE id = ?';
            $stmt = mysqli_prepare($dbc, $query);
            mysqli_stmt_bind_param($stmt, 'ssii', $quote, $source, $favorite, $id);
            $message = mysqli_stmt_execute($stmt) ? 'Quote updated.' : 'Could not update the quotation.';
            mysqli_stmt_close($stmt);
        } else {
            $message = 'Enter both a quotation and a source.';
        }
    }
    // Use a prepared statement for the ID received from the URL or form.
    $stmt = mysqli_prepare($dbc, 'SELECT id, quote, source, favorite FROM quotes WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}
?>
<h2>Edit a Quotation</h2>
<?php if ($message !== ''): ?><p role="status"><?= escape_html($message) ?></p><?php endif; ?>
<?php if ($row): ?>
<form action="edit_quote.php" method="post">
    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
    <p><label for="quote">Quote</label><textarea id="quote" name="quote" rows="5" required><?= escape_html($row['quote']) ?></textarea></p>
    <p><label for="source">Source</label><input id="source" name="source" value="<?= escape_html($row['source']) ?>" required></p>
    <p><label><input type="checkbox" name="favorite" value="yes" <?= $row['favorite'] == 1 ? 'checked' : '' ?>> Favorite quotation</label></p>
    <button type="submit">Update Quote</button>
</form>
<?php else: ?>
    <p class="error">Quotation not found or invalid ID.</p>
<?php endif; ?>
<?php mysqli_close($dbc); include 'templates/footer.html'; ?>
