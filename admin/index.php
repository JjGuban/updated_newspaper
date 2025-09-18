<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}  
?>
<?php include 'includes/navbar.php'; ?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>

  <style>
    /* Global */
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to bottom, #000, #0a0a0f, #111827);
      color: #fff;
    }

    /* Container */
    .container {
      max-width: 900px;
      margin: 0 auto;
      padding: 40px 20px;
    }

    /* Titles */
    .page-title {
      font-size: 2rem;
      font-weight: bold;
      text-align: center;
      color: #fff;
      margin-bottom: 10px;
    }

    .page-subtitle {
      text-align: center;
      color: #aaa;
      margin-bottom: 40px;
    }

    .section-title {
      font-size: 1.5rem;
      color: #4f9cff;
      margin: 30px 0 20px;
    }

    /* Card */
    .card {
      background: #1a1f2b;
      border: 1px solid #2c3445;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 30px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.6);
    }

    .card-title {
      font-size: 1.2rem;
      margin-bottom: 20px;
      color: #4f9cff;
    }

    /* Form */
    .form label {
      display: block;
      margin: 12px 0 6px;
      font-weight: 600;
      color: #ccc;
    }

    .form input[type="text"],
    .form input[type="file"],
    .form textarea,
    .form select {
      width: 100%;
      padding: 12px;
      border: 1px solid #2c3445;
      border-radius: 8px;
      background: #10141c;
      color: #fff;
      font-size: 0.95rem;
    }

    .form input:focus,
    .form textarea:focus,
    .form select:focus {
      outline: none;
      border-color: #4f9cff;
      box-shadow: 0 0 4px #4f9cff;
    }

    /* Button */
    .btn {
      width: 100%;
      margin-top: 20px;
      padding: 12px;
      background: #4f9cff;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-weight: bold;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.2s ease;
    }

    .btn:hover {
      background: #397ed9;
    }

    /* Articles */
    .article {
      overflow: hidden;
    }

    .article-image {
      width: 100%;
      height: 220px;
      object-fit: cover;
      border-radius: 8px 8px 0 0;
    }

    .article-content h3 {
      margin-top: 12px;
      font-size: 1.2rem;
      color: #fff;
    }

    .article-content p {
      color: #ccc;
      line-height: 1.5;
    }

    .meta {
      font-size: 0.9rem;
      color: #aaa;
      margin: 8px 0 14px;
    }

    .meta span {
      margin-right: 6px;
    }

    .tag {
      background: #0f3460;
      color: #a8d1ff;
      padding: 3px 8px;
      border-radius: 12px;
      font-size: 0.75rem;
      font-weight: bold;
    }

    .tag.admin {
      background: #4f9cff;
      color: #000;
    }

    /* No Articles */
    .no-articles {
      text-align: center;
      color: #888;
      margin: 20px 0;
    }

    /* Footer */
    .footer {
      text-align: center;
      padding: 20px;
      background: #000;
      border-top: 1px solid #2c3445;
      margin-top: 50px;
      color: #777;
    }
  </style>
</head>
<body>

<div class="container">
  <h2 class="page-title">Welcome, <?php echo $_SESSION['username']; ?>!</h2>
  <p class="page-subtitle">Here you can post a new article as an admin and view all active articles.</p>

  <!-- Create Post -->
  <div class="card">
    <h3 class="card-title">Create New Admin Post</h3>
    <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="form">

      <label for="title">Title</label>
      <input type="text" id="title" name="title" placeholder="Article Title">

      <label for="description">Content</label>
      <textarea id="description" name="description" placeholder="Write your message as an admin..." rows="5"></textarea>

      <label for="image">Image</label>
      <input type="file" id="image" name="image">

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

      <button type="submit" name="insertAdminArticleBtn" class="btn">Post Article</button>
    </form>
  </div>

  <!-- Articles -->
  <h3 class="section-title">All Articles</h3>
  <div class="articles">
    <?php 
      $articleObj = new Article();
      $articles = $articleObj->getActiveArticles(); 
    ?>
    <?php if (!empty($articles)): ?>
      <?php foreach ($articles as $article): ?>
        <div class="card article">
          <?php if (!empty($article['image_path'])): ?>
            <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" alt="Article Image" class="article-image">
          <?php endif; ?>
          <div class="article-content">
            <h3><?php echo htmlspecialchars($article['title']); ?></h3>
            <div class="meta">
              <span><?php echo htmlspecialchars($article['username']); ?></span>
              <span>&bull;</span>
              <span><?php echo date("F j, Y", strtotime($article['created_at'])); ?></span>
              <span>&bull;</span>
              <span class="tag"><?php echo htmlspecialchars($article['category_name'] ?? 'Uncategorized'); ?></span>
              <?php if ($article['is_admin'] == 1): ?>
                <span class="tag admin">Admin Post</span>
              <?php endif; ?>
            </div>
            <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="no-articles">No articles found.</p>
    <?php endif; ?>
  </div>
</div>


</body>
</html>
