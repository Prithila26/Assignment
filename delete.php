<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$pid = intval($_GET['id']);

// grab product
$get = "SELECT * FROM products WHERE id=$pid";
$res = $conn->query($get);

if ($res->num_rows == 0) {
    header("Location: index.php");
    exit;
}

$product = $res->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_delete'])) {
    $del = "DELETE FROM products WHERE id=$pid";

    if ($conn->query($del)) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            max-width: 400px;
            margin: 20px auto;
            border: 2px solid #333;
            padding: 20px;
            border-radius: 5px;
        }
        h2 {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .product-details {
            margin: 20px 0;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 4px;
        }
        .detail-row {
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #333;
        }
        .value {
            color: #666;
            margin-top: 3px;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .delete-btn {
            background-color: #dc3545;
            color: white;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
        .cancel-btn {
            background-color: #6c757d;
            color: white;
        }
        .cancel-btn:hover {
            background-color: #5a6268;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>DELETE PRODUCT</h2>
        <div class="product-details">
            <div class="detail-row">
                <div class="label">Name:</div>
                <div class="value"><?php echo htmlspecialchars($product['name']); ?></div>
            </div>
            <div class="detail-row">
                <div class="label">Buying Price:</div>
                <div class="value"><?php echo number_format($product['buying_price'], 2); ?></div>
            </div>
            <div class="detail-row">
                <div class="label">Selling Price:</div>
                <div class="value"><?php echo number_format($product['selling_price'], 2); ?></div>
            </div>
            <div class="detail-row">
                <div class="label">Displayable:</div>
                <div class="value"><?php echo $product['display']; ?></div>
            </div>
        </div>

        <form method="POST">
            <div class="button-group">
                <button type="submit" name="confirm_delete" class="delete-btn">Delete</button>
                <button type="button" class="cancel-btn" onclick="window.location.href='index.php';">Cancel</button>
            </div>
        </form>
        <a href="index.php">Back</a>
    </div>
</body>
</html>
