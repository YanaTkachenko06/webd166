<?php
// Chapter 12 - Script 12.7: Confirm and delete a blog entry.
// GET displays the confirmation form; POST performs the deletion.

declare(strict_types=1);

require_once __DIR__ . '/db.php';

$message = '';
$entry = null;
$id = null;

// Read the ID from POST after confirmation, or GET when opening the page.
$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$id = valid_id($isPost ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));

if ($id === null) {
	http_response_code(400);
	$message = 'A valid blog entry ID is required.';
} elseif ($isPost && !csrf_valid($_POST['csrf_token'] ?? null)) {
	// Validate the token before connecting or changing database records.
	http_response_code(400);
	$message = 'The form expired. Refresh and try again.';
} else {
	try {
		// Reuse the database connection function from db.php.
		$dbc = db_connect();

		if ($isPost) {
			// Delete only the record matching the validated ID.
			$stmt = $dbc->prepare(
				'DELETE FROM entries WHERE id = ? LIMIT 1'
			);
			$stmt->bind_param('i', $id);
			$stmt->execute();
			$deleted = ($stmt->affected_rows === 1);
			$stmt->close();

			if ($deleted) {
				// Reuse the Post-Redirect-Get pattern from add_entry.php.
				$dbc->close();
				header('Location: view_entries.php?deleted=1', true, 303);
				exit;
			}

			http_response_code(404);
			$message = 'This blog entry no longer exists.';
		} else {
			// GET: retrieve the entry so the visitor can confirm deletion.
			$stmt = $dbc->prepare(
				'SELECT title, entry FROM entries WHERE id = ?'
			);
			$stmt->bind_param('i', $id);
			$stmt->execute();
			$result = $stmt->get_result();
			$entry = $result->fetch_assoc();
			$result->free();
			$stmt->close();

			if ($entry === null) {
				http_response_code(404);
				$message = 'Blog entry not found.';
			}
		}

		// This is reached on GET and unsuccessful POST, not after a redirect.
		$dbc->close();
	} catch (mysqli_sql_exception $error) {
		log_database_error($error);
		http_response_code(500);
		$message = 'Unable to complete the database request. Please try again.';
		$entry = null;
	}
}

// Only a valid GET record needs a confirmation token.
$token = ($entry !== null) ? csrf_token() : '';
?>
<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Delete Blog Entry</title>
	<link rel="stylesheet" href="blog.css">
</head>

<body>
	<main>
		<h1>Delete a Blog Entry</h1>

		<?php if ($message !== ''): ?>
			<p class="error" role="alert"><?= e($message) ?></p>
		<?php endif; ?>

		<?php if ($entry !== null && $id !== null): ?>
			<p>Are you sure you want to permanently delete this entry?</p>

			<article>
				<h2><?= e((string) $entry['title']) ?></h2>
				<p class="entry-text"><?= e((string) $entry['entry']) ?></p>
			</article>

			<form method="post">
				<input type="hidden" name="id" value="<?= (int) $id ?>">
				<input type="hidden" name="csrf_token" value="<?= e($token) ?>">

				<div class="actions">
					<button class="danger" type="submit">Yes, delete this entry</button>
					<a href="view_entries.php">Cancel</a>
				</div>
			</form>
		<?php else: ?>
			<p><a href="view_entries.php">Back to entries</a></p>
		<?php endif; ?>
	</main>
</body>

</html>