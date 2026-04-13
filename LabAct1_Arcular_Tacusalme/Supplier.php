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

$id = "";
$supplier_name = "";
$contact = "";
$edit_mode = false;

if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    $conn->query("DELETE FROM suppliers WHERE id = $delete_id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $result_edit = $conn->query("SELECT * FROM suppliers WHERE id = $edit_id");
    if ($result_edit && $result_edit->num_rows > 0) {
        $row = $result_edit->fetch_assoc();
        $id = $row['id'];
        $supplier_name = $row['supplier_name'];
        $contact = $row['contact'];
        $edit_mode = true;
    }
}

if (isset($_POST['save'])) {
    $supplier_name = $conn->real_escape_string($_POST['supplier_name']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $conn->query("INSERT INTO suppliers (supplier_name, contact) VALUES ('$supplier_name', '$contact')");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $supplier_name = $conn->real_escape_string($_POST['supplier_name']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $conn->query("UPDATE suppliers SET supplier_name='$supplier_name', contact='$contact' WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$result = $conn->query("SELECT * FROM suppliers ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head><title>Supplier System</title></head>
<body>

<h2>Supplier Registration</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

    Supplier Name:<br>
    <input type="text" name="supplier_name" required value="<?php echo htmlspecialchars($supplier_name); ?>"><br><br>

    Contact:<br>
    <input type="text" name="contact" required value="<?php echo htmlspecialchars($contact); ?>"><br><br>

    <?php if ($edit_mode) { ?>
        <button type="submit" name="update">Update</button>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Cancel</a>
    <?php } else { ?>
        <button type="submit" name="save">Save</button>
    <?php } ?>
</form>

<hr>

<h2>Supplier List</h2>

<table border="1" cellpadding="10" width="100%">
<tr>
<th>ID</th>
<th>Name</th>
<th>Contact</th>
<th>Action</th>
</tr>

<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['supplier_name']}</td>
        <td>{$row['contact']}</td>
        <td>
        <a href='?edit={$row['id']}'>Update</a> |
        <a href='?delete={$row['id']}' onclick=\"return confirm('Delete?')\">Delete</a>
        </td>
        </tr>";
    }
}
?>
</table>

<br>
<a href="index.html">Back to Main Menu</a>

</body>
</html>