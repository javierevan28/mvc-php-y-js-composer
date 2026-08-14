<?php

namespace App\Models;

class Validator
{
    // Guarda los errores encontrados, uno por campo
    private array $errors = [];

    // Valida los 3 campos del formulario de usuario y regresa true/false
    public function validateUser(string $name, string $email, int $age): bool
    {
        $this->errors = [];

        if (trim($name) === '') {
            $this->errors['name'] = 'El nombre es requerido';
        }

        if (trim($email) === '') {
            $this->errors['email'] = 'El correo es requerido';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'El correo no es válido';
        }

        if ($age <= 0 || $age > 120) {
            $this->errors['age'] = 'La edad debe ser entre 1 y 120';
        }

        return empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    // Útil para mostrar todos los errores juntos en un die() o mensaje general
    public function getFirstError(): ?string
    {
        return $this->errors === [] ? null : reset($this->errors);
    }
}