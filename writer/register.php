<?php require_once 'classloader.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary: #6B9BD8; 
      --accent: #FFE066; 
      --light: #F0F8FF; 
    }
    body {
      font-family: 'Instrument Sans', sans-serif;
      background-color: var(--light);
    }
    .bg-primary { background-color: var(--primary); }
    .bg-accent { background-color: var(--accent); }
    .text-primary { color: var(--primary); }
    .text-accent { color: var(--accent); }
    
    .hero-section {
      background: linear-gradient(135deg, rgba(107, 155, 216, 0.9) 0%, rgba(107, 155, 216, 0.7) 20%), url('uploads/hero.jpg') center/cover;
      min-height: 300px;
    }
  </style>
  <title>Writer Registration - School Publication</title>
</head>
<body class="flex flex-col min-h-screen">

<div class="flex-grow flex items-center justify-center">
  <div class="w-full max-w-md p-8 space-y-6 bg-white rounded-2xl shadow-md">
    <h2 class="text-2xl font-bold text-center text-primary">Create Writer Account</h2>
    
    <form action="core/handleForms.php" method="POST" class="space-y-6">
      <?php  
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
          $status_class = $_SESSION['status'] == "200" ? "bg-green-100 text-green-800" : "bg-red-100 text-red-800";
          echo "<div class='{$status_class} p-4 rounded-lg text-center'>{$_SESSION['message']}</div>";
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        }
      ?>
      <div>
        <label for="username" class="text-sm font-semibold text-gray-700">Username</label>
        <input type="text" name="username" id="username" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
      </div>
      <div>
        <label for="email" class="text-sm font-semibold text-gray-700">Email</label>
        <input type="email" name="email" id="email" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
      </div>
      <div>
        <label for="password" class="text-sm font-semibold text-gray-700">Password</label>
        <input type="password" name="password" id="password" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
      </div>
      <div>
        <label for="confirm_password" class="text-sm font-semibold text-gray-700">Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
      </div>
      <div>
        <button type="submit" name="insertNewUserBtn" class="w-full bg-primary text-white px-5 py-3 rounded-lg font-semibold text-sm hover:bg-blue-700">Register</button>
      </div>
    </form>
    <p class="text-center text-sm text-gray-600">
      Already have an account? <a href="login.php" class="font-medium text-primary hover:underline">Login here</a>
    </p>
    <p class="text-center text-sm text-gray-600">
      Are you an admin? <a href="../admin/register.php" class="font-medium text-primary hover:underline">Register here</a>
    </p>
  </div>
</div>

</body>
</html>
