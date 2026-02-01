<?php
session_start();
include_once('connect_db.php');

// Security Check
if(isset($_SESSION['username'])){
    $id = $_SESSION['admin_id'];
    $user = $_SESSION['username'];
} else {
    header("location:http://".$_SERVER['HTTP_HOST'].dirname($_SERVER['PHP_SELF'])."/index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard - <?php echo $user;?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- CSS Reset & Global Styles --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            list-style: none;
        }

        body {
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            color: #fff;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* --- Sidebar (Glass Effect) --- */
        .sidebar {
            width: 260px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100%;
            transition: 0.3s;
            z-index: 100;
        }

        .sidebar h2 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 40px;
            text-align: center;
            letter-spacing: 1px;
            text-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .sidebar ul li {
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.8);
            padding: 12px 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .sidebar ul li a i {
            width: 25px;
            margin-right: 10px;
            font-size: 18px;
        }

        .sidebar ul li a:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* --- Main Content Area --- */
        .main-content {
            flex: 1;
            margin-left: 260px; /* Sidebar width */
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 50px;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px 30px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header h1 {
            font-size: 24px;
        }

        .user-info {
            display: flex;
            align-items: center;
            font-size: 16px;
        }
        
        .user-info i {
            margin-right: 10px;
            background: rgba(255,255,255,0.2);
            padding: 10px;
            border-radius: 50%;
        }

        /* --- Dashboard Grid (Cards) --- */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
        }

        .card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.4s ease;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        /* Hollow Effect Icon inside Card */
        .card i {
            font-size: 50px;
            color: #fff;
            margin-bottom: 20px;
            filter: drop-shadow(0 0 10px rgba(255,255,255,0.5));
            transition: transform 0.4s;
        }

        .card:hover i {
            transform: scale(1.2) rotate(5deg);
        }

        .card span {
            display: block;
            font-size: 18px;
            font-weight: 500;
            color: #fff;
        }

        /* --- Spinner Decoration --- */
        .spinner {
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            border: 5px solid rgba(255,255,255,0.1);
            border-top: 5px solid rgba(255,255,255,0.8);
            border-radius: 50%;
            animation: spin 6s linear infinite;
            z-index: -1;
            pointer-events: none;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Pharmacy <i class="fas fa-pills"></i></h2>
        <ul>
            <li><a href="admin.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="admin_pharmacist.php"><i class="fas fa-prescription-bottle-alt"></i> Pharmacist</a></li>
            <li><a href="admin_manager.php"><i class="fas fa-user-tie"></i> Manager</a></li>
            <li><a href="admin_cashier.php"><i class="fas fa-cash-register"></i> Cashier</a></li>
            <li><a href="admin_localdata.php"><i class="fas fa-database"></i> Local Data</a></li>
            <li><a href="admin_globaldata.php"><i class="fas fa-globe"></i> Global Data</a></li>
            <li style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 20px;">
                <a href="logout.php"><i class="fas fa-power-off"></i> Logout</a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="spinner" style="top: 10%; right: 5%;"></div>
        
        <div class="header">
            <h1>Admin Dashboard</h1>
            <div class="user-info">
                <i class="fas fa-user-circle fa-2x"></i>
                <div>
                    <span>Welcome,</span><br>
                    <strong><?php echo ucfirst($user); ?></strong>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            
            <a href="admin.php" class="card">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard Stats</span>
            </a>

            <a href="admin_pharmacist.php" class="card">
                <i class="fas fa-prescription-bottle-alt"></i>
                <span>Manage Pharmacist</span>
            </a>

            <a href="admin_manager.php" class="card">
                <i class="fas fa-user-tie"></i>
                <span>Manage Manager</span>
            </a>

            <a href="admin_cashier.php" class="card">
                <i class="fas fa-cash-register"></i>
                <span>Manage Cashier</span>
            </a>

            <a href="admin_localdata.php" class="card">
                <i class="fas fa-database"></i>
                <span>Local Database</span>
            </a>

            <a href="admin_globaldata.php" class="card">
                <i class="fas fa-globe"></i>
                <span>Global Database</span>
            </a>

        </div>
    </div>




<?php include('chatbot.php'); ?>
</body>
</html>