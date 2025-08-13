<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- Server-side validation added ---
    if ($_POST['quantity'] <= 0 || $_POST['purchase_price_per_unit'] < 0) {
        $error = "Quantity must be positive, and price cannot be negative.";
    } else {
        $product_id = $_POST['product_id'];
        $supplier_id = $_POST['supplier_id'];
        $batch_number = $_POST['batch_number'];
        $quantity_to_add = $_POST['quantity'];
        $purchase_price_per_unit = $_POST['purchase_price_per_unit'];
        $expiry_date = $_POST['expiry_date'];
        $purchase_date = date('Y-m-d');

        $stmt_check = $conn->prepare("SELECT id, quantity FROM stock_batches WHERE product_id = ? AND batch_number = ?");
        $stmt_check->bind_param("is", $product_id, $batch_number);
        $stmt_check->execute();
        $result = $stmt_check->get_result();
        $existing_batch = $result->fetch_assoc();

        if ($existing_batch) {
            $new_quantity = $existing_batch['quantity'] + $quantity_to_add;
            $stmt_update = $conn->prepare("UPDATE stock_batches SET quantity = ? WHERE id = ?");
            $stmt_update->bind_param("ii", $new_quantity, $existing_batch['id']);
            if ($stmt_update->execute()) {
                $success = "Successfully updated quantity for existing batch '{$batch_number}'.";
            } else {
                $error = "Error updating stock: " . $stmt_update->error;
            }
        } else {
            $stmt_insert = $conn->prepare("INSERT INTO stock_batches (product_id, supplier_id, batch_number, quantity, purchase_price_per_unit, expiry_date, purchase_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt_insert->bind_param("iisidss", $product_id, $supplier_id, $batch_number, $quantity_to_add, $purchase_price_per_unit, $expiry_date, $purchase_date);
            if ($stmt_insert->execute()) {
                $success = "Successfully added new stock batch '{$batch_number}'.";
            } else {
                $error = "Error adding new stock: " . $stmt_insert->error;
            }
        }
    }
}

$products = get_all_medicine_products($conn);
$suppliers = get_all_suppliers($conn);
?>

<h2>Purchase New Stock</h2>
<?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<?php if (isset($success)): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

<form class="form-card" method="POST" action="index.php?page=stock_purchase">
    <div class="form-row">
        <div class="form-group">
            <label for="product_id">Medicine Product</label>
            <select id="product_id" name="product_id" required>
                <option value="">Select a Product</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="supplier_id">Supplier</label>
            <select id="supplier_id" name="supplier_id" required>
                 <option value="">Select a Supplier</option>
                <?php foreach ($suppliers as $supplier): ?>
                    <option value="<?php echo $supplier['id']; ?>"><?php echo htmlspecialchars($supplier['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="batch_number">Batch Number</label>
            <input type="text" id="batch_number" name="batch_number" required>
        </div>
        <div class="form-group">
            <label for="expiry_date">Expiry Date</label>
            <input type="date" id="expiry_date" name="expiry_date" required>
        </div>
    </div>
    <div class="form-row">
         <div class="form-group">
            <label for="quantity">Quantity to Add</label>
            <input type="number" id="quantity" name="quantity" required min="1">
        </div>
        <div class="form-group">
            <label for="purchase_price_per_unit">Purchase Price (Per Unit)</label>
            <input type="number" id="purchase_price_per_unit" name="purchase_price_per_unit" required step="0.01" min="0">
        </div>
    </div>
    <div class="form-actions">
        <button type="submit">Add/Update Stock</button>
    </div>
</form>