<?php
session_start();
include_once('connect_db.php');

// --- Security Check ---
if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit();
}

$user = $_SESSION['username'];
$message = ""; // Initialize message variable
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Prescriptions - <?php echo $user;?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border-color);
        }

        .header h1 { color: var(--primary-color); font-weight: 500; }

        /* --- Container --- */
        .container {
            background: var(--white);
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 25px;
            overflow: hidden;
            border-top: 5px solid var(--secondary-color);
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        /* --- Forms --- */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .section-title {
            grid-column: span 2;
            font-size: 16px;
            font-weight: bold;
            color: var(--secondary-color);
            margin-top: 10px;
            margin-bottom: 5px;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 5px;
        }

        .input-group label { display: block; font-size: 13px; margin-bottom: 5px; color: #555; }
        .input-group input, .input-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .input-group input:focus { border-color: var(--secondary-color); outline: none; }

        /* --- Buttons --- */
        .btn-add {
            background-color: var(--accent-color);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            margin-top: 23px; /* Align with inputs */
        }
        .btn-add:hover { background-color: #16a085; }

        .btn-submit {
            grid-column: span 2;
            background-color: var(--secondary-color);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            width: 100%;
        }
        .btn-submit:hover { background-color: #138d75; }

        /* --- Table --- */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: var(--primary-color); }
        
        /* --- Viewer (AJAX Result) --- */
        #viewer2 {
            grid-column: span 2;
            background: #fdfdfd;
            border: 1px solid #eee;
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
            min-height: 50px;
        }

    </style>

    <script>
        // Tab Switching
        function openTab(tabName) {
            $(".tab-content").removeClass("active");
            $(".tab-btn").removeClass("active");
            $("#" + tabName).addClass("active");
            
            // Highlight button
            if(tabName == 'view_pres') $(".tab-btn:eq(0)").addClass("active");
            if(tabName == 'create_pres') $(".tab-btn:eq(1)").addClass("active");
        }

        // AJAX: Add Drug to Temp List
        $(document).ready(function() {
            // Trigger when "Add Drug" button is clicked
            $("#add_drug_btn").click(function(e) {
                e.preventDefault(); // Stop form submit

                var drug_name = $("#drug_name").val();
                var strength = $("#strength").val();
                var dose = $("#dose").val();
                var quantity = $("#quantity").val();

                // Basic Customer Info for Temp Table
                var c_id = $("#customer_id").val();
                var c_name = $("#customer_name").val();
                var age = $("#age").val();
                var sex = $("#sex").val();
                var address = $("#postal_address").val();
                var phone = $("#phone").val();

                if(drug_name && quantity && c_id) {
                    $.ajax({
                        type: "POST",
                        url: "check.php",
                        // Send all data needed to insert into tempPrescri
                        data: {
                            drug_name: drug_name,
                            strength: strength,
                            dose: dose,
                            quantity: quantity,
                            // Passing customer data to keep session/temp table consistent
                            customer_id: c_id,
                            customer_name: c_name,
                            age: age,
                            sex: sex,
                            postal_address: address,
                            phone: phone
                        },
                        success: function(msg) {
                            $("#viewer2").html(msg);
                            // Clear drug inputs for next entry
                            $("#strength").val('');
                            $("#dose").val('');
                            $("#quantity").val('');
                            $("#drug_name").val('');
                        },
                        error: function() {
                            alert("Error adding drug. Make sure check.php exists.");
                        }
                    });
                } else {
                    alert("Please fill in Customer Details and Select a Drug/Quantity first.");
                }
            });
        });
    </script>
</head>
<body>

    <div class="sidebar">
        <h2><i class="fas fa-clinic-medical"></i> Pharmacy</h2>
        <ul>
            <li><a href="pharmacist.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="prescription.php" class="active"><i class="fas fa-file-prescription"></i> Prescription</a></li>
            <li><a href="stock_pharmacist.php"><i class="fas fa-boxes-stacked"></i> Manage Stock</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Prescription Management</h1>
            <div class="user-info">Logged in as: <b><?php echo $user; ?></b></div>
        </div>

        <div class="container">
            
            <div class="tabs">
                <button class="tab-btn active" onclick="openTab('view_pres')">View History</button>
                <button class="tab-btn" onclick="openTab('create_pres')">Create New Prescription</button>
            </div>

            <div id="view_pres" class="tab-content active">
                <table>
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Prescription No</th>
                            <th>Invoice ID</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch Prescriptions (Using MySQLi)
                        $sql = "SELECT * FROM prescription ORDER BY date DESC LIMIT 20";
                        $result = mysqli_query($con, $sql);
                        
                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_array($result)){
                                echo "<tr>";
                                echo "<td>".$row['customer_name']."</td>";
                                echo "<td>".$row['prescription_id']."</td>";
                                echo "<td>".$row['invoice_id']."</td>";
                                echo "<td>".$row['date']."</td>";
                                echo "<td>
                                    <a href='delete_prescription.php?prescription_id=".$row['prescription_id']."' onclick='return confirm(\"Delete this prescription?\")' style='color:#e74c3c;'>
                                        <i class='fas fa-trash'></i> Delete
                                    </a>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center'>No prescriptions found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div id="create_pres" class="tab-content">
                
                

                <form action="invoice.php" method="post">
                    <div class="form-grid">
                        
                        <div class="section-title"><i class="fas fa-user"></i> Customer Details</div>
                        
                        <div class="input-group">
                            <label>Customer ID</label>
                            <input type="text" name="customer_id" id="customer_id" required placeholder="e.g. CUST-001">
                        </div>
                        <div class="input-group">
                            <label>Full Name</label>
                            <input type="text" name="customer_name" id="customer_name" required placeholder="Patient Name">
                        </div>
                        <div class="input-group">
                            <label>Age</label>
                            <input type="number" name="age" id="age" required placeholder="Age">
                        </div>
                        <div class="input-group">
                            <label>Gender</label>
                            <select name="sex" id="sex" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label>Phone</label>
                            <input type="text" name="phone" id="phone" required placeholder="Contact No">
                        </div>
                        <div class="input-group">
                            <label>Address</label>
                            <input type="text" name="postal_address" id="postal_address" required placeholder="City/Area">
                        </div>

                        <div class="section-title"><i class="fas fa-pills"></i> Medicine Details</div>

                        <div class="input-group" style="grid-column: span 2;">
                            <label>Select Medicine</label>
                            <select name="drug_name" id="drug_name" style="width:100%;">
                                <option value="">-- Choose Medicine --</option>
                                <?php
                                // Fetch Drugs from ALL Tables using UNION
                                $drug_sql = "SELECT drug_name FROM stock_np 
                                             UNION SELECT drug_name FROM stock_dr 
                                             UNION SELECT drug_name FROM stock_ca 
                                             ORDER BY drug_name ASC";
                                $drug_res = mysqli_query($con, $drug_sql);
                                while($drug_row = mysqli_fetch_array($drug_res)){
                                    echo "<option value='".$drug_row['drug_name']."'>".$drug_row['drug_name']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="input-group">
                            <label>Strength (mg/ml)</label>
                            <input type="text" id="strength" placeholder="e.g. 500mg">
                        </div>
                        <div class="input-group">
                            <label>Dosage</label>
                            <input type="text" id="dose" placeholder="e.g. 1-0-1">
                        </div>
                        <div class="input-group">
                            <label>Quantity</label>
                            <input type="number" id="quantity" placeholder="Qty">
                        </div>

                        <div class="input-group">
                            <button type="button" id="add_drug_btn" class="btn-add">
                                <i class="fas fa-plus"></i> Add to List
                            </button>
                        </div>

                    </div>

                    <div id="viewer2">
                        <p style="text-align:center; color:#777;">Added medicines will appear here...</p>
                    </div>

                    <button type="submit" name="submit" class="btn-submit">
                        <i class="fas fa-check-circle"></i> Complete Prescription & Generate Invoice
                    </button>

                </form>
            </div>

        </div>
    </div>

</body>
</html>