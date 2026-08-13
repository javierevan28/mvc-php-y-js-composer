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
            <a href="/?action=crear" class="btn btn-primary" >+ Nuevo usuario</a>
        </div>

        <?php if (empty($usuarios)): ?>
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
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td data-label="ID">
                                #<?= $usuario['id'] ?>
                            </td>
                            <td data-label="Usuario">
                                <div class="user-name">
                                    <?= htmlspecialchars(
                                        $usuario['nombre']
                                    ) ?>
                                </div>
                            </td>
                            <td data-label="Correo">
                                <div class="user-email">
                                    <?= htmlspecialchars(
                                        $usuario['correo']
                                    ) ?>
                                </div>
                            </td>
                            <td data-label="Edad">
                                <?= $usuario['edad'] ?> años
                            </td>
                            <td data-label="Estado">
                                <span class="badge">
                                    Activo
                                </span>
                            </td>
                            <td data-label="Acciones">
                                <div class="actions">
                                    <a href="/?action=editar&id=<?= $usuario['id'] ?>" class="btn btn-edit">
                                        Editar
                                    </a>
                                    <a href="/?action=eliminar&id=<?= $usuario['id'] ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar este usuario?')">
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
</body>
</html>