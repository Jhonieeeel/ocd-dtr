<?php
 
// $con1 = mysqli_connect("localhost","root","","dtr");

// // Check connection
// if (mysqli_connect_errno())
//   {
//   echo "Failed to connect to MySQL: " . mysqli_connect_error();
//   }


$host = 'localhost';
$dbname = 'dtr';
$username = 'root';
$password = 'y@fjNecP9C8p8oZG';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage()); // Log error instead of displaying it
    die("Database connection error. Please contact the administrator.");
}
?>