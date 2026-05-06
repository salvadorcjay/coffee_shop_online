<?php
session_start();

// 1. DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "coffee_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. FETCH REAL-TIME DATA
$res_orders = $conn->query("SELECT COUNT(id) as total FROM orders");
$total_orders = $res_orders->fetch_assoc()['total'] ?? 0;

$res_sales = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE DATE(order_date) = CURDATE()");
$today_sales = $res_sales->fetch_assoc()['total'] ?? 0;

$res_all_income = $conn->query("SELECT SUM(total_amount) as total FROM orders");
$all_income = $res_all_income->fetch_assoc()['total'] ?? 0;

// 12-MONTH INCOME DATA
$monthly_income_q = $conn->query("SELECT MONTHNAME(order_date) as month, SUM(total_amount) as income FROM orders GROUP BY MONTH(order_date) ORDER BY MONTH(order_date) ASC LIMIT 12");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>The Daily Sip | Admin Dashboard</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --accent: #a67b5b; 
            --dark: #2c1e1a; 
            --bg: #fdfaf7;
            --white: #ffffff;
            --sidebar-width: 280px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body { 
            background: var(--bg); 
            color: var(--dark);
            overflow-x: hidden; 
            width: 100%;
        }

        /* --- EXACT SIDEBAR FROM ADMIN_LIST (Consistent UI) --- */
        .sidebar { 
            background: var(--dark); 
            color: white; 
            z-index: 2000; 
            display: flex; 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
        }

        @media (min-width: 851px) {
            .sidebar { 
                width: var(--sidebar-width); 
                position: fixed; 
                top: 0; 
                left: 0; 
                height: 100vh; 
                flex-direction: column; 
                padding: 40px 20px; 
            }
            .logo { 
                font-size: 22px; 
                font-weight: 700; 
                color: #f8f1eb; 
                margin-bottom: 50px; 
                display: flex; 
                align-items: center; 
                gap: 12px; 
            }
            .nav-links { list-style: none; flex-grow: 1; }
            .nav-links li { margin-bottom: 10px; }
            .nav-links a { 
                text-decoration: none; 
                color: rgba(255,255,255,0.6); 
                padding: 15px 20px; 
                border-radius: 18px; 
                display: flex; 
                align-items: center; 
                gap: 15px; 
                transition: 0.3s; 
            }
            .nav-links a.active, .nav-links a:hover { 
                background: rgba(255,255,255,0.1); 
                color: white; 
            }
            .logout { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; }
            .logout a { 
                color: #ff6b6b; 
                text-decoration: none; 
                display: flex; 
                align-items: center; 
                gap: 15px; 
                padding: 15px 20px; 
                cursor: pointer; 
            }
            .main-content { margin-left: var(--sidebar-width); padding: 50px; }
        }

        @media (max-width: 850px) {
            .sidebar { 
                position: fixed; 
                bottom: 20px; 
                left: 50%; 
                transform: translateX(-50%); 
                width: 92%; 
                max-width: 450px; 
                height: 70px; 
                background: rgba(44, 30, 26, 0.95); 
                backdrop-filter: blur(15px); 
                border-radius: 25px; 
                flex-direction: row; 
                justify-content: space-around; 
                align-items: center; 
                padding: 0 10px; 
                box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
            }
            .sidebar .logo, .nav-links span, .logout span { display: none; }
            .nav-links { display: flex; width: 100%; justify-content: space-around; list-style: none; }
            .nav-links a { color: rgba(255,255,255,0.5); font-size: 22px; padding: 10px; }
            .nav-links a.active { color: var(--accent); transform: translateY(-5px); }
            .logout a { color: #ff6b6b; font-size: 22px; padding: 10px; }
            .main-content { padding: 25px; padding-bottom: 110px; } 
        }

        /* --- DASHBOARD ELEMENTS ---[cite: 1] */
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; perspective: 1200px; }
        .card {
            background: var(--white);
            padding: 25px;
            border-radius: 28px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: 0.4s;
        }
        @media (min-width: 851px) { 
            .card { transform: rotateX(5deg) rotateY(-5deg); }
            .card:hover { transform: translateY(-10px) rotateX(0) rotateY(0); } 
        }
        
        .icon-box { width: 55px; height: 55px; border-radius: 16px; background: #fdf5f0; color: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 22px; }

        .section { background: var(--white); padding: 30px; border-radius: 28px; margin-top: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); }
        .chart-wrap { display: flex; align-items: flex-end; height: 150px; gap: 8px; margin-top: 20px; border-bottom: 2px solid #f8f8f8; padding-bottom: 5px; }
        .bar { flex: 1; background: var(--accent); border-radius: 6px 6px 0 0; min-height: 5px; transition: 0.3s; }
        
        .table-wrap { overflow-x: auto; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; min-width: 500px; }
        th { text-align: left; padding: 12px; color: #bbb; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 15px 12px; border-bottom: 1px solid #fcfcfc; font-size: 14px; }

        /* LOGOUT MODAL[cite: 1] */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); backdrop-filter: blur(5px); display: none; align-items: center; justify-content: center; z-index: 9999; }
        .modal-box { background: white; padding: 30px; border-radius: 25px; text-align: center; width: 85%; max-width: 350px; }
        .btn-confirm { background: #ff6b6b; color: white; border: none; padding: 12px 25px; border-radius: 12px; cursor: pointer; font-weight: 700; text-decoration: none; margin-left: 10px; display: inline-block; }
        .btn-cancel { background: #eee; color: #333; border: none; padding: 12px 25px; border-radius: 12px; cursor: pointer; font-weight: 700; }
    </style>
</head>
<body>

    <div class="modal-overlay" id="logoutModal">
        <div class="modal-box">
            <h3 style="margin-bottom: 10px;">Sign Out?</h3>
            <p style="color: #666; font-size: 14px; margin-bottom: 25px;">Are you sure you want to log out from the dashboard?</p>
            <button class="btn-cancel" onclick="closeLogoutModal()">No</button>
            <a href="login_admin.html" class="btn-confirm">Yes</a>
        </div>
    </div>

    <!-- SIDEBAR / NAVIGATION[cite: 1] -->
    <aside class="sidebar">
        <div class="logo"><i class="fas fa-mug-hot"></i> <span>Daily Sip</span></div>
        <ul class="nav-links">
            <li><a href="admin_dash.php" class="active"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="admin_list_products.php"><i class="fas fa-list"></i> <span>Inventory</span></a></li>
            <li><a href="admin_products.php"><i class="fas fa-plus-circle"></i> <span>Add Item</span></a></li>
            <li><a href="customers_list.php"><i class="fas fa-users"></i> <span>Customers</span></a></li>
            <li><a href="admin_orders.php"><i class="fas fa-shopping-basket"></i> <span>Orders</span></a></li> 
        </ul>
        <div class="logout">
            <a onclick="openLogoutModal()"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </div>
    </aside>

    <!-- MAIN CONTENT[cite: 1] -->
    <main class="main-content">
        <header style="margin-bottom: 35px;">
            <h1 style="font-size: 28px; font-weight: 700;">Admin Central</h1>
            <p style="color: #a5a5a5;">Monitoring Brew & Blend Performance</p>
        </header>

        <div class="grid">
            <div class="card">
                <div class="icon-box"><i class="fas fa-coins"></i></div>
                <div>
                    <p style="color: #bbb; font-size: 12px;">Total Income</p>
                    <h2 style="font-size: 22px;">₱<?php echo number_format($all_income, 2); ?></h2>
                </div>
            </div>
            <div class="card">
                <div class="icon-box" style="color: #28a745; background: #eef9f1;"><i class="fas fa-calendar-check"></i></div>
                <div>
                    <p style="color: #bbb; font-size: 12px;">Today's Sales</p>
                    <h2 style="font-size: 22px;">₱<?php echo number_format($today_sales, 2); ?></h2>
                </div>
            </div>
            <div class="card">
                <div class="icon-box" style="color: #a67b5b;"><i class="fas fa-shopping-bag"></i></div>
                <div>
                    <p style="color: #bbb; font-size: 12px;">Total Orders</p>
                    <h2 style="font-size: 22px;"><?php echo $total_orders; ?></h2>
                </div>
            </div>
        </div>

        <div class="section">
            <h3 style="font-size: 16px;">12-Month Asset Criticality Analysis</h3>
            <div class="chart-wrap">
                <?php 
                if($monthly_income_q->num_rows > 0) {
                    while($m = $monthly_income_q->fetch_assoc()) {
                        $h = ($m['income'] > 0) ? min(($m['income'] / 500), 140) : 10; 
                        echo "<div class='bar' style='height:{$h}px;' title='{$m['month']}: ₱".number_format($m['income'])."'></div>";
                    }
                } else {
                    echo "<p style='color:#ccc; font-size:12px; width:100%; text-align:center;'>No monthly data found.</p>";
                }
                ?>
            </div>
        </div>

        <div class="section table-wrap">
            <h3 style="font-size: 16px; margin-bottom: 15px;">Recent Transactions</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recent = $conn->query("SELECT o.*, c.username FROM orders o JOIN customers c ON o.customer_id = c.id ORDER BY o.order_date DESC LIMIT 5");
                    while($r = $recent->fetch_assoc()):
                    ?>
                    <tr>
                        <td style="color: var(--accent); font-weight: 600;">#<?php echo $r['id']; ?></td>
                        <td><?php echo htmlspecialchars($r['username']); ?></td>
                        <td><span style="background: #f0fdf4; color: #166534; padding: 4px 10px; border-radius: 8px; font-size: 11px; font-weight: 700;"><?php echo $r['status']; ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        const modal = document.getElementById('logoutModal');
        function openLogoutModal() { modal.style.display = 'flex'; }
        function closeLogoutModal() { modal.style.display = 'none'; }
        window.onclick = function(event) { if (event.target == modal) closeLogoutModal(); }
    </script>
</body>
</html>