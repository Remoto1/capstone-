<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST["id"]);
    $item = $_POST["itemName"];
    $category = $_POST["category"];
    $stock = intval($_POST["stock"]);
    $expiry = $_POST["expiry"];

    $sql = "UPDATE products SET item_name=?, category=?, stock=?, expiry=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisi", $item, $category, $stock, $expiry, $id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error: " . $conn->error;
    }
}
$conn->close();
?>
