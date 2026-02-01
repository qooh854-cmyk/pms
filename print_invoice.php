<?php
// print_invoice.php - Smart PDF Generator with Payment QR

session_start();
include_once('connect_db.php');

// 1. Load TCPDF Library
require_once('tcpdf/tcpdf.php'); 

// 2. Security Check & ID Retrieval
if(!isset($_SESSION['username']) || !isset($_GET['id'])){
    header("location:manager.php");
    exit();
}

$invoice_id = mysqli_real_escape_string($con, $_GET['id']);

// 3. Fetch Invoice Data
$inv_qry = mysqli_query($con, "SELECT * FROM invoice WHERE invoice_id='$invoice_id'");
$inv_data = mysqli_fetch_array($inv_qry);

if(!$inv_data){ die("Invoice Not Found"); }

$customer_name = $inv_data['customer_name'];
$date = date("d-M-Y", strtotime($inv_data['date']));

// 4. Setup PDF Document
class MYPDF extends TCPDF {
    // Custom Header
    public function Header() {
        $this->SetFont('helvetica', 'B', 16);
        $this->Cell(0, 15, 'PHARMACY MANAGEMENT SYSTEM', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        $this->Ln(8);
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 10, 'Main Street, City Center, India | +91 99999 88888', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        $this->Line(10, 25, 200, 25);
    }

    // Custom Footer
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle('Invoice #'.$invoice_id);
$pdf->SetMargins(15, 30, 15);
$pdf->SetAutoPageBreak(TRUE, 15);
$pdf->AddPage();

// 5. Invoice Content HTML
$html = '
<style>
    th { background-color: #f2f2f2; font-weight: bold; padding: 5px; }
    td { padding: 5px; }
    .total { font-weight: bold; color: #2c3e50; }
</style>
<table width="100%">
    <tr>
        <td width="60%">
            <strong>Billed To:</strong><br>
            Name: '.$customer_name.'<br>
            Invoice ID: <b>'.$invoice_id.'</b>
        </td>
        <td width="40%" align="right">
            <strong>Date:</strong> '.$date.'<br>
            Status: <span style="color:green;">Paid</span>
        </td>
    </tr>
</table>
<br><br>
<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th width="10%">#</th>
            <th width="40%">Medicine Name</th>
            <th width="15%" align="right">Price</th>
            <th width="15%" align="center">Qty</th>
            <th width="20%" align="right">Total</th>
        </tr>
    </thead>
    <tbody>';

// Fetch Items
$items_qry = mysqli_query($con, "SELECT * FROM invoice_details WHERE invoice='$invoice_id'");
$i = 1;
$grand_total = 0;

while($row = mysqli_fetch_array($items_qry)){
    // Get Drug Name (Assuming you store drug_id, we need name. If you store name, use it directly)
    // Here logic checks all stock tables to find name
    $d_id = $row['drug']; 
    $name_q = mysqli_query($con, "SELECT drug_name FROM stock_np WHERE stock_id='$d_id' UNION SELECT drug_name FROM stock_dr WHERE stock_id='$d_id' UNION SELECT drug_name FROM stock_ca WHERE stock_id='$d_id'");
    $name_d = mysqli_fetch_array($name_q);
    $drug_name = $name_d ? $name_d['drug_name'] : "Item #".$d_id;

    $row_total = $row['cost'] * $row['quantity'];
    $grand_total += $row_total;

    $html .= '<tr>
                <td>'.$i.'</td>
                <td>'.$drug_name.'</td>
                <td align="right">'.number_format($row['cost'], 2).'</td>
                <td align="center">'.$row['quantity'].'</td>
                <td align="right">'.number_format($row_total, 2).'</td>
              </tr>';
    $i++;
}

$html .= '
    <tr>
        <td colspan="4" align="right" class="total">GRAND TOTAL:</td>
        <td align="right" class="total">Rs. '.number_format($grand_total, 2).'</td>
    </tr>
    </tbody>
</table>
<br><br>';

// Write HTML content
$pdf->writeHTML($html, true, false, true, false, '');

// --- 6. ADVANCED QR CODE GENERATION (UPI PAYMENT) ---

// UPI String Format: upi://pay?pa=UPI_ID&pn=NAME&am=AMOUNT&tr=REF_ID
// Replace 'your_upi_id@okaxis' with your actual Merchant UPI ID
$upi_id = "pharmacy@upi"; // Demo UPI ID
$merchant_name = "Pharmacy Store";
$amount = number_format($grand_total, 2, '.', ''); // Ensure 2 decimal places

$qr_data = "upi://pay?pa=$upi_id&pn=$merchant_name&am=$amount&tr=$invoice_id&tn=Invoice Payment";

// Set QR Code Style
$style = array(
    'border' => 2,
    'vpadding' => 'auto',
    'hpadding' => 'auto',
    'fgcolor' => array(0,0,0),
    'bgcolor' => false, // Transparent
    'module_width' => 1, // width of a single module in points
    'module_height' => 1 // height of a single module in points
);

// Position for QR Code (Bottom Right or Left)
$pdf->SetY($pdf->GetY() + 5); // Move down a bit
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(0, 0, 'Scan to Pay via UPI:', 0, 1);

// Generate QR Code using TCPDF built-in function
$pdf->write2DBarcode($qr_data, 'QRCODE,H', 15, $pdf->GetY() + 2, 40, 40, $style, 'N');

// Add some text next to QR
$pdf->SetXY(60, $pdf->GetY() + 10);
$pdf->SetFont('helvetica', '', 9);
$pdf->MultiCell(100, 10, "1. Open GPay, PhonePe, or Paytm\n2. Scan this QR Code\n3. Pay Rs. $amount instantly.", 0, 'L');

// 7. Output PDF (Force Download)
// 'D' means Download. Use 'I' to view in browser.
$pdf->Output('Invoice-'.$invoice_id.'.pdf', 'D'); 

?>