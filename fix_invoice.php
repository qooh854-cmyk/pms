<?php
// fix_invoice.php - Fixes Invoice Table (Auto Increment & Date Issue)
include('connect_db.php');

echo "<h2>🛠️ Invoice Table Repair Tool</h2>";

$table = "invoice";
$pk = "invoice_id"; 

// --- STEP 1: Fix the 'date' column first (Strict Mode Fix) ---
// Date column ko TIMESTAMP bana rahe hain taaki 'Invalid Default Value' error na aaye
$sql_date = "ALTER TABLE $table MODIFY date TIMESTAMP DEFAULT CURRENT_TIMESTAMP";

if(mysqli_query($con, $sql_date)) {
    echo "<p style='color:green;'>✅ Date Column Fixed.</p>";
} else {
    echo "<p style='color:orange;'>⚠️ Date fix skipped (Might be already okay): " . mysqli_error($con) . "</p>";
}

// --- STEP 2: Delete stuck data (ID 0) ---
// Jo data '0' ID ke sath fansa hua hai use hatana padega
mysqli_query($con, "DELETE FROM $table WHERE $pk = 0");
echo "<p>🧹 Cleaning stuck ID 0... Done.</p>";

// --- STEP 3: Enable AUTO_INCREMENT ---
// Ab invoice_id ko automatic banayenge
$sql_ai = "ALTER TABLE $table MODIFY $pk INT(11) NOT NULL AUTO_INCREMENT";

if(mysqli_query($con, $sql_ai)) {
    echo "<h1 style='color:green;'>🎉 INVOICE SYSTEM FIXED!</h1>";
    echo "<h3>Ab Invoice ID (Bill Number) automatic generate hoga.</h3>";
    echo "<p>Ab 'Duplicate entry 0' error nahi aayega.</p>";
    echo "<br><a href='prescription_form.php'><button style='padding:15px; background:#27ae60; color:white; border:none; cursor:pointer;'>Go to Create Prescription</button></a>";
} else {
    echo "<h2 style='color:red;'>❌ Fix Failed.</h2>";
    echo "<p>Error: " . mysqli_error($con) . "</p>";
}
?>