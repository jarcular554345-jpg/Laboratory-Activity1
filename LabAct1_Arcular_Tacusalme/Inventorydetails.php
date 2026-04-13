
<?php
$host = "localhost";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS inventory_db2");
$conn->select_db("inventory_db2");

// Fetch all inventory details with joined tables
$result = $conn->query("
    SELECT 
        products.id AS product_id,
        products.product_name,
        products.category,
        products.price,
        suppliers.supplier_name,
        suppliers.contact,
        stocks.current_stock,
        stocks.stock_in,
        stocks.stock_out
    FROM products
    INNER JOIN suppliers ON products.supplier_id = suppliers.id
    INNER JOIN stocks ON stocks.product_id = products.id
    ORDER BY products.id ASC
");
?>
<!DOCTYPE html>
<html>
<head><title>Complete Inventory Details</title></head>
<body>

<h2>Complete Inventory Details</h2>

<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>Product ID</th>
        <th>Product Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Supplier Name</th>
        <th>Contact</th>
        <th>Current Stock</th>
        <th>Stock In</th>
        <th>Stock Out</th>
    </tr>
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['product_id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['category']) . "</td>";
            echo "<td>" . number_format($row['price'], 2) . "</td>";
            echo "<td>" . htmlspecialchars($row['supplier_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['contact']) . "</td>";
            echo "<td>" . $row['current_stock'] . "</td>";
            echo "<td>" . $row['stock_in'] . "</td>";
            echo "<td>" . $row['stock_out'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='9'>No records found</td></tr>";
    }
    ?>
</table>

<br>
<a href="index.html">Back to Main Menu</a>

</body>
</html>
