<?php
// --- 1. Load TCPDF & DB ---
// Ensure the path to tcpdf.php is correct based on your folder structure
require_once('tcpdf/tcpdf.php'); 
include('connect_db.php');
session_start();

// --- 2. Check Session Data ---
if(!isset($_SESSION['custId']) || !isset($_SESSION['username'])){
    header("Location: payment.php");
    exit();
}

// Variables from Session
$c_id = $_SESSION['custId'];
$cname = $_SESSION['custName'];
$age = $_SESSION['age'];
$sex = $_SESSION['sex'];
$postal = $_SESSION['postal_address'];
$phone = $_SESSION['phone'];
$invoiceNo = isset($_SESSION['invoiceNo']) ? $_SESSION['invoiceNo'] : 'INV-'.time(); // Fallback if not set
$user = $_SESSION['username'];
$time = date("l, F d Y, h:i:s A");

// --- 3. Database Operations (MySQLi) ---

// Get Next Prescription ID
$getPresid = mysqli_query($con, "SELECT MAX(prescription_id) as max_id FROM prescription");
$presIdRow = mysqli_fetch_array($getPresid);
$presIdd = ($presIdRow['max_id'] == '') ? 1000 : $presIdRow['max_id'] + 1;

// Insert Prescription
$sqlP = "INSERT INTO prescription(prescription_id,customer_id,customer_name,age,sex,postal_address,invoice_id,phone)
         VALUES('$presIdd','$c_id','$cname','$age','$sex','$postal','$invoiceNo','$phone')";
mysqli_query($con, $sqlP);

// Insert Invoice
$sqlI = "INSERT INTO invoice(invoice_id, customer_name, served_by, status)
         VALUES('$invoiceNo','$cname','$user','Pending')";
mysqli_query($con, $sqlI);

// Process Temp Items & Move to Invoice Details
$getDetails = mysqli_query($con, "SELECT * FROM tempprescri WHERE customer_id='$c_id'");
$count = [];

while($item1 = mysqli_fetch_array($getDetails)) {
    $drug_name = $item1['drug_name'];
    
    // SMART QUERY: Find stock ID and Cost from ALL 3 tables
    $stockQuery = "SELECT stock_id, cost FROM stock_np WHERE drug_name='$drug_name'
                   UNION SELECT stock_id, cost FROM stock_dr WHERE drug_name='$drug_name'
                   UNION SELECT stock_id, cost FROM stock_ca WHERE drug_name='$drug_name' LIMIT 1";
    
    $stockResult = mysqli_query($con, $stockQuery);
    $details = mysqli_fetch_array($stockResult);

    if($details){
        $stock_id = $details['stock_id'];
        $cost = $details['cost'];
        $qty = $item1['quantity'];
        
        // Insert into Invoice Details
        $sqlId = "INSERT INTO invoice_details(invoice,drug,cost,quantity)
                  VALUES('$invoiceNo','$stock_id','$cost','$qty')";
        mysqli_query($con, $sqlId);

        // Insert into Prescription Details
        $sqlIp = "INSERT INTO prescription_details(pres_id,drug_name,strength,dose,quantity)
                  VALUES('$presIdd','$stock_id','{$item1['strength']}','{$item1['dose']}','$qty')";
        mysqli_query($con, $sqlIp);

        $count[] = $cost * $qty;
    }
}

// Calculate Total and Append to Text File (For PDF)
$tot = array_sum($count);
$file_path = "receipts/docs/".$c_id.".txt";
if(file_exists($file_path)){
    $file = fopen($file_path, "a+");
    fwrite($file, "TOTAL;;;;;".$tot."\n");
    fclose($file);
}

// Clear Temp Table
mysqli_query($con, "DELETE FROM tempprescri WHERE customer_id='$c_id'");


// --- 4. PDF Generation (TCPDF) ---

class MYPDF extends TCPDF {
    // Load Data from Text File
    public function LoadData($file) {
        if(!file_exists($file)) return array();
        $lines = file($file);
        $data = array();
        foreach($lines as $line) {
            $data[] = explode(';', chop($line));
        }
        return $data;
    }

    // Colored Table
    public function ColoredTable($header, $data) {
        $this->SetFillColor(240, 240, 240);
        $this->SetTextColor(0);
        $this->SetDrawColor(200, 200, 200);
        $this->SetLineWidth(0.3);
        $this->SetFont('', 'B');
        
        // Header Column Widths (Adjusted for A4)
        $w = array(50, 25, 25, 25, 30, 30);
        $num_headers = count($header);
        
        for($i = 0; $i < $num_headers; ++$i) {
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', 1);
        }
        $this->Ln();
        
        // Data
        $this->SetFillColor(255, 255, 255);
        $this->SetTextColor(0);
        $this->SetFont('');
        $fill = 0;
        
        foreach($data as $row) {
            // Ensure array keys exist to prevent errors
            $c0 = isset($row[0]) ? $row[0] : '';
            $c1 = isset($row[1]) ? $row[1] : '';
            $c2 = isset($row[2]) ? $row[2] : '';
            $c3 = isset($row[3]) ? $row[3] : '';
            $c4 = isset($row[4]) ? $row[4] : '0';
            $c5 = isset($row[5]) ? $row[5] : '0';

            // Handle "TOTAL" row formatting
            if(strpos($c0, 'TOTAL') !== false) {
                $this->SetFont('', 'B');
                $this->Cell(array_sum($w)-30, 6, 'TOTAL AMOUNT:', 1, 0, 'R', 0);
                $this->Cell(30, 6, number_format((float)$c5, 2), 1, 0, 'R', 0);
            } else {
                $this->Cell($w[0], 6, $c0, 'LR', 0, 'L', $fill);
                $this->Cell($w[1], 6, $c1, 'LR', 0, 'C', $fill);
                $this->Cell($w[2], 6, $c2, 'LR', 0, 'C', $fill);
                $this->Cell($w[3], 6, $c3, 'LR', 0, 'C', $fill);
                $this->Cell($w[4], 6, number_format((float)$c4, 2), 'LR', 0, 'R', $fill);
                $this->Cell($w[5], 6, number_format((float)$c5, 2), 'LR', 0, 'R', $fill);
            }
            $this->Ln();
            $fill = !$fill;
        }
        $this->Cell(array_sum($w), 0, '', 'T');
    }
}

// Create PDF
// 'P' = Portrait, 'mm', 'A4'
$pdf = new MYPDF('P', 'mm', 'A4', true, 'UTF-8', false);

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Pharmacy System');
$pdf->SetTitle('Invoice');
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(TRUE, 15);
$pdf->SetFont('helvetica', '', 10);
$pdf->AddPage();

// Content
$html_header = '
<div style="text-align:center;">
    <h2>PHARMACY MANAGEMENT SYSTEM</h2>
    <p>Main Street, City Center<br>
    Tel: +91 123 456 7890 | Email: contact@pharmacy.com</p>
    <hr>
</div>
<table cellpadding="5">
    <tr>
        <td><strong>Invoice No:</strong> '.$invoiceNo.'</td>
        <td align="right"><strong>Date:</strong> '.$time.'</td>
    </tr>
    <tr>
        <td><strong>Customer:</strong> '.$cname.' (ID: '.$c_id.')</td>
        <td align="right"><strong>Served By:</strong> '.strtoupper($user).'</td>
    </tr>
</table>
<br><br>';

$pdf->writeHTML($html_header, true, false, true, false, '');

$header = array('Drug Name', 'Strength', 'Dose', 'Qty', 'Unit Price', 'Total');
$data = $pdf->LoadData('receipts/docs/'.$c_id.'.txt');
$pdf->ColoredTable($header, $data);

// Ensure Printouts Folder Exists
if (!file_exists('receipts/printouts')) {
    mkdir('receipts/printouts', 0777, true);
}

// Output PDF
$pdf->Output(__DIR__ . '/receipts/printouts/'.$cname.'-invoice.pdf', 'F'); // Save to file
//$pdf->Output($cname.'-invoice.pdf', 'I'); // Uncomment to View in Browser

// Cleanup Session
unset($_SESSION['custId'], $_SESSION['custName'], $_SESSION['age'], $_SESSION['sex'], $_SESSION['postal_address'], $_SESSION['phone'], $_SESSION['quantity']);

// Redirect
header('Location: prescription.php');
exit;
?>