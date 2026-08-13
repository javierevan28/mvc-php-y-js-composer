<?php

require_once __DIR__ . '/../models/User.php';

class UserController
{
    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    // Show the users list
    public function index(): void
    {
        $users = $this->user->getAll();

        require __DIR__ . '/../views/users/index.php';
    }

    // Handle the create-user form
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $age = (int) ($_POST['age'] ?? 0);

            if ($name === '' || $email === '' || $age <= 0) {
                die('Invalid data');
            }

            $result = $this->user->create($name, $email, $age);

            if (!$result) {
                die('Could not create the user');
            }

            header('Location: /');
            exit;
        }

        require __DIR__ . '/../views/users/create.php';
    }

    // Handle the edit-user form
    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            header('Location: /');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $age = (int) ($_POST['age'] ?? 0);

            if ($name === '' || $email === '' || $age <= 0) {
                die('Invalid data');
            }

            $result = $this->user->update($id, $name, $email, $age);

            if (!$result) {
                die('Could not update the user');
            }

            header('Location: /');
            exit;
        }

        $user = $this->user->getById($id);

        if (!$user) {
            die('User not found');
        }

        require __DIR__ . '/../views/users/edit.php';
    }

    // Delete a user
    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id > 0) {
            $this->user->delete($id);
        }

        header('Location: /');
        exit;
    }
}