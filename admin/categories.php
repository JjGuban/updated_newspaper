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

<style>
  body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to bottom, #0d1117, #1a1f25);
    color: #f1f1f1;
  }

  h2 {
    font-size: 2rem;
    font-weight: 600;
    color: #4dabf7; /* light blue accent */
    text-align: center;
    margin-bottom: 2.5rem;
  }

  .form-wrapper {
    margin-bottom: 2rem;
  }

  .form-wrapper form {
    display: flex;
    gap: 1rem;
  }

  .form-wrapper input[type="text"] {
    flex: 1;
    padding: 0.75rem 1rem;
    border: 1px solid #2c2f33;
    border-radius: 8px;
    background: #111418;
    color: #fff;
    font-size: 1rem;
  }

  .form-wrapper input[type="text"]::placeholder {
    color: #888;
  }

  .form-wrapper button {
    background: #2563eb;
    color: #fff;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
  }

  .form-wrapper button:hover {
    background: #1e40af;
  }

  .categories {
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }

  .category-card {
    background: #161b22;
    border: 1px solid #2c2f33;
    border-radius: 12px;
    padding: 1rem 1.25rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: transform 0.2s, box-shadow 0.2s;
  }

  .category-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.3);
  }

  .category-card h3 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #4dabf7;
    margin: 0;
  }

  .category-card button {
    background: none;
    border: none;
    color: #ef4444;
    font-weight: 500;
    cursor: pointer;
    transition: color 0.2s;
  }

  .category-card button:hover {
    color: #dc2626;
    text-decoration: underline;
  }

  footer {
    background: #0d1117;
    color: #aaa;
    text-align: center;
    padding: 1rem;
    margin-top: 3rem;
    border-top: 1px solid #2c2f33;
  }
</style>

<div class="max-w-4xl mx-auto" style="max-width: 900px; margin: auto; padding: 2rem;">
  <h2>Categories</h2>

  <div class="form-wrapper">
    <form action="core/handleForms.php" method="POST">
      <input type="text" name="category_name" placeholder="Enter category name">
      <button type="submit" name="addCategoryBtn">Add Category</button>
    </form>
  </div>

  <div class="categories">
    <?php 
      $categoryObj = new Category();
      $categories = $categoryObj->getCategories(); 
    ?>
    <?php if (!empty($categories)):
      foreach ($categories as $category):
    ?>
        <div class="category-card">
          <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
          <form action="core/handleForms.php" method="POST">
            <input type="hidden" name="category_id" value="<?php echo $category['category_id']; ?>">
            <button type="submit" name="deleteCategoryBtn">Delete</button>
          </form>
        </div>
    <?php 
      endforeach;
    else: 
    ?>
      <p style="text-align: center; color: #777;">No categories found.</p>
    <?php endif; ?>
  </div>
</div>

</main>
<footer>
  <p>&copy; <?php echo date("Y"); ?> School Publication. All Rights Reserved.</p>
</footer>

</body>
</html>
