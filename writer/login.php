<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Writer Login - School Publication</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to bottom, #0d1117, #1a1f25);
      color: #f1f1f1;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .login-container {
      width: 100%;
      max-width: 400px;
      background: #161b22;
      padding: 2rem;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
    }

    h2 {
      font-size: 1.75rem;
      font-weight: 700;
      color: #4dabf7;
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .status-message {
      padding: 0.75rem;
      border-radius: 8px;
      text-align: center;
      margin-bottom: 1rem;
      font-size: 0.95rem;
      font-weight: 500;
    }

    .status-success {
      background: #064e3b;
      color: #a7f3d0;
    }

    .status-error {
      background: #7f1d1d;
      color: #fecaca;
    }

    label {
      display: block;
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 0.25rem;
      color: #ddd;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid #2c2f33;
      border-radius: 8px;
      background: #111418;
      color: #fff;
      font-size: 1rem;
      margin-bottom: 1.25rem;
      transition: border 0.2s, box-shadow 0.2s;
    }

    input[type="email"]:focus,
    input[type="password"]:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.4);
    }

    button {
      width: 100%;
      background: #2563eb;
      color: #fff;
      padding: 0.9rem;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.2s;
    }

    button:hover {
      background: #1e40af;
    }

    p {
      text-align: center;
      font-size: 0.9rem;
      color: #aaa;
      margin-top: 1rem;
    }

    p a {
      color: #4dabf7;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.2s;
    }

    p a:hover {
      color: #82cfff;
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <h2>Writer Login</h2>
    
    <form action="core/handleForms.php" method="POST">
      <?php  
        session_start();
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
          $status_class = $_SESSION['status'] == "200" ? "status-success" : "status-error";
          echo "<div class='status-message {$status_class}'>{$_SESSION['message']}</div>";
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        }
      ?>
      <div>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>
      </div>
      <div>
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>
      </div>
      <div>
        <button type="submit" name="loginUserBtn">Login</button>
      </div>
    </form>

    <p>
      Don’t have an account? 
      <a href="register.php">Register here</a>
    </p>
    <p>
      Are you an admin? 
      <a href="../admin/login.php">Login here</a>
    </p>
  </div>

</body>
</html>
