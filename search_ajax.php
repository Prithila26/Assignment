<?php
include 'db.php';

if (isset($_POST['search'])) {
    $s = $conn->real_escape_string($_POST['search']);
    $get = "SELECT * FROM products WHERE name LIKE '%$s%' AND display = 'Yes' ORDER BY id DESC";
    $res = $conn->query($get);

    if ($res->num_rows > 0) {
        echo "<table style='width: 100%; border-collapse: collapse;'>
                <tr>
                    <th style='background-color: #333; color: white; padding: 12px; text-align: left;'>NAME</th>
                    <th style='background-color: #333; color: white; padding: 12px; text-align: left;'>PROFIT</th>
                    <th style='background-color: #333; color: white; padding: 12px; text-align: left;' colspan='2'>ACTIONS</th>
                </tr>";

        while ($p = $res->fetch_assoc()) {
            $profit = $p['selling_price'] - $p['buying_price'];
            echo "<tr>
                    <td style='padding: 12px; border-bottom: 1px solid #ddd;'>" . htmlspecialchars($p['name']) . "</td>
                    <td style='padding: 12px; border-bottom: 1px solid #ddd;'>" . number_format($profit, 2) . "</td>
                    <td style='padding: 12px; border-bottom: 1px solid #ddd;'><a href='edit.php?id=" . $p['id'] . "'>edit</a></td>
                    <td style='padding: 12px; border-bottom: 1px solid #ddd;'><a href='delete.php?id=" . $p['id'] . "'>delete</a></td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<div style='text-align: center; padding: 20px; color: #666;'>No results</div>";
    }
}
?>
