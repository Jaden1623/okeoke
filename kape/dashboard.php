<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: admin_pos.php");
    exit;
}

$role = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : '';
$isAdmin = ($role === 'admin');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Upâyâ Café | Dashboard</title>
  <link rel="stylesheet" href="inventory.css" /> <!-- use same CSS -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600&family=Poppins:wght@400;500&display=swap" rel="stylesheet" />
  <style>
    .dashboard-buttons {
      display: flex;
      justify-content: space-around;
      margin-top: 50px;
      flex-wrap: wrap;
    }
    .dashboard-buttons a {
      background: #ff3b3b;
      color: white;
      text-decoration: none;
      padding: 30px 40px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 20px;
      text-align: center;
      margin: 20px;
      flex: 1 1 200px;
      transition: 0.3s;
    }
    .dashboard-buttons a:hover {
      background: #e63232;
    }
  </style>
</head>
<body>

<div class="pos-container">

  <!-- Sidebar -->
  <div class="sidebar">
    <a href="dashboard.php" class="icon active">🏠 DASHBOARD</a>
    <a href="inventory.php" class="icon">📦 INVENTORY</a>
    <a href="orders.php" class="icon">📊 SALES REPORT</a>
    <a href="settings.php" class="icon">⚙️ SETTINGS </a>
  </div>

  <!-- Main content -->
  <div class="main-content">
    <div class="logo">
      <h1>Upâyâ</h1>
      <p>Café</p>
    </div>

    <h1 class="title">Dashboard</h1>

    <div class="dashboard-buttons">
      <?php if ($isAdmin): ?>
        <a href="users.php">Users List</a>
      <?php endif; ?>
      <a href="inventory.php">Inventory List</a>
      <a href="admin.php">Start Ordering</a>
    </div>

  </div>

</div>

</body>
</html>
