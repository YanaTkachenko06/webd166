<?php // Modernized Script 12.5: prepared INSERT plus Post-Redirect-Get.
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$title = '';
$entry = '';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
    $entry = is_string($_POST['entry'] ?? null) ? trim($_POST['entry']) : '';
    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        $message = 'The form expired. Refresh and try again.';
    } elseif ($title === '' || $entry === '' || title_too_long($title)) {
        $message = 'Enter a title (up to 100 characters) and an entry.';
    } else {
        try {
            $dbc = db_connect();
            $stmt = $dbc->prepare('INSERT INTO entries (title, entry) VALUES (?, ?)');
            $stmt->bind_param('ss', $title, $entry);
            $stmt->execute();
            $stmt->close();
            $dbc->close();
            header('Location: view_entries.php?added=1', true, 303);
            exit;
        } catch (mysqli_sql_exception $error) {
            log_database_error($error);
            http_response_code(500);
            $message = 'Could not save the entry. Check the database connection and table.';
        }
    }
}
$token = csrf_token();
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Add a Blog Entry</title><link rel="stylesheet" href="blog.css"></head>
<body><main>
<h1>Add a Blog Entry</h1>
<?php if ($message !== ''): ?><p role="alert" class="error"><?= e($message) ?></p><?php endif; ?>
<form method="post">
  <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
  <label for="title">Entry title</label>
  <input id="title" name="title" type="text" maxlength="100" value="<?= e($title) ?>" required>
  <label for="entry">Entry text</label>
  <textarea id="entry" name="entry" rows="6" required><?= e($entry) ?></textarea>
  <div class="actions"><button type="submit">Post this entry</button><a href="view_entries.php">View entries</a></div>
</form>
</main></body></html>
