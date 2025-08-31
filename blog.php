<?php

class Blog
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Create post
    public function create($title, $content, $image)
    {
        $sql = "INSERT INTO posts (title, content, image) 
                VALUES (:title, :content, :image)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':title' => $title,
            ':content' => $content,
            ':image' => $image
        ]);
    }

    // Get all posts
    public function GetAllPost()
    {
        $sql = "SELECT * FROM posts ORDER BY created_at DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get single post by ID
    public function getById($id)
    {
        $sql = "SELECT * FROM posts WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Delete post
    public function delete($id)
    {
        $sql = "DELETE FROM posts WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Update post
    public function update($id, $title, $content, $image = null)
    {
        if ($image) {
            // If new image is provided
            $sql = "UPDATE posts 
                    SET title = :title, content = :content, image = :image 
                    WHERE id = :id";
            $params = [
                ':id' => $id,
                ':title' => $title,
                ':content' => $content,
                ':image' => $image
            ];
        } else {
            // Keep old image if not replaced
            $sql = "UPDATE posts 
                    SET title = :title, content = :content 
                    WHERE id = :id";
            $params = [
                ':id' => $id,
                ':title' => $title,
                ':content' => $content
            ];
        }

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }
}
