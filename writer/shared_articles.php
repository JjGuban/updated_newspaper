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
  <title>Shared Articles</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #0d1117;
      color: #e5e7eb;
    }

    .container {
      max-width: 900px;
      margin: 2rem auto;
      padding: 1rem;
    }

    h2 {
      text-align: center;
      font-size: 2rem;
      font-weight: 700;
      color: #4dabf7;
      margin-bottom: 2rem;
    }

    .articleCard {
      background: #161b22;
      border: 1px solid #2c2f33;
      border-radius: 16px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.4);
      margin-bottom: 2rem;
      overflow: hidden;
    }

    .articleCard img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      display: block;
    }

    .articleCard .content {
      padding: 1.5rem;
    }

    .articleCard h3 {
      font-size: 1.2rem;
      font-weight: 600;
      color: #4dabf7;
      margin-bottom: 0.5rem;
    }

    .meta {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      font-size: 0.85rem;
      color: #9ca3af;
      margin-bottom: 1rem;
      align-items: center;
    }

    .badge {
      padding: 0.25rem 0.75rem;
      border-radius: 999px;
      font-size: 0.75rem;
      font-weight: 600;
      display: inline-block;
    }

    .articleCard p {
      margin-bottom: 1rem;
      color: #d1d5db;
      line-height: 1.5;
    }

    input, textarea, select {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid #2c2f33;
      border-radius: 8px;
      background: #111418;
      color: #fff;
      font-size: 1rem;
      margin-bottom: 1rem;
    }

    input:focus, textarea:focus, select:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.4);
    }

    button {
      background: #2563eb;
      color: #fff;
      padding: 0.6rem 1rem;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.9rem;
      cursor: pointer;
      transition: background 0.2s;
    }

    button:hover {
      background: #1e40af;
    }

    .updateArticleForm {
      display: none;
      margin-top: 1rem;
    }

    .footer {
      background: #111418;
      text-align: center;
      color: #aaa;
      padding: 1.2rem;
      margin-top: 2rem;
      font-size: 0.9rem;
    }

    .edit-toggle {
      background: none;
      border: none;
      color: #4dabf7;
      cursor: pointer;
      font-size: 0.85rem;
      margin-top: 0.5rem;
      padding: 0;
    }

    .edit-toggle:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Shared Articles</h2>

    <?php 
      $permissionObj = new ArticlePermission();
      $articles = $permissionObj->getSharedArticles($_SESSION['user_id']); 
    ?>

    <?php if (!empty($articles)):
      $articleObj = new Article();
    ?>
      <?php foreach ($articles as $article): ?>
        <div class="articleCard">
          <?php if (!empty($article['image_path'])): ?>
            <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" alt="Article Image">
          <?php endif; ?>
          <div class="content">
            <h3><?php echo htmlspecialchars($article['title']); ?></h3>
            <div class="meta">
              <span><?php echo htmlspecialchars($article['username']); ?></span>
              <span>•</span>
              <span><?php echo date("F j, Y", strtotime($article['created_at'])); ?></span>
            </div>
            <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>

            <div class="updateArticleForm">
              <h4 style="color:#4dabf7; margin-bottom:0.75rem;">Edit Article</h4>
              <form action="core/handleForms.php" method="POST">
                <input type="text" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" placeholder="Title">
                <textarea name="description" rows="5"><?php echo htmlspecialchars($article['content']); ?></textarea>
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                <button type="submit" name="editArticleBtn">Save Changes</button>
              </form>
            </div>
            <button class="edit-toggle">Edit Article</button>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align:center; color:#9ca3af;">No articles have been shared with you.</p>
    <?php endif; ?>
  </div>



  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script>
    $(document).ready(function() {
      $('.edit-toggle').on('click', function() {
        $(this).closest('.articleCard').find('.updateArticleForm').slideToggle();
      });
    });
  </script>
</body>
</html>
