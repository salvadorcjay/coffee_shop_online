<?php
session_start();
$host = "localhost";
$user = "root"; 
$pass = "";     
$db   = "coffee_shop";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query para makuha ang customers at bilang ng orders nila
$sql = "SELECT c.*, COUNT(o.id) as total_orders 
        FROM customers c 
        LEFT JOIN orders o ON c.id = o.customer_id 
        GROUP BY c.id 
        ORDER BY c.id DESC";
$result = $conn->query($sql);

$i = 1; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>The Daily Sip | Customers</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --accent: #a67b5b; 
            --dark: #2c1e1a; 
            --bg: #fdfaf7;
            --white: #ffffff;
            --sidebar-width: 280px;
            --danger: #ff6b6b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg); color: var(--dark); overflow-x: hidden; width: 100%; }

        /* --- UNIFIED SIDEBAR SYSTEM (IDENTICAL TO ADMIN LIST) --- */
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
                top: 0; left: 0; 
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
                padding-left: 10px;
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
            .logout a { color: var(--danger); text-decoration: none; display: flex; align-items: center; gap: 15px; padding: 15px 20px; cursor: pointer; }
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
            .logout a { color: var(--danger); font-size: 22px; padding: 10px; }
            .main-content { padding: 25px; padding-bottom: 110px; } 
        }

        /* --- TABLE & CONTAINER STYLING --- */
        .admin-container {
            background: var(--white);
            padding: 35px;
            border-radius: 28px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            width: 100%;
        }

        .container-header { margin-bottom: 25px; }
        .container-header h2 { font-size: 20px; font-weight: 700; display: flex; align-items: center; gap: 10px; }

        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        th { text-align: left; padding: 18px 15px; color: #bbb; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #f8f8f8; }
        td { padding: 20px 15px; border-bottom: 1px solid #fcfcfc; font-size: 14px; vertical-align: middle; }

        .user-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar {
            width: 40px; height: 40px; 
            background: #fdf5f0; color: var(--accent); 
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
        }

        .badge-orders {
            background: #eef2ff; color: #4338ca;
            padding: 6px 12px; border-radius: 10px; font-weight: 700; font-size: 11px;
        }

        /* MODAL LOGOUT */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); backdrop-filter: blur(5px); display: none; align-items: center; justify-content: center; z-index: 9999; }
        .modal-box { background: white; padding: 35px; border-radius: 30px; text-align: center; width: 85%; max-width: 380px; }
        .modal-btns { display: flex; gap: 12px; margin-top: 25px; }
        .btn-confirm { flex: 1; background: var(--danger); color: white; border: none; padding: 14px; border-radius: 15px; cursor: pointer; font-weight: 700; text-decoration: none; }
        .btn-cancel { flex: 1; background: #f5f5f5; color: #333; border: none; padding: 14px; border-radius: 15px; cursor: pointer; font-weight: 700; }
    </style>
</head>
<body>

    <!-- LOGOUT MODAL -->
    <div class="modal-overlay" id="logoutModal">
        <div class="modal-box">
            <h3 style="margin-bottom: 10px;">Sign Out?</h3>
            <p style="color: #666; font-size: 14px;">Are you sure you want to exit the customer management system?</p>
            <div class="modal-btns">
                <button class="btn-cancel" onclick="closeLogoutModal()">Cancel</button>
                <a href="login_admin.html" class="btn-confirm">Yes, Logout</a>
            </div>
        </div>
    </div>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo"><i class="fas fa-mug-hot"></i> <span>Daily Sip</span></div>
        <ul class="nav-links">
            <li><a href="admin_dash.php"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="admin_list_products.php"><i class="fas fa-list"></i> <span>Inventory</span></a></li>
            <li><a href="admin_products.php"><i class="fas fa-plus-circle"></i> <span>Add Item</span></a></li>
            <li><a href="customers_list.php" class="active"><i class="fas fa-users"></i> <span>Customers</span></a></li>
            <li><a href="admin_orders.php"><i class="fas fa-shopping-basket"></i> <span>Orders</span></a></li> 
        </ul>
        <div class="logout">
            <a onclick="openLogoutModal()"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <header style="margin-bottom: 40px;">
            <h1 style="font-size: 28px; font-weight: 700;">Community Hub</h1>
            <p style="color: #a5a5a5;">Managing your registered coffee lovers</p>
        </header>

        <div class="admin-container">
            <div class="container-header">
                <h2><i class="fas fa-id-card" style="color: var(--accent);"></i> Customer Registry</h2>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer Profile</th>
                            <th>Email Contact</th>
                            <th>Activity</th>
                            <th>Join Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td style="color: #ccc; font-weight: 600;"><?= $i++ ?></td>
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar"><?= strtoupper(substr($row['username'], 0, 1)) ?></div>
                                        <strong style="font-weight: 600;"><?= htmlspecialchars($row['username']) ?></strong>
                                    </div>
                                </td>
                                <td style="color: #777;"><?= htmlspecialchars($row['email'] ?? 'No Email') ?></td>
                                <td><span class="badge-orders"><?= $row['total_orders'] ?> Orders</span></td>
                                <td style="color: #bbb; font-size: 13px;"><?= date("M d, Y", strtotime($row['created_at'] ?? 'now')) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align:center; padding: 50px; color: #ccc;">No registered customers yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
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