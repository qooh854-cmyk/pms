<?php
session_start();
include_once('connect_db.php');

// --- Security Check ---
if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit();
}

$user = $_SESSION['username'];
$message = "";

// 1. GET DATA: URL se username lekar database se data nikalein
if(isset($_GET['username'])){
    $target_user = mysqli_real_escape_string($con, $_GET['username']);
    $qry = mysqli_query($con, "SELECT * FROM pharmacist WHERE username='$target_user'");
    $row = mysqli_fetch_array($qry);
    
    // Agar user nahi mila, to wapas list par bhejein
    if(!$row){
        header("location:admin_pharmacist.php");
        exit();
    }
}

// 2. UPDATE LOGIC: Form submit hone par
if(isset($_POST['submit'])){
    // Hidden field se purana username lein (Taaki record pehchana ja sake)
    $old_username = mysqli_real_escape_string($con, $_POST['old_username']);
    
    $fname = mysqli_real_escape_string($con, $_POST['first_name']);
    $lname = mysqli_real_escape_string($con, $_POST['last_name']);
    $sid = mysqli_real_escape_string($con, $_POST['staff_id']);
    $postal = mysqli_real_escape_string($con, $_POST['postal_address']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $new_user = mysqli_real_escape_string($con, $_POST['username']);
    $pas = mysqli_real_escape_string($con, $_POST['password']);

    // Update Query
    $sql = "UPDATE pharmacist SET 
            first_name='$fname', 
            last_name='$lname', 
            staff_id='$sid', 
            postal_address='$postal', 
            phone='$phone', 
            email='$email', 
            username='$new_user', 
            password='$pas' 
            WHERE username='$old_username'";

    if(mysqli_query($con, $sql)){
        // Success: Wapas admin_pharmacist.php par
        header("location:admin_pharmacist.php");
    } else {
        $message = "<div class='alert error'>Update Failed: " . mysqli_error($con) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Pharmacist - <?php echo $user;?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- PROFESSIONAL CORPORATE THEME --- */
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #f39c12; /* Orange for Edit Mode */
            --bg-color: #f4f6f9;
            --white: #ffffff;
            --text-color: #333;
            --border-color: #ddd;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; text-decoration: none; }

        body {
            background-color: var(--bg-color);
            display: flex;
            min-height: 100vh;
        }

        /* --- Sidebar --- */
        .sidebar {
            width: 250px;
            background-color: var(--primary-color);
            color: var(--white);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100%;
            z-index: 100;
        }

        .sidebar h2 {
            padding: 20px;
            text-align: center;
            background-color: #1a252f;
            font-size: 18px;
            border-bottom: 1px solid #34495e;
        }

        .sidebar ul { list-style: none; margin-top: 20px; }
        .sidebar ul li a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #b8c7ce;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar ul li a:hover, .sidebar ul li a.active {
            background-color: #34495e;
            color: var(--white);
            border-left: 4px solid var(--secondary-color);
        }

        .sidebar ul li a i { margin-right: 15px; width: 25px; text-align: center; }

        /* --- Main Content --- */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border-color);
        }

        .header h1 { color: var(--primary-color); font-weight: 500; }

        /* --- Edit Card --- */
        .card {
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 30px;
            border-top: 4px solid var(--accent-color);
            animation: slideUp 0.6s ease;
            max-width: 800px;
            margin: 0 auto;
        }

        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* --- Form --- */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .input-group label { display: block; margin-bottom: 8px; color: #555; font-weight: 500; font-size: 14px; }
        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: 0.3s;
        }
        .input-group input:focus { border-color: var(--accent-color); outline: none; }

        .btn-update {
            grid-column: span 2;
            background-color: var(--accent-color);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn-update:hover { background-color: #e67e22; transform: translateY(-2px); }

        .btn-cancel {
            display: inline-block;
            margin-bottom: 20px;
            color: #777;
            font-size: 14px;
        }
        .btn-cancel:hover { color: var(--primary-color); }

        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Pharmacy System</h2>
        <ul>
            <li><a href="admin.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="admin_pharmacist.php" class="active"><i class="fas fa-user-nurse"></i> Pharmacist</a></li>
            <li><a href="admin_manager.php"><i class="fas fa-user-tie"></i> Manager</a></li>
            <li><a href="admin_cashier.php"><i class="fas fa-cash-register"></i> Cashier</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Update Pharmacist Details</h1>
            <span>Admin: <b><?php echo $user; ?></b></span>
        </div>

        <a href="admin_pharmacist.php" class="btn-cancel"><i class="fas fa-arrow-left"></i> Back to List</a>

        <?php echo $message; ?>

        <?php if(isset($row)) { ?>
        <div class="card">
            <form method="post" action="update_pharmacist.php">
                
                <input type="hidden" name="old_username" value="<?php echo $row['username']; ?>">

                <div class="form-grid">
                    <div class="input-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" value="<?php echo $row['first_name']; ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" value="<?php echo $row['last_name']; ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Staff ID</label>
                        <input type="text" name="staff_id" value="<?php echo $row['staff_id']; ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Phone</label>
                        <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>
                    </div>
                    <div class="input-group" style="grid-column: span 2;">
                        <label>Address</label>
                        <input type="text" name="postal_address" value="<?php echo $row['postal_address']; ?>" required>
                    </div>
                    <div class="input-group" style="grid-column: span 2;">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Username</label>
                        <input type="text" name="username" value="<?php echo $row['username']; ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Password</label>
                        <input type="text" name="password" value="<?php echo $row['password']; ?>" required>
                    </div>
                    
                    <button type="submit" name="submit" class="btn-update">
                        <i class="fas fa-save"></i> UPDATE DETAILS
                    </button>
                </div>
            </form>
        </div>
        <?php } ?>

    </div>

</body>
</html>