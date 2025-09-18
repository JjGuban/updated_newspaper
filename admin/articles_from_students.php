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
  <title>Pending Articles</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to bottom, #0a0a0a, #121826, #1a1f2e);
      color: #f0f0f0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    h2 {
      font-size: 1.8rem;
      font-weight: 600;
      color: #3b82f6; /* primary blue */
      text-align: center;
      margin: 2rem 0;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
      padding: 20px;
      flex: 1;
    }

    /* Category filter */
    .filter {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 20px;
    }

    .filter select {
      background: #1e293b;
      color: #f0f0f0;
      border: 1px solid #334155;
      border-radius: 8px;
      padding: 8px 12px;
      font-size: 0.95rem;
    }

    .filter select:focus {
      outline: none;
      border-color: #3b82f6;
    }

    /* Article cards */
    .articleCard {
      background: #1e1e2f;
      border: 1px solid #2e2e3e;
      border-radius: 12px;
      overflow: hidden;
      margin-bottom: 24px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.4);
    }

    .articleCard img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      display: block;
    }

    .articleCard .content {
      padding: 20px;
    }

    .articleCard h3 {
      font-size: 1.2rem;
      font-weight: 600;
      color: #3b82f6;
      margin: 0 0 10px;
    }

    .meta {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      font-size: 0.85rem;
      color: #9ca3af;
      margin-bottom: 15px;
    }

    .badge {
      display: inline-block;
      padding: 4px 8px;
      border-radius: 999px;
      font-size: 0.75rem;
      font-weight: bold;
    }

    .badge.gray { background: #334155; color: #e5e7eb; }
    .badge.yellow { background: #facc15; color: #1e1e2f; }
    .badge.green { background: #22c55e; color: #fff; }

    p {
      color: #d1d5db;
      line-height: 1.6;
      margin-bottom: 1rem;
    }

    /* Actions */
    .actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 15px;
    }

    select, textarea, input[type="text"] {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #334155;
      background: #0f172a;
      color: #f0f0f0;
    }

    select:focus, textarea:focus, input:focus {
      outline: none;
      border-color: #3b82f6;
    }

    .btn {
      display: inline-block;
      padding: 10px 16px;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      border: none;
      transition: background 0.2s;
    }

    .btn-primary { background: #3b82f6; color: white; }
    .btn-primary:hover { background: #2563eb; }

    .btn-danger { background: #ef4444; color: white; }
    .btn-danger:hover { background: #dc2626; }

    .edit-toggle {
      margin-top: 12px;
      font-size: 0.9rem;
      color: #3b82f6;
      background: none;
      border: none;
      cursor: pointer;
    }

    .edit-toggle:hover {
      text-decoration: underline;
    }

    .updateArticleForm {
      margin-top: 20px;
      display: none;
    }

    footer {
      background: #0f172a;
      color: #94a3b8;
      text-align: center;
      padding: 15px 0;
      border-top: 1px solid #1e293b;
      font-size: 0.85rem;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Pending Articles</h2>

  <!-- category filter -->
  <div class="filter">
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

  <div>
    <?php 
      $articleObj = new Article();
      if (isset($_GET['category']) && !empty($_GET['category'])) {
        $articles = $articleObj->getArticlesByCategory($_GET['category']);
      } else {
        $articles = $articleObj->getArticles(); 
      }
    ?>
    <?php if (!empty($articles)):
      function get_cleaned_image_path($image_path) {
        return str_replace("../", "", $image_path);
      }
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
              <span>&bull;</span>
              <span><?php echo date("F j, Y", strtotime($article['created_at'])); ?></span>
              <?php if ($article['category_name']): ?>
                <span class="badge gray"><?php echo htmlspecialchars($article['category_name']); ?></span>
              <?php endif; ?>
              <?php if ($article['is_active'] == 0): ?>
                <span class="badge yellow">Pending</span>
              <?php else: ?>
                <span class="badge green">Active</span>
              <?php endif; ?>
            </div>
            <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
            
            <div class="actions">
              <form class="updateArticleStatus">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                <select name="is_active" article_id="<?php echo $article['article_id']; ?>">
                  <option value="">Change Status</option>
                  <option value="0" <?php if($article['is_active'] == 0) echo 'selected'; ?>>Pending</option>
                  <option value="1" <?php if($article['is_active'] == 1) echo 'selected'; ?>>Active</option>
                </select>
              </form>
              <form class="deleteArticleForm">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <button type="submit" class="btn btn-danger">Delete</button>
              </form>
            </div>

            <div class="updateArticleForm">
              <h4>Edit Article</h4>
              <form action="core/handleForms.php" method="POST">
                <div>
                  <input type="text" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                </div>
                <div>
                  <textarea name="description" rows="5"><?php echo htmlspecialchars($article['content']); ?></textarea>
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                </div>
                <div>
                  <select name="category_id">
                    <option value="">Select a category</option>
                    <?php
                      $categories = $categoryObj->getCategories();
                      foreach ($categories as $category) {
                        $selected = $article['category_name'] == $category['category_name'] ? 'selected' : '';
                        echo "<option value='{$category['category_id']}' {$selected}>{$category['category_name']}</option>";
                      }
                    ?>
                  </select>
                </div>
                <button type="submit" name="editArticleBtn" class="btn btn-primary">Save Changes</button>
              </form>
            </div>
            <button class="edit-toggle">Edit Article</button>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align:center;color:#9ca3af;">No articles from students found.</p>
    <?php endif; ?>
  </div>
</div>



<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script>
  $(document).ready(function() {
    $('.edit-toggle').on('click', function() {
      $(this).closest('.articleCard').find('.updateArticleForm').toggle();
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

    $('.updateArticleStatus select').on('change', function(event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).attr('article_id'),
        status: $(this).val(),
        updateArticleVisibility: 1
      };

      if (formData.article_id != "" && formData.status != "") {
        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: formData,
          success: function(data) {
            if (data) {
              location.reload();
            } else {
              alert("Visibility update failed");
            }
          }
        });
      }
    });
  });
</script>

</body>
</html>
