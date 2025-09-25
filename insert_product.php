<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $item     = $_POST["itemName"];
  $category = $_POST["category"];
  $stock    = $_POST["stock"];
  $expiry   = $_POST["expiry"];

  $sql = "INSERT INTO products (item_name, category, stock, expiry) 
          VALUES ('$item', '$category', '$stock', '$expiry')";

  if ($conn->query($sql) === TRUE) {
    echo "success";
  } else {
    echo "error: " . $conn->error;
  }
  $conn->close();
}
?>
