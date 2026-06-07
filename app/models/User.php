<?php

require_once __DIR__ . '/../../core/Model.php';

class User extends Model
{
    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findByUsername($username)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function create($username, $email, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')"
        );

        return $stmt->execute([$username, $email, $hashedPassword]);
    }

    public function updatePassword($id, $newPassword)
{
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    $stmt = $this->db->prepare("
        UPDATE users
        SET password = ?
        WHERE id = ?
    ");

    return $stmt->execute([$hashedPassword, $id]);
}
}