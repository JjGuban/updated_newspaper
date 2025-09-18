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
  <title>Your Submitted Articles</title>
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
      color: #3b82f6;
      text-align: center;
      margin: 2rem 0;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
      padding: 20px;
      flex: 1;
    }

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
      gap: 8px;
      font-size: 0.85rem;
      color: #9ca3af;
      margin-bottom: 15px;
    }

    p {
      color: #d1d5db;
      line-height: 1.6;
      margin-bottom: 1rem;
    }

    .actions {
      display: flex;
      justify-content: flex-end;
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
  <h2>Your Submitted Articles</h2>

  <div>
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
              <span>&bull;</span>
              <span><?php echo date("F j, Y", strtotime($article['created_at'])); ?></span>
            </div>
            <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
            
            <div class="actions">
              <form class="deleteArticleForm">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <button type="submit" class="btn btn-danger">Delete</button>
              </form>
            </div>

            <div class="updateArticleForm">
              <h4 style="margin-bottom: 10px; color:#3b82f6;">Edit Article</h4>
              <form action="core/handleForms.php" method="POST">
                <div style="margin-bottom: 10px;">
                  <input type="text" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                </div>
                <div style="margin-bottom: 10px;">
                  <textarea name="description" rows="5"><?php echo htmlspecialchars($article['content']); ?></textarea>
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                </div>
                <button type="submit" name="editArticleBtn" class="btn btn-primary" style="width:100%;">Save Changes</button>
              </form>
            </div>
            <button class="edit-toggle">Edit Article</button>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align:center;color:#9ca3af;">You have not submitted any articles yet.</p>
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
  });
</script>

</body>
</html>
