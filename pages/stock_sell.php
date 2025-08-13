<?php
// Initialize the sale cart in the session if it doesn't exist
if (!isset($_SESSION['sale_cart'])) {
    $_SESSION['sale_cart'] = [];
}

// Handle adding an item to the cart
if (isset($_POST['add_to_cart'])) {
    $batch_id = $_POST['batch_id'];
    $quantity_to_sell = $_POST['quantity'];
    $sell_price_per_unit = $_POST['sell_price'];

    // Fetch batch details to ensure there's enough stock
    $stmt = $conn->prepare("SELECT sb.*, mp.name as product_name FROM stock_batches sb JOIN medicine_products mp ON sb.product_id = mp.id WHERE sb.id = ?");
    $stmt->bind_param("i", $batch_id);
    $stmt->execute();
    $batch = $stmt->get_result()->fetch_assoc();

    if ($batch && $batch['quantity'] >= $quantity_to_sell) {
        // Add item to cart
        $_SESSION['sale_cart'][$batch_id] = [
            'product_name' => $batch['product_name'],
            'batch_id' => $batch_id,
            'quantity' => $quantity_to_sell,
            'sell_price' => $sell_price_per_unit,
            'max_quantity' => $batch['quantity']
        ];
    } else {
        $error = "Not enough stock available for this batch.";
    }
}

// Handle removing an item from the cart
if (isset($_GET['remove_item'])) {
    unset($_SESSION['sale_cart'][$_GET['remove_item']]);
    header("Location: index.php?page=stock_sell");
    exit();
}

// Handle completing the sale
if (isset($_POST['complete_sale']) && !empty($_SESSION['sale_cart'])) {
    $conn->begin_transaction();
    try {
        // 1. Create a single transaction record
        $total_amount = array_reduce($_SESSION['sale_cart'], function($sum, $item) {
            return $sum + ($item['quantity'] * $item['sell_price']);
        }, 0);
        
        $stmt_trans = $conn->prepare("INSERT INTO sell_transactions (total_amount) VALUES (?)");
        $stmt_trans->bind_param("d", $total_amount);
        $stmt_trans->execute();
        $transaction_id = $conn->insert_id;

        // 2. Add each item from the cart to sell_items and update stock
        foreach ($_SESSION['sale_cart'] as $item) {
            // Insert into sell_items
            $stmt_item = $conn->prepare("INSERT INTO sell_items (transaction_id, batch_id, quantity_sold, sell_price_per_unit) VALUES (?, ?, ?, ?)");
            $stmt_item->bind_param("iiid", $transaction_id, $item['batch_id'], $item['quantity'], $item['sell_price']);
            $stmt_item->execute();

            // Update stock quantity
            $stmt_stock = $conn->prepare("UPDATE stock_batches SET quantity = quantity - ? WHERE id = ?");
            $stmt_stock->bind_param("ii", $item['quantity'], $item['batch_id']);
            $stmt_stock->execute();
        }

        $conn->commit();
        $_SESSION['sale_cart'] = []; // Clear the cart
        $success = "Sale completed successfully! Transaction ID: " . $transaction_id;

    } catch (Exception $e) {
        $conn->rollback();
        $error = "Sale failed: " . $e->getMessage();
    }
}

//