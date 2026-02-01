<?php
session_start();
include_once('connect_db.php');

// --- Security Check ---
if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit();
}

$fname = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : '';
$lname = isset($_SESSION['last_name']) ? $_SESSION['last_name'] : '';
$user = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard - <?php echo $user;?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- THEME STYLES --- */
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e67e22;
            --bg-color: #f4f6f9;
            --white: #ffffff;
            --text-color: #333;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; text-decoration: none; }
        body { background-color: var(--bg-color); display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 250px; background-color: var(--primary-color); color: var(--white); display: flex; flex-direction: column; position: fixed; height: 100%; z-index: 100; }
        .sidebar h2 { padding: 20px; text-align: center; background-color: #1a252f; font-size: 18px; border-bottom: 1px solid #34495e; }
        .sidebar ul { list-style: none; margin-top: 20px; }
        .sidebar ul li a { display: flex; align-items: center; padding: 15px 25px; color: #b8c7ce; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar ul li a:hover, .sidebar ul li a.active { background-color: #34495e; color: var(--white); border-left: 4px solid var(--accent-color); }
        .sidebar ul li a i { margin-right: 15px; width: 25px; text-align: center; }

        /* Main Content */
        .main-content { flex: 1; margin-left: 250px; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid #ddd; }
        .header h1 { color: var(--primary-color); font-weight: 500; }

        /* Grid */
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; }
        .action-card { background: var(--white); padding: 30px 20px; border-radius: 8px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: 0.3s; border-top: 4px solid var(--secondary-color); color: var(--text-color); }
        .action-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .action-card i { font-size: 40px; margin-bottom: 15px; color: var(--primary-color); }
        .action-card h3 { font-size: 18px; margin-bottom: 5px; }
        
        /* Card Colors */
        .card-users { border-top-color: #3498db; }
        .card-pres { border-top-color: #9b59b6; }
        .card-stock { border-top-color: #27ae60; }
        .card-logout { border-top-color: #e74c3c; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Pharmacy System</h2>
        <ul>
            <li><a href="manager.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="view.php"><i class="fas fa-users"></i> View Users</a></li>
            <li><a href="view_prescription.php"><i class="fas fa-file-prescription"></i> View Prescription</a></li>
            <li><a href="stock.php"><i class="fas fa-boxes-stacked"></i> Manage Stock</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Manager Dashboard</h1>
            <div class="user-info">Welcome, <b><?php echo $fname . " " . $lname; ?></b></div>
        </div>

        <?php include('alerts.php'); ?>
        <?php include('analytics.php'); ?>
        <?php include('ai_prediction.php'); ?>
        <?php include('chatbot.php'); ?>



        <div class="dashboard-grid">
            <a href="manager.php" class="action-card">
                <i class="fas fa-chart-line"></i>
                <h3>Dashboard</h3>
                <span>Overview</span>
            </a>
            <a href="view.php" class="action-card card-users">
                <i class="fas fa-users"></i>
                <h3>View Users</h3>
                <span>Manage Staff</span>
            </a>
            <a href="view_prescription.php" class="action-card card-pres">
                <i class="fas fa-file-prescription"></i>
                <h3>Prescriptions</h3>
                <span>View Records</span>
            </a>
            <a href="stock.php" class="action-card card-stock">
                <i class="fas fa-boxes-stacked"></i>
                <h3>Manage Stock</h3>
                <span>Inventory & Expiry</span>
            </a>
            <a href="logout.php" class="action-card card-logout">
                <i class="fas fa-power-off"></i>
                <h3>Logout</h3>
                <span>Sign Out</span>
            </a>
        </div>
    </div>

</body>
</html>