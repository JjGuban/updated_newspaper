<?php  

require_once 'Database.php';
require_once 'User.php';
/**
 * Class for handling Article-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Article extends Database {
    /**
     * Creates a new article.
     * @param string $title The article title.
     * @param string $content The article content.
     * @param int $author_id The ID of the author.
     * @return int The ID of the newly created article.
     */
    public function createArticle($title, $content, $author_id, $category_id, $image_path = null, $is_active = 0) {
        $sql = "INSERT INTO articles (title, content, author_id, image_path, is_active) VALUES (?, ?, ?, ?, ?)";
        $article_id = $this->executeNonQuery($sql, [$title, $content, $author_id, $image_path, $is_active], true);
        if ($article_id && $category_id) {
            $this->addCategoryToArticle($article_id, $category_id);
        }
        return $article_id;
    }

    public function addCategoryToArticle($article_id, $category_id) {
        $sql = "INSERT INTO article_categories (article_id, category_id) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$article_id, $category_id]);
    }

    /**
     * Retrieves articles from the database.
     * @param int|null $id The article ID to retrieve, or null for all articles.
     * @return array
     */
    public function getArticles($id = null) {
        if ($id) {
            $sql = "SELECT * FROM articles WHERE article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, c.category_name, u.is_admin, u.username FROM articles a
                LEFT JOIN article_categories ac ON a.article_id = ac.article_id
                LEFT JOIN categories c ON ac.category_id = c.category_id
                JOIN school_publication_users u ON 
                a.author_id = u.user_id 
                ORDER BY a.created_at DESC";

        return $this->executeQuery($sql);
    }

    public function getArticlesByCategory($category_id) {
        $sql = "SELECT a.*, c.category_name, u.is_admin, u.username FROM articles a
                LEFT JOIN article_categories ac ON a.article_id = ac.article_id
                LEFT JOIN categories c ON ac.category_id = c.category_id
                JOIN school_publication_users u ON 
                a.author_id = u.user_id 
                WHERE c.category_id = ? ORDER BY a.created_at DESC";
                
        return $this->executeQuery($sql, [$category_id]);
    }

    public function getActiveArticles($id = null) {
        if ($id) {
            $sql = "SELECT * FROM articles WHERE article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, c.category_name, u.is_admin, u.username FROM articles a
                LEFT JOIN article_categories ac ON a.article_id = ac.article_id
                LEFT JOIN categories c ON ac.category_id = c.category_id
                JOIN school_publication_users u ON 
                a.author_id = u.user_id 
                WHERE is_active = 1 ORDER BY a.created_at DESC";
                
        return $this->executeQuery($sql);
    }

    public function getActiveArticlesByCategory($category_id) {
        $sql = "SELECT a.*, c.category_name, u.is_admin, u.username FROM articles a
                LEFT JOIN article_categories ac ON a.article_id = ac.article_id
                LEFT JOIN categories c ON ac.category_id = c.category_id
                JOIN school_publication_users u ON 
                a.author_id = u.user_id 
                WHERE is_active = 1 AND c.category_id = ? ORDER BY a.created_at DESC";
                
        return $this->executeQuery($sql, [$category_id]);
    }


    public function getArticlesByUserID($user_id) {
        $sql = "SELECT a.*, c.category_name, u.is_admin, u.username FROM articles a
                LEFT JOIN article_categories ac ON a.article_id = ac.article_id
                LEFT JOIN categories c ON ac.category_id = c.category_id
                JOIN school_publication_users u ON 
                a.author_id = u.user_id
                WHERE author_id = ? ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Updates an article.
     * @param int $id The article ID to update.
     * @param string $title The new title.
     * @param string $content The new content.
     * @return int The number of affected rows.
     */
    public function updateArticle($id, $title, $content, $category_id) {
        $sql = "UPDATE articles SET title = ?, content = ? WHERE article_id = ?";
        $this->executeNonQuery($sql, [$title, $content, $id]);

        $sql = "DELETE FROM article_categories WHERE article_id = ?";
        $this->executeNonQuery($sql, [$id]);

        if ($category_id) {
            $sql = "INSERT INTO article_categories (article_id, category_id) VALUES (?, ?)";
            return $this->executeNonQuery($sql, [$id, $category_id]);
        }

        return true;
    }
    
    /**
     * Toggles the visibility (is_active status) of an article.
     * This operation is restricted to admin users only.
     * @param int $id The article ID to update.
     * @param bool $is_active The new visibility status.
     * @return int The number of affected rows.
     */
    public function updateArticleVisibility($id, $is_active) {
        $sql = "UPDATE articles SET is_active = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$is_active, $id]);
    }


    /**
     * Deletes an article.
     * @param int $id The article ID to delete.
     * @return int The number of affected rows.
     */
    public function deleteArticle($id) {
        $sql = "DELETE FROM articles WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}
?>