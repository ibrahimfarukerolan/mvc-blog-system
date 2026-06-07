<?php

require_once __DIR__ . '/../../core/Model.php';

class Post extends Model
{
    public function getAllPublished()
    {
        $stmt = $this->db->prepare("
            SELECT posts.*, users.username, categories.name AS category_name
            FROM posts
            JOIN users ON posts.user_id = users.id
            LEFT JOIN categories ON posts.category_id = categories.id
            WHERE posts.status = 'published'
            ORDER BY posts.created_at DESC
        ");

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT posts.*, users.username, categories.name AS category_name
            FROM posts
            JOIN users ON posts.user_id = users.id
            LEFT JOIN categories ON posts.category_id = categories.id
            WHERE posts.id = ?
        ");

        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(
        $title,
        $slug,
        $content,
        $excerpt,
        $category_id,
        $user_id,
        $status
    ) {
        $stmt = $this->db->prepare("
            INSERT INTO posts
            (title, slug, content, excerpt, category_id, user_id, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $title,
            $slug,
            $content,
            $excerpt,
            $category_id,
            $user_id,
            $status
        ]);
    }

   public function update(
    $id,
    $title,
    $slug,
    $content,
    $excerpt,
    $category_id,
    $status
) {
    $stmt = $this->db->prepare("
        UPDATE posts
        SET
            title = ?,
            slug = ?,
            content = ?,
            excerpt = ?,
            category_id = ?,
            status = ?
        WHERE id = ?
    ");

    return $stmt->execute([
        $title,
        $slug,
        $content,
        $excerpt,
        $category_id,
        $status,
        $id
    ]);
}

    public function delete($id)
    {
        $stmt = $this->db->prepare("
            DELETE FROM posts
            WHERE id = ?
        ");

        return $stmt->execute([$id]);
    }

    public function canModify($post, $user)
    {
        return (
            $user['role'] === 'admin' ||
            $post['user_id'] == $user['id']
        );
    }
}