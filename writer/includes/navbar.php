<?php
require_once __DIR__ . '/../classes/Notification.php';
$notificationObj = new Notification();
$unread_notifications = $notificationObj->getUnreadNotifications($_SESSION['user_id']);
$unread_count = count($unread_notifications);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary: #3d4147ff; 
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
  <title>Writer - School Publication</title>
</head>
<body class="flex flex-col min-h-screen">

<header class="bg-primary text-white py-6 shadow-md">
  <div class="container mx-auto px-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold"><a href="index.php">Writer Panel</a></h1>
    <div class="flex items-center gap-6">
      <a href="index.php" class="text-white hover:text-accent font-medium">Home</a>
      <a href="articles_submitted.php" class="text-white hover:text-accent font-medium">My Articles</a>
      <a href="shared_articles.php" class="text-white hover:text-accent font-medium">Shared With Me</a>
      <a href="notifications.php" class="relative text-white hover:text-accent font-medium">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-5-5.917V5a1 1 0 00-2 0v.083A6 6 0 006 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
        <?php if ($unread_count > 0): ?>
          <span class="absolute top-0 right-0 block h-5 w-5 rounded-full bg-accent text-primary text-xs flex items-center justify-center font-bold"><?php echo $unread_count; ?></span>
        <?php endif; ?>
      </a>
      <a href="core/handleForms.php?logoutUserBtn=1" class="bg-accent text-primary px-4 py-2 rounded-lg hover:bg-yellow-400 font-medium text-sm">Logout</a>
    </div>
  </div>
</header>

<main class="container mx-auto px-6 py-12 flex-grow">