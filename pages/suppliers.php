<?php
// Handle form submissions for adding/editing suppliers
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $contact_person = $_POST['contact_person'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $id = $_POST['id'] ?? null;

    if ($id) { // Update existing supplier
        $stmt = $conn->prepare("UPDATE suppliers SET name = ?, contact_person = ?, phone = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $contact_person, $phone, $email, $id);
    } else { // Insert new supplier
        $stmt = $conn->prepare("INSERT INTO suppliers (name, contact_person, phone, email) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $contact_person, $phone, $email);
    }
    $stmt->execute();
    header("Location: index.php?page=suppliers");
    exit();
}

// Handle deletion
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM suppliers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: index.php?page=suppliers");
    exit();
}

// Fetch supplier for editing, if an edit_id is provided
$edit_supplier = null;
if (isset($_GET['edit_id'])) {
    $id = $_GET['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM suppliers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_supplier = $result->fetch_assoc();
}

// Fetch all suppliers to display
$suppliers = get_all_suppliers($conn);
?>

<h2><?php echo $edit_supplier ? 'Edit' : 'Add'; ?> Supplier</h2>
<form class="form-card" method="POST" action="index.php?page=suppliers">
    <input type="hidden" name="id" value="<?php echo $edit_supplier['id'] ?? ''; ?>">
    <div class="form-row">
        <div class="form-group">
            <label for="name">Supplier Name</label>
            <input type="text" id="name" name="name" value="<?php echo $edit_supplier['name'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="contact_person">Contact Person</label>
            <input type="text" id="contact_person" name="contact_person" value="<?php echo $edit_supplier['contact_person'] ?? ''; ?>">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?php echo $edit_supplier['phone'] ?? ''; ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $edit_supplier['email'] ?? ''; ?>">
        </div>
    </div>
    <div class="form-actions">
        <button type="submit"><?php echo $edit_supplier ? 'Update' : 'Add'; ?> Supplier</button>
        <?php if ($edit_supplier): ?>
            <a href="index.php?page=suppliers" class="button-secondary">Cancel Edit</a>
        <?php endif; ?>
    </div>
</form>

<hr>

<h2>All Suppliers</h2>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Contact Person</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($suppliers as $supplier): ?>
        <tr>
            <td><?php echo htmlspecialchars($supplier['name']); ?></td>
            <td><?php echo htmlspecialchars($supplier['contact_person']); ?></td>
            <td><?php echo htmlspecialchars($supplier['phone']); ?></td>
            <td><?php echo htmlspecialchars($supplier['email']); ?></td>
            <td>
                <a href="index.php?page=suppliers&edit_id=<?php echo $supplier['id']; ?>" class="action-btn">Edit</a>
                <a href="index.php?page=suppliers&delete_id=<?php echo $supplier['id']; ?>" class="action-btn delete" onclick="return confirm('Are you sure you want to delete this supplier?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>