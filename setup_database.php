<?php
$host = 'localhost';
$user = 'root';
$pass = '';

// Connect to MySQL server (no database selected)
$mysqli = new mysqli($host, $user, $pass);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Create Database
$sql = "CREATE DATABASE IF NOT EXISTS db_parkir_ayuni";
if ($mysqli->query($sql) === TRUE) {
    echo "Database created successfully or already exists.\n";
} else {
    echo "Error creating database: " . $mysqli->error . "\n";
    exit;
}

// Select Database
$mysqli->select_db("db_parkir_ayuni");

// Read schema.sql
$schemaFile = 'database/schema.sql';
if (file_exists($schemaFile)) {
    $sql = file_get_contents($schemaFile);
    
    // Remove USE statement if present to avoid switching context unexpectedly 
    // (though in this case we want to use the same DB anyway)
    // The schema.sql has "USE db_parkir_ayuni;", which is fine.

    // Execute multi query
    if ($mysqli->multi_query($sql)) {
        echo "Tables created successfully.\n";
        do {
            // consume results to clear the buffer
            if ($result = $mysqli->store_result()) {
                $result->free();
            }
        } while ($mysqli->more_results() && $mysqli->next_result());
    } else {
        echo "Error creating tables: " . $mysqli->error . "\n";
    }
} else {
    echo "Schema file not found.\n";
}

$mysqli->close();
?>
