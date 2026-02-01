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
    <title>Pharmacist Dashboard - <?php echo $user;?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- PROFESSIONAL MEDICAL THEME --- */
        :root {
            --primary-color: #2c3e50; /* Sidebar Dark */
            --secondary-color: #16a085; /* Medical Teal/Green */
            --accent-color: #1abc9c; /* Light Teal */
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
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            padding: 20px;
            text-align: center;
            background-color: #1a252f;
            font-size: 18px;
            border-bottom: 1px solid #34495e;
        }

        .sidebar h2 i { color: var(--accent-color); margin-right: 8px; }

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
            border-left: 4px solid var(--accent-color);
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
            animation: fadeInDown 0.6s ease;
        }

        .header h1 { color: var(--primary-color); font-weight: 500; }
        .header .user-info { font-size: 16px; color: #555; }
        .header .user-info b { color: var(--secondary-color); }

        /* --- Dashboard Grid --- */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .action-card {
            background: var(--white);
            padding: 40px 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            border-top: 5px solid var(--secondary-color);
            color: var(--text-color);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease;
            animation-fill-mode: both;
        }

        /* Animation Delays */
        .action-card:nth-child(1) { animation-delay: 0.1s; }
        .action-card:nth-child(2) { animation-delay: 0.2s; }
        .action-card:nth-child(3) { animation-delay: 0.3s; }
        .action-card:nth-child(4) { animation-delay: 0.4s; }

        .action-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .action-card i {
            font-size: 50px;
            margin-bottom: 20px;
            color: var(--secondary-color);
            transition: 0.3s;
        }

        .action-card:hover i {
            transform: scale(1.15);
            color: var(--accent-color);
        }

        .action-card h3 { font-size: 20px; font-weight: 500; margin-bottom: 8px; }
        .action-card span { font-size: 14px; color: #777; }

        /* Specific Card Colors */
        .card-create { border-top-color: #f1c40f; } /* Yellow for Create Rx */
        .card-create i { color: #f1c40f; }

        .card-pres { border-top-color: #e67e22; }
        .card-pres i { color: #e67e22; }

        .card-stock { border-top-color: #9b59b6; }
        .card-stock i { color: #9b59b6; }
        
        .card-logout { border-top-color: #e74c3c; }
        .card-logout i { color: #e74c3c; }


        /* Keyframes */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

    </style>
</head>
<body>

    <div class="sidebar">
        <h2><i class="fas fa-clinic-medical"></i> Pharmacy</h2>
        <ul>
            <li><a href="pharmacist.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="prescription_form.php"><i class="fas fa-edit"></i> Create Prescription</a></li>
            <li><a href="prescription.php"><i class="fas fa-file-prescription"></i> View Records</a></li>
            <li><a href="stock_pharmacist.php"><i class="fas fa-boxes-stacked"></i> Manage Stock</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Pharmacist Dashboard</h1>
            <div class="user-info">
                Welcome, <b><?php echo $fname . " " . $lname; ?></b>
            </div>
        </div>

        <?php include('alerts.php'); ?>

        <div class="dashboard-grid">
            
            <a href="pharmacist.php" class="action-card">
                <i class="fas fa-laptop-medical"></i>
                <h3>Dashboard Overview</h3>
                <span>Home & Stats</span>
            </a>

            <a href="prescription_form.php" class="action-card card-create">
                <i class="fas fa-edit"></i>
                <h3>Create Prescription</h3>
                <span>New Patient Rx</span>
            </a>

            <a href="prescription.php" class="action-card card-pres">
                <i class="fas fa-file-prescription"></i>
                <h3>View Records</h3>
                <span>Check History</span>
            </a>

            <a href="stock_pharmacist.php" class="action-card card-stock">
                <i class="fas fa-pills"></i>
                <h3>Manage Stock</h3>
                <span>View & Update Medicine</span>
            </a>

            <a href="logout.php" class="action-card card-logout">
                <i class="fas fa-power-off"></i>
                <h3>Logout</h3>
                <span>End session securely</span>
            </a>

        </div>
    </div>

    <?php include('chatbot.php'); ?>

</body>
</html>