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

// --- ADD PHARMACIST LOGIC (Optional here, but kept as per your code) ---
if(isset($_POST['submit'])){
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $sid = $_POST['staff_id'];
    $postal = $_POST['postal_address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $user = $_POST['username'];
    $pas = $_POST['password'];

    $check = mysqli_query($con, "SELECT * FROM pharmacist WHERE username='$user'");
    if(mysqli_num_rows($check) > 0){
        $message = "<div class='error-msg'>Username already exists!</div>";
    } else {
        $sql = mysqli_query($con, "INSERT INTO pharmacist(first_name,last_name,staff_id,postal_address,phone,email,username,password,date) VALUES('$fname','$lname','$sid','$postal','$phone','$email','$user','$pas',NOW())");
        if($sql) {
            header("location:http://".$_SERVER['HTTP_HOST'].dirname($_SERVER['PHP_SELF'])."/admin_pharmacist.php");
        } else {
            $message = "<div class='error-msg'>Registration Failed.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Local Data - <?php echo $username;?></title>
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
            color: #333;
            outline: none;
            cursor: pointer;
            min-width: 200px;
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
            <li><a href="admin_localdata.php" class="active"><i class="fas fa-database"></i> Local Data</a></li>
            <li><a href="admin_globaldata.php"><i class="fas fa-globe"></i> Global Data</a></li>
            <li style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 20px;">
                <a href="logout.php"><i class="fas fa-power-off"></i> Logout</a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="container">
            <h2 class="page-title">Local Database (Pharmacist by City)</h2>
            
            <?php echo $message; ?>

            <form action="admin_localdata.php" method="post" class="filter-box">
                <label><i class="fas fa-map-marker-alt"></i> Select City:</label>
                <select name="City">
                    <option value="All">Show All Cities</option>
                    
                    <?php
                    // --- SMART DYNAMIC CITIES ---
                    // Yeh code automatically database se available cities dhundh kar list banayega
                    $city_query = mysqli_query($con, "SELECT DISTINCT postal_address FROM pharmacist");
                    while($c_row = mysqli_fetch_array($city_query)){
                        $city_name = $c_row['postal_address'];
                        $selected = (isset($_POST['City']) && $_POST['City'] == $city_name) ? 'selected' : '';
                        echo "<option value='$city_name' $selected>$city_name</option>";
                    }
                    ?>

                </select>
                <input type="submit" name="cityvalue" value="Search" class="btn-go" />
            </form>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Staff ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Address (City)</th>
                            <th>Phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $selected_val = "All";
                        if(isset($_POST['cityvalue'])){
                            $selected_val = $_POST['City'];
                        }

                        // --- SMART QUERY LOGIC ---
                        $sql = "SELECT * FROM pharmacist";
                        
                        // Sirf tab filter lagao jab "All" select na ho
                        if($selected_val != "All" && $selected_val != "Select"){
                            $sql .= " WHERE postal_address='$selected_val'";
                        }

                        $result = mysqli_query($con, $sql);

                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_array($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['pharmacist_id'] . "</td>";
                                echo "<td>" . $row['staff_id'] . "</td>";
                                echo "<td>" . $row['first_name'] . "</td>";
                                echo "<td>" . $row['last_name'] . "</td>";
                                echo "<td>" . $row['username'] . "</td>";
                                echo "<td>" . $row['postal_address'] . "</td>";
                                echo "<td>" . $row['phone'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center;'>No Pharmacists found in this city.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>