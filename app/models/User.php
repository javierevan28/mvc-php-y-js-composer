<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    // Get all users, newest first
    public function getAll(): array
    {
        $sql = "SELECT id, nombre AS name, correo AS email, edad AS age
                FROM usuarios
                ORDER BY id DESC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get a single user by id
    public function getById(int $id): ?array
    {
        $sql = "SELECT id, nombre AS name, correo AS email, edad AS age
                FROM usuarios
                WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    // Create a new user
    public function create(string $name, string $email, int $age): bool
    {
        $sql = "
            INSERT INTO usuarios
            (nombre, correo, edad)
            VALUES (?, ?, ?)
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $name,
            $email,
            $age
        ]);
    }

    // Update an existing user
    public function update(int $id, string $name, string $email, int $age): bool
    {
        $sql = "
            UPDATE usuarios
            SET nombre = ?, correo = ?, edad = ?
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $name,
            $email,
            $age,
            $id
        ]);
    }

    // Delete a user
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM usuarios WHERE id = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$id]);
    }
}