<?php
// WEBD166 Chapter 12 — edit_entry.php
// Goal: retrieve ONE blog entry, show a sticky edit form, and UPDATE it.
// Reuse patterns from add_entry.php and delete_entry.php.

declare(strict_types=1);
require_once __DIR__ . '/db.php';

$message = '';
$id = valid_id(
    ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
        ? ($_POST['id'] ?? null)
        : ($_GET['id'] ?? null)
);
$title = '';
$entry = '';
$showForm = false;
$token = csrf_token();

if ($id === null) {
    http_response_code(400);
    $message = 'A valid blog entry ID is required.';
} elseif (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // Reuse the POST, CSRF, and form-validation patterns from add_entry.php.
    $title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
    $entry = is_string($_POST['entry'] ?? null) ? trim($_POST['entry']) : '';
    $showForm = true; // Keep submitted values visible if validation fails.

    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        $message = 'The form expired. Refresh and try again.';
    } elseif ($title === '' || $entry === '' || title_too_long($title)) {
        $message = 'Enter a title (up to 100 characters) and an entry.';
    } else {
        try {
            $dbc = db_connect();

            // Prepare the UPDATE and bind the values in placeholder order.
            $stmt = $dbc->prepare(
                'UPDATE entries SET title = ?, entry = ? WHERE id = ?'
            );
            $stmt->bind_param('ssi', $title, $entry, $id);
            $stmt->execute();
            $changed = $stmt->affected_rows;
            $stmt->close();

            // Zero changed rows can mean the text was unchanged or the ID is missing.
            $exists = true;
            if ($changed === 0) {
                $stmt = $dbc->prepare('SELECT id FROM entries WHERE id = ?');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $result = $stmt->get_result();
                $exists = $result->fetch_assoc() !== null;
                $result->free();
                $stmt->close();
            }

            $dbc->close();
            if ($exists) {
                header('Location: view_entries.php?updated=1', true, 303);
                exit;
            }

            http_response_code(404);
            $message = 'This blog entry no longer exists.';
            $showForm = false;
        } catch (mysqli_sql_exception $error) {
            log_database_error($error);
            http_response_code(500);
            $message = 'Unable to update the blog entry.';
        }
    }
} else {
    // GET: retrieve the original values for the editing form.
    try {
        $dbc = db_connect();

        // Reuse the prepared SELECT-by-ID pattern from delete_entry.php.
        $stmt = $dbc->prepare('SELECT title, entry FROM entries WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $result->free();
        $stmt->close();

        $dbc->close();
        if ($row === null) {
            http_response_code(404);
            $message = 'Blog entry not found.';
        } else {
            $title = (string) $row['title'];
            $entry = (string) $row['entry'];
            $showForm = true;
        }
    } catch (mysqli_sql_exception $error) {
        log_database_error($error);
        http_response_code(500);
        $message = 'Unable to retrieve the blog entry.';
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit a Blog Entry</title>
    <link rel="stylesheet" href="blog.css">
</head>

<body>
    <main>
        <h1>Edit a Blog Entry</h1>
        <p><a href="view_entries.php">Back to entries</a></p>

        <?php if ($message !== ''): ?>
            <p class="error" role="alert"><?= e($message) ?></p>
        <?php endif; ?>

        <?php if ($showForm && $id !== null): ?>
            <form method="post">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

                <label for="title">Entry title</label>
                <input id="title" type="text" name="title" maxlength="100"
                    value="<?= e($title) ?>" required>

                <label for="entry">Entry text</label>
                <textarea id="entry" name="entry" rows="6" required><?= e($entry) ?></textarea>

                <!-- e() escapes HTML special characters. Submitted values are stored
                 in $title and $entry so they stay visible after validation errors. -->
                <div class="actions">
                    <button type="submit">Update this entry</button>
                    <a href="view_entries.php">Cancel</a>
                </div>
            </form>
        <?php endif; ?>
    </main>
</body>

</html>