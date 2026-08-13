<?php

require_once __DIR__ . '/../config/database.php';

class Usuario
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function obtenerTodos(): array
    {
        $sql = "SELECT * FROM usuarios ORDER BY id DESC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): ?array
    {
        $sql = "SELECT * FROM usuarios WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        return $usuario ?: null;
    }

    public function crear(
        string $nombre,
        string $correo,
        int $edad
    ): bool {

        $sql = "
            INSERT INTO usuarios
            (nombre, correo, edad)
            VALUES (?, ?, ?)
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $nombre,
            $correo,
            $edad
        ]);
    }

    public function actualizar(
        int $id,
        string $nombre,
        string $correo,
        int $edad
    ): bool {

        $sql = "
            UPDATE usuarios
            SET nombre = ?, correo = ?, edad = ?
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $nombre,
            $correo,
            $edad,
            $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM usuarios WHERE id = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$id]);
    }
}