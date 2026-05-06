<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "coffee_shop";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Inventory | The Daily Sip</title>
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
        body { background: var(--bg); color: var(--dark); overflow-x: hidden; width: 100%; }

        /* --- EXACT SIDEBAR FROM ADMIN_DASH ---[cite: 1] */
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

        /* --- CONTENT AREA & COMPACT GRID ---[cite: 1] */
        .admin-container { background: var(--white); padding: 20px; border-radius: 25px; }
        
        .filter-bar { display: flex; gap: 8px; margin-bottom: 1.5rem; overflow-x: auto; padding-bottom: 5px; scrollbar-width: none; }
        .filter-bar::-webkit-scrollbar { display: none; }
        .filter-btn { background: #f8f8f8; border: none; color: #888; padding: 8px 16px; border-radius: 15px; cursor: pointer; transition: 0.3s; font-size: 0.85rem; font-weight: 600; white-space: nowrap; }
        .filter-btn.active { background: var(--accent); color: white; }

        .products-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); 
            gap: 15px; 
            perspective: 1000px; 
        }

        @media (max-width: 850px) {
            .products-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        }

        .flip-card { width: 100%; height: 260px; cursor: pointer; }
        .card-inner { position: relative; width: 100%; height: 100%; transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1); transform-style: preserve-3d; }
        .flip-card.is-flipped .card-inner { transform: rotateY(180deg); }

        .card-front, .card-back { position: absolute; width: 100%; height: 100%; backface-visibility: hidden; border-radius: 20px; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 15px; background: #fff; border: 1px solid #f0f0f0; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }

        .card-front img { width: 80px; height: 80px; object-fit: cover; border-radius: 50%; margin-bottom: 10px; border: 4px solid #fdf5f0; }
        .category-label { background: #fdf5f0; color: var(--accent); padding: 3px 10px; border-radius: 10px; font-size: 9px; font-weight: 700; text-transform: uppercase; margin-bottom: 5px; }
        .card-name { font-size: 0.9rem; font-weight: 700; text-align: center; color: var(--dark); line-height: 1.2; height: 2.4em; overflow: hidden; }
        .price { color: var(--accent); font-weight: 800; font-size: 1.1rem; margin-top: 5px; }

        .card-back { background-color: var(--dark); color: white; transform: rotateY(180deg); text-align: center; }
        .card-back h3 { font-size: 0.85rem; color: var(--accent); margin-bottom: 8px; }
        .description-text { font-size: 0.75rem; line-height: 1.4; color: #d1bca7; max-height: 90px; overflow-y: auto; }
        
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
            <p style="color: #666; font-size: 14px; margin-bottom: 25px;">Are you sure you want to exit?</p>
            <button class="btn-cancel" onclick="closeLogoutModal()">No</button>
            <a href="login_admin.html" class="btn-confirm">Yes</a>
        </div>
    </div>

    <!-- SIDEBAR - EXACT REPLICA[cite: 1] -->
    <aside class="sidebar">
        <div class="logo"><i class="fas fa-mug-hot"></i> <span>Daily Sip</span></div>
        <ul class="nav-links">
            <li><a href="admin_dash.php"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="admin_list_products.php" class="active"><i class="fas fa-list"></i> <span>Inventory</span></a></li>
            <li><a href="admin_products.php"><i class="fas fa-plus-circle"></i> <span>Add Item</span></a></li>
            <li><a href="customers_list.php"><i class="fas fa-users"></i> <span>Customers</span></a></li>
            <li><a href="admin_orders.php"><i class="fas fa-shopping-basket"></i> <span>Orders</span></a></li>
        </ul>
        <div class="logout">
            <a onclick="openLogoutModal()"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </div>
    </aside>

    <div class="main-content">
        <header style="margin-bottom: 25px;">
            <h1 style="font-size: 24px; font-weight: 700;">Inventory</h1>
            <p style="color: #a0a0a0; font-size: 14px;">Manage your products</p>
        </header>

        <div class="admin-container">
            <div class="filter-bar">
                <button class="filter-btn active" data-category="all">All Items</button>
                <button class="filter-btn" data-category="coffee">Coffee</button>
                <button class="filter-btn" data-category="tea">Tea</button>
                <button class="filter-btn" data-category="pastries">Pastries</button>
            </div>

            <div class="products-grid">
                <?php if($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="flip-card" data-category="<?php echo strtolower($row['category']); ?>" onclick="toggleFlip(this)">
                            <div class="card-inner">
                                <div class="card-front">
                                    <span class="category-label"><?php echo $row['category']; ?></span>
                                    <img src="<?php echo !empty($row['image']) ? $row['image'] : 'images/placeholder.png'; ?>" alt="Product">
                                    <p class="card-name"><?php echo htmlspecialchars($row['name']); ?></p>
                                    <p class="price">₱<?php echo number_format($row['price'], 0); ?></p>
                                </div>
                                <div class="card-back">
                                    <h3>Quick Info</h3>
                                    <p class="description-text">
                                        <?php echo !empty($row['description']) ? htmlspecialchars($row['description']) : "Perfectly crafted for the best coffee experience."; ?>
                                    </p>
                                    <p style="font-size: 10px; color: #888; margin-top: 15px;">ID: #<?php echo $row['id']; ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="grid-column: 1/-1; text-align: center; color: #ccc; padding: 40px;">No products found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
    function toggleFlip(card) { card.classList.toggle('is-flipped'); }

    document.addEventListener("DOMContentLoaded", () => {
        const buttons = document.querySelectorAll(".filter-btn");
        const cards = document.querySelectorAll(".flip-card");

        buttons.forEach(btn => {
            btn.addEventListener("click", (e) => {
                e.stopPropagation();
                buttons.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");
                const cat = btn.getAttribute("data-category");
                cards.forEach(card => {
                    card.style.display = (cat === "all" || card.getAttribute("data-category") === cat) ? "block" : "none";
                });
            });
        });
    });

    const modal = document.getElementById('logoutModal');
    function openLogoutModal() { modal.style.display = 'flex'; }
    function closeLogoutModal() { modal.style.display = 'none'; }
    </script>
</body>
</html>