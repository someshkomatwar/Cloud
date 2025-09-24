<?php
require_once 'db_connect.php';
$pageTitle = "Dashboard";
include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Products</h5>
                <?php
                $stmt = $pdo->query("SELECT COUNT(*) FROM products");
                $count = $stmt->fetchColumn();
                ?>
                <h2 class="card-text"><?php echo $count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Inventory</h5>
                <?php
                $stmt = $pdo->query("SELECT SUM(quantity) FROM products");
                $total = $stmt->fetchColumn();
                ?>
                <h2 class="card-text"><?php echo $total ? $total : '0'; ?> barrels</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Total Value</h5>
                <?php
                $stmt = $pdo->query("SELECT SUM(quantity * price_per_barrel) FROM products");
                $value = $stmt->fetchColumn();
                ?>
                <h2 class="card-text">₹<?php echo $value ? number_format($value, 2) : '0.00'; ?></h2>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>