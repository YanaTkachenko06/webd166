<?php
// Chapter 13: MySQL database connection using mysqli.
// Update these values for your LOCAL database. Never commit real passwords to GitHub.
$dbc = mysqli_connect('localhost', 'root', '', 'myquotes');

if (!$dbc) {
    exit('Database connection failed. Check includes/db_connect.php.');
}

// Use the same character set in PHP and the MySQL table.
mysqli_set_charset($dbc, 'utf8mb4');
