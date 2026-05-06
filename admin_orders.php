<?php
session_start();
// Database connection
$conn = new mysqli("localhost", "root", "", "coffee_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// In-update ang query para masiguradong kasama ang address at contact mula sa orders table
$sql = "SELECT o.*, c.username FROM orders o 
        JOIN customers c ON o.customer_id = c.id 
        ORDER BY o.order_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Daily Sip | Orders</title>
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

        /* --- SIDEBAR --- */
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

        /* --- TABLE & CONTAINER --- */
        .admin-container {
            background: var(--white);
            padding: 35px;
            border-radius: 28px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            width: 100%;
        }

        .container-header { margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 900px; } /* Bahagyang nilakihan ang min-width */
        th { text-align: left; padding: 18px 15px; color: #bbb; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #f8f8f8; }
        td { padding: 20px 15px; border-bottom: 1px solid #fcfcfc; font-size: 14px; vertical-align: middle; }

        /* Status Badges */
        .status-badge { padding: 6px 12px; border-radius: 10px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .status-pending { background: #fff8e1; color: #ffa000; }
        .status-preparing { background: #e3f2fd; color: #1976d2; }
        .status-completed { background: #e8f5e9; color: #388e3c; }

        .btn-action { padding: 10px 18px; border: none; border-radius: 12px; cursor: pointer; color: white; font-weight: 600; font-size: 12px; transition: 0.3s; }
        .btn-preparing { background: var(--accent); }
        .btn-completed { background: #388e3c; }
        .btn-action:hover { opacity: 0.9; transform: translateY(-2px); }

        /* MODALS */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); display: none; align-items: center; justify-content: center; z-index: 9999; }
        .modal-box { background: white; padding: 35px; border-radius: 30px; text-align: center; width: 85%; max-width: 380px; }
        .modal-btns { display: flex; gap: 12px; margin-top: 25px; }
        .btn-confirm { flex: 1; background: var(--dark); color: white; border: none; padding: 14px; border-radius: 15px; cursor: pointer; font-weight: 700; }
        .btn-cancel { flex: 1; background: #f5f5f5; color: #333; border: none; padding: 14px; border-radius: 15px; cursor: pointer; font-weight: 700; }
    </style>
</head>
<body>

    <!-- LOGOUT MODAL -->
    <div class="modal-overlay" id="logoutModal">
        <div class="modal-box">
            <h3>Sign Out?</h3>
            <p style="color: #666; font-size: 14px; margin-top: 10px;">Are you sure you want to exit the order board?</p>
            <div class="modal-btns">
                <button class="btn-cancel" onclick="closeLogoutModal()">Cancel</button>
                <a href="login_admin.html" style="text-decoration:none; flex:1;" class="btn-confirm"><button style="background:none; border:none; color:white; width:100%; height:100%; cursor:pointer; font-weight:700;">Yes, Logout</button></a>
            </div>
        </div>
    </div>

    <!-- UPDATE MODAL -->
    <div class="modal-overlay" id="adminModal">
        <div class="modal-box">
            <i id="m-icon" class="fas fa-question-circle" style="font-size: 45px; margin-bottom: 20px;"></i>
            <h3 id="m-title">Update Status</h3>
            <p id="m-text" style="color: #666; font-size: 14px; margin-top: 5px;">Message here</p>
            <div class="modal-btns" id="m-footer"></div>
        </div>
    </div>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo"><i class="fas fa-mug-hot"></i> <span>Daily Sip</span></div>
        <ul class="nav-links">
            <li><a href="admin_dash.php"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="admin_list_products.php"><i class="fas fa-list"></i> <span>Inventory</span></a></li>
            <li><a href="admin_products.php"><i class="fas fa-plus-circle"></i> <span>Add Item</span></a></li>
            <li><a href="customers_list.php"><i class="fas fa-users"></i> <span>Customers</span></a></li>
            <li><a href="admin_orders.php" class="active"><i class="fas fa-shopping-basket"></i> <span>Orders</span></a></li> 
        </ul>
        <div class="logout">
            <a onclick="openLogoutModal()"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <header style="margin-bottom: 40px;">
            <h1 style="font-size: 28px; font-weight: 700;">Order Board</h1>
            <p style="color: #a5a5a5;">Real-time coffee service tracking</p>
        </header>

        <div class="admin-container">
            <div class="container-header">
                <h2 style="font-size: 20px; font-weight: 700;"><i class="fas fa-stream" style="color: var(--accent); margin-right: 10px;"></i> Recent Orders</h2>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Contact & Address</th> <!-- Dagdag na Header -->
                            <th>Order Items</th>
                            <th>Total Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td style="font-weight: 700; color: #ccc;">#<?= $row['id'] ?></td>
                                <td><strong style="color: var(--dark);"><?= htmlspecialchars($row['username']) ?></strong></td>
                                
                                <!-- DAGDAG NA DATA PARA SA CONTACT AT ADDRESS -->
                                <td>
                                    <div style="font-size: 12px; font-weight: 600; color: var(--accent); margin-bottom: 4px;">
                                        <i class="fas fa-phone-alt" style="font-size: 10px; margin-right: 5px;"></i><?= htmlspecialchars($row['contact'] ?? 'N/A') ?>
                                    </div>
                                    <div style="font-size: 11px; color: #888; max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($row['address'] ?? '') ?>">
                                        <i class="fas fa-map-marker-alt" style="font-size: 10px; margin-right: 5px;"></i><?= htmlspecialchars($row['address'] ?? 'No Address') ?>
                                    </div>
                                </td>

                                <td style="color: #666; font-size: 13px;"><?= $row['items'] ?></td>
                                <td style="font-weight: 700; color: var(--dark);">₱<?= number_format($row['total_amount'], 2) ?></td>
                                <td><span style="font-size: 11px; font-weight: 700; background: #f0f0f0; padding: 4px 8px; border-radius: 6px;"><?= htmlspecialchars($row['payment_method'] ?? 'Cash') ?></span></td>
                                <td><span class="status-badge status-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
                                <td>
                                    <?php if($row['status'] == 'Pending'): ?>
                                        <button class="btn-action btn-preparing" onclick="askUpdate(<?= $row['id'] ?>, 'Preparing')">Prepare</button>
                                    <?php elseif($row['status'] == 'Preparing'): ?>
                                        <button class="btn-action btn-completed" onclick="askUpdate(<?= $row['id'] ?>, 'Completed')">Complete</button>
                                    <?php else: ?>
                                        <span style="color: #ddd; font-size: 12px;"><i class="fas fa-check-double"></i> Served</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <!-- In-update ang colspan para sa 8 columns na -->
                            <tr><td colspan="8" style="text-align:center; padding: 50px; color: #ccc;">No incoming orders yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const logoutModal = document.getElementById('logoutModal');
        const adminModal = document.getElementById('adminModal');
        const mIcon = document.getElementById('m-icon');
        const mTitle = document.getElementById('m-title');
        const mText = document.getElementById('m-text');
        const mFooter = document.getElementById('m-footer');

        function openLogoutModal() { logoutModal.style.display = "flex"; }
        function closeLogoutModal() { logoutModal.style.display = "none"; }

        function askUpdate(orderId, status) {
            mTitle.innerText = "Order Update";
            mText.innerText = `Move Order #${orderId} to ${status}?`;
            mIcon.className = status === 'Preparing' ? "fas fa-coffee" : "fas fa-check-circle";
            mIcon.style.color = status === 'Preparing' ? "#a67b5b" : "#388e3c";
            mFooter.innerHTML = `
                <button class="btn-cancel" onclick="closeAdminModal()">Cancel</button>
                <button class="btn-confirm" onclick="processUpdate(${orderId}, '${status}')">Update</button>
            `;
            adminModal.style.display = "flex";
        }

        function processUpdate(orderId, status) {
            const fd = new FormData();
            fd.append('order_id', orderId);
            fd.append('status', status);

            fetch('php/update_order_status.php', { method: 'POST', body: fd })
            .then(res => res.text())
            .then(data => {
                mIcon.className = "fas fa-check-double";
                mIcon.style.color = "#388e3c";
                mTitle.innerText = "Success";
                mText.innerText = `Order is now ${status}.`;
                mFooter.innerHTML = `<button class="btn-confirm" style="width:100%" onclick="location.reload()">Great!</button>`;
            });
        }

        function closeAdminModal() { adminModal.style.display = "none"; }

        window.onclick = function(event) {
            if (event.target == logoutModal) closeLogoutModal();
            if (event.target == adminModal) closeAdminModal();
        }
    </script>
</body>
</html>