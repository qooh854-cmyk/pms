<?php
// save_rx.php - Saves Invoice & Checks for Drug Interactions
session_start();
include_once('connect_db.php');
require_once('tcpdf/tcpdf.php'); 

if(!isset($_POST['save_btn'])){ header("location:prescription_form.php"); exit(); }

// ==========================================
// 🚨 FEATURE 1: DRUG INTERACTION CHECKER 🚨
// ==========================================

// 1. Define Dangerous Combinations (Demo Database)
// Aap aur bhi jod sakte hain
$danger_list = array(
    array("m1" => "Aspirin", "m2" => "Warfarin", "risk" => "Severe Bleeding Risk (Internal Hemorrhage)"),
    array("m1" => "Calcium", "m2" => "Iron", "risk" => "Reduced Absorption (Medicines won't work)"),
    array("m1" => "Paracetamol", "m2" => "Alcohol", "risk" => "Severe Liver Damage"),
    array("m1" => "Viagra", "m2" => "Nitrates", "risk" => "Fatal Drop in Blood Pressure"),
    array("m1" => "Ibuprofen", "m2" => "Aspirin", "risk" => "Stomach Ulcer Risk")
);

// 2. Get User Input Medicines
$input_meds = $_POST['med_name']; // Array of medicines

// 3. Scan for Conflicts
foreach($danger_list as $pair){
    $found_m1 = false;
    $found_m2 = false;

    // Check if both medicines are in the list
    foreach($input_meds as $med){
        // strcasecmp makes it case-insensitive (Aspirin = aspirin)
        if(strcasecmp(trim($med), $pair['m1']) == 0) $found_m1 = true;
        if(strcasecmp(trim($med), $pair['m2']) == 0) $found_m2 = true;
    }

    // 4. If Both Found -> STOP EVERYTHING & SHOW ALERT
    if($found_m1 && $found_m2){
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>SAFETY ALERT</title>
            <style>
                body{ background-color: #ffe6e6; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
                .alert-box{ background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); text-align: center; border-top: 8px solid #cc0000; max-width: 500px; }
                h1{ color: #cc0000; margin-top: 0; }
                .icon{ font-size: 60px; color: #cc0000; margin-bottom: 20px; }
                .btn{ background: #333; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin-top: 20px; }
                .btn:hover{ background: #555; }
            </style>
        </head>
        <body>
            <div class="alert-box">
                <div class="icon">⚠️</div>
                <h1>STOP! Medical Alert</h1>
                <p style="font-size: 18px;">Drug Interaction Detected:</p>
                <h2 style="color: #333;">'.$pair['m1'].' <span style="color:#cc0000;">+</span> '.$pair['m2'].'</h2>
                <div style="background: #fff0f0; padding: 15px; border: 1px solid #ffcccc; border-radius: 5px; color: #cc0000; font-weight: bold;">
                    RISK: '.$pair['risk'].'
                </div>
                <p>Please remove one of these medicines to proceed.</p>
                <a href="javascript:history.back()" class="btn">Go Back & Correct</a>
            </div>
        </body>
        </html>';
        exit(); // Stop PHP script here (Database mein save nahi hoga)
    }
}

// ==========================================
// ✅ END OF SAFETY CHECK (Proceed Normally)
// ==========================================


// --- 1. SAVE TO DATABASE ---

$p_name = mysqli_real_escape_string($con, $_POST['p_name']);
$p_age = $_POST['p_age'];
$p_sex = $_POST['p_sex'];
$advice = $_POST['advice'];
$user = $_SESSION['username'];
$date = date("Y-m-d H:i:s");

// A. Insert into Invoice Table (Status: Pending)
$sql_inv = "INSERT INTO invoice(customer_name, served_by, status, date) VALUES('$p_name', '$user', 'Pending', '$date')";
if(mysqli_query($con, $sql_inv)){
    $invoice_id = mysqli_insert_id($con); 
} else {
    die("Error creating invoice: " . mysqli_error($con));
}

// B. Insert Items into Invoice Details
$meds = $_POST['med_name'];
$qtys = $_POST['qty'];
$doses = $_POST['dosage']; 
$freqs = $_POST['frequency']; 
$durs = $_POST['duration']; 

$total_bill = 0;

for($i=0; $i<count($meds); $i++){
    $drug_name = mysqli_real_escape_string($con, $meds[$i]);
    $qty = $qtys[$i];
    
    // Find Drug ID and Cost from Stock
    $stock_q = mysqli_query($con, "SELECT stock_id, cost FROM stock WHERE drug_name='$drug_name' LIMIT 1");
    
    if(mysqli_num_rows($stock_q) > 0){
        $stock_row = mysqli_fetch_array($stock_q);
        $stock_id = $stock_row['stock_id'];
        $price = $stock_row['cost'];
        
        // Insert into invoice_details
        $sql_item = "INSERT INTO invoice_details(invoice, drug, cost, quantity) VALUES('$invoice_id', '$stock_id', '$price', '$qty')";
        mysqli_query($con, $sql_item);
        
        $total_bill += ($price * $qty);
    } 
}

// --- 2. GENERATE PDF (With Invoice ID) ---

class RxPDF extends TCPDF {
    public function Header() {
        $this->SetFont('helvetica', 'B', 16);
        $this->Cell(0, 10, 'ARYAN HEALTH CENTRE', 0, 1, 'C');
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 5, 'Ranchi, Jharkhand | Ph: 875784929', 0, 1, 'C');
        $this->Line(10, 25, 200, 25);
    }
}

$pdf = new RxPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetMargins(15, 30, 15);
$pdf->AddPage();

// Print Invoice ID clearly
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'INVOICE ID: ' . $invoice_id, 0, 1, 'R'); 

$pdf->SetFont('helvetica', '', 11);
$html = '
<table width="100%">
    <tr>
        <td>
            <b>Patient:</b> '.$p_name.' ('.$p_age.'/'.$p_sex.')<br>
            <b>Doctor/Pharm:</b> '.$user.'<br>
            <b>Date:</b> '.date("d-M-Y").'
        </td>
    </tr>
</table>
<br>
<h3>Rx (Medicines)</h3>
<table border="1" cellpadding="5">
    <tr style="background-color:#eee;">
        <th width="40%">Medicine</th>
        <th width="10%">Qty</th>
        <th width="20%">Dosage</th>
        <th width="30%">Instruction</th>
    </tr>';

for($i=0; $i<count($meds); $i++){
    $html .= '<tr>
        <td>'.$meds[$i].'</td>
        <td>'.$qtys[$i].'</td>
        <td>'.$doses[$i].'</td>
        <td>'.$freqs[$i].' ('.$durs[$i].' days)</td>
    </tr>';
}

$html .= '</table>
<br>
<p><b>Advice:</b> '.$advice.'</p>
<hr>
<h3>Estimated Total: Rs. '.number_format($total_bill, 2).'</h3>
<p><i>Please pay at the Cashier Counter using Invoice ID: <b>'.$invoice_id.'</b></i></p>
';

$pdf->writeHTML($html, true, false, true, false, '');

// QR Code for Invoice ID
$qr_data = "INV:$invoice_id";
$pdf->write2DBarcode($qr_data, 'QRCODE,H', 160, 240, 30, 30, array(), 'N');

$pdf->Output('Prescription-'.$invoice_id.'.pdf', 'I');
?>