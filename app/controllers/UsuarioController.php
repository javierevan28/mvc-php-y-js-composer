<?php

require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController
{
    private Usuario $usuario;

    public function __construct()
    {
        $this->usuario = new Usuario();
    }

    public function index(): void
    {
        $usuarios = $this->usuario->obtenerTodos();

        require __DIR__ . '/../views/usuarios/index.php';
    }

    public function crear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre = trim($_POST['nombre'] ?? '');
            $correo = trim($_POST['correo'] ?? '');
            $edad = (int) ($_POST['edad'] ?? 0);

            if ($nombre === '' || $correo === '' || $edad <= 0) {
                die('Datos inválidos');
            }

            $resultado = $this->usuario->crear(
                $nombre,
                $correo,
                $edad
            );

            if (!$resultado) {
                die('No se pudo crear el usuario');
            }

            header('Location: /');
            exit;
        }

        require __DIR__ . '/../views/usuarios/create.php';
    }

    public function editar(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            header('Location: /');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre = trim($_POST['nombre'] ?? '');
            $correo = trim($_POST['correo'] ?? '');
            $edad = (int) ($_POST['edad'] ?? 0);

            if ($nombre === '' || $correo === '' || $edad <= 0) {
                die('Datos inválidos');
            }

            $resultado = $this->usuario->actualizar(
                $id,
                $nombre,
                $correo,
                $edad
            );

            if (!$resultado) {
                die('No se pudo actualizar el usuario');
            }

            header('Location: /');
            exit;
        }

        $usuario = $this->usuario->obtenerPorId($id);

        if (!$usuario) {
            die('Usuario no encontrado');
        }

        require __DIR__ . '/../views/usuarios/edit.php';
    }

    public function eliminar(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id > 0) {
            $this->usuario->eliminar($id);
        }

        header('Location: /');
        exit;
    }
}