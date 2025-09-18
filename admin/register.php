<?php require_once 'classloader.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Instrument Sans', sans-serif;
      background: linear-gradient(160deg, #0f172a 0%, #1e293b 100%);
    }
  </style>
  <title>Admin Registration - School Publication</title>
</head>
<body class="flex min-h-screen items-center justify-center px-4 text-gray-100">

  <div class="flex w-full max-w-4xl bg-gray-900 rounded-3xl shadow-2xl overflow-hidden">
    <!-- Left: Title/Intro -->
    <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-blue-900 via-gray-900 to-black p-10 flex-col justify-center">
      <h1 class="text-3xl font-bold text-white">Join as Admin</h1>
      <p class="mt-2 text-gray-400 text-sm leading-relaxed">
        Register your administrator account and get access to manage the School Publication dashboard.
      </p>
    </div>

    <!-- Right: Form -->
    <div class="w-full md:w-1/2 p-8 sm:p-12">
      <h2 class="text-2xl font-bold text-white mb-6">Create Admin Account</h2>
      
      <?php  
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
          $status_class = $_SESSION['status'] == "200" 
            ? "bg-green-800 text-green-300 border border-green-600" 
            : "bg-red-800 text-red-300 border border-red-600";
          echo "<div class='{$status_class} p-3 rounded-lg text-center text-sm font-medium mb-4'>{$_SESSION['message']}</div>";
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        }
      ?>

      <form action="core/handleForms.php" method="POST" class="space-y-5">
        <div>
          <label for="username" class="block text-sm font-medium text-gray-300">Username</label>
          <input type="text" name="username" id="username"
            class="w-full px-4 py-3 mt-1 bg-gray-800 border border-gray-700 text-gray-200 rounded-xl 
                   focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
            required>
        </div>
        <div>
          <label for="email" class="block text-sm font-medium text-gray-300">Email</label>
          <input type="email" name="email" id="email"
            class="w-full px-4 py-3 mt-1 bg-gray-800 border border-gray-700 text-gray-200 rounded-xl 
                   focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
            required>
        </div>
        <div>
          <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
          <input type="password" name="password" id="password"
            class="w-full px-4 py-3 mt-1 bg-gray-800 border border-gray-700 text-gray-200 rounded-xl 
                   focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
            required>
        </div>
        <div>
          <label for="confirm_password" class="block text-sm font-medium text-gray-300">Confirm Password</label>
          <input type="password" name="confirm_password" id="confirm_password"
            class="w-full px-4 py-3 mt-1 bg-gray-800 border border-gray-700 text-gray-200 rounded-xl 
                   focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
            required>
        </div>
        <button type="submit" name="insertNewUserBtn"
          class="w-full bg-blue-700 text-white py-3 rounded-xl font-semibold shadow-md 
                 hover:bg-blue-600 hover:shadow-lg transition">
          Register
        </button>
      </form>

      <div class="mt-6 text-center text-sm text-gray-400">
        <p>
          Already have an account? 
          <a href="login.php" class="text-blue-400 hover:underline">Login here</a>
        </p>
      </div>
    </div>
  </div>

</body>
</html>
