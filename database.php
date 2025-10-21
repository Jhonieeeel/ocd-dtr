<?php
 
// $con = mysqli_connect("localhost","root","","dtr");

// // Check connection
// if (mysqli_connect_errno())
//   {
//   echo "Failed to connect to MySQL: " . mysqli_connect_error();
//   }


$host = 'localhost'; // Database host (change if needed)
$dbname = 'dtr';     // Your database name
$username = 'root';  // Database username
$password = 'y@fjNecP9C8p8oZG';      // Database password (leave empty if no password)

// Set up a database connection using PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // Enable error handling
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Set default fetch mode
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage()); // Stop execution on error
}
?>