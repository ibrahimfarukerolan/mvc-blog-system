<?php

require_once __DIR__ . '/../../core/Model.php';

class Category extends Model
{
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM categories ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($name, $slug)
    {
        $stmt = $this->db->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
        return $stmt->execute([$name, $slug]);
    }

    public function update($id, $name, $slug)
    {
        $stmt = $this->db->prepare("UPDATE categories SET name = ?, slug = ? WHERE id = ?");
        return $stmt->execute([$name, $slug, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function hasPosts($id)
{
    $stmt = $this->db->prepare("
        SELECT COUNT(*) 
        FROM posts
        WHERE category_id = ?
    ");

    $stmt->execute([$id]);

    return $stmt->fetchColumn() > 0;
}
}