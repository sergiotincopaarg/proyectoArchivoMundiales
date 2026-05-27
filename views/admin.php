<section class="page-title">
    <h1>Gestionar información de mundiales</h1>
    <p>Desde esta sección se crean, editan y eliminan ediciones de los mundiales.</p>
</section>

<?php if ($message !== ''): ?>
    <p class="message success">
        <?php
        $messages = [
            'creado' => 'La edición fue agregada correctamente.',
            'actualizado' => 'La edición fue actualizada correctamente.',
            'eliminado' => 'La edición fue eliminada correctamente.',
        ];
        echo htmlspecialchars($messages[$message] ?? 'Operación realizada.');
        ?>
    </p>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <p class="message error">Revise los datos ingresados e intente nuevamente.</p>
<?php endif; ?>

<section class="admin-grid">
    <article class="admin-panel">
        <h2><?php echo $mundialEditar === null ? 'Agregar edición' : 'Editar edición'; ?></h2>
        <form method="POST" action="index.php?seccion=<?php echo $mundialEditar === null ? 'guardar-mundial' : 'actualizar-mundial'; ?>" class="admin-form">
            <?php if ($mundialEditar !== null): ?>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $mundialEditar['id']); ?>">
            <?php endif; ?>

            <label>
                Año
                <input type="number" name="anio" min="1930" max="2099" value="<?php echo htmlspecialchars($mundialEditar['anio'] ?? ''); ?>" required>
            </label>

            <label>
                Sede
                <input type="text" name="sede" value="<?php echo htmlspecialchars($mundialEditar['sede'] ?? ''); ?>" required>
            </label>

            <label>
                Campeón
                <input type="text" name="campeon" value="<?php echo htmlspecialchars($mundialEditar['campeon'] ?? ''); ?>" required>
            </label>

            <label>
                Subcampeón
                <input type="text" name="subcampeon" value="<?php echo htmlspecialchars($mundialEditar['subcampeon'] ?? ''); ?>" required>
            </label>

            <label>
                Resultado decisivo
                <input type="text" name="resultado_final" value="<?php echo htmlspecialchars($mundialEditar['resultado_final'] ?? ''); ?>" required>
            </label>

            <label>
                Descripción
                <textarea name="descripcion" rows="5" required><?php echo htmlspecialchars($mundialEditar['descripcion'] ?? ''); ?></textarea>
            </label>

            <label class="check-row">
                <input type="checkbox" name="destacado" value="1" <?php echo isset($mundialEditar['destacado']) && (int) $mundialEditar['destacado'] === 1 ? 'checked' : ''; ?>>
                Mostrar en inicio
            </label>

            <div class="form-actions">
                <button type="submit"><?php echo $mundialEditar === null ? 'Guardar' : 'Actualizar'; ?></button>
                <?php if ($mundialEditar !== null): ?>
                    <a class="button secondary" href="index.php?seccion=admin">Cancelar</a>
                <?php endif; ?>
            </div>
        </form>
    </article>

    <article class="admin-panel">
        <h2>Ediciones cargadas</h2>
        <div class="admin-list">
            <?php foreach ($mundiales as $edition): ?>
                <div class="admin-row">
                    <div>
                        <strong><?php echo htmlspecialchars($edition['anio']); ?> - <?php echo htmlspecialchars($edition['sede']); ?></strong>
                        <span><?php echo htmlspecialchars($edition['campeon']); ?> campeón</span>
                    </div>
                    <div class="admin-actions">
                        <a href="index.php?seccion=admin&editar=<?php echo urlencode((string) $edition['id']); ?>">Editar</a>
                        <form method="POST" action="index.php?seccion=eliminar-mundial">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $edition['id']); ?>">
                            <button type="submit" class="danger">Eliminar</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </article>
</section>
