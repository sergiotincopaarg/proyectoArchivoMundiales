<section class="page-title">
    <h1>LOGIN</h1>
    <p>Ingrese con usuario admin y password admin para modificar los datos de mundiales.</p>
</section>

<section class="auth-card">
    <?php if ($error !== ''): ?>
        <p class="message error">Los datos ingresados no son correctos.</p>
    <?php endif; ?>

    <form method="POST" action="index.php?seccion=autenticar" class="admin-form">
        <label>
            Usuario
            <input type="text" name="usuario" required>
        </label>

        <label>
            Password
            <input type="password" name="clave" required>
        </label>

        <button type="submit">Ingresar</button>
    </form>
</section>
