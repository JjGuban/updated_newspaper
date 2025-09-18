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
  <title>Your Submitted Articles</title>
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

    .badge-category {
      background: #374151;
      color: #4dabf7;
    }

    .badge-pending {
      background: #78350f;
      color: #fcd34d;
    }

    .badge-active {
      background: #14532d;
      color: #bbf7d0;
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

    .flex-right {
      display: flex;
      justify-content: flex-end;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Your Submitted Articles</h2>

    <?php 
      $articleObj = new Article();
      $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); 
    ?>

    <?php if (!empty($articles)): ?>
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
              <span>•</span>
              <span class="badge badge-category"><?php echo htmlspecialchars($article['category_name'] ?? 'Uncategorized'); ?></span>
              <?php if ($article['is_active'] == 0): ?>
                <span class="badge badge-pending">Pending</span>
              <?php else: ?>
                <span class="badge badge-active">Active</span>
              <?php endif; ?>
            </div>
            <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>

            <div class="flex-right">
              <form class="deleteArticleForm">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <button type="submit">Delete</button>
              </form>
            </div>

            <div class="updateArticleForm">
              <h4 style="color:#4dabf7; margin-bottom:0.75rem;">Edit Article</h4>
              <form action="core/handleForms.php" method="POST">
                <input type="text" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" placeholder="Title">
                <textarea name="description" rows="5"><?php echo htmlspecialchars($article['content']); ?></textarea>
                <select name="category_id">
                  <option value="">Select a category</option>
                  <?php
                    $categoryObj = new Category();
                    $categories = $categoryObj->getCategories();
                    foreach ($categories as $category) {
                      $selected = $article['category_name'] == $category['category_name'] ? 'selected' : '';
                      echo "<option value='{$category['category_id']}' {$selected}>{$category['category_name']}</option>";
                    }
                  ?>
                </select>
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                <button type="submit" name="editArticleBtn">Save Changes</button>
              </form>
            </div>
            <button class="edit-toggle">Edit Article</button>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align:center; color:#9ca3af;">You have not submitted any articles yet.</p>
    <?php endif; ?>
  </div>


  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script>
    $(document).ready(function() {
      $('.edit-toggle').on('click', function() {
        $(this).closest('.articleCard').find('.updateArticleForm').slideToggle();
      });

      $('.deleteArticleForm').on('submit', function(event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).find('.article_id').val(),
          deleteArticleBtn: 1
        };
        if (confirm("Are you sure you want to delete this article?")) {
          $.ajax({
            type: "POST",
            url: "core/handleForms.php",
            data: formData,
            success: function(data) {
              if (data) {
                location.reload();
              } else {
                alert("Deletion failed");
              }
            }
          });
        }
      });
    });
  </script>
</body>
</html>
