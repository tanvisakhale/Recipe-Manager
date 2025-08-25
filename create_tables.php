<?php
// Database connection
$servername = "localhost";
$username = "root";  // your database username
$password = "";      // your database password
$dbname = "food_website";  // your database name

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read SQL file
    $sql = file_get_contents('tables.sql');

    // Execute SQL queries
    $conn->exec($sql);
    echo "Tables created successfully!";
} catch(PDOException $e) {
    echo "Error creating tables: " . $e->getMessage();
}

// Close connection
$conn = null;
?> 