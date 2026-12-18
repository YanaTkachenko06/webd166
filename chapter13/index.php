<?php
// Chapter 13: Show the latest, random, or favorite quotation.
// Set the personalized visitor cookie before sending HTML output.
setcookie('webd166', 'YANA WAS HERE', time() + 3600, '/');
define('TITLE', 'Quotes Home');
include 'templates/header.html';
require 'includes/db_connect.php';

if (isset($_GET['random'])) {
    $query = 'SELECT id, quote, source, favorite FROM quotes ORDER BY RAND() LIMIT 1';
} elseif (isset($_GET['favorite'])) {
    $query = 'SELECT id, quote, source, favorite FROM quotes WHERE favorite = 1 ORDER BY RAND() LIMIT 1';
} else {
    $query = 'SELECT id, quote, source, favorite FROM quotes ORDER BY date_entered DESC, id DESC LIMIT 1';
}
$result = mysqli_query($dbc, $query);
echo '<h2>Quotation</h2>';
if ($result && ($row = mysqli_fetch_assoc($result))) {
    echo '<blockquote>' . nl2br(escape_html($row['quote'])) . '</blockquote>';
    echo '<p>&mdash; ' . escape_html($row['source']) . '</p>';
    if ($row['favorite'] == 1) echo '<p><strong>Favorite!</strong></p>';
    if (is_administrator()) {
        $id = (int) $row['id'];
        echo '<p><a href="edit_quote.php?id=' . $id . '">Edit</a> | <a href="delete_quote.php?id=' . $id . '">Delete</a></p>';
    }
} else {
    echo '<p>No quotation was found. Add some quotes or select a different view.</p>';
}
mysqli_close($dbc);
include 'templates/footer.html';
