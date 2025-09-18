<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}  
?>
<?php include 'includes/navbar.php'; ?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Writer Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to bottom, #0d1117, #1a1f25);
      color: #e5e7eb;
      line-height: 1.6;
    }

    .container {
      max-width: 900px;
      margin: 2rem auto;
      padding: 1rem;
    }

    .status-message {
      padding: 1rem;
      border-radius: 8px;
      text-align: center;
      margin-bottom: 1.5rem;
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

    h2 {
      text-align: center;
      font-size: 2rem;
      font-weight: 700;
      color: #4dabf7;
      margin-bottom: 0.5rem;
    }

    p.subtitle {
      text-align: center;
      color: #9ca3af;
      margin-bottom: 2rem;
    }

    .card {
      background: #161b22;
      padding: 2rem;
      border-radius: 16px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.4);
      margin-bottom: 2rem;
    }

    .card h3 {
      font-size: 1.4rem;
      font-weight: 600;
      color: #4dabf7;
      margin-bottom: 1.5rem;
    }

    label {
      display: block;
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: #ddd;
    }

    input[type="text"],
    input[type="file"],
    textarea,
    select {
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

    input:focus,
    textarea:focus,
    select:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.4);
    }

    button {
      background: #2563eb;
      color: #fff;
      padding: 0.9rem 1.5rem;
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

    .article {
      background: #161b22;
      border: 1px solid #2c2f33;
      border-radius: 16px;
      margin-bottom: 1.5rem;
      overflow: hidden;
      box-shadow: 0 6px 16px rgba(0,0,0,0.4);
    }

    .article img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      display: block;
    }

    .article-content {
      padding: 1.5rem;
    }

    .article-content h3 {
      font-size: 1.2rem;
      font-weight: 600;
      color: #4dabf7;
      margin-bottom: 0.75rem;
    }

    .meta {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      font-size: 0.85rem;
      color: #9ca3af;
      margin-bottom: 1rem;
    }

    .badge {
      background: #374151;
      color: #f3f4f6;
      padding: 0.25rem 0.75rem;
      border-radius: 999px;
      font-size: 0.75rem;
      font-weight: 600;
    }

    footer {
      background: #111418;
      text-align: center;
      color: #aaa;
      padding: 1.2rem;
      margin-top: 2rem;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="container">
    <?php  
      if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
        $status_class = $_SESSION['status'] == "200" ? "status-success" : "status-error";
        echo "<div class='status-message {$status_class}'>{$_SESSION['message']}</div>";
        unset($_SESSION['message']);
        unset($_SESSION['status']);
      }
    ?>
    <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
    <p class="subtitle">Submit a new article for review or browse existing articles.</p>

    <!-- Submit new article -->
    <div class="card">
      <h3>Submit New Article</h3>
      <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
        <div>
          <label for="title">Title</label>
          <input type="text" id="title" name="title" placeholder="Article Title">
        </div>
        <div>
          <label for="description">Content</label>
          <textarea id="description" name="description" rows="5" placeholder="Write your article here..."></textarea>
        </div>
        <div>
          <label for="image">Image</label>
          <input type="file" id="image" name="image">
        </div>
        <div>
          <label for="category">Category</label>
          <select id="category" name="category_id">
            <option value="">Select a category</option>
            <?php
              $categoryObj = new Category();
              $categories = $categoryObj->getCategories();
              foreach ($categories as $category) {
                echo "<option value='{$category['category_id']}'>{$category['category_name']}</option>";
              }
            ?>
          </select>
        </div>
        <button type="submit" name="insertArticleBtn">Submit Article</button>
      </form>
    </div>

    <h3 style="color:#4dabf7; margin-bottom:1rem;">All Articles</h3>

    <!-- Category filter -->
    <div style="text-align:right; margin-bottom:1.5rem;">
      <form action="" method="GET">
        <select name="category" onchange="this.form.submit()">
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

    <!-- Article listing -->
    <?php 
      $articleObj = new Article();
      if (isset($_GET['category']) && !empty($_GET['category'])) {
        $articles = $articleObj->getActiveArticlesByCategory($_GET['category']);
      } else {
        $articles = $articleObj->getActiveArticles(); 
      }
    ?>
    <?php if (!empty($articles)): ?>
      <?php foreach ($articles as $article): ?>
        <div class="article">
          <?php if (!empty($article['image_path'])): ?>
            <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" alt="Article Image">
          <?php endif; ?>
          <div class="article-content">
            <h3><?php echo htmlspecialchars($article['title']); ?></h3>
            <div class="meta">
              <span><?php echo htmlspecialchars($article['username']); ?></span>
              <span>•</span>
              <span><?php echo date("F j, Y", strtotime($article['created_at'])); ?></span>
              <span class="badge"><?php echo htmlspecialchars($article['category_name'] ?? 'Uncategorized'); ?></span>
              <?php if ($article['is_admin'] == 1): ?>
                <span class="badge">Admin Post</span>
              <?php endif; ?>
            </div>
            <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
            <?php if ($_SESSION['user_id'] != $article['author_id']): ?>
              <div style="margin-top:1rem;">
                <form action="core/handleForms.php" method="POST">
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <input type="hidden" name="author_id" value="<?php echo $article['author_id']; ?>">
                  <button type="submit" name="requestEditBtn">Request Edit</button>
                </form>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align:center; color:#9ca3af;">No articles found.</p>
    <?php endif; ?>
  </div>


</body>
</html>
