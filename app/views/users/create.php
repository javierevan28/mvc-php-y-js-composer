<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear usuario</title>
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
                <div class="card-title">Crear usuario</div>
                <div class="card-description">
                    Registra un nuevo usuario en el sistema
                </div>
            </div>
        </div>

        <div class="form-container">
            <!-- Clase "user-form" para que el JS de validación (paso 3) enganche por clase, no por id -->
            <form method="POST" action="/?action=create" class="user-form" novalidate>

                <div class="form-message"></div>

                <div class="form-group">
                    <label for="name">Nombre</label>
                    <input type="text" id="name" name="name" class="form-input" placeholder="Ej. Juan Pérez" required>
                    <span class="field-error"></span>
                </div>
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="ejemplo@correo.com" required>
                    <span class="field-error"></span>
                </div>
                <div class="form-group">
                    <label for="age">Edad</label>
                    <input type="number" id="age" name="age" class="form-input" placeholder="Ej. 25" min="1" max="120" required>
                    <span class="field-error"></span>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar usuario</button>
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