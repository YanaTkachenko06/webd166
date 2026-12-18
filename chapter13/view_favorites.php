<?php
// Chapter 13: Store all favorite quote rows in a two-dimensional array.
// Collect rows with while and display them in a table with foreach.
define('TITLE', 'View Favorites');
include 'templates/header.html';
require 'includes/db_connect.php';
$query = 'SELECT quote, source FROM quotes WHERE favorite = 1 ORDER BY date_entered DESC, id DESC';
$result = mysqli_query($dbc, $query);
$results = [];
// Each associative row becomes an element in the two-dimensional array.
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
    mysqli_free_result($result);
}
mysqli_close($dbc);
?>
<h2>Favorite Quotations</h2>
<?php if (count($results) > 0): ?>
<table>
    <thead><tr><th scope="col">Quotation</th><th scope="col">Source</th></tr></thead>
    <tbody>
    <?php foreach ($results as $row): ?>
        <tr>
            <td><?= nl2br(escape_html($row['quote'])) ?></td>
            <td><?= escape_html($row['source']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No favorites have been selected yet.</p>
<?php endif; ?>
<?php include 'templates/footer.html'; ?>
