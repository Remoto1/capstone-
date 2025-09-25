<?php
session_start();

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "inventory_new";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $role     = $_POST["role"];

    $sql = "SELECT * FROM users WHERE username = ? AND role = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"]   = $user["id"];
            $_SESSION["username"]  = $user["username"];
            $_SESSION["role"]      = $user["role"];

            // Redirect based on role
            if ($user["role"] === "admin") {
                header("Location: index.php"); 
            } else {
                header("Location: staff_dashboard.php");
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Invalid username or role.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Premierlux Dental Clinic OPC - Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Poppins", sans-serif;
      background: url("images/dentalbg.jpg") no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100%;
    }

    .login-card {
      background: linear-gradient(135deg, #9d9d9dff 0%, #402c4eff 100%);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 100px 30px rgba(0,0,0,0.2);
      width: 370px;
      text-align: center;
      animation: fadeIn 0.8s ease-in-out;
    }

    .login-card .logo img {
      width: 300px;
      margin-bottom: 10px;
    }

    .login-card h2 {
      margin-bottom: 10px;
      color: #5b0297;
      font-weight: 600;
    }

    .login-card .subtitle {
      margin-bottom: 20px;
      font-size: 15px;
      color: #c4b1b1ff;
    }

    .input-group {
      margin-bottom: 15px;
      position: relative;
    }

    .input-group input {
  width: 95%;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 10px;
  font-size: 14px;
  outline: none;
}

/* Make role dropdown smaller */
.input-group select {
  width: 50%;
  padding: 8px;  /* smaller than inputs */
  border: 1px solid #9b64a3ff;
  border-radius: 8px;
  font-size: 13px;
  outline: none;
  background: #594674ff;
  cursor: pointer;
}

    .password-group .toggle-password {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 16px;
    }

    .login-btn {
      width: 100%;
      padding: 12px;
      background: #5b0297;
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
    }

    .login-btn:hover {
      background: #430272;
    }

    .form-links, .extra-links {
      margin-top: 15px;
      font-size: 14px;
    }

    .form-links a, .extra-links a {
      color: #ffffffff;
      text-decoration: none;
      font-weight: 500;
    }

    .error {
      color: red;
      margin-bottom: 15px;
      font-size: 14px;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="login-wrapper">
    <div class="login-card">
      <div class="logo">
        <img src="images/logo.png" alt="Logo">
      </div>

      <h2>Login</h2>
      <p class="subtitle">Welcome back! Please login to your account.</p>

      <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

      <form method="POST">
        <div class="input-group">
          <input type="text" name="username" placeholder="Enter Username" required>
        </div>
        <div class="input-group password-group">
          <input type="password" id="password" name="password" placeholder="Enter Password" required>
          <span class="toggle-password" onclick="togglePassword()">👁</span>
        </div>
        <div class="input-group">
          <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
          </select>
        </div>
        <button type="submit" class="login-btn">Login</button>
        <div class="form-links">
          <a href="#">Forgot Password?</a>
        </div>
      </form>

      <div class="extra-links">
        Don’t have an account? <a href="signup.php">Sign Up</a>
      </div>
    </div>
  </div>

  <script>
    function togglePassword() {
      const passwordField = document.getElementById("password");
      passwordField.type = passwordField.type === "password" ? "text" : "password";
    }
  </script>
</body>
</html>
