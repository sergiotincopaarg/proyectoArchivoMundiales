<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title ?? 'Mundiales'); ?> | Archivo de Mundiales</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <header class="site-header">
        <nav class="navbar">
            <a class="brand" href="index.php?seccion=inicio">
                <img class="brand-trophy" src="assets/img/trofeo-mundial.svg" alt="">
                <span>Archivo de Mundiales</span>
            </a>
            <ul class="nav-links">
                <li>
                    <a class="<?php echo ($activeSection ?? '') === 'inicio' ? 'active' : ''; ?>" href="index.php?seccion=inicio">Inicio</a>
                </li>
                <li>
                    <a class="<?php echo ($activeSection ?? '') === 'mundiales' ? 'active' : ''; ?>" href="index.php?seccion=mundiales&anio=2022">Mundiales</a>
                </li>
                <li>
                    <a class="<?php echo ($activeSection ?? '') === 'selecciones' ? 'active' : ''; ?>" href="index.php?seccion=selecciones&pais=argentina">Top Selecciones</a>
                </li>
                <li>
                    <a class="<?php echo ($activeSection ?? '') === 'ranking' ? 'active' : ''; ?>" href="index.php?seccion=ranking&tipo=campeones">Ranking</a>
                </li>
                <li>
                    <?php if (isset($_SESSION['user'])): ?>
                        <a class="<?php echo ($activeSection ?? '') === 'admin' ? 'active' : ''; ?>" href="index.php?seccion=admin">Admin</a>
                    <?php else: ?>
                        <a class="<?php echo ($activeSection ?? '') === 'login' ? 'active' : ''; ?>" href="index.php?seccion=login">Login</a>
                    <?php endif; ?>
                </li>
                <?php if (isset($_SESSION['user'])): ?>
                    <li>
                        <a href="index.php?seccion=logout">Salir</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main class="container">
