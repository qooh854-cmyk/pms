<?php
// alerts.php - Alert Logic

// 1. Check Low Stock (Less than 10)
$lowStockSql = "SELECT drug_name, quantity FROM stock WHERE quantity <= 10";
$lowStockRes = mysqli_query($con, $lowStockSql);

// 2. Check Expiry (Next 30 Days)
$expirySql = "SELECT drug_name, expiry_date FROM stock 
              WHERE expiry_date <= DATE_ADD(NOW(), INTERVAL 30 DAY) 
              AND expiry_date IS NOT NULL AND status='Available'";
$expiryRes = mysqli_query($con, $expirySql);
?>

<style>
    .alert-container { margin-bottom: 25px; }
    .alert-box {
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        animation: fadeIn 0.6s;
    }
    .alert-warning {
        background-color: #fff3e0;
        border-left: 5px solid #f39c12;
        color: #d35400;
    }
    .alert-danger {
        background-color: #ffebee;
        border-left: 5px solid #e74c3c;
        color: #c0392b;
    }
    .alert-title { font-weight: bold; font-size: 16px; display: block; margin-bottom: 5px; }
    .alert-item { font-size: 14px; margin-left: 20px; display: list-item; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="alert-container">
    <?php if(mysqli_num_rows($lowStockRes) > 0): ?>
        <div class="alert-box alert-warning">
            <span class="alert-title"><i class="fas fa-exclamation-triangle"></i> Low Stock Warning (Restock Needed)</span>
            <?php while($row = mysqli_fetch_array($lowStockRes)): ?>
                <div class="alert-item">
                    <b><?php echo $row['drug_name']; ?></b> - Only <?php echo $row['quantity']; ?> left
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

    <?php if(mysqli_num_rows($expiryRes) > 0): ?>
        <div class="alert-box alert-danger">
            <span class="alert-title"><i class="fas fa-skull-crossbones"></i> Expiry Alert (Expiring within 30 days)</span>
            <?php while($row = mysqli_fetch_array($expiryRes)): ?>
                <div class="alert-item">
                    <b><?php echo $row['drug_name']; ?></b> - Expires on <?php echo $row['expiry_date']; ?>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>