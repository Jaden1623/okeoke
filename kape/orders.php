<?php
session_start();
include "void_auth.php"; // contains $manager_code

// Load all orders
$orders = [];
if (file_exists("orders.json")) {
    $raw = json_decode(file_get_contents("orders.json"), true);

    // Keep only numeric keys as orders
    foreach ($raw as $key => $value) {
        if (is_array($value) && is_numeric($key)) {
            $orders[$key] = $value;
        }
    }
}

// Handle per-product void
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['prod_index'])) {
    $order_id = $_POST['order_id'];
    $prod_index = $_POST['prod_index'];
    $auth_code = $_POST['auth_code'] ?? '';

    if ($auth_code !== $manager_code) {
        $_SESSION['error'] = "Invalid manager code. Product not voided.";
        header("Location: orders.php");
        exit();
    }

    if (isset($orders[$order_id]['order'][$prod_index])) {
        $orders[$order_id]['order'][$prod_index]['status'] = 'voided';

        // Recalculate order total
        $newTotal = 0;
        foreach ($orders[$order_id]['order'] as $item) {
            if (!isset($item['status']) || $item['status'] !== 'voided') {
                $newTotal += $item['price'] * $item['qty'];
            }
        }
        $orders[$order_id]['total'] = $newTotal;

        file_put_contents('orders.json', json_encode($orders, JSON_PRETTY_PRINT));
        header("Location: orders.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Upâyâ Café | Orders</title>
<link rel="stylesheet" href="pos.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background-color: #3a2818; margin:0; padding:0;}
.orders-container { width: calc(100% - 80px); margin-left: 80px; padding: 25px; }
.orders-title { font-size:28px; margin-bottom:20px; font-weight:600; color:#2a2a2a; }
.orders-table-wrapper { background:white; padding:20px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.06); }
table { width:100%; border-collapse: collapse; margin-top:10px;}
thead { background: #3a2818; color:white; }
th, td { padding:10px; font-size:14px; border-bottom: 1px solid #c7a989; text-align:left; }
tr:hover td { background: #c7a989; }
.status-paid { background:#c7a989; color:#155724; padding:4px 8px; border-radius:6px; font-weight:500; font-size:12px; }
.status-voided { background:#ff4d4d; color:white; padding:4px 8px; border-radius:6px; font-weight:500; font-size:12px; }
.status-partial { background:#f0ad4e; color:white; padding:4px 8px; border-radius:6px; font-weight:500; font-size:12px; }
.view-btn, button { padding:6px 10px; font-size:12px; border-radius:6px; border:none; text-decoration:none; cursor:pointer; margin:0; transition:0.2s; }
.view-btn { background:#222; color:white; text-decoration:none; }
.view-btn:hover, button:hover { background:#000; }
input[type="password"] { padding:4px; border-radius:4px; border:none; margin-right:4px; }
</style>
</head>
<body>

<form action="signin.php" method="POST" style="display:inline;">
    <button class="logout-btn" type="submit">LOG OUT</button>
</form>

<div class="logo">
    <h1>Upâyâ</h1>
    <p>Café</p>
</div>

<div class="pos-container">
    <div class="sidebar">
        <a href="admin.php" class="icon">🏠</a>
        <a href="inventory.php" class="icon active">📦</a>
        <a href="orders.php" class="icon">📊</a>
        <a href="settings.php" class="icon">⚙️</a>
    </div>

    <div class="orders-container">
        <h2 class="orders-title">Orders Summary</h2>

        <div class="orders-table-wrapper">

        <?php if(!empty($orders)): ?>
        <table>
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($orders as $oid => $order): ?>
                <?php
                $orderTotal = 0;
                $voidedCount = 0;
                $itemCount = count($order['order']);
                ?>
                <?php foreach($order['order'] as $pid => $item): 
                    $qty = (int)$item['qty'];
                    $price = (float)$item['price'];
                    $subtotal = $qty * $price;
                    if(!isset($item['status']) || $item['status'] !== 'voided') $orderTotal += $subtotal;
                    else $voidedCount++;
                ?>
                <tr>
                    <?php if($pid === 0): ?>
                        <td rowspan="<?= $itemCount ?>"><?= str_pad($oid+1, 6, '0', STR_PAD_LEFT) ?></td>
                    <?php endif; ?>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= $qty ?></td>
                    <td>₱<?= number_format($price,2) ?></td>
                    <td>₱<?= number_format($subtotal,2) ?></td>
                    <td>
                        <?php 
                        if(isset($item['status']) && $item['status']==='voided') echo '<span class="status-voided">Voided</span>';
                        else echo '<span class="status-paid">Paid</span>';
                        ?>
                    </td>
                    <td>
                        <?php if(!isset($item['status']) || $item['status']!=='voided'): ?>
                            <?php if($_SESSION['role']==='staff'): ?>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="order_id" value="<?= $oid ?>">
                                <input type="hidden" name="prod_index" value="<?= $pid ?>">
                                <input type="password" name="auth_code" placeholder="Manager Code" required>
                                <button type="submit">Void</button>
                            </form>
                            <?php endif; ?>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No orders found.</p>
        <?php endif; ?>

        </div>
    </div>

</div>
</body>
</html>
