<?php
session_start();
include_once('connect_db.php');

// --- Security Check ---
if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit();
}

$username = $_SESSION['username'];
$message = "";

// --- Form Logic ---
if(isset($_POST['submit'])){
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $sid = $_POST['staff_id'];
    $postal = $_POST['postal_address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $user = $_POST['username'];
    $pas = $_POST['password'];

    // Check if username exists (Fixed MySQLi)
    $check_query = "SELECT * FROM pharmacist WHERE username='$user'";
    $result = mysqli_query($con, $check_query);

    if(mysqli_num_rows($result) > 0){
        $message = "<div class='alert error'>Username already taken!</div>";
    } else {
        // Insert Data (Fixed MySQLi)
        $sql = "INSERT INTO pharmacist(first_name,last_name,staff_id,postal_address,phone,email,username,password,date)
        VALUES('$fname','$lname','$sid','$postal','$phone','$email','$user','$pas',NOW())";
        
        if(mysqli_query($con, $sql)) {
            $message = "<div class='alert success'>Pharmacist Added Successfully!</div>";
        } else {
            $message = "<div class='alert error'>Registration Failed: " . mysqli_error($con) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pharmacist - <?php echo $username;?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- PROFESSIONAL CORPORATE THEME --- */
        :root {
            --primary-color: #2c3e50; /* Dark Blue/Grey */
            --secondary-color: #3498db; /* Professional Blue */
            --bg-color: #f4f6f9; /* Light Grey Background */
            --white: #ffffff;
            --text-color: #333;
            --border-color: #ddd;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; }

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
            text-decoration: none;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar ul li a:hover, .sidebar ul li a.active {
            background-color: #34495e;
            color: var(--white);
            border-left: 4px solid var(--secondary-color);
        }

        .sidebar ul li a i { margin-right: 15px; width: 20px; text-align: center; }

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

        /* --- White Card Container --- */
        .card {
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 25px;
            overflow: hidden;
        }

        /* --- Tabs --- */
        .tabs { display: flex; border-bottom: 2px solid var(--bg-color); margin-bottom: 20px; }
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
        .tab-btn.active {
            color: var(--secondary-color);
            border-bottom: 3px solid var(--secondary-color);
        }
        .tab-btn:hover { color: var(--primary-color); }

        .tab-content { display: none; animation: fadeIn 0.4s; }
        .tab-content.active { display: block; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        /* --- Tables --- */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid var(--border-color); }
        th { background-color: #f8f9fa; color: var(--primary-color); font-weight: 600; }
        tr:hover { background-color: #f1f1f1; }
        
        .action-btn { margin: 0 5px; color: #555; transition: 0.2s; }
        .action-btn:hover { transform: scale(1.1); }
        .edit-btn:hover { color: green; }
        .delete-btn:hover { color: red; }

        /* --- Forms --- */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        input[type="text"], input[type="password"], input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 14px;
            transition: 0.3s;
        }
        input:focus { border-color: var(--secondary-color); outline: none; }

        .btn-submit {
            grid-column: span 2;
            background-color: var(--secondary-color);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-submit:hover { background-color: #2980b9; }

        /* --- Alerts --- */
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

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
            <li><a href="admin_localdata.php"><i class="fas fa-database"></i> Local Data</a></li>
            <li><a href="admin_globaldata.php"><i class="fas fa-globe"></i> Global Data</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Manage Pharmacist</h1>
            <span>Welcome, <b><?php echo $username; ?></b></span>
        </div>

        <?php echo $message; ?>

        <div class="card">
            <div class="tabs">
                <button class="tab-btn active" onclick="openTab('view_user')">View All Pharmacists</button>
                <button class="tab-btn" onclick="openTab('add_user')">Add New Pharmacist</button>
            </div>

            <div id="view_user" class="tab-content active">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Staff ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM pharmacist";
                        $result = mysqli_query($con, $sql);

                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_array($result)){
                                echo "<tr>";
                                echo "<td>".$row['pharmacist_id']."</td>";
                                echo "<td>".$row['staff_id']."</td>";
                                echo "<td>".$row['first_name']."</td>";
                                echo "<td>".$row['last_name']."</td>";
                                echo "<td>".$row['username']."</td>";
                                echo "<td>".$row['postal_address']."</td>";
                                echo "<td>".$row['phone']."</td>";
                                echo "<td>
                                    <a href='update_pharmacist.php?username=".$row['username']."' class='action-btn edit-btn'><i class='fas fa-edit'></i></a>
                                    <a href='delete_pharmacist.php?pharmacist_id=".$row['pharmacist_id']."' class='action-btn delete-btn' onclick='return confirm(\"Are you sure?\")'><i class='fas fa-trash'></i></a>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' style='text-align:center;'>No Pharmacists Found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div id="add_user" class="tab-content">
                <form method="post" action="admin_pharmacist.php">
                    <div class="form-grid">
                        <input type="text" name="first_name" placeholder="First Name" required>
                        <input type="text" name="last_name" placeholder="Last Name" required>
                        <input type="text" name="staff_id" placeholder="Staff ID" required>
                        <input type="text" name="phone" placeholder="Phone Number" required>
                        <input type="text" name="postal_address" placeholder="Postal Address" required style="grid-column: span 2;">
                        <input type="email" name="email" placeholder="Email Address" required style="grid-column: span 2;">
                        <input type="text" name="username" placeholder="Username" required>
                        <input type="password" name="password" placeholder="Password" required>
                        
                        <button type="submit" name="submit" class="btn-submit">Register Pharmacist</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
            event.currentTarget.classList.add("active");
        }
    </script>

</body>
</html>