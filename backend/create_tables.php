<?php
// create_tables.php
require 'db_connect.php';

// Create users table if it doesn't exist
$userTableSql = "
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;
";

// Create likes table if it doesn't exist
$createLikes = "CREATE TABLE IF NOT EXISTS likes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content_id INT NOT NULL,
  user_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create comments table if it doesn't exist
$createComments = "CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content_id INT NOT NULL,
  user_id INT NOT NULL,
  username VARCHAR(255),
  text TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Execute the table creation queries
if ($conn->query($createLikes) === TRUE && $conn->query($createComments) === TRUE) {
  echo "Tables created successfully.";
} else {
  echo "Error creating tables: " . $conn->error;
}

// Check if users table exists and create it if not
if ($conn->query($userTableSql) === TRUE) {
  echo "Users table checked/created successfully.<br>";
} else {
  echo "Error creating users table: " . $conn->error . "<br>";
}

$conn->close();
?>
