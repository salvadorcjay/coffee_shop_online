<?php
session_start();

// 1. DATABASE CONNECTION
$host = "localhost";
$user = "root";
$pass = "";
$db    = "coffee_shop"; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

// 2. CHECK LOGIN
if (!isset($_SESSION['customer_id'])) {
    header("Location: login_customer.html");
    exit();
}

$user_id = $conn->real_escape_string($_SESSION['customer_id']);

// --- FETCH USER PROFILE DATA (FOR AUTO-FILL) ---[cite: 1]
$profileQuery = "SELECT contact_number, address FROM customers WHERE id = '$user_id'";
$profileRes = $conn->query($profileQuery);
$userProfile = $profileRes->fetch_assoc();
$savedContact = $userProfile['contact_number'] ?? '';
$savedAddress = $userProfile['address'] ?? '';

// 3. NOTIFICATION LOGIC[cite: 1]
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

// 4. PHP AJAX HANDLER (Order Processing)[cite: 1]
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'place_order') {
    $contact = $conn->real_escape_string($_POST['contact']);
    $address = $conn->real_escape_string($_POST['address']);
    $payment = $conn->real_escape_string($_POST['payment']); // Dynamic payment method[cite: 1]
    $total = $conn->real_escape_string($_POST['total']);
    $items = $conn->real_escape_string($_POST['items']);

    $sql = "INSERT INTO orders (customer_id, items, total_amount, contact, address, payment_method, status) 
            VALUES ('$user_id', '$items', '$total', '$contact', '$address', '$payment', 'Pending')";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Order placed via $payment! Please wait 30 minutes to 1 hour for delivery."]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

// 5. FETCH PRODUCTS
$allProductsResult = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Menu | The Daily Sip</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --coffee-dark: #2C1E1A; --coffee-primary: #7B3F00; --coffee-accent: #D4A373;
            --bg-soft: #FBF8F6; --sidebar-width: 280px; --glass: rgba(255, 255, 255, 0.9);
            --success: #27AE60; --danger: #FF4757;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg-soft); color: var(--coffee-dark); overflow-x: hidden; }

        .sidebar {
            width: var(--sidebar-width); height: 100vh; background: white; position: fixed; left: 0; top: 0; 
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

        .main-content { margin-left: var(--sidebar-width); padding: 0 40px 40px 40px; min-height: 100vh; transition: 0.4s; }

        .top-bar { display: flex; justify-content: space-between; align-items: center; gap: 15px; position: sticky; top: 0; background: var(--bg-soft); padding: 25px 0 15px 0; z-index: 999; }
        .category-scroll { display: flex; gap: 10px; overflow-x: auto; padding: 10px 0 20px 0; scrollbar-width: none; position: sticky; top: 85px; background: var(--bg-soft); z-index: 998; margin-bottom: 25px; border-bottom: 1px solid rgba(0,0,0,0.03); }

        .search-box { background: white; border-radius: 15px; padding: 12px 20px; display: flex; align-items: center; gap: 10px; width: 100%; max-width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .search-box input { border: none; outline: none; width: 100%; font-size: 14px; }
        .notif-btn { position: relative; width: 45px; height: 45px; background: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); cursor: pointer; }
        .badge { position: absolute; top: -5px; right: -5px; background: var(--danger); color: white; font-size: 10px; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid var(--bg-soft); font-weight: 800; transition: 0.3s; }
        .notif-dropdown { position: absolute; top: 60px; right: 0; width: 280px; background: white; border-radius: 18px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); display: none; z-index: 2000; border: 1px solid #f0f0f0; padding: 15px; }
        .notif-dropdown.show { display: block; }

        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 25px; }
        .menu-card { perspective: 1000px; height: 405px; }
        .card-inner { position: relative; width: 100%; height: 100%; transition: transform 0.6s; transform-style: preserve-3d; cursor: pointer; }
        .menu-card.is-flipped .card-inner { transform: rotateY(180deg); }
        .card-front, .card-back { position: absolute; width: 100%; height: 100%; backface-visibility: hidden; border-radius: 24px; padding: 15px; background: white; box-shadow: 0 10px 25px rgba(0,0,0,0.02); display: flex; flex-direction: column; }
        .card-back { transform: rotateY(180deg); background: var(--coffee-primary); color: white; justify-content: center; text-align: center; }
        .card-front img { width: 100%; height: 150px; object-fit: cover; border-radius: 18px; margin-bottom: 12px; }

        .option-label { font-size: 10px; font-weight: 800; color: #aaa; text-transform: uppercase; margin: 8px 0 4px 0; display: block; text-align: left; }
        .selector-group { display: flex; gap: 4px; margin-bottom: 8px; }
        .selector-group input { display: none; }
        .selector-group label { flex: 1; text-align: center; padding: 6px 2px; border: 1px solid #eee; border-radius: 8px; font-size: 10px; cursor: pointer; font-weight: 700; transition: 0.2s; }
        .selector-group input:checked + label { background: var(--coffee-accent); color: white; border-color: var(--coffee-accent); }

        .btn-order { background: var(--coffee-dark); color: white; border: none; padding: 14px; border-radius: 12px; width: 100%; font-weight: 800; cursor: pointer; margin-top: auto; }
        .cat-btn { padding: 10px 25px; border-radius: 25px; border: 1px solid #eee; background: white; cursor: pointer; font-size: 13px; font-weight: 700; transition: 0.3s; white-space: nowrap; }
        .cat-btn.active { background: var(--coffee-primary); color: white; border-color: var(--coffee-primary); }

        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); display: none; justify-content: center; align-items: center; z-index: 3000; backdrop-filter: blur(5px); }
        .modal-box { background: white; width: 90%; max-width: 400px; border-radius: 30px; padding: 35px; text-align: center; animation: popUp 0.3s ease; }
        @keyframes popUp { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }

        @media (max-width: 992px) {
            .sidebar { display: none; }
            .mobile-nav { display: flex; }
            .main-content { margin-left: 0; padding: 0 20px 100px 20px; }
            .menu-grid { grid-template-columns: 1fr 1fr; gap: 15px; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2 style="color: var(--coffee-primary); font-weight: 800; margin-bottom: 40px; text-align: center;">The Daily Sip.</h2>
        <a href="customer_dashboard.php" class="nav-link"><i class="fas fa-home"></i> Home</a>
        <a href="coffee_items.php" class="nav-link active"><i class="fas fa-coffee"></i> Coffee Menu</a>
        <a href="my_orders.php" class="nav-link"><i class="fas fa-receipt"></i> My Orders</a>
        <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> My Profile</a>
    </div>

    <div class="mobile-nav">
        <a href="customer_dashboard.php"><i class="fas fa-home"></i><span>Home</span></a>
        <a href="coffee_items.php" class="active"><i class="fas fa-mug-hot"></i><span>Menu</span></a>
        <a href="my_orders.php"><i class="fas fa-history"></i><span>Orders</span></a>
        <a href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div class="search-box">
                <i class="fas fa-search" style="color: #CCC;"></i>
                <input type="text" id="menuSearch" placeholder="Search for coffee..." onkeyup="filterMenu()">
            </div>
            
            <div style="display: flex; gap: 10px;">
                <div class="notif-btn" style="background: var(--coffee-dark); color: white;" onclick="openCart()">
                    <i class="fas fa-shopping-basket"></i>
                    <div class="badge" id="cartCount">0</div>
                </div>

                <div style="position: relative;">
                    <div class="notif-btn" onclick="toggleNotif()">
                        <i class="fas fa-bell"></i>
                        <?php if($notifCount > 0): ?><div class="badge"><?php echo $notifCount; ?></div><?php endif; ?>
                    </div>
                    <div class="notif-dropdown" id="notifBox">
                        <p style="font-weight: 800; font-size: 14px; margin-bottom: 12px; border-bottom: 1px solid #eee; padding-bottom: 5px;">Updates</p>
                        <?php if(!empty($notifMessages)): foreach($notifMessages as $msg): ?>
                            <div style="font-size: 12px; color: #555; padding: 8px 0; border-bottom: 1px solid #fafafa;"><?php echo $msg; ?></div>
                        <?php endforeach; else: ?>
                            <div style="font-size: 12px; color: #999;">No notifications yet.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="category-scroll">
            <button class="cat-btn active" onclick="filterCategory('All', this)">All Menu</button>
            <button class="cat-btn" onclick="filterCategory('coffee', this)">Coffee</button>
            <button class="cat-btn" onclick="filterCategory('tea', this)">Non-Coffee</button>
            <button class="cat-btn" onclick="filterCategory('pastries', this)">Pastries</button>
        </div>

        <div class="menu-grid" id="menuGrid">
            <?php while($prod = $allProductsResult->fetch_assoc()): 
                $id = $prod['id']; 
                $base = $prod['price'];
                $cat = strtolower($prod['category']); 
            ?>
            <div class="menu-card item-box" data-name="<?php echo strtolower($prod['name']); ?>" data-category="<?php echo $cat; ?>" data-base="<?php echo $base; ?>" id="card-<?php echo $id; ?>">
                <div class="card-inner" onclick="this.parentElement.classList.toggle('is-flipped')">
                    <div class="card-front">
                        <img src="<?php echo htmlspecialchars($prod['image']); ?>">
                        <h4 style="font-size: 15px; font-weight: 800;"><?php echo htmlspecialchars($prod['name']); ?></h4>
                        <div style="color: var(--coffee-primary); font-weight: 800; font-size: 17px; margin-bottom: 5px;" id="price-<?php echo $id; ?>">₱<?php echo number_format($base, 2); ?></div>
                        
                        <div style="margin-top: 5px;" onclick="event.stopPropagation()">
                            <?php if($cat == 'coffee' || $cat == 'tea'): ?> <!--[cite: 1] -->
                                <span class="option-label">Select Size</span>
                                <div class="selector-group">
                                    <input type="radio" name="size-<?php echo $id; ?>" id="s-<?php echo $id; ?>" value="S" data-add="0" checked onchange="updatePrice(<?php echo $id; ?>)">
                                    <label for="s-<?php echo $id; ?>">S</label>
                                    <input type="radio" name="size-<?php echo $id; ?>" id="m-<?php echo $id; ?>" value="M" data-add="15" onchange="updatePrice(<?php echo $id; ?>)">
                                    <label for="m-<?php echo $id; ?>">M</label>
                                    <input type="radio" name="size-<?php echo $id; ?>" id="l-<?php echo $id; ?>" value="L" data-add="30" onchange="updatePrice(<?php echo $id; ?>)">
                                    <label for="l-<?php echo $id; ?>">L</label>
                                </div>

                                <span class="option-label">Sugar Level</span>
                                <div class="selector-group">
                                    <input type="radio" name="sugar-<?php echo $id; ?>" id="sg0-<?php echo $id; ?>" value="0%" checked>
                                    <label for="sg0-<?php echo $id; ?>">0%</label>
                                    <input type="radio" name="sugar-<?php echo $id; ?>" id="sg25-<?php echo $id; ?>" value="25%">
                                    <label for="sg25-<?php echo $id; ?>">25%</label>
                                    <input type="radio" name="sugar-<?php echo $id; ?>" id="sg50-<?php echo $id; ?>" value="50%">
                                    <label for="sg50-<?php echo $id; ?>">50%</label>
                                    <input type="radio" name="sugar-<?php echo $id; ?>" id="sg100-<?php echo $id; ?>" value="100%">
                                    <label for="sg100-<?php echo $id; ?>">100%</label>
                                </div>
                            <?php elseif($cat == 'pastries'): ?> <!--[cite: 1] -->
                                <span class="option-label">Heating Option</span>
                                <div class="selector-group">
                                    <input type="radio" name="heat-<?php echo $id; ?>" id="h0-<?php echo $id; ?>" value="Not Warmed" checked>
                                    <label for="h0-<?php echo $id; ?>">Not Warmed</label>
                                    <input type="radio" name="heat-<?php echo $id; ?>" id="h1-<?php echo $id; ?>" value="Warmed">
                                    <label for="h1-<?php echo $id; ?>">Warmed</label>
                                </div>

                                <span class="option-label">Add-ons (Optional)</span>
                                <div class="selector-group">
                                    <input type="radio" name="add-<?php echo $id; ?>" id="add0-<?php echo $id; ?>" value="None" checked>
                                    <label for="add0-<?php echo $id; ?>">None</label>
                                    <input type="radio" name="add-<?php echo $id; ?>" id="add1-<?php echo $id; ?>" value="Extra Syrup">
                                    <label for="add1-<?php echo $id; ?>">Syrup</label>
                                    <input type="radio" name="add-<?php echo $id; ?>" id="add2-<?php echo $id; ?>" value="Butter">
                                    <label for="add2-<?php echo $id; ?>">Butter</label>
                                </div>
                            <?php else: ?>
                                <div style="height: 110px; display: flex; align-items: center; justify-content: center; color: #ccc; font-size: 12px; font-style: italic;">
                                    No customizations.
                                </div>
                            <?php endif; ?>
                        </div>
                        <button class="btn-order" onclick="event.stopPropagation(); addToCart('<?php echo addslashes($prod['name']); ?>', <?php echo $id; ?>, '<?php echo $cat; ?>')">Add to Cart</button>
                    </div>
                    <div class="card-back">
                        <p style="padding: 20px; font-size: 13px;"><?php echo htmlspecialchars($prod['description']); ?></p>
                        <small style="opacity: 0.7;">Click to flip back</small>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- CART & BILLING MODAL -->
    <div class="modal-overlay" id="billingModal">
        <div class="modal-box" style="text-align: left;">
            <h3 style="font-weight: 800; text-align: center; margin-bottom: 20px;">Your Cart</h3>
            <div id="cartItemsList" style="max-height: 200px; overflow-y: auto; margin-bottom: 15px;"></div>
            <div style="display: flex; justify-content: space-between; font-weight: 800; font-size: 20px; margin-bottom: 20px; color: var(--coffee-primary);">
                <span>Total:</span> <span id="totalDisplay">₱0.00</span>
            </div>
            
            <input type="text" id="contact" placeholder="Contact Number" value="<?php echo $savedContact; ?>" style="width:100%; padding:12px; margin-bottom:10px; border:1px solid #eee; border-radius:12px;">
            <textarea id="address" placeholder="Delivery Address" style="width:100%; padding:12px; margin-bottom:10px; border:1px solid #eee; border-radius:12px; height: 60px;"><?php echo $savedAddress; ?></textarea>
            
            <!-- PAYMENT METHOD SELECTION[cite: 1] -->
            <span class="option-label">Payment Method</span>
            <select id="paymentMethod" style="width:100%; padding:12px; margin-bottom:20px; border:1px solid #eee; border-radius:12px; background: white; font-weight: 600; cursor: pointer;">
                <option value="Cash on Delivery">Cash on Delivery (COD)</option>
                <option value="GCash">GCash</option>
                <option value="Maya">Maya</option>
                <option value="Landbank App">Landbank App</option>
                <option value="UnionBank App">UnionBank App</option>
            </select>

            <div style="display: flex; gap: 10px;">
                <button class="btn-order" style="background:#eee; color:#333;" onclick="closeCart()">Back</button>
                <button class="btn-order" onclick="submitOrder()">Checkout</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="messageModal">
        <div class="modal-box">
            <div id="modalIcon" style="font-size: 50px; margin-bottom: 15px;"></div>
            <h2 id="modalTitle" style="margin-bottom: 10px;"></h2>
            <p id="modalMsg" style="color: #666; margin-bottom: 25px;"></p>
            <button class="btn-order" onclick="closeMessageModal()">Continue</button>
        </div>
    </div>

<script>
    let cart = [];
    let currentCat = 'All';

    // 1. MESSAGE MODAL LOGIC
    function showMessage(title, msg, type = 'success') {
        document.getElementById('modalTitle').innerText = title;
        document.getElementById('modalMsg').innerText = msg;
        const icon = document.getElementById('modalIcon');
        icon.innerHTML = (type === 'success') ? 
            '<i class="fas fa-check-circle" style="color:var(--success)"></i>' : 
            '<i class="fas fa-exclamation-circle" style="color:var(--danger)"></i>';
        document.getElementById('messageModal').style.display = 'flex';
    }

    function closeMessageModal() {
        document.getElementById('messageModal').style.display = 'none';
        if(document.getElementById('modalTitle').innerText === 'Order Success!') {
            window.location.reload();
        }
    }

    // 2. FILTERING LOGIC
    function filterMenu() {
        const input = document.getElementById('menuSearch').value.toLowerCase();
        document.querySelectorAll('.item-box').forEach(card => {
            const name = card.dataset.name;
            const cat = card.dataset.category;
            card.style.display = (name.includes(input) && (currentCat === 'All' || cat === currentCat)) ? "block" : "none";
        });
    }

    function filterCategory(cat, btn) {
        currentCat = cat;
        document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        filterMenu();
    }

    // 3. PRICE UPDATE
    function updatePrice(id) {
        const card = document.getElementById(`card-${id}`);
        const base = parseFloat(card.dataset.base);
        const sizeInput = document.querySelector(`input[name="size-${id}"]:checked`);
        const extra = sizeInput ? parseFloat(sizeInput.dataset.add) : 0;
        document.getElementById(`price-${id}`).innerText = `₱${(base + extra).toFixed(2)}`;
    }

    // 4. ADD TO CART LOGIC[cite: 1]
    function addToCart(name, id, category) {
        let details = "";
        let priceText = document.getElementById(`price-${id}`).innerText;
        let price = parseFloat(priceText.replace('₱', '').replace(',', ''));

        if (category === 'coffee' || category === 'tea') {
            const size = document.querySelector(`input[name="size-${id}"]:checked`).value;
            const sugar = document.querySelector(`input[name="sugar-${id}"]:checked`).value;
            details = `(${size} | ${sugar} Sugar)`;
        } else if (category === 'pastries') {
            const heat = document.querySelector(`input[name="heat-${id}"]:checked`).value;
            const addon = document.querySelector(`input[name="add-${id}"]:checked`).value;
            details = `(${heat}${addon !== 'None' ? ' | + ' + addon : ''})`;
        }

        cart.push({ display: `${name} ${details}`, price: price });

        const badge = document.getElementById("cartCount");
        badge.innerText = cart.length;
        badge.style.transform = "scale(1.4)";
        setTimeout(() => badge.style.transform = "scale(1)", 200);
    }

    // 5. CART MODAL CONTROLS[cite: 1]
    function openCart() {
        if(cart.length === 0) return showMessage("Cart Empty", "Add items first.", "error");
        
        const list = document.getElementById("cartItemsList");
        let total = 0; 
        list.innerHTML = "";
        
        cart.forEach((item, index) => {
            total += item.price;
            list.innerHTML += `
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; font-size:12px; border-bottom:1px solid #f9f9f9; padding-bottom:8px;">
                    <div style="flex:1;">
                        <span style="font-weight:700; display:block;">${item.display}</span>
                        <span style="color:var(--coffee-primary);">₱${item.price.toFixed(2)}</span>
                    </div>
                    <button onclick="removeFromCart(${index})" style="background:none; border:none; color:var(--danger); cursor:pointer;">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>`;
        });
        
        document.getElementById("totalDisplay").innerText = `₱${total.toFixed(2)}`;
        document.getElementById("billingModal").style.display = "flex";
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        document.getElementById("cartCount").innerText = cart.length;
        (cart.length === 0) ? closeCart() : openCart();
    }

    function closeCart() { document.getElementById("billingModal").style.display = "none"; }
    function toggleNotif() { document.getElementById("notifBox").classList.toggle("show"); }

    // 6. ORDER SUBMISSION (AJAX)[cite: 1]
    function submitOrder() {
        const contact = document.getElementById("contact").value;
        const address = document.getElementById("address").value;
        const payment = document.getElementById("paymentMethod").value; // Get chosen method

        if (!contact || !address) return showMessage("Missing Details", "Provide contact and address.", "error");

        const formData = new FormData();
        formData.append('action', 'place_order');
        formData.append('contact', contact);
        formData.append('address', address);
        formData.append('payment', payment); // Send chosen payment[cite: 1]
        formData.append('total', document.getElementById("totalDisplay").innerText.replace('₱', '').replace(',', ''));
        formData.append('items', cart.map(i => i.display).join(", "));

        fetch('coffee_items.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                showMessage("Order Success!", data.message, "success");
                cart = [];
            } else {
                showMessage("Error", data.message, "error");
            }
        });
    }

    window.onclick = function(e) {
        if (!e.target.closest('.notif-btn')) document.getElementById("notifBox").classList.remove("show");
        if (e.target.className === 'modal-overlay') e.target.style.display = 'none';
    }
</script>
</body>
</html>