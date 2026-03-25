<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = $_POST['product_name'];
    $price = floatval($_POST['price']);
    $stocks = intval($_POST['stocks']);

    // Check if file is uploaded
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
        die("Image upload failed.");
    }

    // Read image file content
    $imageData = file_get_contents($_FILES['image']['tmp_name']);

    // Prepare SQL (product_id will auto-increment)
    $sql = "INSERT INTO products (product_name, product_image, price, stocks) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters (s = string, b = blob, d = double, i = int)
    $stmt->bind_param("sbdi", $product_name, $imageData, $price, $stocks);

    // Send blob data separately
    $stmt->send_long_data(1, $imageData);

    if ($stmt->execute()) {
        echo "<script>
                alert('Product saved successfully!');
                window.location.href='admin.php';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>