<?php
session_start();
include_once('connect_db.php');

// Security Check
if(isset($_SESSION['username'])){
    $id = $_SESSION['admin_id'];
    $username = $_SESSION['username'];
} else {
    header("location:http://".$_SERVER['HTTP_HOST'].dirname($_SERVER['PHP_SELF'])."/index.php");
    exit();
}

$message = "";

// Form Submission Logic
if(isset($_POST['submit'])){
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $sid = $_POST['staff_id'];
    $postal = $_POST['postal_address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $user = $_POST['username'];
    $pas = $_POST['password'];

    // Input Validation
    if (!preg_match("/^[a-zA-Z ]*$/",$fname)) {
        $message = "<div class='error-msg'>Only letters and white space allowed in name.</div>";
    } else {
        // Check if username exists (Using mysqli)
        $sql1 = mysqli_query($con, "SELECT * FROM cashier WHERE username='$user'") or die(mysqli_error($con));
        $result = mysqli_fetch_array($sql1);
        
        if($result > 0){
            $message = "<div class='error-msg'>Sorry, the username already exists.</div>";
        } else {
            // Insert Data (Using mysqli)
            $sql = mysqli_query($con, "INSERT INTO cashier(first_name,last_name,staff_id,postal_address,phone,email,username,password,date) VALUES('$fname','$lname','$sid','$postal','$phone','$email','$user','$pas',NOW())");
            
            if($sql) {
                $message = "<div class='success-msg'>Registration Successful!</div>";
                // Page refresh avoid karne ke liye header ki jagah message dikhana behtar hai, lekin agar redirect chahiye to uncomment karein:
                // header("location:http://".$_SERVER['HTTP_HOST'].dirname($_SERVER['PHP_SELF'])."/admin_cashier.php");
            } else {
                $message = "<div class='error-msg'>Registration Failed, Try again.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Cashier - <?php echo $username;?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="js/function.js" type="text/javascript"></script>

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
        }

        h2.page-title { margin-bottom: 20px; font-size: 24px; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 10px; }

        /* --- Tabs --- */
        .tab-buttons { display: flex; gap: 15px; margin-bottom: 20px; }
        .tab-btn {
            background: rgba(255,255,255,0.1); border: none; padding: 10px 20px; color: #fff; cursor: pointer; border-radius: 30px; transition: 0.3s;
        }
        .tab-btn:hover, .tab-btn.active { background: #00d2ff; box-shadow: 0 0 10px #00d2ff; }

        .tab-content { display: none; animation: fadeIn 0.5s; }
        .tab-content.active { display: block; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* --- Table Styling --- */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: rgba(0,0,0,0.2); border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { background: rgba(0,0,0,0.3); color: #00d2ff; font-weight: 600; }
        tr:hover { background: rgba(255,255,255,0.05); }
        td a i { transition: 0.3s; }
        td a i:hover { transform: scale(1.2); }

        /* --- Form Styling --- */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .input-group input {
            width: 100%; padding: 12px 15px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px; color: #fff; outline: none; transition: 0.3s;
        }
        .input-group input:focus { background: rgba(255, 255, 255, 0.2); border-color: #00d2ff; box-shadow: 0 0 8px rgba(0, 210, 255, 0.5); }
        
        .submit-btn {
            grid-column: span 2; width: 100%; padding: 12px; border: none; border-radius: 30px;
            background: linear-gradient(90deg, #00d2ff, #3a7bd5); color: #fff; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px;
            transition: 0.3s;
        }
        .submit-btn:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(0, 210, 255, 0.4); }

        /* --- Messages --- */
        .error-msg { background: rgba(255, 0, 0, 0.2); color: #ffcccc; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
        .success-msg { background: rgba(0, 255, 0, 0.2); color: #ccffcc; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }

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
            event.currentTarget.classList.add("active");
        }
    </script>
</head>
<body>

    <div class="sidebar">
        <h2>Pharmacy <i class="fas fa-pills"></i></h2>
        <ul>
            <li><a href="admin.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="admin_pharmacist.php"><i class="fas fa-prescription-bottle-alt"></i> Pharmacist</a></li>
            <li><a href="admin_manager.php"><i class="fas fa-user-tie"></i> Manager</a></li>
            <li><a href="admin_cashier.php" class="active"><i class="fas fa-cash-register"></i> Cashier</a></li>
            <li><a href="admin_localdata.php"><i class="fas fa-database"></i> Local Data</a></li>
            <li><a href="admin_globaldata.php"><i class="fas fa-globe"></i> Global Data</a></li>
            <li style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 20px;">
                <a href="logout.php"><i class="fas fa-power-off"></i> Logout</a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        
        <div class="container">
            <h2 class="page-title">Manage Cashier</h2>

            <?php echo $message; ?>

            <div class="tab-buttons">
                <button class="tab-btn active" onclick="openTab('view_user')">View Users</button>
                <button class="tab-btn" onclick="openTab('add_user')">Add User</button>
            </div>

            <div id="view_user" class="tab-content active">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($con, "SELECT * FROM cashier") or die(mysqli_error($con));
                        while($row = mysqli_fetch_array($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['cashier_id'] . "</td>";
                            echo "<td>" . $row['first_name'] . "</td>";
                            echo "<td>" . $row['last_name'] . "</td>";
                            echo "<td>" . $row['username'] . "</td>";
                            echo "<td><a href='update_cashier.php?username=" . $row['username'] . "'><i class='fas fa-edit' style='color:#00d2ff'></i></a></td>";
                            echo "<td><a href='delete_cashier.php?cashier_id=" . $row['cashier_id'] . "' onclick='return confirm(\"Are you sure?\")'><i class='fas fa-trash' style='color:#ff4d4d'></i></a></td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div id="add_user" class="tab-content">
                <form action="admin_cashier.php" method="post">
                    <div class="form-grid">
                        <div class="input-group">
                            <input type="text" name="first_name" placeholder="First Name" required>
                        </div>
                        <div class="input-group">
                            <input type="text" name="last_name" placeholder="Last Name" required>
                        </div>
                        <div class="input-group">
                            <input type="text" name="staff_id" placeholder="Staff ID" required>
                        </div>
                        <div class="input-group">
                            <input type="text" name="phone" placeholder="Phone Number" required>
                        </div>
                        <div class="input-group" style="grid-column: span 2;">
                            <input type="text" name="postal_address" placeholder="Address" required>
                        </div>
                        <div class="input-group" style="grid-column: span 2;">
                            <input type="email" name="email" placeholder="Email Address" required>
                        </div>
                        <div class="input-group">
                            <input type="text" name="username" placeholder="Username" required>
                        </div>
                        <div class="input-group">
                            <input type="password" name="password" placeholder="Password" required>
                        </div>
                        
                        <button type="submit" name="submit" class="submit-btn">Add Cashier</button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</body>
</html>