<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Inventory</title>
  <style>
    body {
      display: flex;
      min-height: 100vh;
      margin: 0;
      font-family: "Poppins", sans-serif;
    }

    /* Sidebar */
    .sidebar {
      width: 220px;
      background: #5b0297;
      color: #fff;
      padding: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .logo-box {
      background: #fff;
      padding: 10px;
      border-radius: 12px;
      margin-bottom: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .logo-box img {
      max-width: 160px;
      height: auto;
      display: block;
    }
    .sidebar h2 { margin-bottom: 20px; }
    .sidebar ul { list-style: none; padding: 0; width: 100%; }
    .sidebar ul li { margin: 15px 0; }
    .sidebar ul li a {
      color: #fff;
      text-decoration: none;
      padding: 8px;
      display: block;
      border-radius: 5px;
      transition: 0.3s;
    }
    .sidebar ul li a:hover { background: #430272; }

    /* Main background */
    .main {
      flex: 1;
      padding: 20px;
      background: url("images/dentalbg.jpg") no-repeat center center fixed;
      background-size: cover;
      overflow-y: auto;
      position: relative;
    }

    .main h1 {
      color: #5b0297;
      background: rgba(255,255,255,0.7);
      padding: 10px 20px;
      border-radius: 12px;
      display: inline-block;
      backdrop-filter: blur(6px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    /* Notification Bell */
    .notification {
      position: absolute;
      top: 20px;
      right: 20px;
    }
    .notification button {
      background: transparent;
      border: none;
      font-size: 24px;
      cursor: pointer;
      position: relative;
      color: #5b0297;
    }
    .notification .badge {
      position: absolute;
      top: -6px;
      right: -6px;
      background: red;
      color: #fff;
      font-size: 12px;
      padding: 2px 6px;
      border-radius: 50%;
    }
    .dropdown {
      display: none;
      position: absolute;
      right: 0;
      background: #fff;
      min-width: 280px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      z-index: 1000;
      overflow: hidden;
    }
    .dropdown p {
      margin: 0;
      padding: 10px;
      border-bottom: 1px solid #eee;
      font-size: 14px;
      color: #333;
    }
    .dropdown p:last-child {
      border-bottom: none;
    }

    /* Cards */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
      margin: 20px 0;
    }
    .card {
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(10px);
      padding: 15px;
      border-radius: 15px;
      text-align: center;
      border: 1px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .card h3 { color: #5b0297; margin-bottom: 10px; }

    /* Actions */
    .actions {
      display: flex;
      justify-content: space-between;
      margin: 15px 0;
    }
    .actions input {
      padding: 8px;
      width: 240px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .actions button {
      padding: 8px 15px;
      background: #5b0297;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .actions button:hover { background: #430272; }

    /* Scrollable table wrapper */
    .table-container {
      max-height: 300px;
      overflow-y: auto;
      margin-bottom: 20px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(8px);
    }
    th, td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.3); }
    th { background: rgba(91, 2, 151, 0.85); color: #fff; position: sticky; top: 0; }

    /* Buttons */
    .btn-update {
      background: #5b0297;
      color: #fff;
      border: none;
      padding: 6px 12px;
      border-radius: 5px;
      cursor: pointer;
    }
    .btn-update:hover { background: #430272; }

    .btn-delete {
      background: #f94c4cff;
      color: #fff;
      border: none;
      padding: 6px 12px;
      border-radius: 5px;
      cursor: pointer;
    }
    .btn-delete:hover { background: #ff4d4d; }

    /* Modal */
    .modal {
      display: none;
      position: fixed;
      top:0; left:0;
      width:100%; height:100%;
      background:rgba(0,0,0,0.5);
      justify-content:center;
      align-items:center;
    }
    .modal-content {
      background: rgba(255,255,255,0.95);
      padding:20px;
      border-radius:10px;
      width:350px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.2);
    }
    .modal-content h2 { margin-top:0; color:#5b0297; }
    .modal-content input {
      width:100%;
      padding:8px;
      margin:6px 0;
      border:1px solid #ccc;
      border-radius:5px;
    }
    .modal-content button {
      padding:8px 15px;
      margin:5px;
      background:#5b0297;
      color:#fff;
      border:none;
      border-radius:5px;
      cursor:pointer;
    }
    .modal-content button:hover { background:#430272; }
  </style>
</head>
<body>

  <div class="sidebar">
    <div class="logo-box">
      <img src="images/logo.png" alt="Logo">
    </div>
    <h2>Inventory</h2>
    <ul>
      <li><a href="#">Dashboard</a></li>
      <li><a href="#">Products</a></li>
      <li><a href="#">Stock</a></li>
      <li><a href="#">Reports</a></li>
      <li><a href="#">Settings</a></li>
    </ul>
  </div>

  <div class="main">
    <h1>Dashboard</h1>

    <!-- Notification Bell -->
    <div class="notification">
      <?php
        $soon = $conn->query("SELECT * FROM products WHERE expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY expiry ASC LIMIT 3");
        $soonCount = $soon->num_rows;
      ?>
      <button onclick="toggleDropdown()">🔔<?php if ($soonCount > 0) echo '<span class="badge">'.$soonCount.'</span>'; ?></button>
      <div class="dropdown" id="notifDropdown">
        <?php
        if ($soonCount > 0) {
          while ($row = $soon->fetch_assoc()) {
            echo "<p><strong>".strtoupper($row['item_name'])."</strong> expires on ".$row['expiry']."</p>";
          }
        } else {
          echo "<p>No upcoming expiries</p>";
        }
        ?>
      </div>
    </div>

    <!-- Cards -->
    <div class="cards">
      <div class="card">
        <h3>Low Stock</h3>
        <p>
          <?php
            $lowStock = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock < 10")->fetch_assoc();
            echo $lowStock['total'] . " Items";
          ?>
        </p>
      </div>

      <div class="card">
        <h3>Total Products</h3>
        <p>
          <?php
            $count = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc();
            echo $count['total'];
          ?>
        </p>
      </div>
    </div>

    <!-- Actions -->
    <div class="actions">
      <input type="text" id="search" placeholder="Search products...">
      <button onclick="openAddModal()">Add Product</button>
    </div>

    <!-- Inventory List -->
    <h2 style="background:rgba(255,255,255,0.7); padding:8px 16px; border-radius:10px; display:inline-block;">Inventory List</h2>
    <div class="table-container">
      <table id="inventoryTable">
        <tr>
          <th>Item</th>
          <th>Category</th>
          <th>Stock</th>
          <th>Expiry</th>
          <th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM products ORDER BY item_name ASC");
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['item_name']}</td>
                    <td>{$row['category']}</td>
                    <td>{$row['stock']}</td>
                    <td>{$row['expiry']}</td>
                    <td>
                      <button class='btn-update' onclick=\"openEditModal({$row['id']}, '{$row['item_name']}', '{$row['category']}', {$row['stock']}, '{$row['expiry']}')\">Update</button>
                      <button class='btn-delete' onclick=\"deleteProduct({$row['id']})\">Delete</button>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='5'>No products yet</td></tr>";
        }
        ?>
      </table>
    </div>

    <!-- Low Stock Items Search -->
    <div class="actions">
      <input type="text" id="lowStockSearch" placeholder="Search low stock items...">
    </div>

    <!-- Low Stock Items List -->
    <h2 style="background:rgba(255,0,0,0.2); padding:8px 16px; border-radius:10px; display:inline-block;">Low Stock Items</h2>
    <div class="table-container">
      <table id="lowStockTable">
        <tr>
          <th>Item</th>
          <th>Category</th>
          <th>Stock</th>
          <th>Expiry</th>
        </tr>
        <?php
        $lowResult = $conn->query("SELECT * FROM products WHERE stock < 10 ORDER BY item_name ASC");
        if ($lowResult->num_rows > 0) {
          while ($row = $lowResult->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['item_name']}</td>
                    <td>{$row['category']}</td>
                    <td>{$row['stock']}</td>
                    <td>{$row['expiry']}</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='4'>No low-stock items</td></tr>";
        }
        ?>
      </table>
    </div>

  </div>

  <!-- Modal -->
  <div class="modal" id="productModal">
    <div class="modal-content">
      <h2 id="modalTitle">Add Product</h2>
      <form id="productForm">
        <input type="hidden" name="id" id="productId">
        <input type="text" name="itemName" id="itemName" placeholder="Item name" required>
        <input type="text" name="category" id="category" placeholder="Category" required>
        <input type="number" name="stock" id="stock" placeholder="Stock" required>
        <input type="date" name="expiry" id="expiry" required>
        <button type="submit" id="submitBtn">Save</button>
        <button type="button" onclick="closeModal()">Cancel</button>
      </form>
    </div>
  </div>

  <script>
    // Notification Dropdown Toggle
    function toggleDropdown() {
      let dropdown = document.getElementById("notifDropdown");
      dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }
    window.onclick = function(e) {
      if (!e.target.matches('.notification button')) {
        let dropdown = document.getElementById("notifDropdown");
        if (dropdown.style.display === "block") dropdown.style.display = "none";
      }
    }

    // Inventory Search
    document.getElementById("search").addEventListener("keyup", function() {
      let filter = this.value.toLowerCase();
      let rows = document.querySelectorAll("#inventoryTable tr:not(:first-child)");
      rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
      });
    });

    // Low Stock Search
    document.getElementById("lowStockSearch").addEventListener("keyup", function() {
      let filter = this.value.toLowerCase();
      let rows = document.querySelectorAll("#lowStockTable tr:not(:first-child)");
      rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
      });
    });

    // Open Add Modal
    function openAddModal() {
      document.getElementById("modalTitle").innerText = "Add Product";
      document.getElementById("submitBtn").innerText = "Save";
      document.getElementById("productForm").reset();
      document.getElementById("productId").value = "";
      document.getElementById("productForm").onsubmit = addProduct;
      document.getElementById("productModal").style.display = "flex";
    }

    // Open Edit Modal
    function openEditModal(id, item, category, stock, expiry) {
      document.getElementById("modalTitle").innerText = "Update Product";
      document.getElementById("submitBtn").innerText = "Update";
      document.getElementById("productId").value = id;
      document.getElementById("itemName").value = item;
      document.getElementById("category").value = category;
      document.getElementById("stock").value = stock;
      document.getElementById("expiry").value = expiry;
      document.getElementById("productForm").onsubmit = updateProduct;
      document.getElementById("productModal").style.display = "flex";
    }

    // Close Modal
    function closeModal() {
      document.getElementById("productModal").style.display = "none";
    }

    // Add Product
    function addProduct(e) {
      e.preventDefault();
      let formData = new FormData(this);
      fetch("insert_product.php", { method: "POST", body: formData })
      .then(res => res.text())
      .then(data => {
        if (data.trim() === "success") location.reload();
        else alert("Error: " + data);
      });
    }

    // Update Product
    function updateProduct(e) {
      e.preventDefault();
      let formData = new FormData(this);
      fetch("update_product.php", { method: "POST", body: formData })
      .then(res => res.text())
      .then(data => {
        if (data.trim() === "success") location.reload();
        else alert("Error: " + data);
      });
    }

    // Delete Product
    function deleteProduct(id) {
      if (confirm("Are you sure you want to delete this product?")) {
        fetch("delete_product.php?id=" + id)
        .then(res => res.text())
        .then(data => {
          if (data.trim() === "success") location.reload();
          else alert("Error: " + data);
        });
      }
    }
  </script>

</body>
</html>
<?php $conn->close(); ?>
