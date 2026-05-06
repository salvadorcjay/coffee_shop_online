<?php
session_start(); 

// 1. DATABASE CONNECTION
$host = "localhost";
$user = "root";
$pass = "";
$db   = "coffee_shop";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

// Siguraduhin na naka-login
if (!isset($_SESSION['customer_id'])) {
    header("Location: login_customer.html");
    exit();
}

$user_id = $conn->real_escape_string($_SESSION['customer_id']);

// 2. NOTIFICATION LOGIC (Functioning)
$countQuery = "SELECT COUNT(*) as unread_total FROM orders 
               WHERE customer_id = '$user_id' 
               AND status IN ('Preparing', 'Completed', 'OTW') 
               AND is_read = 0";
$countRes = $conn->query($countQuery);
$notifCount = ($countRes) ? $countRes->fetch_assoc()['unread_total'] : 0;

$msgQuery = "SELECT status, items FROM orders 
             WHERE customer_id = '$user_id' 
             AND status IN ('Preparing', 'Completed', 'OTW') 
             ORDER BY id DESC LIMIT 5";
$msgRes = $conn->query($msgQuery);
$notifMessages = [];
while($row = $msgRes->fetch_assoc()) {
    $s = $row['status'];
    $i = $row['items'];
    if($s == 'Preparing') {
        $notifMessages[] = "Your order ($i) is being prepared. Please wait in 15 mins.";
    } elseif($s == 'Completed') {
        $notifMessages[] = "Thank you for buying! Your order ($i) is now $s.";
    } elseif($s == 'OTW') {
        $notifMessages[] = "Your order ($i) is now on the way!";
    } else {
        $notifMessages[] = "Order Update: Your order ($i) is $s.";
    }
}

// 3. BEST SELLERS & ALL MENU
$bestSellerQuery = "SELECT p.*, COUNT(o.id) as total_sales 
                    FROM products p 
                    LEFT JOIN orders o ON o.items LIKE CONCAT('%', p.name, '%')
                    GROUP BY p.id 
                    ORDER BY total_sales DESC 
                    LIMIT 4";
$bestResult = $conn->query($bestSellerQuery);
$allProductsResult = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard | The Daily Sip</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --coffee-dark: #2C1E1A; --coffee-primary: #7B3F00; --coffee-accent: #D4A373;
            --bg-soft: #FBF8F6; --glass: rgba(255, 255, 255, 0.9);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg-soft); color: var(--coffee-dark); overflow-x: hidden; }

        /* --- NAVIGATION --- */
        .sidebar {
            width: 280px; height: 100vh; background: white; position: fixed; left: 0; top: 0; 
            padding: 30px 20px; border-right: 1px solid rgba(0,0,0,0.05); display: flex; flex-direction: column; z-index: 1000;
        }
        .nav-link {
            display: flex; align-items: center; gap: 15px; padding: 15px; text-decoration: none; 
            color: #777; border-radius: 12px; transition: 0.3s; margin-bottom: 5px; font-weight: 600;
        }
        .nav-link.active, .nav-link:hover { background: var(--coffee-primary); color: white; }

        .mobile-nav {
            position: fixed; bottom: 0; left: 0; width: 100%; background: var(--glass); backdrop-filter: blur(15px);
            display: none; justify-content: space-around; padding: 12px 0; border-top: 1px solid rgba(0,0,0,0.05); 
            z-index: 1001; border-radius: 25px 25px 0 0; box-shadow: 0 -5px 25px rgba(0,0,0,0.05);
        }
        .mobile-nav a { text-decoration: none; color: #888; font-size: 20px; text-align: center; }
        .mobile-nav a.active { color: var(--coffee-primary); }
        .mobile-nav span { display: block; font-size: 10px; font-weight: 700; margin-top: 4px; }

        /* --- CONTENT --- */
        .main-content { margin-left: 280px; padding: 40px; min-height: 100vh; transition: 0.4s; }

        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; gap: 15px; }
        .search-box {
            background: white; border-radius: 15px; padding: 12px 20px; display: flex; align-items: center; 
            gap: 10px; width: 100%; max-width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }
        .search-box input { border: none; outline: none; width: 100%; font-size: 14px; }

        /* --- NOTIFICATIONS POPUP --- */
        .notif-btn { position: relative; width: 45px; height: 45px; background: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); cursor: pointer; }
        .badge { position: absolute; top: -5px; right: -5px; background: #FF4757; color: white; font-size: 10px; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid var(--bg-soft); font-weight: 800; }
        
        .notif-dropdown {
            position: absolute; top: 60px; right: 0; width: 280px; background: white; border-radius: 18px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); display: none; z-index: 2000; border: 1px solid #f0f0f0; padding: 10px;
        }
        .notif-dropdown.show { display: block; }
        .notif-item { padding: 12px; border-bottom: 1px solid #fafafa; font-size: 12px; line-height: 1.4; color: #555; }

        /* --- APP ELEMENTS --- */
        .hero { background: linear-gradient(135deg, var(--coffee-primary), #4B2C20); border-radius: 30px; padding: 40px; color: white; margin-bottom: 35px; position: relative; overflow: hidden; }
        .hero h1 { font-size: 28px; font-weight: 800; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
        .app-card { background: white; border-radius: 24px; padding: 15px; border: 1px solid rgba(0,0,0,0.02); box-shadow: 0 10px 25px rgba(0,0,0,0.02); position: relative; transition: 0.3s; }
        .app-card img { width: 100%; height: 160px; object-fit: cover; border-radius: 18px; margin-bottom: 12px; }
        .price { font-weight: 800; color: var(--coffee-primary); font-size: 18px; margin-top: 8px; }
        .add-btn { background: var(--coffee-dark); color: white; border: none; width: 40px; height: 40px; border-radius: 12px; position: absolute; bottom: 15px; right: 15px; cursor: pointer; }

        @media (max-width: 992px) {
            .sidebar { display: none; }
            .mobile-nav { display: flex; }
            .main-content { margin-left: 0; padding: 20px 20px 100px 20px; }
            .product-grid { grid-template-columns: 1fr 1fr; gap: 15px; }
            .app-card img { height: 130px; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2 style="color: var(--coffee-primary); font-weight: 800; margin-bottom: 40px; text-align: center;">The Daily Sip.</h2>
        <a href="customer_dashboard.php" class="nav-link active"><i class="fas fa-home"></i> Home</a>
        <a href="coffee_items.php" class="nav-link"><i class="fas fa-coffee"></i> Coffee Menu</a>
        <a href="my_orders.php" class="nav-link"><i class="fas fa-receipt"></i> My Orders</a>
        <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> My Profile</a>
    </div>

    <!-- BOTTOM NAV (Mobile) -->
    <div class="mobile-nav">
        <a href="customer_dashboard.php" class="active"><i class="fas fa-home"></i><span>Home</span></a>
        <a href="coffee_items.php"><i class="fas fa-mug-hot"></i><span>Menu</span></a>
        <a href="my_orders.php"><i class="fas fa-history"></i><span>Orders</span></a>
        <a href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a>
    </div>

    <div class="main-content">
        <!-- TOP BAR -->
        <div class="top-bar">
            <div class="search-box">
                <i class="fas fa-search" style="color: #CCC;"></i>
                <input type="text" id="menuSearch" placeholder="Search your favorite coffee..." onkeyup="filterMenu()">
            </div>
            
            <div style="position: relative;">
                <div class="notif-btn" onclick="toggleNotif()">
                    <i class="fas fa-bell"></i>
                    <?php if($notifCount > 0): ?>
                        <div class="badge" id="badgeCount"><?php echo $notifCount; ?></div>
                    <?php endif; ?>
                </div>
                <!-- NOTIFICATION DROPDOWN[cite: 1] -->
                <div class="notif-dropdown" id="notifBox">
                    <p style="font-weight: 800; font-size: 13px; margin-bottom: 10px; padding: 5px;">Notifications</p>
                    <?php if(!empty($notifMessages)): ?>
                        <?php foreach($notifMessages as $msg): ?>
                            <div class="notif-item"><?php echo $msg; ?></div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="notif-item">All caught up! No new updates.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- HERO SECTION -->
        <div class="hero">
            <h1>Hi, <?php echo $_SESSION['customer_name'] ?? 'CJ'; ?>!</h1> <!-- cite: User Summary -->
            <p style="opacity: 0.8; margin-top: 5px;">"Life begins after coffee." What's your pick for today?</p>
            <i class="fas fa-coffee" style="position: absolute; right: -20px; bottom: -20px; font-size: 150px; opacity: 0.1; transform: rotate(-15deg);"></i>
        </div>

        <!-- BEST SELLERS[cite: 1] -->
        <h2 style="margin-bottom: 20px; font-weight: 800; font-size: 20px;">🔥 Best Sellers</h2>
        <div class="product-grid" style="margin-bottom: 40px;">
            <?php while($best = $bestResult->fetch_assoc()): ?>
            <div class="app-card product-item">
                <img src="<?php echo htmlspecialchars($best['image'] ?: 'images/default.jpg'); ?>">
                <h4 class="product-name" style="font-size: 15px;"><?php echo htmlspecialchars($best['name']); ?></h4>
                <p class="price">₱<?php echo number_format($best['price'], 2); ?></p>
                <button class="add-btn" onclick="location.href='coffee_items.php?add_item=<?php echo urlencode($best['name']); ?>'">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- FULL MENU[cite: 1] -->
        <h2 style="margin-bottom: 20px; font-weight: 800; font-size: 20px;">☕ Explore Our Menu</h2>
        <div class="product-grid">
            <?php while($prod = $allProductsResult->fetch_assoc()): ?>
            <div class="app-card product-item">
                <img src="<?php echo htmlspecialchars($prod['image'] ?: 'images/default.jpg'); ?>">
                <h4 class="product-name" style="font-size: 15px;"><?php echo htmlspecialchars($prod['name']); ?></h4>
                <p class="price">₱<?php echo number_format($prod['price'], 2); ?></p>
                <button class="add-btn" onclick="location.href='coffee_items.php?add_item=<?php echo urlencode($prod['name']); ?>'">
                    <i class="fas fa-shopping-cart" style="font-size: 14px;"></i>
                </button>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
        // 1. Search Logic[cite: 1]
        function filterMenu() {
            let input = document.getElementById('menuSearch').value.toLowerCase();
            let cards = document.getElementsByClassName('product-item');
            for (let i = 0; i < cards.length; i++) {
                let name = cards[i].querySelector('.product-name').innerText.toLowerCase();
                cards[i].style.display = name.includes(input) ? "" : "none";
            }
        }

        // 2. Notification Toggle
        function toggleNotif() {
            const box = document.getElementById("notifBox");
            const badge = document.getElementById("badgeCount");
            box.classList.toggle("show");
            if (box.classList.contains("show") && badge) {
                // Mark as read logic
                fetch('php/mark_notif_read.php').then(() => { 
                    badge.style.display = 'none'; 
                });
            }
        }

        // Close dropdown when clicking outside
        window.onclick = function(e) {
            if (!e.target.closest('.notif-btn')) {
                document.getElementById("notifBox").classList.remove("show");
            }
        }
    </script>
</body>
</html>