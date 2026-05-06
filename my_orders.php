<?php
session_start();
// Kung hindi naka-login, ibalik sa login page
if (!isset($_SESSION['customer_id'])) {
    header("Location: login_customer.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "coffee_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$customer_id = $_SESSION['customer_id'];
$customer_name = $_SESSION['customer_name'] ?? 'CJay'; // cite: User Summary

// Kunin ang data mula sa database
$result = $conn->query("SELECT * FROM orders WHERE customer_id = '$customer_id' ORDER BY id DESC");

$orders = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>My Orders | The Daily Sip</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --coffee-dark: #2C1E1A; 
            --coffee-primary: #7B3F00; 
            --coffee-accent: #D4A373;
            --bg-soft: #FBF8F6; 
            --glass: rgba(255, 255, 255, 0.9);
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg-soft); color: var(--coffee-dark); overflow-x: hidden; }

        /* --- SIDEBAR (Desktop) --- */
        .sidebar {
            width: 280px; height: 100vh; background: var(--white); position: fixed; left: 0; top: 0; 
            padding: 30px 20px; border-right: 1px solid rgba(0,0,0,0.05); display: flex; flex-direction: column; z-index: 1000;
        }
        .nav-link {
            display: flex; align-items: center; gap: 15px; padding: 15px; text-decoration: none; 
            color: #777; border-radius: 12px; transition: 0.3s; margin-bottom: 5px; font-weight: 600;
        }
        .nav-link.active, .nav-link:hover { background: var(--coffee-primary); color: white; }

        /* --- BOTTOM NAV (Mobile) --- */
        .mobile-nav {
            position: fixed; bottom: 0; left: 0; width: 100%; background: var(--glass); backdrop-filter: blur(15px);
            display: none; justify-content: space-around; padding: 12px 0; border-top: 1px solid rgba(0,0,0,0.05); 
            z-index: 1001; border-radius: 25px 25px 0 0; box-shadow: 0 -5px 25px rgba(0,0,0,0.05);
        }
        .mobile-nav a { text-decoration: none; color: #888; font-size: 20px; text-align: center; }
        .mobile-nav a.active { color: var(--coffee-primary); }
        .mobile-nav span { display: block; font-size: 10px; font-weight: 700; margin-top: 4px; }

        /* --- MAIN CONTENT --- */
        .main-content { margin-left: 280px; padding: 40px; min-height: 100vh; transition: 0.4s; }

        .page-title { font-size: 24px; font-weight: 800; margin-bottom: 25px; color: var(--coffee-dark); }

        /* --- ORDER CARDS --- */
        .order-card {
            background: var(--white); border-radius: 24px; margin-bottom: 20px; overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.02);
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        .order-header {
            background: var(--coffee-dark); color: white; padding: 15px 25px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .order-id { font-weight: 700; font-size: 14px; color: var(--coffee-accent); }
        .order-date { font-size: 12px; opacity: 0.8; }

        .order-body { padding: 25px; }
        .order-info-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 20px; align-items: center; }

        .info-label { font-size: 11px; color: #999; font-weight: 700; text-transform: uppercase; margin-bottom: 5px; }
        .info-value { font-size: 14px; font-weight: 600; color: var(--coffee-dark); }

        .status-badge {
            display: inline-block; padding: 6px 12px; border-radius: 10px; font-size: 11px; font-weight: 800;
        }
        .status-pending { background: #FFF9E6; color: #D4A017; }
        .status-completed { background: #E6F9ED; color: #27AE60; }
        .status-preparing { background: #E6F0F9; color: #2980B9; }

        /* Modal Styles */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); display: none; align-items: center; justify-content: center; z-index: 2000; backdrop-filter: blur(8px); }
        .modal-box { background: white; padding: 35px; border-radius: 30px; width: 90%; max-width: 350px; text-align: center; }
        .modal-box h3 { font-weight: 800; margin-bottom: 10px; }
        .modal-footer { display: flex; gap: 10px; margin-top: 25px; }
        .btn { flex: 1; padding: 14px; border-radius: 15px; border: none; font-weight: 700; cursor: pointer; }
        .btn-confirm { background: #FF4757; color: white; }
        .btn-cancel { background: #F0F0F0; color: #777; }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .sidebar { display: none; }
            .mobile-nav { display: flex; }
            .main-content { margin-left: 0; padding: 25px 20px 100px 20px; }
            .order-info-grid { grid-template-columns: 1fr 1fr; gap: 15px; }
            .order-info-grid > div:first-child { grid-column: span 2; border-bottom: 1px solid #F5F5F5; padding-bottom: 10px; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR (Desktop) - Patterned from dashboard[cite: 2] -->
    <div class="sidebar">
        <h2 style="color: var(--coffee-primary); font-weight: 800; margin-bottom: 40px; text-align: center;">The Daily Sip.</h2>
        <a href="customer_dashboard.php" class="nav-link"><i class="fas fa-home"></i> Home</a>
        <a href="coffee_items.php" class="nav-link"><i class="fas fa-coffee"></i> Coffee Menu</a>
        <a href="my_orders.php" class="nav-link active"><i class="fas fa-receipt"></i> My Orders</a>
        <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> My Profile</a>
    </div>

    <!-- BOTTOM NAV (Mobile) - Patterned from dashboard[cite: 2] -->
    <div class="mobile-nav">
        <a href="customer_dashboard.php"><i class="fas fa-home"></i><span>Home</span></a>
        <a href="coffee_items.php"><i class="fas fa-mug-hot"></i><span>Menu</span></a>
        <a href="my_orders.php" class="active"><i class="fas fa-history"></i><span>Orders</span></a>
        <a href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a>
    </div>

    <div class="main-content">
        <h1 class="page-title">Order History</h1>

        <?php if (!empty($orders)): ?>
            <?php foreach($orders as $order): 
                $status = strtolower($order['status']);
                $statusClass = 'status-pending';
                if($status == 'completed') $statusClass = 'status-completed';
                if($status == 'preparing') $statusClass = 'status-preparing';
            ?>
                <div class="order-card">
                    <div class="order-header">
                        <span class="order-id">#ORD-<?php echo $order['id']; ?></span>
                        <span class="order-date"><?php echo date('M d, Y | h:i A', strtotime($order['created_at'] ?? $order['order_date'])); ?></span>
                    </div>

                    <div class="order-body">
                        <div class="order-info-grid">
                            <div>
                                <p class="info-label">Items Ordered</p>
                                <p class="info-value" style="color: var(--coffee-primary);">
                                    <i class="fas fa-mug-hot" style="margin-right: 5px;"></i>
                                    <?php echo htmlspecialchars($order['items']); ?>
                                </p>
                            </div>
                            <div>
                                <p class="info-label">Total Amount</p>
                                <p class="info-value">₱<?php echo number_format($order['total_price'] ?? $order['total_amount'], 2); ?></p>
                            </div>
                            <div>
                                <p class="info-label">Payment</p>
                                <p class="info-value"><?php echo htmlspecialchars($order['payment_method'] ?? 'COD'); ?></p>
                            </div>
                            <div>
                                <p class="info-label">Status</p>
                                <span class="status-badge <?php echo $statusClass; ?>">
                                    <?php echo strtoupper($order['status']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 80px 20px; opacity: 0.3;">
                <i class="fas fa-box-open" style="font-size: 60px; margin-bottom: 20px;"></i>
                <p style="font-weight: 600;">Walang nahanap na orders.</p>
            </div>
        <?php endif; ?>
    </div>

   
</body>
</html>