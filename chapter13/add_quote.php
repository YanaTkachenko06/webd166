<?php
// Chapter 13: Add a quotation using mysqli.
// Replace BADWORD (any capitalization) before saving a quotation.
define('TITLE', 'Add a Quote');
include 'templates/header.html';
if (!is_administrator()) {
    echo '<h2>Access Denied</h2><p class="error">Please log in.</p>';
    include 'templates/footer.html';
    exit;
}
$message = '';
$quote = '';
$source = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quote = trim((string) ($_POST['quote'] ?? ''));
    $source = trim((string) ($_POST['source'] ?? ''));
    $favorite = isset($_POST['favorite']) ? 1 : 0;
    if ($quote !== '' && $source !== '') {
        // Filter the quotation before sending it to the prepared statement.
        $quote = preg_replace('/BADWORD/i', '*******', $quote);
        require 'includes/db_connect.php';
        // A prepared statement keeps form values separate from the SQL query.
        $query = 'INSERT INTO quotes (quote, source, favorite) VALUES (?, ?, ?)';
        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param($stmt, 'ssi', $quote, $source, $favorite);
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Quotation added successfully.';
            $quote = '';
            $source = '';
        } else {
            $message = 'Could not save the quotation.';
        }
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
    } else {
        $message = 'Enter both a quotation and a source.';
    }
}
?>
<h2>Add a Quotation</h2>
<?php if ($message !== ''): ?><p role="status"><?= escape_html($message) ?></p><?php endif; ?>
<form action="add_quote.php" method="post">
    <p><label for="quote">Quote</label><textarea id="quote" name="quote" rows="5" required><?= escape_html($quote) ?></textarea></p>
    <p><label for="source">Source</label><input id="source" name="source" value="<?= escape_html($source) ?>" required></p>
    <p><label><input type="checkbox" name="favorite" value="yes"> Favorite quotation</label></p>
    <button type="submit">Add This Quote</button>
</form>
<?php include 'templates/footer.html'; ?>
