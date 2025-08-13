<?php
$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? '';

// The SQL query is updated to select the new threshold value
$sql = "SELECT 
            sb.*, 
            mp.name as product_name, 
            mp.low_stock_threshold,
            s.name as supplier_name 
        FROM stock_batches sb
        JOIN medicine_products mp ON sb.product_id = mp.id
        LEFT JOIN suppliers s ON sb.supplier_id = s.id
        WHERE mp.name LIKE ?";

$params = ["%$search%"];

// The filtering logic is updated to use the new threshold
if ($filter === 'low_stock') {
    $sql .= " AND sb.quantity < mp.low_stock_threshold";
} elseif ($filter === 'expiring_soon') {
    $sql .= " AND sb.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 90 DAY)";
} elseif ($filter === 'expired') {
    $sql .= " AND sb.expiry_date < CURDATE()";
}

$sql .= " ORDER BY sb.expiry_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", ...$params);
$stmt->execute();
$result = $stmt->get_result();
$stock_batches = $result->fetch_all(MYSQLI_ASSOC);

$current_date = new DateTime();

// --- NEW LOGIC FOR GROUPING ALERTS ---
$low_stock_alerts = [];
$expiry_alerts = []; // You can apply the same grouping logic here if desired
$expired_medicines = [];

foreach ($stock_batches as $batch) {
    // Grouped Low stock alert
    if ($batch['quantity'] < $batch['low_stock_threshold']) {
        $product_name = $batch['product_name'];
        // Add the batch details as a sub-array under the product name key
        $low_stock_alerts[$product_name][] = [
            'batch_number' => $batch['batch_number'],
            'quantity' => $batch['quantity'],
            'expiry_date' => $batch['expiry_date']
        ];
    }

    // Expiry date alerts (can be grouped similarly if needed)
    $expiry_date = new DateTime($batch['expiry_date']);
    if ($expiry_date < $current_date) {
        $expired_medicines[] = $batch['product_name'] . " (Batch: " . htmlspecialchars($batch['batch_number']) . ", Expired on: " . $batch['expiry_date'] . ")";
    } elseif ($expiry_date <= (clone $current_date)->modify('+90 days')) {
        $expiry_alerts[] = $batch['product_name'] . " (Batch: " . htmlspecialchars($batch['batch_number']) . ", Expires on: " . $batch['expiry_date'] . ")";
    }
}
?>

<h2>View Stock</h2>

<div class="alerts-container">
    <?php if (!empty($low_stock_alerts)): ?>
        <div class="alert alert-warning">
            <strong>Low Stock Alert!</strong> The following medicines have batches with low stock:
            <ul>
                <?php foreach ($low_stock_alerts as $product_name => $batches): ?>
                    <li>
                        <strong><?php echo htmlspecialchars($product_name); ?></strong>
                        <ul class="batch-details">
                            <?php foreach ($batches as $batch): ?>
                                <li>
                                    Batch: <?php echo htmlspecialchars($batch['batch_number']); ?> | 
                                    Quantity: <?php echo $batch['quantity']; ?> | 
                                    Expires: <?php echo $batch['expiry_date']; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    </div>


<div class="form-card search-filter-card">
    <form method="GET" action="index.php">
        <input type="hidden" name="page" value="stock_view">
        <div class="form-row">
            <div class="form-group">
                <input type="text" name="search" placeholder="Search by medicine name..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="form-group">
                 <button type="submit">Search</button>
                 <a href="index.php?page=stock_view" class="button-secondary">Clear</a>
            </div>
        </div>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>Product Name</th>
            <th>Supplier</th>
            <th>Batch No.</th>
            <th>Quantity</th>
            <th>Purchase Price/Unit</th>
            <th>Purchase Date</th>
            <th>Expiry Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($stock_batches as $batch): 
            $expiry_date_obj = new DateTime($batch['expiry_date']);
            $row_class = '';
            if ($expiry_date_obj < $current_date) {
                $row_class = 'expired';
            } elseif ($batch['quantity'] < $batch['low_stock_threshold']) {
                $row_class = 'low-stock';
            }
        ?>
        <tr class="<?php echo $row_class; ?>">
            <td><?php echo htmlspecialchars($batch['product_name']); ?></td>
            <td><?php echo htmlspecialchars($batch['supplier_name']); ?></td>
            <td><?php echo htmlspecialchars($batch['batch_number']); ?></td>
            <td><?php echo $batch['quantity']; ?></td>
            <td><?php echo $batch['purchase_price_per_unit']; ?></td>
            <td><?php echo $batch['purchase_date']; ?></td>
            <td><?php echo $batch['expiry_date']; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>