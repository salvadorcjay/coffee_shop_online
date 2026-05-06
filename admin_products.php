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

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name        = $_POST['name'];
    $price       = $_POST['price'];
    $category    = $_POST['category'];
    $description = $_POST['description'];

    $imagePath = "";
    if (!empty($_FILES['image']['name'])) {
        $targetDir  = "images/"; 
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName   = uniqid() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile; 
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (name, price, category, description, image, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sdsss", $name, $price, $category, $description, $imagePath);

    if ($stmt->execute()) {
        $message = "<div class='success-msg'><i class='fas fa-check-circle'></i> Product added successfully!</div>";
    } else {
        $message = "<div class='error-msg'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>The Daily Sip | Add Product</title>
    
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

        /* RESET & BASE STYLES */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg); color: var(--dark); overflow-x: hidden; width: 100%; }

        /* --- SIDEBAR SYSTEM (EXACT COPY FROM ADMIN LIST) --- */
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

        /* --- FORM STYLING --- */
        .admin-container {
            background: var(--white);
            padding: 35px;
            border-radius: 28px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            width: 100%;
            max-width: 550px;
            margin: 0 auto;
        }
        .admin-container h2 { margin-bottom: 25px; font-weight: 700; color: var(--dark); font-size: 20px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #888; }
        
        input, select, textarea {
            width: 100%;
            padding: 14px 18px;
            background: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 15px;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }
        input:focus, select:focus, textarea:focus { border-color: var(--accent); background: #fff; box-shadow: 0 0 0 4px rgba(166, 123, 91, 0.1); }

        button[type="submit"] {
            width: 100%;
            background: var(--dark);
            color: white;
            padding: 16px;
            border: none;
            border-radius: 18px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }
        button[type="submit"]:hover { background: var(--accent); transform: translateY(-3px); box-shadow: 0 10px 20px rgba(166, 123, 91, 0.2); }

        .success-msg { background: #eef9f1; color: #28a745; padding: 15px; border-radius: 15px; margin-bottom: 20px; font-weight: 600; text-align: center; }
        .error-msg { background: #fff5f5; color: #ff6b6b; padding: 15px; border-radius: 15px; margin-bottom: 20px; font-weight: 600; text-align: center; }

        /* MODAL LOGOUT */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); backdrop-filter: blur(5px); display: none; align-items: center; justify-content: center; z-index: 9999; }
        .modal-box { background: white; padding: 35px; border-radius: 30px; text-align: center; width: 85%; max-width: 380px; }
        .modal-btns { display: flex; gap: 12px; margin-top: 25px; }
        .btn-confirm { flex: 1; background: var(--danger); color: white; border: none; padding: 14px; border-radius: 15px; cursor: pointer; font-weight: 700; text-decoration: none; }
        .btn-cancel { flex: 1; background: #f5f5f5; color: #333; border: none; padding: 14px; border-radius: 15px; cursor: pointer; font-weight: 700; }
    </style>
</head>
<body>

    <!-- LOGOUT MODAL[cite: 1] -->
    <div class="modal-overlay" id="logoutModal">
        <div class="modal-box">
            <h3 style="margin-bottom: 10px;">Sign Out?</h3>
            <p style="color: #666; font-size: 14px;">Are you sure you want to exit the admin management system?</p>
            <div class="modal-btns">
                <button class="btn-cancel" onclick="closeLogoutModal()">Cancel</button>
                <a href="login_admin.html" class="btn-confirm">Yes, Logout</a>
            </div>
        </div>
    </div>

    <!-- SIDEBAR[cite: 1] -->
    <aside class="sidebar">
        <div class="logo"><i class="fas fa-mug-hot"></i> <span>Daily Sip</span></div>
        <ul class="nav-links">
            <li><a href="admin_dash.php"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="admin_list_products.php"><i class="fas fa-list"></i> <span>Inventory</span></a></li>
            <li><a href="admin_products.php" class="active"><i class="fas fa-plus-circle"></i> <span>Add Item</span></a></li>
            <li><a href="customers_list.php"><i class="fas fa-users"></i> <span>Customers</span></a></li>
            <li><a href="admin_orders.php"><i class="fas fa-shopping-basket"></i> <span>Orders</span></a></li> 
        </ul>
        <div class="logout">
            <a onclick="openLogoutModal()"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </div>
    </aside>

    <!-- MAIN CONTENT[cite: 1] -->
    <main class="main-content">
        <header style="margin-bottom: 40px;">
            <h1 style="font-size: 28px; font-weight: 700;">Inventory Management</h1>
            <p style="color: #a5a5a5;">Add new flavors to the  menu</p>
        </header>

        <div class="admin-container">
            <h2><i class="fas fa-box-open" style="color: var(--accent); margin-right: 10px;"></i> Product Details</h2>
            
            <?php echo $message; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" placeholder="e.g. Spanish Latte" required>
                </div>

                <div class="form-group">
                    <label>Price (PHP)</label>
                    <input type="number" step="0.01" name="price" placeholder="0.00" required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="" disabled selected>Select category</option>
                        <option value="coffee">Coffee</option>
                        <option value="tea">Tea</option>
                        <option value="pastries">Pastries</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" placeholder="Describe the taste, size, or ingredients..." rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" name="image" accept="image/*" style="background: transparent; border: none; padding: 0;">
                </div>

                <button type="submit"><i class="fas fa-plus"></i> Save Product</button>
            </form>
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