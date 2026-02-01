<?php
session_start();
include_once('connect_db.php');
if(!isset($_SESSION['username'])){ header("location:index.php"); exit(); }
$user = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Rx & Invoice</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 20px; }
        .container { max-width: 950px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; border-top: 5px solid #27ae60; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; color: white; font-weight: bold; }
        .btn-green { background: #27ae60; width: 100%; font-size: 16px; margin-top: 20px; }
        .btn-add { background: #3498db; }
        .btn-remove { background: #e74c3c; padding: 5px 10px; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #2c3e50; color: white; padding: 10px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #eee; }
    </style>
    
    <script>
        function addRow() {
            var table = document.getElementById("medTable");
            var row = table.insertRow(-1);
            row.innerHTML = `
                <td><input type="text" name="med_name[]" list="drug_list" placeholder="Type Medicine Name" required></td>
                <td><input type="number" name="qty[]" placeholder="Qty (e.g. 10)" required style="width:80px;"></td>
                <td><input type="text" name="dosage[]" placeholder="e.g. 500mg"></td>
                <td><select name="frequency[]"><option>1-0-1</option><option>1-1-1</option><option>1-0-0</option><option>0-0-1</option><option>SOS</option></select></td>
                <td><input type="text" name="duration[]" placeholder="Days" style="width:60px;"> <button type="button" class="btn btn-remove" onclick="removeRow(this)"><i class="fas fa-trash"></i></button></td>
            `;
        }
        function removeRow(btn) { btn.closest('tr').remove(); }
    </script>
</head>
<body>

    <datalist id="drug_list">
        <?php
        // Load medicines for auto-suggestion
        $get_meds = mysqli_query($con, "SELECT drug_name FROM stock");
        while($m = mysqli_fetch_array($get_meds)){ echo "<option value='".$m['drug_name']."'>"; }
        ?>
    </datalist>

    <div class="container">
        <div class="header">
            <h2><i class="fas fa-file-invoice-dollar"></i> Generate Invoice & Prescription</h2>
            <span>Pharmacist: <b><?php echo $user; ?></b></span>
        </div>

        <form action="save_rx.php" method="post">
            
            <div style="display:flex; gap:15px; margin-bottom:20px;">
                <input type="text" name="p_name" required placeholder="Patient Name">
                <input type="number" name="p_age" placeholder="Age" style="width:100px;">
                <select name="p_sex" style="width:120px;"><option>Male</option><option>Female</option></select>
            </div>

            <table width="100%">
                <thead>
                    <tr>
                        <th width="35%">Medicine Name (Search)</th>
                        <th width="10%">Qty (Sold)</th>
                        <th width="15%">Dosage</th>
                        <th width="20%">Frequency</th>
                        <th width="15%">Days/Action</th>
                    </tr>
                </thead>
                <tbody id="medTable">
                    <tr>
                        <td><input type="text" name="med_name[]" list="drug_list" placeholder="Type Medicine Name" required></td>
                        <td><input type="number" name="qty[]" placeholder="Qty" required style="width:80px;"></td>
                        <td><input type="text" name="dosage[]" placeholder="e.g. 500mg"></td>
                        <td>
                            <select name="frequency[]">
                                <option>1-0-1 (M-N)</option>
                                <option>1-1-1 (M-N-E)</option>
                                <option>1-0-0 (M)</option>
                                <option>0-0-1 (N)</option>
                                <option>SOS</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="duration[]" placeholder="Days" style="width:60px;"> 
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <button type="button" class="btn btn-add" onclick="addRow()" style="margin-top:10px;"><i class="fas fa-plus"></i> Add More Medicine</button>
            
            <div style="margin-top:20px;">
                <textarea name="advice" placeholder="Doctor/Pharmacist Advice..." rows="3"></textarea>
            </div>

            <button type="submit" name="save_btn" class="btn btn-green">
                <i class="fas fa-save"></i> SAVE TO DATABASE & PRINT PDF
            </button>
        </form>
    </div>

</body>
</html>