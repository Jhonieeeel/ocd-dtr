<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "logincon.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if all required fields are provided
    if (!isset($_POST['current_password'], $_POST['new_password'], $_POST['confirm_password'])) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }

    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Check if new password and confirm password match
    if ($new_password !== $confirm_password) {
        echo json_encode(["status" => "error", "message" => "New password and confirm password do not match."]);
        exit;
    }

    try {
        // Ensure user is logged in
        if (!isset($_SESSION['user'])) {
            echo json_encode(["status" => "error", "message" => "You are not logged in."]);
            exit;
        }

        $username = $_SESSION['user'];

        // Fetch the current password from the database
        $stmt = $pdo->prepare("SELECT cpassword FROM tbl_users WHERE cuser_name = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Check if the current password matches
            if (md5($current_password) === $user['cpassword']) {
                // Hash the new password and update it in the database
                $hashed_new_password = md5($new_password);
                $update_stmt = $pdo->prepare("UPDATE tbl_users SET cpassword = :new_password WHERE cuser_name = :username");
                $update_stmt->execute([
                    ':new_password' => $hashed_new_password,
                    ':username' => $username
                ]);

                echo json_encode(["status" => "success", "message" => "Password changed successfully."]);
            } else {
                echo json_encode(["status" => "error", "message" => "Current password is incorrect."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "User not found."]);
        }
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        echo json_encode(["status" => "error", "message" => "An unexpected error occurred."]);
    }
}
?>
