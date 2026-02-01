<?php
session_start();
include_once('connect_db.php');

// Security Check
if(isset($_SESSION['username'])){
    $id = $_SESSION['admin_id']; // Admin Context
    $username = $_SESSION['username'];
} else {
    header("location:http://".$_SERVER['HTTP_HOST'].dirname($_SERVER['PHP_SELF'])."/index.php");
    exit();
}

$message = "";

// --- ADD DATA LOGIC (Fixed mysqli & Typos) ---
if(isset($_POST['submit'])){
    $sname = $_POST['drug_name'];
    $cat = $_POST['category'];
    $des = $_POST['description'];
    $com = $_POST['company'];
    $sup = $_POST['supplier'];
    $city = $_POST['city']; // Fixed typo: was $POST
    $qua = $_POST['quantity'];
    $cost = $_POST['cost'];
    $sta = "Available";

    // Insert into all 3 tables (Replica Logic)
    $q1 = mysqli_query($con, "INSERT INTO stock_np(drug_name,category,description,company,supplier,city,quantity,cost,status,date_supplied) VALUES('$sname','$cat','$des','$com','$sup','$city','$qua','$cost','$sta',NOW())");
    $q2 = mysqli_query($con, "INSERT INTO stock_dr(drug_name,category,description,company,supplier,city,quantity,cost,status,date_supplied) VALUES('$sname','$cat','$des','$com','$sup','$city','$qua','$cost','$sta',NOW())");
    $q3 = mysqli_query($con, "INSERT INTO stock_ca(drug_name,category,description,company,supplier,city,quantity,cost,status,date_supplied) VALUES('$sname','$cat','$des','$com','$sup','$city','$qua','$cost','$sta',NOW())");

    if($q1 && $q2 && $q3) {
        $message = "<div class='success-msg'>Data Added to Global Database Successfully!</div>";
    } else {
        $message = "<div class='error-msg'>Failed to Add Data. Error: ".mysqli_error($con)."</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Global Data - <?php echo $username;?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- Global Styles --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; text-decoration: none; list-style: none; }

        body {
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            color: #fff;
        }

        @keyframes gradientBG { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }

        /* --- Sidebar --- */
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
            z-index: 100;
        }

        .sidebar h2 { font-size: 22px; font-weight: 600; margin-bottom: 40px; text-align: center; }
        .sidebar ul li { margin-bottom: 15px; }
        .sidebar ul li a { display: flex; align-items: center; color: rgba(255,255,255,0.8); padding: 12px 15px; border-radius: 12px; transition: 0.3s; font-size: 15px; }
        .sidebar ul li a i { width: 25px; margin-right: 10px; font-size: 18px; }
        .sidebar ul li a:hover, .sidebar ul li a.active { background: rgba(255, 255, 255, 0.2); color: #fff; transform: translateX(5px); }

        /* --- Main Content --- */
        .main-content { flex: 1; margin-left: 260px; padding: 40px; }

        .container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
            min-height: 80vh;
        }

        h2.page-title { margin-bottom: 20px; font-size: 24px; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 10px; }

        /* --- Filter Form --- */
        .filter-box {
            background: rgba(0,0,0,0.2);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .filter-box label { font-weight: 500; color: #00d2ff; }

        .filter-box select {
            padding: 10px 15px;
            border-radius: 30px;
            border: 1px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.1);
            color: #333; /* Dark text for options visibility */
            outline: none;
            cursor: pointer;
            min-width: 150px;
        }
        
        .btn-go {
            padding: 10px 25px;
            border-radius: 30px;
            border: none;
            background: linear-gradient(90deg, #00d2ff, #3a7bd5);
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-go:hover { transform: scale(1.05); box-shadow: 0 5px 15px rgba(0, 210, 255, 0.4); }

        /* --- Table Styling --- */
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: rgba(0,0,0,0.2); border-radius: 10px; overflow: hidden; white-space: nowrap; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { background: rgba(0,0,0,0.3); color: #00d2ff; font-weight: 600; }
        tr:hover { background: rgba(255,255,255,0.05); }

        /* --- Messages --- */
        .success-msg { background: rgba(0, 255, 0, 0.2); color: #ccffcc; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .error-msg { background: rgba(255, 0, 0, 0.2); color: #ffcccc; padding: 10px; border-radius: 5px; margin-bottom: 15px; }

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
            <li><a href="admin_globaldata.php" class="active"><i class="fas fa-globe"></i> Global Data</a></li>
            <li style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 20px;">
                <a href="logout.php"><i class="fas fa-power-off"></i> Logout</a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="container">
            <h2 class="page-title">Global Database Analysis</h2>
            <p style="margin-bottom:20px; color:rgba(255,255,255,0.7);">Analyze minimum and maximum medicine costs across different cities globally.</p>

            <?php echo $message; ?>

            <form action="admin_globaldata.php" method="post" class="filter-box">
                <label><i class="fas fa-filter"></i> Filter Data:</label>
                <select name="Find">
                    <option value="All" <?php if(isset($_POST['Find']) && $_POST['Find'] == 'All') echo 'selected'; ?>>Show All Data</option>
                    <option value="Min" <?php if(isset($_POST['Find']) && $_POST['Find'] == 'Min') echo 'selected'; ?>>Show Minimum Cost</option>
                    <option value="Max" <?php if(isset($_POST['Find']) && $_POST['Find'] == 'Max') echo 'selected'; ?>>Show Maximum Cost</option>
                </select>
                <input type="submit" name="findvalue" value="Apply Filter" class="btn-go" />
            </form>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Medicine Name</th>
                            <th>Category</th>
                            <th>Company</th>
                            <th>Supplier</th>
                            <th>City</th>
                            <th>Qty</th>
                            <th>Cost</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $selected_val = "All"; // Default
                        if(isset($_POST['findvalue'])){
                            $selected_val = $_POST['Find'];
                        }

                        // --- MAIN QUERY LOGIC ---
                        // Default: UNION of all tables
                        $sql = "SELECT * FROM stock_np UNION ALL SELECT * FROM stock_ca UNION ALL SELECT * FROM stock_dr ORDER BY stock_id";

                        // Min Logic
                        if($selected_val == "Min"){
                            $sql = "SELECT * FROM (
                                        SELECT * FROM stock_np UNION ALL SELECT * FROM stock_ca UNION ALL SELECT * FROM stock_dr 
                                    ) AS A WHERE cost = (
                                        SELECT MIN(cost) FROM (
                                            SELECT cost FROM stock_np UNION ALL SELECT cost FROM stock_ca UNION ALL SELECT cost FROM stock_dr
                                        ) AS AllCosts
                                    )";
                        }

                        // Max Logic
                        if($selected_val == "Max"){
                            $sql = "SELECT * FROM (
                                        SELECT * FROM stock_np UNION ALL SELECT * FROM stock_ca UNION ALL SELECT * FROM stock_dr 
                                    ) AS A WHERE cost = (
                                        SELECT MAX(cost) FROM (
                                            SELECT cost FROM stock_np UNION ALL SELECT cost FROM stock_ca UNION ALL SELECT cost FROM stock_dr
                                        ) AS AllCosts
                                    )";
                        }

                        // Execute Query
                        $result = mysqli_query($con, $sql);

                        if(!$result){
                            echo "<tr><td colspan='10' style='text-align:center; color:red;'>Error fetching data: " . mysqli_error($con) . "</td></tr>";
                        } else {
                            if(mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_array($result)) {
                                    echo "<tr>";
                                    echo "<td>" . $row['stock_id'] . "</td>";
                                    echo "<td>" . $row['drug_name'] . "</td>";
                                    echo "<td>" . $row['category'] . "</td>";
                                    // Description skipped to save space, uncomment if needed
                                    // echo "<td>" . $row['description'] . "</td>";
                                    echo "<td>" . $row['company'] . "</td>";
                                    echo "<td>" . $row['supplier'] . "</td>";
                                    echo "<td>" . $row['city'] . "</td>";
                                    echo "<td>" . $row['quantity'] . "</td>";
                                    echo "<td style='font-weight:bold; color:#00ff00;'>$" . $row['cost'] . "</td>";
                                    echo "<td>" . $row['status'] . "</td>";
                                    echo "<td>" . $row['date_supplied'] . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='10' style='text-align:center;'>No Data Found.</td></tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>