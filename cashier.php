<?php
session_start();
include_once('connect_db.php');

// Security Check
if(!isset($_SESSION['username']) || $_SESSION['username'] == ''){
    header("location:index.php");
    exit();
}
$user = $_SESSION['username'];

// --- ANALYTICS LOGIC ---
// 1. Aaj ki Sale (Today's Income)
$today = date('Y-m-d');
$sales_qry = mysqli_query($con, "SELECT SUM(total) as today_total FROM receipts WHERE DATE(date) = '$today'");
$sales_row = mysqli_fetch_array($sales_qry);
$todays_sale = $sales_row['today_total'] ? $sales_row['today_total'] : "0.00";

// 2. Total Bills Today
$bill_qry = mysqli_query($con, "SELECT COUNT(*) as total_bills FROM receipts WHERE DATE(date) = '$today'");
$bill_row = mysqli_fetch_array($bill_qry);
$total_bills = $bill_row['total_bills'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cashier Dashboard - Aryan Health Centre</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Professional CSS */
        body { font-family: 'Roboto', sans-serif; background: #f4f6f9; margin: 0; display: flex; height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 250px; background: #2c3e50; color: white; display: flex; flex-direction: column; }
        .sidebar h2 { text-align: center; padding: 20px; border-bottom: 1px solid #34495e; margin: 0; font-size: 18px; }
        .sidebar a { padding: 15px 20px; color: #b8c7ce; text-decoration: none; display: flex; align-items: center; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; border-left: 4px solid #27ae60; }
        .sidebar i { width: 25px; margin-right: 10px; }

        /* Main Content */
        .main { flex: 1; padding: 30px; overflow-y: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { color: #2c3e50; font-weight: 500; }
        
        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .stat-card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-left: 5px solid #27ae60; display: flex; align-items: center; }
        .stat-icon { font-size: 40px; color: #27ae60; margin-right: 20px; }
        .stat-info h3 { margin: 0; font-size: 24px; color: #333; }
        .stat-info p { margin: 5px 0 0; color: #777; font-size: 14px; }

        /* Action Buttons */
        .action-area { margin-top: 40px; }
        .btn-big { display: inline-block; background: #27ae60; color: white; padding: 15px 30px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: 0.3s; }
        .btn-big:hover { background: #219150; transform: translateY(-2px); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Aryan Health Centre</h2>
        <a href="cashier.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="payment.php"><i class="fas fa-cash-register"></i> Process Payment</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Welcome, <?php echo $user; ?></h1>
            <span style="color:#777;"><i class="fas fa-calendar"></i> <?php echo date("d-M-Y"); ?></span>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-rupee-sign"></i></div>
                <div class="stat-info">
                    <h3>Rs. <?php echo number_format($todays_sale, 2); ?></h3>
                    <p>Today's Total Sales</p>
                </div>
            </div>

            <div class="stat-card" style="border-left-color: #3498db;">
                <div class="stat-icon" style="color: #3498db;"><i class="fas fa-file-invoice"></i></div>
                <div class="stat-info">
                    <h3><?php echo $total_bills; ?></h3>
                    <p>Bills Generated Today</p>
                </div>
            </div>
        </div>

        <div class="action-area">
            <h3>Quick Actions</h3>
            <a href="payment.php" class="btn-big"><i class="fas fa-plus-circle"></i> New Invoice / Payment</a>
        </div>
    </div>




<?php include('chatbot.php'); ?>
</body>
</html>