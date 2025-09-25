<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "staff") {
    header("Location: login.php");
    exit();
}
include 'db.php';

// Get soon-to-expire count
$soonCount = $conn->query("SELECT COUNT(*) as total FROM products WHERE expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)")
                  ->fetch_assoc()['total'];

// Get soon-to-expire list
$soonItems = $conn->query("SELECT * FROM products WHERE expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY expiry ASC");

// Get all items
$items = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Dashboard | Smart Inventory</title>
  <style>
    body { display: flex; margin: 0; font-family: "Poppins", sans-serif; min-height: 100vh; }
    /* Sidebar */
    .sidebar { width: 220px; background: #5b0297; color: #fff; padding: 20px; display: flex; flex-direction: column; align-items: center; }
    .sidebar img { max-width: 160px; margin-bottom: 20px; }
    .sidebar h2 { margin-bottom: 20px; }
    .sidebar ul { list-style: none; padding: 0; width: 100%; }
    .sidebar ul li { margin: 15px 0; }
    .sidebar ul li a { color: #fff; text-decoration: none; padding: 8px; display: block; border-radius: 5px; transition: 0.3s; }
    .sidebar ul li a:hover { background: #430272; }

    /* Main */
    .main { flex: 1; padding: 20px; background: url("images/dentalbg.jpg") no-repeat center center fixed; background-size: cover; overflow-y: auto; position: relative; }
    .main h1 { color: #5b0297; background: rgba(255,255,255,0.7); padding: 10px 20px; border-radius: 12px; display: inline-block; box-shadow: 0 4px 12px rgba(0,0,0,0.2); }

    /* Notification Bell */
    .notification-bell { position: absolute; top: 20px; right: 30px; cursor: pointer; font-size: 24px; color: #5b0297; }
    .notification-bell .badge { position: absolute; top: -8px; right: -10px; background: red; color: #fff; border-radius: 50%; padding: 3px 7px; font-size: 12px; }
    .notification-dropdown { display: none; position: absolute; top: 50px; right: 20px; background: #fff; width: 300px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.3); z-index: 100; max-height: 300px; overflow-y: auto; }
    .notification-dropdown h3 { margin: 0; padding: 10px; background: #5b0297; color: #fff; border-radius: 10px 10px 0 0; font-size: 16px; }
    .notification-dropdown ul { list-style: none; margin: 0; padding: 0; }
    .notification-dropdown ul li { padding: 10px; border-bottom: 1px solid #eee; font-size: 14px; }
    .notification-dropdown ul li:last-child { border-bottom: none; }

    /* Cards */
    .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin: 20px 0; }
    .card { background: rgba(255, 255, 255, 0.25); backdrop-filter: blur(10px); padding: 15px; border-radius: 15px; text-align: center; border: 1px solid rgba(255, 255, 255, 0.3); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
    .card h3 { color: #5b0297; margin-bottom: 10px; }

    /* Actions */
    .actions { margin: 20px 0; display: flex; justify-content: space-between; }
    .actions input { padding: 8px; width: 60%; border-radius: 8px; border: 1px solid #ccc; }
    .actions button { padding: 10px 15px; background: #5b0297; color: #fff; border: none; border-radius: 8px; cursor: pointer; }

    /* Tables */
    .table-container { background: rgba(255,255,255,0.8); padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
    table { width: 100%; border-collapse: collapse; }
    table th, table td { padding: 10px; border: 1px solid #ccc; text-align: left; }
    table th { background: #5b0297; color: #fff; }

    /* Modal */
    .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); justify-content: center; align-items: center; }
    .modal-content { background: #fff; padding: 20px; border-radius: 10px; width: 400px; }
    .modal-content input, .modal-content button { width: 100%; padding: 10px; margin: 8px 0; }
    .close { float: right; cursor: pointer; }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <img src="images/logo.png" alt="Logo">
    <h2>Staff Panel</h2>
    <ul>
      <li><a href="staff_dashboard.php">Dashboard</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>

  <!-- Main -->
  <div class="main">
    <!-- Notification Bell -->
    <div class="notification-bell" onclick="toggleDropdown()">
      🔔
      <?php if ($soonCount > 0): ?>
        <span class="badge"><?php echo $soonCount; ?></span>
      <?php endif; ?>
    </div>

    <!-- Dropdown -->
    <div class="notification-dropdown" id="notificationDropdown">
      <h3>Soon to Expire</h3>
      <ul>
        <?php if ($soonItems->num_rows > 0): ?>
          <?php while ($row = $soonItems->fetch_assoc()): ?>
            <li><?php echo strtoupper($row['item_name']); ?> - Expires on <?php echo $row['expiry']; ?></li>
          <?php endwhile; ?>
        <?php else: ?>
          <li>No soon-to-expire items</li>
        <?php endif; ?>
      </ul>
    </div>

    <h1>Welcome, <?php echo strtoupper($_SESSION["username"]); ?> 👋</h1>

    <!-- Cards -->
    <div class="cards">
      <div class="card"><h3>Total Products</h3><p><?php echo $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total']; ?></p></div>
      <div class="card"><h3>Low Stock</h3><p><?php echo $conn->query("SELECT COUNT(*) as total FROM products WHERE stock < 10")->fetch_assoc()['total']; ?> ITEMS</p></div>
      <div class="card"><h3>Soon to Expire</h3><p><?php echo $soonCount; ?> ITEMS</p></div>
    </div>

    <!-- Actions -->
    <div class="actions">
      <input type="text" id="search" placeholder="Search products...">
      <button onclick="openAddModal()">Add Product</button>
    </div>

    <!-- Inventory Table -->
    <h2>INVENTORY</h2>
    <div class="table-container">
      <table id="inventoryTable">
        <tr><th>ID</th><th>ITEM</th><th>CATEGORY</th><th>STOCK</th><th>EXPIRY</th><th>ACTIONS</th></tr>
        <?php while ($row = $items->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo strtoupper($row['item_name']); ?></td>
          <td><?php echo strtoupper($row['category']); ?></td>
          <td><?php echo $row['stock']; ?></td>
          <td><?php echo $row['expiry']; ?></td>
          <td><button onclick="openUpdateModal(<?php echo $row['id']; ?>,'<?php echo $row['item_name']; ?>','<?php echo $row['category']; ?>',<?php echo $row['stock']; ?>,'<?php echo $row['expiry']; ?>')">Update</button></td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>

    <!-- Soon to Expire Table -->
    

  <!-- Modal -->
  <div class="modal" id="productModal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <form method="POST" action="save_product.php">
        <input type="hidden" name="id" id="productId">
        <input type="text" name="item_name" id="itemName" placeholder="Item Name" required>
        <input type="text" name="category" id="category" placeholder="Category" required>
        <input type="number" name="stock" id="stock" placeholder="Stock" required>
        <input type="date" name="expiry" id="expiry" required>
        <button type="submit">Save</button>
      </form>
    </div>
  </div>

  <script>
    function toggleDropdown() {
      let dropdown = document.getElementById("notificationDropdown");
      dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }
    document.addEventListener("click", function(event) {
      let bell = document.querySelector(".notification-bell");
      let dropdown = document.getElementById("notificationDropdown");
      if (!bell.contains(event.target) && !dropdown.contains(event.target)) {
        dropdown.style.display = "none";
      }
    });
    function openAddModal() {
      document.getElementById("productId").value = "";
      document.getElementById("itemName").value = "";
      document.getElementById("category").value = "";
      document.getElementById("stock").value = "";
      document.getElementById("expiry").value = "";
      document.getElementById("productModal").style.display = "flex";
    }
    function openUpdateModal(id, item, category, stock, expiry) {
      document.getElementById("productId").value = id;
      document.getElementById("itemName").value = item;
      document.getElementById("category").value = category;
      document.getElementById("stock").value = stock;
      document.getElementById("expiry").value = expiry;
      document.getElementById("productModal").style.display = "flex";
    }
    function closeModal() {
      document.getElementById("productModal").style.display = "none";
    }
    document.getElementById("search").addEventListener("keyup", function() {
      let filter = this.value.toUpperCase();
      let rows = document.querySelector("#inventoryTable").rows;
      for (let i = 1; i < rows.length; i++) {
        let text = rows[i].innerText.toUpperCase();
        rows[i].style.display = text.indexOf(filter) > -1 ? "" : "none";
      }
    });
  </script>

</body>
</html>
<?php $conn->close(); ?>
