<?php

// Database connection details
$host = "localhost";
$username = "root";
$password = "";
$database = "hospital_registry";

// Connect to database
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get ID from URL and convert it to integer
$baby_id = (int) $_GET['id'];

// Delete the selected newborn record
$sql = "DELETE FROM newborns WHERE baby_id = $baby_id";

if ($conn->query($sql)) {

    // Redirect to directory page
    header("Location: view.php");
    exit();

} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();

?>