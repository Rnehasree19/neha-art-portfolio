CREATE DATABASE IF NOT EXISTS profile_website;
USE profile_website;

CREATE TABLE IF NOT EXISTS collaboration_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    purpose VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('Pending', 'Accepted', 'Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Adds the status field to an older version of this project, if it is missing.
ALTER TABLE collaboration_messages
    ADD COLUMN IF NOT EXISTS status ENUM('Pending', 'Accepted', 'Rejected') NOT NULL DEFAULT 'Pending';
