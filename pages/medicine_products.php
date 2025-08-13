<?php
// Handle form submissions for adding/editing products
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $low_stock_threshold = $_POST['low_stock_threshold']; // Get new value
    $id = $_POST['id'] ?? null;

    if ($id) { // Update
        $stmt = $conn->prepare("UPDATE medicine_products SET name = ?, description = ?, low_stock_threshold = ? WHERE id = ?");
        $stmt->bind_param("ssii", $name, $description, $low_stock_threshold, $id);
    } else { // Insert
        $stmt = $conn->prepare("INSERT INTO medicine_products (name, description, low_stock_threshold) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $description, $low_stock_threshold);
    }
    $stmt->execute();
    header("Location: index.php?page=medicine_products");
    exit();
}

// Handle deletion logic... (rest of the deletion logic remains the same)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt_check = $conn->prepare("SELECT COUNT(*) as count FROM stock_batches WHERE product_id = ?");
    $stmt_check->bind_param("i", $id);
    $stmt_check->execute();
    $stock_count = $stmt_check->get_result()->fetch_assoc()['count'];

    if ($stock_count > 0) {
        $error = "Cannot delete product because it has active stock batches. Please sell or remove all batches first.";
    } else {
        $stmt_delete = $conn->prepare("DELETE FROM medicine_products WHERE id = ?");
        $stmt_delete->bind_param("i", $id);
        $stmt_delete->execute();
        header("Location: index.php?page=medicine_products");
        exit();
    }
}

// Fetch product for editing
$edit_product = null;
if (isset($_GET['edit_id'])) {
    $id = $_GET['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM medicine_products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_product = $result->fetch_assoc();
}

$products = get_all_medicine_products($conn);
?>
<h2><?php echo $edit_product ? 'Edit' : 'Add'; ?> Medicine Product</h2>

<?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

<form class="form-card" method="POST" action="index.php?page=medicine_products">
    <input type="hidden" name="id" value="<?php echo $edit_product['id'] ?? ''; ?>">
    <div class="form-row">
        <div class="form-group">
            <label for="name">Product Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($edit_product['name'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="low_stock_threshold">Low Stock Threshold</label>
            <input type="number" id="low_stock_threshold" name="low_stock_threshold" value="<?php echo $edit_product['low_stock_threshold'] ?? 50; ?>" required min="0">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($edit_product['description'] ?? ''); ?></textarea>
        </div>
    </div>
    <div class="form-actions">
        <button type="submit"><?php echo $edit_product ? 'Update' : 'Add'; ?> Product</button>
    </div>
</form>

<hr>

<h2>All Medicine Products</h2>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Low Stock Threshold</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product): ?>
        <tr>
            <td><?php echo htmlspecialchars($product['name']); ?></td>
            <td><?php echo htmlspecialchars($product['description']); ?></td>
            <td><?php echo htmlspecialchars($product['low_stock_threshold']); ?></td>
            <td>
                <a href="index.php?page=medicine_products&edit_id=<?php echo $product['id']; ?>" class="action-btn">Edit</a>
                <a href="index.php?page=medicine_products&delete_id=<?php echo $product['id']; ?>" class="action-btn delete" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>