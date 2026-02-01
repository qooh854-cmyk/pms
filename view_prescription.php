<?php
session_start();
include_once('connect_db.php');

// --- Security Check ---
if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit();
}

$user = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Prescriptions - <?php echo $user;?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- PROFESSIONAL CORPORATE THEME --- */
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e67e22; /* Manager Theme Orange */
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

        /* --- Card Container --- */
        .card {
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            padding: 25px;
            border-top: 4px solid var(--accent-color);
            animation: slideUp 0.6s ease;
        }

        /* --- Table --- */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f8f9fa; color: var(--primary-color); font-weight: 600; }
        tr:hover { background-color: #f1f1f1; }
        
        .badge-id {
            background: #eee;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            color: #555;
        }

        /* Animations */
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }

    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Pharmacy System</h2>
        <ul>
            <li><a href="manager.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="view.php"><i class="fas fa-users"></i> View Users</a></li>
            <li><a href="view_prescription.php" class="active"><i class="fas fa-file-prescription"></i> View Prescription</a></li>
            <li><a href="stock.php"><i class="fas fa-boxes-stacked"></i> Manage Stock</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Prescription Records</h1>
            <div class="user-info">Manager: <b><?php echo $user; ?></b></div>
        </div>

        <div class="card">
            <h3 style="margin-bottom: 20px; color: #555;"><i class="fas fa-history"></i> Prescription History</h3>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Prescription ID</th>
                            <th>Invoice ID</th>
                            <th>Date</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch Data using MySQLi
                        // Ordering by Date DESC to show newest first
                        $sql = "SELECT * FROM prescription ORDER BY date DESC";
                        $result = mysqli_query($con, $sql);

                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_array($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['customer_name'] . "</td>";
                                echo "<td><span class='badge-id'>" . $row['prescription_id'] . "</span></td>";
                                echo "<td><span class='badge-id'>" . $row['invoice_id'] . "</span></td>";
                                echo "<td>" . $row['date'] . "</td>";
                                
                                // Since manager typically audits, we can add a delete/view link
                                echo "<td>
                                    <a href='#' title='View Details' style='color:#3498db; margin-right:10px;'><i class='fas fa-eye'></i></a>
                                    <a href='delete_prescription.php?prescription_id=" . $row['prescription_id'] . "' onclick='return confirm(\"Are you sure you want to delete this record?\")' title='Delete Record' style='color:#e74c3c;'>
                                        <i class='fas fa-trash'></i>
                                    </a>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center'>No prescription records found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>