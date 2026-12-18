<?php
// Chapter 12 - Script 12.6: Retrieve and display blog entries.
// This file reuses the database connection and helpers from db.php.

declare(strict_types=1);

require_once __DIR__ . '/db.php';

// Start with an empty list of records and no error message.
$entries = [];
$message = '';

try {
  // Reuse the same database connection function as add_entry.php.
  $dbc = db_connect();

  // Retrieve all four columns, listing the newest entries first.
  // This fixed query has no user-supplied values, so placeholders
  // and bound parameters are not needed here.
  $result = $dbc->query(
    'SELECT id, title, entry, date_entered
         FROM entries
         ORDER BY date_entered DESC, id DESC'
  );

  // Store the returned rows as an array of associative arrays.
  // Each row can be accessed by column name, e.g. $row['title'].
  $entries = $result->fetch_all(MYSQLI_ASSOC);

  $result->free();
  $dbc->close();
} catch (mysqli_sql_exception $error) {

  // Reuse our shared error logger instead of showing SQL errors.
  log_database_error($error);

  http_response_code(500);

  $message = 'Unable to retrieve blog entries. Verify your database and entries table.';
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Blog Entries</title>
  <link rel="stylesheet" href="blog.css">
</head>

<body>
  <main>
    <h1>My Blog</h1>

    <p><a href="add_entry.php">Add a new entry</a> | <a href="challenge.php">One-file challenge</a></p>

    <?php if ($message === ''): ?>

      <!-- These messages correspond to redirects from add, edit, and delete. -->
      <?php if (($_GET['added'] ?? '') === '1'): ?>
        <p class="notice" role="status">
          The blog entry has been added.
        </p>
      <?php endif; ?>

      <?php if (($_GET['updated'] ?? '') === '1'): ?>
        <p class="notice" role="status">
          The blog entry has been updated.
        </p>
      <?php endif; ?>

      <?php if (($_GET['deleted'] ?? '') === '1'): ?>
        <p class="notice" role="status">
          The blog entry has been deleted.
        </p>
      <?php endif; ?>

    <?php endif; ?>

    <?php if ($message !== ''): ?>

      <p class="error" role="alert">
        <?= e($message) ?>
      </p>

    <?php elseif ($entries === []): ?>

      <p>No blog entries yet.</p>

    <?php else: ?>

      <?php foreach ($entries as $row): ?>

        <?php
        // MySQL returns a timestamp like "2026-11-02 14:30:00".
        // HTML's datetime attribute uses a T between date and time.
        $dateEntered = (string) $row['date_entered'];
        $dateTimeValue = str_replace(' ', 'T', $dateEntered);
        ?>

        <article>
          <h2>
            <?= e((string) $row['title']) ?>
          </h2>

          <p class="entry-text">
            <?= e((string) $row['entry']) ?>
          </p>

          <p>
            <small>
              Posted:
              <time datetime="<?= e($dateTimeValue) ?>">
                <?= e($dateEntered) ?>
              </time>
            </small>
          </p>

          <p>
            <a href="edit_entry.php?id=<?= (int) $row['id'] ?>">
              Edit
            </a>

            <a href="delete_entry.php?id=<?= (int) $row['id'] ?>">
              Delete
            </a>
          </p>
        </article>

      <?php endforeach; ?>

    <?php endif; ?>

  </main>
</body>

</html>