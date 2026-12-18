-- Sample database with five fun facts.
-- Replace this file with your own phpMyAdmin export after local form testing.
CREATE DATABASE IF NOT EXISTS myblog
    DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE myblog;

CREATE TABLE IF NOT EXISTS entries (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    entry TEXT NOT NULL,
    date_entered TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO entries (title, entry) VALUES
('Coffee Beans Are Seeds', 'Coffee beans are actually seeds found inside the fruit of the coffee plant. The fruit is commonly called a coffee cherry.'),
('Three Hearts of an Octopus', 'An octopus has three hearts. Two pump blood through the gills, and the third pumps blood to the rest of its body.'),
('A Hamster''s Nightlife', 'Syrian hamsters are naturally most active during the evening and nighttime. They spend much of the day resting in a burrow.'),
('The Smell of Old Books', 'Old books develop their distinctive smell as paper and other materials break down over time, releasing volatile chemical compounds.'),
('A Day Longer Than a Year', 'Venus takes longer to rotate once on its axis than it takes to orbit the Sun. Its rotation period is about 243 Earth days, while its orbital period is about 225 Earth days.');
