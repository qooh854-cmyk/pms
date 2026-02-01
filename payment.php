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
    <title>Cashier Payment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; display: flex; }
        .sidebar { width: 250px; background: #2c3e50; height: 100vh; color: white; padding-top: 20px; }
        .sidebar a { display: block; padding: 15px; color: #ccc; text-decoration: none; }
        .sidebar a.active { background: #27ae60; color: white; }
        .main { flex: 1; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 500px; margin: auto; border-top: 5px solid #27ae60; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; cursor: pointer; font-size: 16px; border-radius: 5px; }
        .btn:hover { background: #219150; }
    </style>
    <script>
        $(document).ready(function() {
            // Live Invoice Check
            $("#invoice_no").on('input', function() {
                var id = $(this).val();
                if(id !== "") {
                    $.ajax({
                        url: "check.php",
                        method: "POST",
                        data: {invoice_no: id},
                        dataType: "json", // Expect JSON response
                        success: function(data) {
                            if(data.status === 'success') {
                                $("#result").html('<p style="color:green; font-weight:bold;">'+data.message+'</p>');
                                $("#amount").val(data.amount);
                            } else {
                                $("#result").html('<p style="color:red;">'+data.message+'</p>');
                                $("#amount").val('');
                            }
                        }
                    });
                }
            });
        });
    </script>
</head>
<body>
    <div class="sidebar">
        <h3 style="text-align:center;">Cashier Panel</h3>
        <a href="cashier.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="payment.php" class="active"><i class="fas fa-money-bill"></i> Payment</a>
        <a href="logout.php"><i class="fas fa-power-off"></i> Logout</a>
    </div>

    <div class="main">
        <div class="card">
            <h2><i class="fas fa-cash-register"></i> Process Payment</h2>
            <form action="receipt.php" method="post">
                <label>Invoice ID:</label>
                <input type="text" name="invoice_no" id="invoice_no" placeholder="Enter ID (e.g. INV-123)" required autocomplete="off">
                
                <div id="result"></div> <label>Total Amount:</label>
                <input type="text" name="amount" id="amount" readonly required style="background:#eee;">

                <label>Payment Mode:</label>
                <select name="payType">
                    <option>Cash</option>
                    <option>UPI / Online</option>
                    <option>Card</option>
                </select>

                <button type="submit" name="pay" class="btn">CONFIRM & PRINT RECEIPT</button>
            </form>
        </div>
    </div>
</body>
</html>