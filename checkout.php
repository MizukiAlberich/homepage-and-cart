<?php 
include 'db.php'; 
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['cart']) || empty($data['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit;
}

$cart = $data['cart'];
$total_price = 0;
$order_id = rand(100000, 999999);

$conn->begin_transaction();

try {
    foreach ($cart as $item) {

        $product_id = intval($item['id']);
        $product_name = $item['name'];
        $price = floatval($item['price']);
        $quantity = intval($item['qty']);

        // ✅ Prevent zero quantity issue
        if ($quantity <= 0) {
            throw new Exception("Invalid quantity for product: " . $product_name);
        }

        $subtotal = $price * $quantity;
        $total_price += $subtotal;

        // ✅ Update stock
        $update_stock = "UPDATE products SET stocks = stocks - ? WHERE product_id = ?";
        $stmt = $conn->prepare($update_stock);
        if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);

        $stmt->bind_param("ii", $quantity, $product_id);
        if (!$stmt->execute()) throw new Exception("Failed to update stock: " . $stmt->error);
        $stmt->close();

        // ✅ GET UPDATED STOCK (FIX ADDED HERE)
        $get_stock = "SELECT stocks FROM products WHERE product_id = ?";
        $stmt_stock = $conn->prepare($get_stock);
        if (!$stmt_stock) throw new Exception("Prepare failed: " . $conn->error);

        $stmt_stock->bind_param("i", $product_id);
        $stmt_stock->execute();
        $result = $stmt_stock->get_result();
        $row = $result->fetch_assoc();
        $stocks = $row['stocks']; // ✅ real updated stock
        $stmt_stock->close();

        // ✅ INSERT QUERY
        $sql_order = "INSERT INTO data2 
        (product_id, product_name, product_image, price, quantity, stocks, total_price) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt_ord = $conn->prepare($sql_order);
        if (!$stmt_ord) throw new Exception("Prepare failed: " . $conn->error);

        $product_image = ""; // optional

        $stmt_ord->bind_param(
            "issdiii",
            $product_id,
            $product_name,
            $product_image,
            $price,
            $quantity,
            $stocks,   // ✅ NOW CORRECT
            $subtotal
        );

        if (!$stmt_ord->execute()) {
            throw new Exception("Failed to insert order: " . $stmt_ord->error);
        }

        $stmt_ord->close();
    }

    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully and stock updated!',
        'order_id' => $order_id,
        'total_price' => $total_price
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>