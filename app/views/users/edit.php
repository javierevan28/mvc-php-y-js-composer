<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuario</title>
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
<header class="header">
    <div class="container">
        <div class="header-content">
            <div>
                <div class="logo">
                    Mi<span>CRUD</span>
                </div>
                <div class="subtitle">
                    Sistema de usuarios
                </div>
            </div>
        </div>
    </div>
</header>

<main class="container">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">
                    Editar usuario
                </div>
                <div class="card-description">
                    Modifica la información del usuario
                </div>
            </div>
        </div>

        <div class="form-container">
            <form method="POST" action="/?action=edit&id=<?= $user['id'] ?>" class="user-form" novalidate>

                <div class="form-message"></div>

                <div class="form-group">
                    <label for="name">Nombre</label>
                    <input type="text" id="name" name="name" class="form-input" value="<?= htmlspecialchars($user['name']) ?>" required>
                    <span class="field-error"></span>
                </div>
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" class="form-input" value="<?= htmlspecialchars($user['email']) ?>" required>
                    <span class="field-error"></span>
                </div>
                <div class="form-group">
                    <label for="age">Edad</label>
                    <input type="number" id="age" name="age" class="form-input" value="<?= htmlspecialchars($user['age']) ?>" min="1" max="120" required>
                    <span class="field-error"></span>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Actualizar usuario
                    </button>
                    <a href="/" class="btn btn-edit">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</main>

<footer class="footer">
    <div class="container">
        CRUD PHP + PDO + MySQL + Docker
    </div>
</footer>
<script type="module" src="/js/app.js"></script>
</body>
</html>