<?php

require_once __DIR__ . '/../../core/Model.php';

class Comment extends Model
{
    public function getByPostId($post_id)
    {
        $stmt = $this->db->prepare("
            SELECT comments.*, users.username
            FROM comments
            JOIN users ON comments.user_id = users.id
            WHERE comments.post_id = ?
            ORDER BY comments.created_at DESC
        ");

        $stmt->execute([$post_id]);
        return $stmt->fetchAll();
    }

    public function create($post_id, $user_id, $content)
    {
        $stmt = $this->db->prepare("
            INSERT INTO comments (post_id, user_id, content)
            VALUES (?, ?, ?)
        ");

        return $stmt->execute([$post_id, $user_id, $content]);
    }
}