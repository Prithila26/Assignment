<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pname = $conn->real_escape_string($_POST['name']);
    $bp = floatval($_POST['buying_price']);
    $sp = floatval($_POST['selling_price']);
    $show = isset($_POST['display']) ? 'Yes' : 'No';

    $add_product = "INSERT INTO products (name, buying_price, selling_price, display) 
                    VALUES ('$pname', $bp, $sp, '$show')";

    if ($conn->query($add_product)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Something went wrong: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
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
        <h2>ADD PRODUCT</h2>
        <?php if(isset($error)) { echo "<p style='color: red;'>$error</p>"; } ?>
        <form method="POST">
            <label>Name</label>
            <input type="text" name="name" required>

            <label>Buying Price</label>
            <input type="number" name="buying_price" step="0.01" required>

            <label>Selling Price</label>
            <input type="number" name="selling_price" step="0.01" required>

            <div class="checkbox-group">
                <input type="checkbox" name="display" id="display">
                <label for="display" style="display: inline; margin: 0;">Display</label>
            </div>

            <button type="submit">SAVE</button>
        </form>
        <a href="index.php">Back</a>
    </div>
</body>
</html>
