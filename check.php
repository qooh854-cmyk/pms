<?php
include('connect_db.php');

if(isset($_POST['invoice_no'])) {
    $id = mysqli_real_escape_string($con, $_POST['invoice_no']);
    
    // Check invoice existence and pending status
    $qry = mysqli_query($con, "SELECT * FROM invoice WHERE invoice_id='$id' AND status='Pending'");
    
    if(mysqli_num_rows($qry) > 0) {
        $row = mysqli_fetch_array($qry);
        $name = $row['customer_name'];
        
        // Calculate total
        $sum_qry = mysqli_query($con, "SELECT SUM(cost * quantity) as total FROM invoice_details WHERE invoice='$id'");
        $sum_row = mysqli_fetch_array($sum_qry);
        $total = $sum_row['total'];
        
        echo json_encode([
            'status' => 'success', 
            'message' => "Customer: $name", 
            'amount' => $total
        ]);
    } else {
        echo json_encode([
            'status' => 'error', 
            'message' => "Invoice Not Found or Already Paid"
        ]);
    }
}
?>