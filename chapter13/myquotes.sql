-- Sample database script with the five supplied starter quotations.
-- Replace with the myquotes database export after local form testing.
CREATE DATABASE IF NOT EXISTS myquotes
    DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE myquotes;

-- Chapter 13: Create the quotes table in your own LOCAL MySQL database.
-- Create a database named myquotes in phpMyAdmin, select it, then import this file.
CREATE TABLE IF NOT EXISTS quotes (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  quote TEXT NOT NULL,
  source VARCHAR(150) NOT NULL,
  favorite TINYINT(1) NOT NULL DEFAULT 0,
  date_entered TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO quotes (quote, source, favorite) VALUES
('The secret of getting ahead is getting started.', 'Mark Twain', 1),
('It always seems impossible until it is done.', 'Nelson Mandela', 1),
('Well done is better than well said.', 'Benjamin Franklin', 0),
('Life is really simple, but we insist on making it complicated.', 'Confucius', 0),
('The journey of a thousand miles begins with a single step.', 'Lao Tzu', 1);
