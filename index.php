<?php require_once 'writer/classloader.php'; 
$userObj = new User();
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
  <title>School Publication 📚</title>
</head>
<body class="flex flex-col min-h-screen">

  <header class="bg-primary text-white py-6 shadow-md">
    <div class="container mx-auto px-6 flex justify-between items-center">
      <h1 class="text-3xl font-bold">📚 School Publication</h1>
      <div class="flex items-center gap-4">
        <a href="writer/login.php" class="bg-white text-primary px-4 py-2 rounded-lg hover:bg-gray-100 font-medium text-sm">✍️ Writer Login</a>
        <a href="admin/login.php" class="bg-accent text-primary px-4 py-2 rounded-lg hover:bg-yellow-400 font-medium text-sm">👨‍💼 Admin Login</a>
      </div>
    </div>
  </header>

  <!-- hero section -->
  <section class="hero-section text-white flex items-center justify-center">
    <div class="text-center">
      <h2 class="text-5xl font-bold mb-4 drop-shadow-lg">
        📖 School Publication
      </h2>
      <p class="text-xl opacity-90">
        Where student voices come alive ✨
      </p>
    </div>
  </section>

  <!-- role selection section -->
  <section class="container mx-auto px-6 py-12">
    <h3 class="text-2xl font-semibold text-primary text-center mb-10">Choose Your Role 🚀</h3>
    
    <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto mb-16">
      <!-- writer -->
      <a href="writer/login.php" class="block bg-white border border-gray-200 rounded-2xl shadow-md hover:shadow-lg hover:scale-[1.02] transition transform duration-200">
        <div class="bg-accent text-primary px-5 py-3 rounded-t-2xl">
          <h3 class="text-lg font-semibold">✍️ I'm a Writer</h3>
        </div>
        <div class="p-6">
          <p class="text-gray-700 mb-4">
            Share your stories, report on events, and contribute to our school's voice through writing.
          </p>
          <div class="inline-block bg-primary text-white px-5 py-2 rounded-full font-semibold text-sm">
            Start Writing
          </div>
        </div>
      </a>

      <!-- admin -->
      <a href="admin/login.php" class="block bg-white border border-gray-200 rounded-2xl shadow-md hover:shadow-lg hover:scale-[1.02] transition transform duration-200">
        <div class="bg-accent text-primary px-5 py-3 rounded-t-2xl">
          <h3 class="text-lg font-semibold">👨‍💼 I'm an Admin</h3>
        </div>
        <div class="p-6">
          <p class="text-gray-700 mb-4">
            Manage the publication, review submissions, and oversee all content on the platform.
          </p>
          <div class="inline-block bg-primary text-white px-5 py-2 rounded-full font-semibold text-sm">
            Admin Panel
          </div>
        </div>
      </a>
    </div>
  </section>

  <main class="container mx-auto px-6 pb-12 flex-grow">
    <h2 class="text-2xl font-semibold text-primary text-center mb-10">📖 Latest Articles</h2>

    <!-- category filter -->
    <div class="max-w-6xl mx-auto mb-8 flex justify-end">
      <form action="" method="GET">
        <select name="category" onchange="this.form.submit()" class="bg-white border border-gray-300 rounded-lg px-4 py-2">
          <option value="">All Categories</option>
          <?php
            $categoryObj = new Category();
            $categories = $categoryObj->getCategories();
            foreach ($categories as $category) {
              $selected = isset($_GET['category']) && $_GET['category'] == $category['category_id'] ? 'selected' : '';
              echo "<option value='{$category['category_id']}' {$selected}>{$category['category_name']}</option>";
            }
          ?>
        </select>
      </form>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
      <?php 
        $articleObj = new Article();
        if (isset($_GET['category']) && !empty($_GET['category'])) {
          $articles = $articleObj->getActiveArticlesByCategory($_GET['category']);
        } else {
          $articles = $articleObj->getActiveArticles(); 
        }
      ?>
      <?php if (!empty($articles)):
        function get_cleaned_image_path($image_path) {
          return str_replace("../", "", $image_path);
        }
      ?>
        <?php foreach ($articles as $article): ?>
          <div class="bg-white border border-gray-200 rounded-2xl shadow-md hover:shadow-lg hover:scale-[1.02] transition transform duration-200">
            <?php if (!empty($article['image_path'])): ?>
              <img src="<?php echo htmlspecialchars(get_cleaned_image_path($article['image_path'])); ?>" alt="Article Image" class="rounded-t-2xl w-full h-48 object-cover">
            <?php endif; ?>
            <div class="p-6">
              <h3 class="text-lg font-semibold text-primary"><?php echo htmlspecialchars($article['title']); ?></h3>
              <div class="flex items-center gap-2 text-sm text-gray-500 mt-2 mb-4">
                <span>👤 <?php echo htmlspecialchars($article['username']); ?></span>
                <span>&bull;</span>
                <span>📅 <?php echo date("F j, Y", strtotime($article['created_at'])); ?></span>
                <?php if ($article['category_name']): ?>
                    <span>&bull;</span>
                    <span class="bg-gray-200 text-gray-800 px-2 py-1 rounded-full text-xs font-semibold"><?php echo htmlspecialchars($article['category_name']); ?></span>
                <?php endif; ?>
                <?php if ($article['is_admin'] == 1): ?>
                  <span class="bg-accent text-primary px-2 py-1 rounded-full text-xs font-semibold">⭐ Admin Post</span>
                <?php endif; ?>
              </div>
              <p class="text-gray-700 mb-4">
                <?php echo nl2br(htmlspecialchars(substr($article['content'], 0, 150))); ?>...
              </p>
              <a href="#" class="inline-block bg-primary text-white px-5 py-2 rounded-full font-semibold text-sm">📖 Read More</a>
              <?php if ($userObj->isLoggedIn() && !$userObj->isAdmin() && $userObj->getUserId() != $article['author_id']): ?>
                <form action="writer/core/handleForms.php" method="POST" class="inline-block">
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <input type="hidden" name="author_id" value="<?php echo $article['author_id']; ?>">
                  <button type="submit" name="requestEditBtn" class="ml-2 inline-block bg-yellow-500 text-white px-5 py-2 rounded-full font-semibold text-sm">✏️ Request Edit</button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="text-center text-gray-500 col-span-full">
          <div class="text-6xl mb-4">📝</div>
          <p>No articles found.</p>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="bg-primary text-white text-center py-4 mt-auto">
  </footer>

</body>
</html>