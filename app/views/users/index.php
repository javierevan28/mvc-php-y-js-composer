<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios | PHP MVC</title>
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
<header class="header">
    <div class="container header-content">
        <div>
            <div class="logo">PHP<span>MVC</span></div>
            <div class="subtitle">
                Sistema de gestión de usuarios
            </div>
        </div>
    </div>
</header>

<main class="container">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Usuarios</div>
                <div class="card-description">
                    Administra los usuarios registrados
                </div>
            </div>
            <a href="/?action=create" class="btn btn-primary">+ Nuevo usuario</a>
        </div>

        <?php if (empty($users)): ?>
            <div class="empty">
                No hay usuarios registrados.
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Correo</th>
                            <th>Edad</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td data-label="ID">
                                #<?= $user['id'] ?>
                            </td>
                            <td data-label="Usuario">
                                <div class="user-name">
                                    <?= htmlspecialchars($user['name']) ?>
                                </div>
                            </td>
                            <td data-label="Correo">
                                <div class="user-email">
                                    <?= htmlspecialchars($user['email']) ?>
                                </div>
                            </td>
                            <td data-label="Edad">
                                <?= $user['age'] ?> años
                            </td>
                            <td data-label="Estado">
                                <span class="badge">
                                    Activo
                                </span>
                            </td>
                            <td data-label="Acciones">
                                <div class="actions">
                                    <a href="/?action=edit&id=<?= $user['id'] ?>" class="btn btn-edit">
                                        Editar
                                    </a>
                                    <!-- Sin onclick inline: la confirmación se hará con JS externo (paso 3) -->
                                    <a href="/?action=delete&id=<?= $user['id'] ?>" class="btn btn-danger btn-delete">
                                        Eliminar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <footer class="footer">
        PHP + PDO + MVC + MySQL + Docker
    </footer>
</main>
<script type="module" src="/js/app.js"></script>
</body>
</html>