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

// --- Add Medicine Logic ---
if(isset($_POST['submit'])){
    // Sanitize Inputs
    $sname = mysqli_real_escape_string($con, $_POST['drug_name']);
    $cat = mysqli_real_escape_string($con, $_POST['category']);
    $des = mysqli_real_escape_string($con, $_POST['description']);
    $com = mysqli_real_escape_string($con, $_POST['company']);
    $sup = mysqli_real_escape_string($con, $_POST['supplier']);
    $qua = mysqli_real_escape_string($con, $_POST['quantity']);
    $cost = mysqli_real_escape_string($con, $_POST['cost']);
    $sta = "Available";

    // Insert Query (MySQLi)
    $sql = "INSERT INTO stock(drug_name,category,description,company,supplier,quantity,cost,status,date_supplied)
            VALUES('$sname','$cat','$des','$com','$sup','$qua','$cost','$sta',NOW())";
            
    if(mysqli_query($con, $sql)) {
        $message = "<div class='alert success'><i class='fas fa-check-circle'></i> Medicine Added Successfully!</div>";
    } else {
        $message = "<div class='alert error'><i class='fas fa-exclamation-triangle'></i> Failed to Add: " . mysqli_error($con) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Management - <?php echo $user;?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- PROFESSIONAL MEDICAL THEME --- */
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #16a085; /* Medical Teal */
            --accent-color: #1abc9c;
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
            border-top: 4px solid var(--secondary-color);
            animation: slideUp 0.6s ease;
        }

        /* --- Tabs --- */
        .tabs { display: flex; border-bottom: 2px solid #eee; margin-bottom: 25px; }
        .tab-btn {
            padding: 12px 25px;
            background: none;
            border: none;
            font-size: 16px;
            font-weight: 500;
            color: #777;
            cursor: pointer;
            transition: 0.3s;
        }
        .tab-btn.active { color: var(--secondary-color); border-bottom: 3px solid var(--secondary-color); }
        .tab-btn:hover { color: var(--primary-color); }

        .tab-content { display: none; animation: fadeIn 0.4s; }
        .tab-content.active { display: block; }

        /* --- Forms --- */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .input-group label { display: block; margin-bottom: 5px; color: #555; font-size: 14px; }
        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .input-group input:focus { border-color: var(--secondary-color); outline: none; }

        .btn-submit {
            grid-column: span 2;
            background-color: var(--secondary-color);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn-submit:hover { background-color: #138d75; }

        /* --- Table --- */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f8f9fa; color: var(--primary-color); font-weight: 600; }
        tr:hover { background-color: #f1f1f1; }

        /* --- Alerts --- */
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; font-weight: 500; }
        .alert.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* Animations */
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    </style>

    <script>
        function openTab(tabName) {
            var i;
            var x = document.getElementsByClassName("tab-content");
            var buttons = document.getElementsByClassName("tab-btn");
            for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";
                x[i].classList.remove("active");
            }
            for (i = 0; i < buttons.length; i++) {
                buttons[i].classList.remove("active");
            }
            document.getElementById(tabName).style.display = "block";
            document.getElementById(tabName).classList.add("active");
        }
    </script>
</head>
<body>

    <div class="sidebar">
        <h2><i class="fas fa-clinic-medical"></i> Pharmacy</h2>
        <ul>
            <li><a href="pharmacist.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="prescription.php"><i class="fas fa-file-prescription"></i> Prescription</a></li>
            <li><a href="stock_pharmacist.php" class="active"><i class="fas fa-boxes-stacked"></i> Manage Stock</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Stock Management</h1>
            <div class="user-info">Logged in as: <b><?php echo $user; ?></b></div>
        </div>

        <?php echo $message; ?>
        
        

        <div class="card">
            
            <div class="tabs">
                <button class="tab-btn active" onclick="openTab('view_stock')">View Current Stock</button>
                <button class="tab-btn" onclick="openTab('add_stock')">Add New Medicine</button>
            </div>

            <div id="view_stock" class="tab-content active">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Date Added</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = mysqli_query($con, "SELECT * FROM stock ORDER BY stock_id DESC") or die(mysqli_error($con));
                            
                            if(mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_array($result)) {
                                    echo "<tr>";
                                    echo "<td>" . $row['stock_id'] . "</td>";
                                    echo "<td><b>" . $row['drug_name'] . "</b></td>";
                                    echo "<td>" . $row['category'] . "</td>";
                                    echo "<td>" . $row['description'] . "</td>";
                                    echo "<td><span style='color:green; font-weight:bold;'>" . $row['status'] . "</span></td>";
                                    echo "<td>" . $row['date_supplied'] . "</td>";
                                    echo "<td>
                                        <a href='delete_stock.php?stock_id=" . $row['stock_id'] . "' onclick='return confirm(\"Are you sure you want to delete this item?\")' style='color:#e74c3c;'>
                                            <i class='fas fa-trash'></i>
                                        </a>
                                    </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7' style='text-align:center'>No Stock Found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="add_stock" class="tab-content">
                <form action="stock_pharmacist.php" method="post">
                    <div class="form-grid">
                        <div class="input-group">
                            <label>Drug Name</label>
                            <input type="text" name="drug_name" required placeholder="e.g. Paracetamol">
                        </div>
                        <div class="input-group">
                            <label>Category</label>
                            <input type="text" name="category" required placeholder="e.g. Tablet, Syrup">
                        </div>
                        <div class="input-group">
                            <label>Manufacturing Company</label>
                            <input type="text" name="company" required>
                        </div>
                        <div class="input-group">
                            <label>Supplier Name</label>
                            <input type="text" name="supplier" required>
                        </div>
                        <div class="input-group">
                            <label>Quantity</label>
                            <input type="number" name="quantity" required placeholder="e.g. 100">
                        </div>
                        <div class="input-group">
                            <label>Unit Cost</label>
                            <input type="number" name="cost" required placeholder="0.00" step="0.01">
                        </div>
                        <div class="input-group" style="grid-column: span 2;">
                            <label>Description</label>
                            <input type="text" name="description" required placeholder="Details...">
                        </div>
                        
                        <button type="submit" name="submit" class="btn-submit"><i class="fas fa-plus-circle"></i> Add Medicine</button>
                    </div>
                </form>
            </div>

        </div>
    </div>




<?php include('chatbot.php'); ?>
</body>
</html>