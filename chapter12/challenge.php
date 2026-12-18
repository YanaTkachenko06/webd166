<?php
// WEBD166 Chapter 12 — OPTIONAL EXTRA CREDIT
// One PHP file: SELECT (list), UPDATE (edit), DELETE (confirm).
// This is a modern MySQLi adaptation of the one-file challenge concept.
// Use MySQLi and reuse db.php.

declare(strict_types=1);
require_once __DIR__ . '/db.php';

$message = '';
$entries = [];
$selected = null;
$title = '';
$entry = '';
$token = csrf_token();
$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$action = $isPost ? ($_POST['action'] ?? 'list') : ($_GET['action'] ?? 'list');
$id = valid_id($isPost ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));

// Only these actions are supported. Keep DELETE behind a POST confirmation.
if (!in_array($action, ['list', 'edit', 'update', 'confirm_delete', 'delete'], true)) {
    http_response_code(400);
    $message = 'Unknown action.';
    $action = 'list';
}

if (in_array($action, ['edit', 'update', 'confirm_delete', 'delete'], true) && $id === null) {
    http_response_code(400);
    $message = 'A valid record ID is required.';
    $action = 'list';
}

try {
    $dbc = db_connect();

    if ($action === 'list') {
        // A working example: the fixed SELECT query from view_entries.php.
        $result = $dbc->query(
            'SELECT id, title, entry, date_entered FROM entries ORDER BY date_entered DESC, id DESC'
        );
        $entries = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    }

    if (($action === 'edit' || $action === 'confirm_delete') && $id !== null) {
        // Retrieve the selected record for editing or deletion confirmation.
        $stmt = $dbc->prepare('SELECT title, entry FROM entries WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $selected = $result->fetch_assoc();
        $result->free();
        $stmt->close();

        if ($selected === null) {
            http_response_code(404);
            $message = 'Blog entry not found.';
        }
    }

    if ($action === 'update') {
        // Only accept an update submitted through the form.
        if (!$isPost || !csrf_valid($_POST['csrf_token'] ?? null)) {
            http_response_code(400);
            $message = 'Invalid or expired form. Open the entry and try again.';
        } else {
            $title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
            $entry = is_string($_POST['entry'] ?? null) ? trim($_POST['entry']) : '';
            $selected = ['title' => $title, 'entry' => $entry];
            $action = 'edit';

            if ($title === '' || $entry === '' || title_too_long($title)) {
                $message = 'Enter a title (up to 100 characters) and an entry.';
            } else {
                $stmt = $dbc->prepare(
                    'UPDATE entries SET title = ?, entry = ? WHERE id = ?'
                );
                $stmt->bind_param('ssi', $title, $entry, $id);
                $stmt->execute();
                $changed = $stmt->affected_rows;
                $stmt->close();

                // An unchanged entry is still a successful submission.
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

                if ($exists) {
                    $dbc->close();
                    header('Location: challenge.php?updated=1', true, 303);
                    exit;
                }

                http_response_code(404);
                $message = 'This blog entry no longer exists.';
                $selected = null;
            }
        }
    }

    if ($action === 'delete') {
        // Never delete a record on GET or without a valid form token.
        if (!$isPost || !csrf_valid($_POST['csrf_token'] ?? null)) {
            http_response_code(400);
            $message = 'Invalid or expired form. Open the entry and try again.';
        } else {
            $stmt = $dbc->prepare('DELETE FROM entries WHERE id = ? LIMIT 1');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $deleted = ($stmt->affected_rows === 1);
            $stmt->close();

            if ($deleted) {
                $dbc->close();
                header('Location: challenge.php?deleted=1', true, 303);
                exit;
            }

            http_response_code(404);
            $message = 'This blog entry no longer exists.';
        }
    }

    $dbc->close();
} catch (mysqli_sql_exception $error) {
    log_database_error($error);
    http_response_code(500);
    $message = 'Unable to complete the database request.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>One-File Blog Challenge</title>
    <link rel="stylesheet" href="blog.css">
</head>
<body>
<main>
    <h1>One-File Blog Challenge</h1>
    <p><a href="challenge.php">View all entries</a> | <a href="view_entries.php">Main blog</a></p>
    <?php if (($_GET['updated'] ?? '') === '1'): ?>
        <p class="notice" role="status">The blog entry has been updated.</p>
    <?php endif; ?>
    <?php if (($_GET['deleted'] ?? '') === '1'): ?>
        <p class="notice" role="status">The blog entry has been deleted.</p>
    <?php endif; ?>
    <?php if ($message !== ''): ?>
        <p class="error" role="alert"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if ($action === 'list'): ?>
        <?php if ($entries === [] && $message === ''): ?>
            <p>No entries yet. Add some using add_entry.php.</p>
        <?php endif; ?>
        <?php foreach ($entries as $row): ?>
            <article>
                <h2><?= e((string) $row['title']) ?></h2>
                <p class="entry-text"><?= e((string) $row['entry']) ?></p>
                <p>
                    <a href="challenge.php?action=edit&amp;id=<?= (int) $row['id'] ?>">Edit</a>
                    <a href="challenge.php?action=confirm_delete&amp;id=<?= (int) $row['id'] ?>">Delete</a>
                </p>
            </article>
        <?php endforeach; ?>

    <?php elseif ($action === 'edit' && $selected !== null && $id !== null): ?>
        <h2>Edit entry</h2>
        <form method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="100"
                   value="<?= e((string) $selected['title']) ?>" required>
            <label for="entry">Entry</label>
            <textarea id="entry" name="entry" rows="6" required><?= e((string) $selected['entry']) ?></textarea>
            <button type="submit">Save changes</button>
        </form>

    <?php elseif ($action === 'confirm_delete' && $selected !== null && $id !== null): ?>
        <h2>Confirm deletion</h2>
        <p>Are you sure you want to permanently delete this entry?</p>
        <article>
            <h3><?= e((string) $selected['title']) ?></h3>
            <p class="entry-text"><?= e((string) $selected['entry']) ?></p>
        </article>
        <form method="post">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
            <button type="submit" class="danger">Yes, delete</button>
            <a href="challenge.php">Cancel</a>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
