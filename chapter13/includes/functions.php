<?php
// Chapter 13: Functions and shared values.
// Set my name for the shared footer.
// The session stores the administrator login between pages.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$name = 'Yana Tkachenko';

function is_administrator(): bool {
    return isset($_SESSION['administrator']) && $_SESSION['administrator'] === true;
}

// Escape text when it is displayed in HTML (not before saving it).
function escape_html(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
