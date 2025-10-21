<?php
session_start();
$user = $_SESSION['user'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_ses'])) {  
    check_session();
}

function check_session() {  
    header('Content-Type: application/json');
    echo json_encode(['status' => isset($_SESSION['user']) ? 1 : 0]);
    
} 
 ?>