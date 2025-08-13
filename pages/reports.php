<?php
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

$report_data = [];
$summary = [
    'total_revenue' => 0,
    'total_cost' => 0,
    'total_profit' => 0
];

if (isset($_GET['start_date'])) {
    $sql = "SELECT 
                st.sell_date, 
                mp.name as product_name, 
                si.quantity_sold, 
                si.sell_price_per_unit, 
                sb.purchase_price_per_unit,
                (si.quantity_sold * si.sell_price_per_unit) as revenue,
                (si.quantity_sold * sb.purchase_price_per_unit) as cost_of_goods
            FROM sell_items si
            JOIN sell_transactions st ON si.transaction_id = st.id
            JOIN stock_batches sb ON si.batch_id = sb.id
            JOIN medicine_products mp ON sb.product_id = mp.id
            WHERE DATE(st.sell_date) BETWEEN ? AND ?
            ORDER BY st.sell_date DESC";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $report_data = $result->fetch_all(MYSQLI_ASSOC);

    foreach ($report_data as $row) {
        $summary['total_revenue'] += $row['revenue'];
        $summary['total_cost'] += $row['cost_of_goods'];
    }
    $summary['total_profit'] = $summary['total_revenue'] - $summary['total_cost'];
}
?>

<h2>Reports - Sales & Profit</h2>
<div class="form-card search-filter-card">
    <form method="GET" action="index.php">
        <input type="hidden" name="page" value="reports">
        <div class="form-row">
            <div class="form-group">
                <label for="start_date">Start Date</label>
                <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>">
            </div>
            <div class="form-group">
                <label for="end_date">End Date</label>
                <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>">
            </div>
            <div class="form-group">
                <button type="submit">Generate Report</button>
            </div>
        </div>
    </form>
</div>

<?php if (isset($_GET['start_date'])): ?>
<div class="dashboard-grid">
    <div class="dashboard-card">
        <h3>Total Revenue</h3>
        <p>$<?php echo number_format($summary['total_revenue'], 2); ?></p>
    </div>
    <div class="dashboard-card">
        <h3>Cost of Goods Sold</h3>
        <p>$<?php echo number_format($summary['total_cost'], 2); ?></p>
    </div>
    <div class="dashboard-card profit">
        <h3>Total Profit</h3>
        <p>$<?php echo number_format($summary['total_profit'], 2); ?></p>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Product Name</th>
            <th>Qty Sold</th>
            <th>Sell Price/Unit</th>
            <th>Revenue</th>
            <th>Cost</th>
            <th>Profit</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($report_data as $row): ?>
        <tr>
            <td><?php echo date('Y-m-d', strtotime($row['sell_date'])); ?></td>
            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
            <td><?php echo $row['quantity_sold']; ?></td>
            <td><?php echo number_format($row['sell_price_per_unit'], 2); ?></td>
            <td><?php echo number_format($row['revenue'], 2); ?></td>
            <td><?php echo number_format($row['cost_of_goods'], 2); ?></td>
            <td><?php echo number_format($row['revenue'] - $row['cost_of_goods'], 2); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>