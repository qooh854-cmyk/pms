<?php
session_start();
include_once('connect_db.php');

// --- 1. Security Check ---
if(!isset($_SESSION['username']) || !isset($_SESSION['custId'])){
    // Redirect if session missing
    header("location:index.php");
    exit();
}

// --- 2. Initialize Variables ---
$c_id = $_SESSION['custId'];
$cname = $_SESSION['custName']; // Using Session Name instead of querying by name (safer)
$invoice = isset($_SESSION['invoice_no']) ? $_SESSION['invoice_no'] : 'INV-'.time();
$user = $_SESSION['username'];
$date = date("Y-m-d H:i:s");

// --- 3. File Handling (For Receipt Generation) ---
// Folder name fixed: 'receipts' instead of 'recipts'
if (!file_exists('receipts/docs')) {
    mkdir('receipts/docs', 0777, true);
}
$file_path = "receipts/docs/".$c_id.".txt";
$file = fopen($file_path, "w"); // 'w' to overwrite old temp data for this invoice

// --- 4. Process Temp Prescription Items ---
$getDetails = mysqli_query($con, "SELECT * FROM tempprescri WHERE customer_id='$c_id'");
$count = [];

while($item = mysqli_fetch_array($getDetails)) {
    $drug_name = $item['drug_name']; // Assuming 'drug_name' in tempprescri
    $qty = $item['quantity'];

    // Find Drug Cost (Checking all 3 stock tables)
    $stockQuery = "SELECT stock_id, cost FROM stock_np WHERE drug_name='$drug_name'
                   UNION SELECT stock_id, cost FROM stock_dr WHERE drug_name='$drug_name'
                   UNION SELECT stock_id, cost FROM stock_ca WHERE drug_name='$drug_name' LIMIT 1";
    
    $stockResult = mysqli_query($con, $stockQuery);
    $stockData = mysqli_fetch_array($stockResult);

    if($stockData){
        $cost = $stockData['cost'];
        $subtotal = $cost * $qty;
        $count[] = $subtotal;
        $stock_id = $stockData['stock_id'];

        // Write to File (Format: Name; Cost; Qty; Subtotal)
        fwrite($file, $drug_name.";".$cost.";".$qty.";".$subtotal."\n");

        // --- 5. Insert into Invoice Details ---
        $insertDetail = "INSERT INTO invoice_details(invoice, drug, cost, quantity) 
                         VALUES('$invoice', '$stock_id', '$cost', '$qty')";
        mysqli_query($con, $insertDetail);
    }
}

// Calculate Total
$total = array_sum($count);
fwrite($file, "TOTAL;;;".$total."\n");
fclose($file);

// --- 6. Insert Main Invoice Record ---
// Status set to 'Pending' until payment is confirmed in cashier section
$insertInvoice = "INSERT INTO invoice(invoice_id, customer_name, served_by, status, date) 
                  VALUES('$invoice', '$cname', '$user', 'Pending', '$date')";

if(mysqli_query($con, $insertInvoice)){
    
    // --- 7. Cleanup ---
    // Delete items from temporary table after successful invoice generation
    mysqli_query($con, "DELETE FROM tempprescri WHERE customer_id='$c_id'");
    
    // Success Message or Redirect
    // echo "Invoice Generated Successfully";
    
} else {
    echo "Error generating invoice: " . mysqli_error($con);
}
?>