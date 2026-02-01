<?php
// receipt.php - Professional Invoice with Watermark & Dual QR Codes
session_start();
include_once('connect_db.php');
require_once('tcpdf/tcpdf.php'); 

// 1. Data Validation
if(!isset($_POST['pay']) && !isset($_POST['tuma'])){ 
    header("location:payment.php"); 
    exit(); 
}

// 2. Get Input Data
$inv_id = $_POST['invoice_no'];
$amount = $_POST['amount'];
$mode = isset($_POST['payType']) ? $_POST['payType'] : 'Cash';
$user = $_SESSION['username']; 
$date_now = date("Y-m-d H:i:s");
$date_display = date("d-M-Y h:i A");

// 3. Update Database
$check = mysqli_query($con, "SELECT customer_name, status FROM invoice WHERE invoice_id='$inv_id'");
$row_data = mysqli_fetch_array($check);

if($row_data['status'] == 'Pending'){
    mysqli_query($con, "UPDATE invoice SET status='Paid' WHERE invoice_id='$inv_id'");
    $save_receipt = "INSERT INTO receipts(customer_id, total, payType, served_by, date) 
                     VALUES('Walk-in', '$amount', '$mode', '$user', '$date_now')";
    mysqli_query($con, $save_receipt);
}

$customer_name = $row_data['customer_name'];

// --- 4. ADVANCED PDF CLASS (Watermark & Header) ---
class MYPDF extends TCPDF {
    
    // Page Header (Logo, Address & Watermark)
    public function Header() {
        // --- A. WATERMARK (Background Text) ---
        // Save current state
        $bMargin = $this->getBreakMargin();
        $auto_page_break = $this->getAutoPageBreak();
        $this->SetAutoPageBreak(false, 0);
        
        // Watermark Style
        $this->SetFont('helvetica', 'B', 50);
        $this->SetTextColor(230, 230, 230); // Very Light Gray
        $this->SetAlpha(0.3); // Transparency (0.3 = Light)
        
        // Rotate Text 45 degrees and place in center
        $this->StartTransform();
        $this->Rotate(45, 105, 148);
        $this->Text(30, 148, 'Aryan Health Centre'); // Watermark Text
        $this->StopTransform();
        
        // Reset Style
        $this->SetAlpha(1); 
        $this->SetAutoPageBreak($auto_page_break, $bMargin);

        // --- B. HOSPITAL HEADER (Top Left) ---
        $this->SetFont('helvetica', 'B', 18);
        $this->SetTextColor(0, 51, 102); // Dark Blue
        $this->SetXY(15, 10);
        $this->Cell(0, 0, 'ARYAN HEALTH CENTRE', 0, 1, 'L');
        
        $this->SetFont('helvetica', '', 9);
        $this->SetTextColor(0, 0, 0); // Black
        $this->Cell(0, 5, 'Ormanjhi, Ranchi, Jharkhand - 835219', 0, 1, 'L');
        $this->Cell(0, 5, 'Phone: 875784929 | Email: helparyanhealthcentre@gmail.com', 0, 1, 'L');
        
        // Blue Divider Line
        $this->SetDrawColor(0, 51, 102);
        $this->SetLineWidth(0.5);
        $this->Line(15, 28, 195, 28);
    }

    // Page Footer
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Thank you for trusting Aryan Health Centre. Get Well Soon!', 0, false, 'C');
    }
}

// Initialize PDF
$pdf = new MYPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->setPrintFooter(true);
$pdf->SetMargins(15, 35, 15); // Top margin increased for Header
$pdf->AddPage();

// --- 5. TOP QR CODE (INFO SCANNABLE) ---
// This QR contains text details of the invoice so patient can scan and see info
$qr_info = "HOSPITAL: Aryan Health Centre\n";
$qr_info .= "PATIENT: $customer_name\n";
$qr_info .= "BILL NO: $inv_id\n";
$qr_info .= "DATE: $date_display\n";
$qr_info .= "TOTAL PAID: Rs. $amount";

// Position: Top Right (X=160, Y=8)
$style = array('border' => 0, 'padding' => 0, 'fgcolor' => array(0,0,0), 'bgcolor' => false);
$pdf->write2DBarcode($qr_info, 'QRCODE,H', 165, 8, 22, 22, $style, 'N');
$pdf->SetFont('helvetica', '', 7);
$pdf->Text(165, 30, 'Scan for Details');


// --- 6. INVOICE BODY ---
$pdf->SetFont('helvetica', '', 10);

$html = '
<table width="100%" cellpadding="5">
    <tr>
        <td width="60%">
            <b>Patient Details:</b><br>
            Name: <span style="color:#003366;">'.$customer_name.'</span><br>
            Type: OPD / Walk-in
        </td>
        <td width="40%" align="right">
            <b>Invoice Info:</b><br>
            No: <b>'.$inv_id.'</b><br>
            Date: '.$date_display.'<br>
            Cashier: '.$user.'
        </td>
    </tr>
</table>
<br><br>

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr style="background-color:#003366; color:#ffffff; font-weight:bold;">
            <th width="10%" align="center">#</th>
            <th width="50%">Medicine Name</th>
            <th width="15%" align="center">Qty</th>
            <th width="25%" align="right">Amount (Rs)</th>
        </tr>
    </thead>
    <tbody>';

// Items Loop
$items_qry = mysqli_query($con, "SELECT * FROM invoice_details WHERE invoice='$inv_id'");
$count = 1;
$grand_total = 0;

while($row = mysqli_fetch_array($items_qry)){
    $d_id = $row['drug'];
    // Name fetch logic
    $name_q = mysqli_query($con, "SELECT drug_name FROM stock WHERE stock_id='$d_id' 
                                  UNION SELECT drug_name FROM stock_np WHERE stock_id='$d_id' 
                                  UNION SELECT drug_name FROM stock_dr WHERE stock_id='$d_id' 
                                  UNION SELECT drug_name FROM stock_ca WHERE stock_id='$d_id'");
    $name_d = mysqli_fetch_array($name_q);
    $drug_name = $name_d ? $name_d['drug_name'] : "Item #".$d_id;

    $qty = $row['quantity'];
    $unit_cost = $row['cost'];
    $line_total = $unit_cost * $qty;
    $grand_total += $line_total;

    $html .= '<tr>
                <td align="center">'.$count.'</td>
                <td>'.$drug_name.'</td>
                <td align="center">'.$qty.'</td>
                <td align="right">'.number_format($line_total, 2).'</td>
              </tr>';
    $count++;
}

$html .= '
    <tr style="font-weight:bold;">
        <td colspan="3" align="right">TOTAL AMOUNT:</td>
        <td align="right" style="background-color:#e6f7ff;">Rs. '.number_format($grand_total, 2).'</td>
    </tr>
    </tbody>
</table>';

$pdf->writeHTML($html, true, false, true, false, '');


// --- 7. BOTTOM QR CODE (UPI PAYMENT) ---
$upi_id = "875784929@upi"; // Yahan apni UPI ID dalein (Phone Number wali)
$qr_pay = "upi://pay?pa=$upi_id&pn=AryanHealthCentre&am=$grand_total&tr=$inv_id&tn=BillPayment";

// Position: Bottom Left area
$y_pos = $pdf->GetY() + 10;
if($y_pos > 250) { $pdf->AddPage(); $y_pos = 20; } // New page if full

$pdf->SetY($y_pos);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(0, 0, 'Payment Options:', 0, 1);

// Generate Payment QR
$pdf->write2DBarcode($qr_pay, 'QRCODE,H', 15, $pdf->GetY()+2, 35, 35, $style, 'N');

// Text Details next to QR
$pdf->SetXY(55, $pdf->GetY()+5);
$pdf->SetFont('helvetica', '', 9);
$pdf->MultiCell(100, 10, "Scan to Pay via UPI (GPay/PhonePe)\n\nNote: This is a computer-generated invoice.\nNo signature required.", 0, 'L');

// Output PDF
$pdf->Output('Invoice-'.$inv_id.'.pdf', 'I');
?>