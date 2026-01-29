<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$pid = intval($_GET['id']);
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pname = $conn->real_escape_string($_POST['name']);
    $bp = floatval($_POST['buying_price']);
    $sp = floatval($_POST['selling_price']);
    $show = isset($_POST['display']) ? 'Yes' : 'No';

    $upd = "UPDATE products SET name='$pname', buying_price=$bp, selling_price=$sp, display='$show' WHERE id=$pid";

    if ($conn->query($upd)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Update failed: " . $conn->error;
    }
}

// get the product
$get = "SELECT * FROM products WHERE id=$pid";
$res = $conn->query($get);

if ($res->num_rows == 0) {
    header("Location: index.php");
    exit;
}

$product = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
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
        label {
            display: block;
            margin: 15px 0 5px 0;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            margin-bottom: 10px;
        }
        .checkbox-group {
            margin: 15px 0;
        }
        input[type="checkbox"] {
            margin-right: 5px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 10px;
        }
        button:hover {
            background-color: #45a049;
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
        <h2>EDIT PRODUCT</h2>
        <?php if($error) { echo "<p style='color: red;'>$error</p>"; } ?>
        <form method="POST">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

            <label>Buying Price</label>
            <input type="number" name="buying_price" step="0.01" value="<?php echo $product['buying_price']; ?>" required>

            <label>Selling Price</label>
            <input type="number" name="selling_price" step="0.01" value="<?php echo $product['selling_price']; ?>" required>

            <div class="checkbox-group">
                <input type="checkbox" name="display" id="display" <?php echo $product['display'] == 'Yes' ? 'checked' : ''; ?>>
                <label for="display" style="display: inline; margin: 0;">Display</label>
            </div>

            <button type="submit">SAVE</button>
        </form>
        <a href="index.php">Back</a>
    </div>
</body>
</html>
