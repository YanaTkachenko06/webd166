<?php
// Chapter 13: Display all quotations with admin edit/delete links.
define('TITLE', 'View All Quotes');
include 'templates/header.html';
if (!is_administrator()) {
    echo '<h2>Access Denied</h2><p class="error">Please log in.</p>';
    include 'templates/footer.html';
    exit;
}
require 'includes/db_connect.php';
$query = 'SELECT id, quote, source, favorite FROM quotes ORDER BY date_entered DESC, id DESC';
$result = mysqli_query($dbc, $query);
?>
<h2>All Quotes</h2>
<?php if ($result && mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <article class="quote-card">
            <blockquote><?= nl2br(escape_html($row['quote'])) ?></blockquote>
            <p>&mdash; <?= escape_html($row['source']) ?><?php if ($row['favorite'] == 1): ?> <strong>Favorite!</strong><?php endif; ?></p>
            <p><a href="edit_quote.php?id=<?= (int) $row['id'] ?>">Edit</a> | <a href="delete_quote.php?id=<?= (int) $row['id'] ?>">Delete</a></p>
        </article>
    <?php endwhile; ?>
<?php else: ?>
    <p>No quotes found.</p>
<?php endif; ?>
<?php mysqli_close($dbc); include 'templates/footer.html'; ?>
