<?php
session_start();
include __DIR__ . "/db/upaya_db.php"; // your DB connection

// Only staff users should access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    echo json_encode(['valid' => false]);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_pass'])) {
    $entered = $_POST['check_pass'];

    // Get the admin user from database
    $stmt = $conn->prepare("SELECT password FROM users WHERE role = 'admin' LIMIT 1");
    $stmt->execute();
    $stmt->bind_result($hashedPasswordFromDB);
    $stmt->fetch();
    $stmt->close();

    if ($hashedPasswordFromDB && password_verify($entered, $hashedPasswordFromDB)) {
        echo json_encode(['valid' => true]);
    } else {
        echo json_encode(['valid' => false]);
    }
    exit;
}

// Default
echo json_encode(['valid' => false]);