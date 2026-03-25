<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "yeyeye_database";

$con = mysqli_connect($host, $user, $password, $db);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// --- 1. HANDLE UPDATES ---
if (isset($_POST['update_product'])) {
    $id = intval($_POST['product_id']);
    $new_price = floatval($_POST['price']);
    $new_stock = intval($_POST['stocks']);
    
    $update_query = "UPDATE products SET price = $new_price, stocks = $new_stock WHERE product_id = $id";
    mysqli_query($con, $update_query);
    header("Location: admin.php?msg=updated");
    exit;
}

// --- 2. HANDLE DELETION ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($con, "DELETE FROM products WHERE product_id = $id");
    header("Location: admin.php?msg=deleted");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Admin - Kaeya Sanctuary </title>
    <link href="./assets/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<style>
    /* --- DESIGN PRESERVED --- */
    body {
        background-color: rgba(140, 184, 212, 1);
        color: #152a41ff;
        font-family: Georgia, 'Times New Roman', Times, serif;
        margin: 0;
    }

    header {
        background-color: rgba(115, 168, 203, 1);
        height: 50px;
        position: sticky;
        top: 0;
        display: flex;
        justify-content: space-between;
        padding: 0px 15px;
        z-index: 100;
    }

    nav { display: flex; line-height: 50px; gap: 20px; }
    a { text-decoration: none; color: #152a41ff; }

    /* --- FLEXBOX CONTAINER TO PREVENT OVERLAP --- */
    .main-admin-content {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap; /* Allows wrapping on smaller screens */
        justify-content: center;
        align-items: flex-start;
        padding: 40px;
        gap: 30px;
    }

    .addForm {
        background: rgba(115, 168, 203, 1);
        padding: 30px;
        border: outset rgba(67, 109, 136, 1);
        border-radius: 10px;
        border-width: 5px;
        box-shadow: 0 0 10px black;
        width: 350px; /* Fixed width for form */
    }

    input[type="text"], input[type="number"] {
        padding: 5px;
        width: 100%;
        border: 4px outset rgba(67, 109, 136, 1);
        border-radius: 10px;
        background-color: rgb(192, 228, 250);
        margin-bottom: 15px;
        box-sizing: border-box;
    }

    .addProduct, .save-btn {
        background-color: rgba(159, 208, 239, 1);
        color: #152a41ff;
        border: outset rgba(67, 109, 136, 1);
        border-radius: 15px;
        padding: 8px 20px;
        cursor: pointer;
    }

    /* --- FIXED TABLE (Removed position: absolute) --- */
    #database {
        background-color: rgb(192, 228, 250);
        color: #152a41ff;
        border-collapse: collapse;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.25);
        border-radius: 10px;
        overflow: hidden;
        min-width: 600px;
        flex: 1; /* Allows table to fill remaining space */
    }

    #database th {
        background: rgba(115, 168, 203, 1);
        padding: 12px;
        text-align: center;
        border-bottom: 2px solid rgba(67, 109, 136, 1);
    }

    #database td {
        padding: 10px;
        border: outset rgba(67, 109, 136, 1);
        text-align: center;
        vertical-align: middle;
    }

    .product-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }

    footer {
        margin-top: 40px;
        padding-bottom: 20px;
        text-align: center;
    }
</style>

<body>
    <header>
        <nav>
            <a href="yeyeyeye.php"> Home </a>
            <a href="about.php"> About </a>
            <a href="products.php"> Products </a>
            <a href="contactus.php "> Contact Us </a>
            <a href="admin.php"> Admin </a>
        </nav>
    </header>

    <div class="main-admin-content">
        <div class="form-section">
            <?php if(isset($_GET['msg'])): ?>
                <div class="alert alert-info" style="width: 350px;">
                    Action Successful!
                </div>
            <?php endif; ?>

            <form action="saveproduct.php" method="POST" enctype="multipart/form-data" class="addForm">
                <h2 style="text-align: center;"> Add Products </h2><br>
                <label> Product Id: </label>
                <input type="number" name="product_id" required>
                
                <label> Product Name: </label>
                <input type="text" name="product_name" required>

                <label> Product Image: </label>
                <input type="file" name="image" accept="image/*" required style="margin-bottom: 10px;">

                <label> Product Price: </label>
                <input type="number" step="0.01" name="price" required>

                <label> Product Stocks: </label>
                <input type="number" name="stocks" required>
            
                <button class="addProduct" type="submit"> Add Product </button>
            </form>
        </div>

        <table id="database">
            <thead>
                <tr>
                    <th> Image </th>
                    <th> Name </th>
                    <th> Price (₱) </th>
                    <th> Stock </th>
                    <th> Action </th>
                    
                </tr>
            </thead>
            <tbody>
            <?php
                $sql = "SELECT * FROM products";
                $result = $con->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <form method="POST" action="admin.php">
                                <td><img src="showimage.php?id=<?php echo $row['product_id']; ?>" class="product-thumb"></td>
                                <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                <td>
                                    <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" style="width: 80px; border: 1px solid #436d88;">
                                </td>
                                <td>
                                    <input type="number" name="stocks" value="<?php echo $row['stocks']; ?>" style="width: 60px; border: 1px solid #436d88;">
                                </td>
                                <td>
                                    <button type="submit" name="update_product" class="save-btn">Save</button>
                                    <a href="admin.php?delete=<?php echo $row['product_id']; ?>" 
                                       style="color: red; margin-left: 10px; text-decoration: none;"
                                       onclick="return confirm('Delete this product?')">Delete</a>
                                </td>
                            </form>
                        </tr>
                        <?php
                    }
                }
            ?>
            </tbody>
        </table>
    </div>

    <footer>
        <h5><b>© 2026 MyKaeyaSantuary Shop — All Rights Reserved</b> </h5>
    </footer>
</body>
</html>