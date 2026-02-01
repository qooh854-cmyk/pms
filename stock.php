<?php
session_start();
include_once('connect_db.php');

if(!isset($_SESSION['username'])){ header("location:index.php"); exit(); }
$user = $_SESSION['username'];
$message = "";

// ADD MEDICINE LOGIC
if(isset($_POST['submit'])){
    $sname = mysqli_real_escape_string($con, $_POST['drug_name']);
    $cat = mysqli_real_escape_string($con, $_POST['category']);
    $des = mysqli_real_escape_string($con, $_POST['description']);
    $com = mysqli_real_escape_string($con, $_POST['company']);
    $sup = mysqli_real_escape_string($con, $_POST['supplier']);
    $qua = mysqli_real_escape_string($con, $_POST['quantity']);
    $cost = mysqli_real_escape_string($con, $_POST['cost']);
    $exp = mysqli_real_escape_string($con, $_POST['expiry_date']); // Expiry Date Input
    $sta = "Available";

    $sql = "INSERT INTO stock(drug_name,category,description,company,supplier,quantity,cost,status,expiry_date,date_supplied)
            VALUES('$sname','$cat','$des','$com','$sup','$qua','$cost','$sta','$exp',NOW())";
            
    if(mysqli_query($con, $sql)) {
        $message = "<div class='alert success'>Medicine Added Successfully!</div>";
    } else {
        $message = "<div class='alert error'>Failed: " . mysqli_error($con) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Stock - <?php echo $user;?></title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Compact Styles for clarity */
        :root { --primary-color: #2c3e50; --accent-color: #e67e22; --bg: #f4f6f9; }
        body { font-family: 'Roboto', sans-serif; background: var(--bg); display: flex; margin: 0; }
        .sidebar { width: 250px; background: var(--primary-color); height: 100vh; position: fixed; color: #fff; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar a { display: block; padding: 15px; color: #ccc; text-decoration: none; }
        .sidebar a.active { background: #34495e; border-left: 4px solid var(--accent-color); color: #fff; }
        
        .main-content { margin-left: 250px; padding: 30px; width: 100%; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-top: 4px solid var(--accent-color); }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { grid-column: span 2; background: var(--accent-color); color: #fff; padding: 12px; border: none; cursor: pointer; border-radius: 5px; }
        
        .tabs { display: flex; margin-bottom: 20px; border-bottom: 2px solid #eee; }
        .tab-btn { padding: 10px 20px; border: none; background: none; cursor: pointer; font-size: 16px; }
        .tab-btn.active { border-bottom: 3px solid var(--accent-color); color: var(--accent-color); font-weight: bold; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
    
    <script>
        function openTab(name) {
            document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(name).style.display = 'block';
            event.currentTarget.classList.add('active');
        }
    </script>
</head>
<body>

    <div class="sidebar">
        <h2 style="text-align:center; padding:10px;">Pharmacy</h2>
        <ul>
            <li><a href="manager.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="view.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="stock.php" class="active"><i class="fas fa-boxes-stacked"></i> Stock</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Manage Stock</h1>
        <?php echo $message; ?>

        <div class="card">
            <div class="tabs">
                <button class="tab-btn active" onclick="openTab('view')">View Stock</button>
                <button class="tab-btn" onclick="openTab('add')">Add Medicine</button>
            </div>

            <div id="view" class="tab-content active" style="display:block;">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Qty</th><th>Expiry Date</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($con, "SELECT * FROM stock ORDER BY stock_id DESC");
                        while($row = mysqli_fetch_array($res)){
                            echo "<tr>";
                            echo "<td>".$row['stock_id']."</td>";
                            echo "<td>".$row['drug_name']."</td>";
                            echo "<td><b>".$row['quantity']."</b></td>";
                            echo "<td><span style='color:red'>".$row['expiry_date']."</span></td>";
                            echo "<td>".$row['status']."</td>";
                            echo "<td><a href='delete_stock.php?stock_id=".$row['stock_id']."' style='color:red'><i class='fas fa-trash'></i></a></td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div id="add" class="tab-content">
                <form method="post" action="stock.php">
                    <div class="form-grid">
                        <input type="text" name="drug_name" placeholder="Drug Name" required>
                        <input type="text" name="category" placeholder="Category" required>
                        <input type="text" name="company" placeholder="Company" required>
                        <input type="text" name="supplier" placeholder="Supplier" required>
                        <input type="number" name="quantity" placeholder="Quantity" required>
                        <input type="number" name="cost" placeholder="Cost" step="0.01" required>
                        
                        <div style="grid-column: span 2;">
                            <label style="display:block; margin-bottom:5px; color:#666;">Expiry Date:</label>
                            <input type="date" name="expiry_date" required>
                        </div>
                        
                        <input type="text" name="description" placeholder="Description" style="grid-column: span 2;" required>
                        <button type="submit" name="submit" class="btn">Add Medicine</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



<?php include('chatbot.php'); ?>
</body>
</html>