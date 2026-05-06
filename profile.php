<?php
session_start();

// 1. DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "coffee_shop");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Ensure user is logged in[cite: 2]
if (!isset($_SESSION['customer_id'])) {
    header("Location: login_customer.html");
    exit();
}

$customer_id = $_SESSION['customer_id'];

// 2. UPDATE LOGIC (Handling Image Upload & Info)[cite: 1]
$show_success_modal = false;
if (isset($_POST['update_profile'])) {
    $new_nickname = $conn->real_escape_string($_POST['nickname']);
    $new_address  = $conn->real_escape_string($_POST['address']);
    $new_phone    = $conn->real_escape_string($_POST['contact']);
    
    // Image Upload Logic - Saving to images/profile/ folder
    if (!empty($_FILES['profile_image']['name'])) {
        $img_name = time() . '_' . $_FILES['profile_image']['name'];
        $target = "images/profile/" . $img_name;
        
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
            $conn->query("UPDATE customers SET profile_pic = '$img_name' WHERE id = '$customer_id'");
        }
    }
    
    $update_sql = "UPDATE customers SET 
                    nickname = '$new_nickname', 
                    address = '$new_address', 
                    contact_number = '$new_phone' 
                   WHERE id = '$customer_id'";
    
    if ($conn->query($update_sql)) {
        $show_success_modal = true;
    }
}

// 3. FETCH USER DATA[cite: 1, 2]
$profile_query = $conn->query("SELECT * FROM customers WHERE id = '$customer_id'");
$user = $profile_query->fetch_assoc();

$display_name = $user['username'] ?? "User"; 
$nickname     = $user['nickname'] ?? "";     
$phone        = $user['contact_number'] ?? "";
$address      = $user['address'] ?? "";
// Get profile pic from the images/profile subfolder
$profile_pic  = $user['profile_pic'] ?: 'default_profile.jpg'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>My Profile | The Daily Sip</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --coffee-dark: #2C1E1A; --coffee-primary: #7B3F00; --coffee-accent: #D4A373;
            --bg-soft: #FBF8F6; --glass: rgba(255, 255, 255, 0.9); --white: #ffffff;
            --danger: #FF4757; --success: #27AE60;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg-soft); color: var(--coffee-dark); overflow-x: hidden; }

        /* --- NAVIGATION (Matches customer_dashboard_7.php)[cite: 2] --- */
        .sidebar {
            width: 280px; height: 100vh; background: white; position: fixed; left: 0; top: 0; 
            padding: 30px 20px; border-right: 1px solid rgba(0,0,0,0.05); display: flex; flex-direction: column; z-index: 1000;
        }
        .nav-link {
            display: flex; align-items: center; gap: 15px; padding: 15px; text-decoration: none; 
            color: #777; border-radius: 12px; transition: 0.3s; margin-bottom: 5px; font-weight: 600;
        }
        .nav-link.active { background: var(--coffee-primary); color: white; }

        .mobile-nav {
            position: fixed; bottom: 0; left: 0; width: 100%; background: var(--glass); backdrop-filter: blur(15px);
            display: none; justify-content: space-around; padding: 12px 0; border-top: 1px solid rgba(0,0,0,0.05); 
            z-index: 1001; border-radius: 25px 25px 0 0; box-shadow: 0 -5px 25px rgba(0,0,0,0.05);
        }
        .mobile-nav a { text-decoration: none; color: #888; font-size: 20px; text-align: center; }
        .mobile-nav a.active { color: var(--coffee-primary); }
        .mobile-nav span { display: block; font-size: 10px; font-weight: 700; margin-top: 4px; }

        /* --- CONTENT AREA --- */
        .main-content { margin-left: 280px; padding: 40px; min-height: 100vh; transition: 0.4s; }

        /* Circular Profile Header */
        .profile-card {
            background: var(--coffee-dark); border-radius: 30px; padding: 40px; color: white;
            display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px;
        }
        .profile-pic-container {
            width: 110px; height: 110px; border-radius: 50%; overflow: hidden;
            border: 4px solid var(--coffee-accent); box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            background: #eee;
        }
        .profile-pic-container img { width: 100%; height: 100%; object-fit: cover; }

        .action-btns { display: flex; flex-direction: column; gap: 10px; }
        .btn-action {
            padding: 10px 20px; border-radius: 12px; border: none; font-weight: 700; cursor: pointer;
            font-size: 13px; display: flex; align-items: center; gap: 8px; transition: 0.3s;
        }
        .btn-edit { background: var(--coffee-accent); color: var(--coffee-dark); }
        .btn-logout-inline { background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2); }
        .btn-logout-inline:hover { background: var(--danger); border-color: var(--danger); }

        .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .info-box { background: white; padding: 25px; border-radius: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.02); border: 1px solid rgba(0,0,0,0.03); }
        .label { font-size: 11px; color: #999; font-weight: 800; text-transform: uppercase; margin-bottom: 5px; display: block; }
        .value { font-size: 15px; font-weight: 600; }

        /* Overlay/Modal[cite: 1] */
        .overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6); backdrop-filter: blur(10px);
            display: none; align-items: center; justify-content: center; z-index: 2000;
        }
        .modal-box { background: white; padding: 35px; border-radius: 30px; width: 90%; max-width: 400px; text-align: center; }

        @media (max-width: 992px) {
            .sidebar { display: none; }
            .mobile-nav { display: flex; }
            .main-content { margin-left: 0; padding: 20px 20px 100px 20px; }
            .profile-card { flex-direction: column; text-align: center; gap: 25px; }
            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR (Desktop)[cite: 2] -->
    <div class="sidebar">
        <h2 style="color: var(--coffee-primary); font-weight: 800; margin-bottom: 40px; text-align: center;">The Daily Sip.</h2>
        <a href="customer_dashboard.php" class="nav-link"><i class="fas fa-home"></i> Home</a>
        <a href="coffee_items.php" class="nav-link"><i class="fas fa-coffee"></i> Coffee Menu</a>
        <a href="my_orders.php" class="nav-link"><i class="fas fa-receipt"></i> My Orders</a>
        <a href="profile.php" class="nav-link active"><i class="fas fa-user"></i> My Profile</a>
    </div>

    <!-- BOTTOM NAV (Mobile)[cite: 2] -->
    <div class="mobile-nav">
        <a href="customer_dashboard.php"><i class="fas fa-home"></i><span>Home</span></a>
        <a href="coffee_items.php"><i class="fas fa-mug-hot"></i><span>Menu</span></a>
        <a href="my_orders.php"><i class="fas fa-history"></i><span>Orders</span></a>
        <a href="profile.php" class="active"><i class="fas fa-user"></i><span>Profile</span></a>
    </div>

    <div class="main-content">
        <div class="profile-card">
            <div style="display: flex; align-items: center; gap: 25px;">
                <div class="profile-pic-container">
                    <!-- Pointing to images/profile/ folder -->
                    <img src="images/profile/<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile">
                </div>
                <div>
                    <h1 style="font-size: 26px;"><?php echo htmlspecialchars($display_name); ?></h1>
                    <p style="opacity: 0.7; font-size: 14px;">The Daily Sip Member</p>
                </div>
            </div>
            <div class="action-btns">
                <button class="btn-action btn-edit" onclick="toggleModal('editModal')"><i class="fas fa-pen"></i> Edit Profile</button>
                <button class="btn-action btn-logout-inline" onclick="toggleModal('logoutModal')"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box"><span class="label">Nickname</span><span class="value"><?php echo htmlspecialchars($nickname ?: 'Not set'); ?></span></div>
            <div class="info-box"><span class="label">Phone</span><span class="value"><?php echo htmlspecialchars($phone ?: 'Not set'); ?></span></div>
            <div class="info-box" style="grid-column: span 1;"><span class="label">Address</span><span class="value"><?php echo htmlspecialchars($address ?: 'No address added'); ?></span></div>
        </div>
    </div>

    <!-- MODAL: EDIT[cite: 1] -->
    <div class="overlay" id="editModal">
        <div class="modal-box">
            <h2 style="margin-bottom: 20px;">Update Information</h2>
            <form method="POST" enctype="multipart/form-data">
                <div style="text-align: left; margin-bottom: 15px;">
                    <label style="font-size: 11px; font-weight: 800; color: var(--coffee-primary);">PROFILE PICTURE</label>
                    <input type="file" name="profile_image" style="width: 100%; margin-top: 5px; font-size: 12px;">
                </div>
                <div style="text-align: left; margin-bottom: 15px;">
                    <label style="font-size: 11px; font-weight: 800; color: var(--coffee-primary);">NICKNAME</label>
                    <input type="text" name="nickname" value="<?php echo htmlspecialchars($nickname); ?>" style="width:100%; padding: 12px; border-radius: 12px; border: 1px solid #eee; background: var(--bg-soft);">
                </div>
                <div style="text-align: left; margin-bottom: 15px;">
                    <label style="font-size: 11px; font-weight: 800; color: var(--coffee-primary);">CONTACT</label>
                    <input type="text" name="contact" value="<?php echo htmlspecialchars($phone); ?>" style="width:100%; padding: 12px; border-radius: 12px; border: 1px solid #eee; background: var(--bg-soft);">
                </div>
                <div style="text-align: left; margin-bottom: 15px;">
                    <label style="font-size: 11px; font-weight: 800; color: var(--coffee-primary);">ADDRESS</label>
                    <input type="text" name="address" value="<?php echo htmlspecialchars($address); ?>" style="width:100%; padding: 12px; border-radius: 12px; border: 1px solid #eee; background: var(--bg-soft);">
                </div>
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="button" class="btn-action" style="background:#eee; flex:1; justify-content:center;" onclick="toggleModal('editModal')">Cancel</button>
                    <button type="submit" name="update_profile" class="btn-action" style="background:var(--coffee-dark); color:white; flex:1; justify-content:center;">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: SUCCESS[cite: 1] -->
    <?php if($show_success_modal): ?>
    <div class="overlay" style="display: flex;">
        <div class="modal-box">
            <i class="fas fa-check-circle" style="font-size: 50px; color: var(--success); margin-bottom: 15px;"></i>
            <h2>All Set!</h2>
            <p style="color: #777;">Your profile details have been updated[cite: 1].</p>
            <button class="btn-action" style="background:var(--coffee-dark); color:white; width:100%; margin-top:20px; justify-content:center;" onclick="window.location.href='profile.php'">Continue</button>
        </div>
    </div>
    <?php endif; ?>

    <!-- MODAL: LOGOUT[cite: 1] -->
    <div class="overlay" id="logoutModal">
        <div class="modal-box">
            <h2>Logout?</h2>
            <p style="color: #777;">Are you sure you want to logout?</p>
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button class="btn-action" style="background:#eee; flex:1; justify-content:center;" onclick="toggleModal('logoutModal')">Cancel</button>
                <button class="btn-action" style="background:var(--danger); color:white; flex:1; justify-content:center;" onclick="window.location.href='login_customer.html'">Yes Logout</button>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            modal.style.display = (modal.style.display === 'flex') ? 'none' : 'flex';
        }
        window.onclick = function(e) { if (e.target.className === 'overlay') e.target.style.display = 'none'; }
    </script>
</body>
</html>