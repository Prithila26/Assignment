<?php
include 'db.php';

$q = "";
if (isset($_GET['search'])) {
    $q = $conn->real_escape_string($_GET['search']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .add-btn {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 10px;
        }
        .add-btn:hover {
            background-color: #45a049;
        }
        .search-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 15px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .search-box {
            display: flex;
            gap: 10px;
        }
        input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px 20px;
            background-color: #008CBA;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #007399;
        }
        .display-section {
            max-width: 800px;
            margin: 20px auto;
            padding: 15px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th {
            background-color: #333;
            color: white;
            padding: 12px;
            text-align: left;
        }
        table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        table tr:hover {
            background-color: #f9f9f9;
        }
        a {
            color: #007bff;
            text-decoration: none;
            margin: 0 10px;
        }
        a:hover {
            text-decoration: underline;
        }
        .no-data {
            text-align: center;
            padding: 20px;
            color: #666;
        }
        h1 {
            color: #333;
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Product Management System</h1>
        <a href="add.php" class="add-btn">Add New Product</a>
    </div>

    <div class="search-container">
        <h2>SEARCH</h2>
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search by product name" value="<?php echo htmlspecialchars($q); ?>">
            <button type="button" onclick="searchProduct()">Search By Name</button>
        </div>
        <div id="searchResults" style="margin-top: 15px;"></div>
    </div>
    
    <script>
        function searchProduct() {
            let query = document.getElementById('searchInput').value;
            
            if (query.trim() === '') {
                document.getElementById('searchResults').innerHTML = '';
                return;
            }
            
            let xhr = new XMLHttpRequest();
            xhr.open('POST', 'search_ajax.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                document.getElementById('searchResults').innerHTML = xhr.responseText;
            };
            
            xhr.send('search=' + encodeURIComponent(query));
        }
        
        // search as you type
        document.getElementById('searchInput').addEventListener('keyup', function() {
            searchProduct();
        });
        
        // load on page load if there's a search query
        window.addEventListener('load', function() {
            if (document.getElementById('searchInput').value.trim() !== '') {
                searchProduct();
            }
        });
    </script>

    <div class="display-section">
        <h2>DISPLAY</h2>
        <?php
        // show all displayable products by default
        $get_products = "SELECT * FROM products WHERE display = 'Yes' ORDER BY id DESC";
        $res = $conn->query($get_products);

        if ($res->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>NAME</th>
                        <th>PROFIT</th>
                        <th colspan='2'>ACTIONS</th>
                    </tr>";

            while ($p = $res->fetch_assoc()) {
                $profit = $p['selling_price'] - $p['buying_price'];
                echo "<tr>
                        <td>" . htmlspecialchars($p['name']) . "</td>
                        <td>" . number_format($profit, 2) . "</td>
                        <td><a href='edit.php?id=" . $p['id'] . "'>edit</a></td>
                        <td><a href='delete.php?id=" . $p['id'] . "'>delete</a></td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='no-data'>No products found</div>";
        }
        ?>
    </div>
</body>
</html>
