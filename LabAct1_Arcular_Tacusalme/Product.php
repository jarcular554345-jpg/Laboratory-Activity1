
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

$conn->query("CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_name VARCHAR(100) NOT NULL,
    contact VARCHAR(50) NOT NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    supplier_id INT NOT NULL
)");

$id = "";
$product_name = "";
$category = "";
$price = "";
$supplier_id = "";
$edit_mode = false;

if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id = $delete_id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $result_edit = $conn->query("SELECT * FROM products WHERE id = $edit_id");
    if ($result_edit && $result_edit->num_rows > 0) {
        $row = $result_edit->fetch_assoc();
        $id = $row['id'];
        $product_name = $row['product_name'];
        $category = $row['category'];
        $price = $row['price'];
        $supplier_id = $row['supplier_id'];
        $edit_mode = true;
    }
}

if (isset($_POST['save'])) {
    $product_name = $conn->real_escape_string($_POST['product_name']);
    $category = $conn->real_escape_string($_POST['category']);
    $price = (float) $_POST['price'];
    $supplier_id = (int) $_POST['supplier_id'];
    $conn->query("INSERT INTO products (product_name, category, price, supplier_id)
                  VALUES ('$product_name', '$category', $price, $supplier_id)");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $product_name = $conn->real_escape_string($_POST['product_name']);
    $category = $conn->real_escape_string($_POST['category']);
    $price = (float) $_POST['price'];
    $supplier_id = (int) $_POST['supplier_id'];
    $conn->query("UPDATE products SET product_name='$product_name', category='$category',
                  price=$price, supplier_id=$supplier_id WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$result = $conn->query("
    SELECT products.*, suppliers.supplier_name
    FROM products
    INNER JOIN suppliers ON products.supplier_id = suppliers.id
    ORDER BY products.id ASC
");

$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY supplier_name ASC");
?>
<!DOCTYPE html>
<html>
<head><title>Product System</title></head>
<body>

<h2>Product Registration</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

    Product Name:<br>
    <input type="text" name="product_name" required value="<?php echo htmlspecialchars($product_name); ?>"><br><br>

    Category:<br>
    <input type="text" name="category" required value="<?php echo htmlspecialchars($category); ?>"><br><br>

    Price:<br>
    <input type="number" step="0.01" name="price" required value="<?php echo htmlspecialchars($price); ?>"><br><br>

    Supplier:<br>
    <select name="supplier_id" required>
        <option value="">Select Supplier</option>
        <?php
        if ($suppliers && $suppliers->num_rows > 0) {
            while ($s = $suppliers->fetch_assoc()) {
                $selected = ($supplier_id == $s['id']) ? "selected" : "";
                echo "<option value='" . $s['id'] . "' $selected>" . htmlspecialchars($s['supplier_name']) . "</option>";
            }
        }
        ?>
    </select><br><br>

    <?php if ($edit_mode) { ?>
        <button type="submit" name="update">Update</button>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Cancel</a>
    <?php } else { ?>
        <button type="submit" name="save">Save</button>
    <?php } ?>
</form>

<hr>

<h2>Product List</h2>

<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>Product ID</th>
        <th>Product Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Supplier Name</th>
        <th>Action</th>
    </tr>
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['category']) . "</td>";
            echo "<td>" . number_format($row['price'], 2) . "</td>";
            echo "<td>" . htmlspecialchars($row['supplier_name']) . "</td>";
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
