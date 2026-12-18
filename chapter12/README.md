# Chapter 12: My Blog

A PHP 8+ and MySQLi blog application with create, read, update and delete operations. The extra-credit challenge combines reading, updating and deleting in one PHP file.

## Set up on XAMPP

1. Place the chapter12 folder in XAMPP's htdocs directory.
2. Start Apache and MySQL.
3. Visit http://localhost/phpmyadmin and create a database named myblog using utf8mb4_unicode_ci.
4. Select myblog and import myblog_entries.sql to create the empty entries table.
5. Visit http://localhost/chapter12/add_entry.php and enter five facts using the form. The included myblog.sql contains sample fact text for reference. Do not import both SQL files with sample records if you want to add them manually.
6. Open http://localhost/chapter12/view_entries.php to see your entries.
7. Test an edit, including saving unchanged text. Add a sixth temporary entry, then click Delete and confirm. Verify only that record is removed and at least five remain.
8. Open http://localhost/chapter12/challenge.php to test its edit and delete confirmation features. Use another temporary entry for testing deletion.
9. In phpMyAdmin select myblog, choose Export > Quick > SQL, and save the downloaded file as myblog.sql, replacing the included sample file.
10. Upload the files in chapter12 (not the ZIP) to the chapter12 folder in your GitHub course repository, and submit the folder URL on Canvas. Submit challenge.php for extra credit.

The supplied myblog.sql is a sample SQL script, not an export from your local XAMPP installation. It can also be imported into a fresh database for a quick demo, but the assignment requires you to add and test entries through the PHP forms and perform your own export.

## Connection

db.php uses the usual local XAMPP defaults (localhost, root, blank password, myblog). It can also read DB_HOST, DB_USER, DB_PASSWORD and DB_NAME from environment variables. Do not commit real credentials.

## Programming patterns

- INSERT: bind two strings (ss).
- SELECT by ID: bind one integer (i).
- UPDATE: bind two strings and one integer (ssi).
- DELETE by ID: bind one integer (i), only on POST after confirmation.
- e() escapes user text when displaying HTML. csrf_token() and csrf_valid() protect submitted forms. Successful changes use HTTP 303 redirects.
