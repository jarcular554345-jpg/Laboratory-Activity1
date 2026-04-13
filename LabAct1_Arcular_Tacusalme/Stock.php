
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

$conn->query("CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    supplier_id INT NOT NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS stocks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    current_stock INT NOT NULL DEFAULT 0,
    stock_in INT NOT NULL DEFAULT 0,
    stock_out INT NOT NULL DEFAULT 0
)");

$id = "";
$product_id = "";
$current_stock = "";
$stock_in = "";
$stock_out = "";
$edit_mode = false;

if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    $conn->query("DELETE FROM stocks WHERE id = $delete_id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $result_edit = $conn->query("SELECT * FROM stocks WHERE id = $edit_id");
    if ($result_edit && $result_edit->num_rows > 0) {
        $row = $result_edit->fetch_assoc();
        $id = $row['id'];
        $product_id = $row['product_id'];
        $current_stock = $row['current_stock'];
        $stock_in = $row['stock_in'];
        $stock_out = $row['stock_out'];
        $edit_mode = true;
    }
}

if (isset($_POST['save'])) {
    $product_id = (int) $_POST['product_id'];
    $current_stock = (int) $_POST['current_stock'];
    $stock_in = (int) $_POST['stock_in'];
    $stock_out = (int) $_POST['stock_out'];
    $conn->query("INSERT INTO stocks (product_id, current_stock, stock_in, stock_out)
                  VALUES ($product_id, $current_stock, $stock_in, $stock_out)");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $product_id = (int) $_POST['product_id'];
    $current_stock = (int) $_POST['current_stock'];
    $stock_in = (int) $_POST['stock_in'];
    $stock_out = (int) $_POST['stock_out'];
    $conn->query("UPDATE stocks SET product_id=$product_id, current_stock=$current_stock,
                  stock_in=$stock_in, stock_out=$stock_out WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$result = $conn->query("
    SELECT stocks.*, products.product_name
    FROM stocks
    INNER JOIN products ON stocks.product_id = products.id
    ORDER BY stocks.id ASC
");

$products = $conn->query("SELECT * FROM products ORDER BY product_name ASC");
?>
<!DOCTYPE html>
<html>
<head><title>Stock System</title></head>
<body>

<h2>Stock Registration</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

    Product:<br>
    <select name="product_id" required>
        <option value="">Select Product</option>
        <?php
        if ($products && $products->num_rows > 0) {
            while ($p = $products->fetch_assoc()) {
                $selected = ($product_id == $p['id']) ? "selected" : "";
                echo "<option value='" . $p['id'] . "' $selected>" . htmlspecialchars($p['product_name']) . "</option>";
            }
        }
        ?>
    </select><br><br>

    Current Stock:<br>
    <input type="number" name="current_stock" required value="<?php echo htmlspecialchars($current_stock); ?>"><br><br>

    Stock In:<br>
    <input type="number" name="stock_in" required value="<?php echo htmlspecialchars($stock_in); ?>"><br><br>

    Stock Out:<br>
    <input type="number" name="stock_out" required value="<?php echo htmlspecialchars($stock_out); ?>"><br><br>

    <?php if ($edit_mode) { ?>
        <button type="submit" name="update">Update</button>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Cancel</a>
    <?php } else { ?>
        <button type="submit" name="save">Save</button>
    <?php } ?>
</form>

<hr>

<h2>Stock List</h2>

<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>Stock ID</th>
        <th>Product Name</th>
        <th>Current Stock</th>
        <th>Stock In</th>
        <th>Stock Out</th>
        <th>Action</th>
    </tr>
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
            echo "<td>" . $row['current_stock'] . "</td>";
            echo "<td>" . $row['stock_in'] . "</td>";
            echo "<td>" . $row['stock_out'] . "</td>";
            echo "<td>
                    <a href='?edit=" . $row['id'] . "'>Update</a> |
                    <a href='?delete=" . $row['id'] . "' onclick=\"return confirm('Delete this record?')\">Delete</a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No records found</td></tr>";
    }
    ?>
</table>

<br>
<a href="index.html">Back to Main Menu</a>

</body>
</html>
