<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "logincon.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['signin_username']) || !isset($_POST['signin_password'])) {
        echo json_encode(["status" => "error", "message" => "Missing username or password"]);
        exit;
    }

    $signin_username = trim($_POST['signin_username']);
    $signin_password = md5(trim($_POST['signin_password'])); // ✅ MD5 hashing for login attempt

    try {
        $stmt = $pdo->prepare("SELECT cuser_name, cpassword, crole FROM tbl_users WHERE cuser_name = :signin_username LIMIT 1");
        $stmt->execute([':signin_username' => $signin_username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($signin_password === $user['cpassword']) { // ✅ MD5 comparison
                session_regenerate_id(true);
                $_SESSION["user"] = $user['cuser_name'];
                $_SESSION["role"] = $user['crole'];

                echo json_encode(["status" => "success", "role" => $user['crole']]);
            } else {
                echo json_encode(["status" => "error", "message" => "Invalid password"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "User not found"]);
        }
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        echo json_encode(["status" => "error", "message" => "Database query failed"]);
    }
}
?>
