<section class="page-title">
    <h1>Mundiales históricos</h1>
    <p>Puedes obtener la información de cada edición seleccionando el año correspondiente.</p>
</section>

<section class="tabs">
    <?php foreach ($mundiales as $anio => $edition): ?>
        <a class="<?php echo $anioSeleccionado === $anio ? 'selected' : ''; ?>" href="index.php?seccion=mundiales&anio=<?php echo urlencode($anio); ?>">
            <?php echo htmlspecialchars($anio); ?>
        </a>
    <?php endforeach; ?>
</section>

<section class="detail-panel mundial-detail">
    <div>
        <span class="stat"><?php echo htmlspecialchars($mundialElegido['anio']); ?></span>
        <h2>Mundial de <?php echo htmlspecialchars($mundialElegido['sede']); ?></h2>
        <p><?php echo htmlspecialchars($mundialElegido['descripcion']); ?></p>
        <?php if (!empty($mundialElegido['imagen'])): ?>
            <img class="detail-image" src="<?php echo htmlspecialchars($mundialElegido['imagen']); ?>" alt="Selección campeona del Mundial <?php echo htmlspecialchars($mundialElegido['anio']); ?>">
        <?php endif; ?>
    </div>
    <dl>
        <div>
            <dt>Campeón</dt>
            <dd><?php echo htmlspecialchars($mundialElegido['campeon']); ?></dd>
        </div>
        <div>
            <dt>Subcampeón</dt>
            <dd><?php echo htmlspecialchars($mundialElegido['subcampeon']); ?></dd>
        </div>
        <div>
            <dt>Resultado decisivo</dt>
            <dd><?php echo htmlspecialchars($mundialElegido['resultado_final']); ?></dd>
        </div>
    </dl>
</section>

<section class="data-tools">
    <article class="data-card">
        <h2>Buscar en el archivo</h2>
        <p>Ingrese una palabra clave para encontrar rápidamente una edición por año, sede o campeón.</p>
        <label class="search-label">
            Buscar por año, sede o campeón
            <input type="text" id="search-input" placeholder="Ejemplo: Argentina, 2022, Brasil">
        </label>
        <div id="search-results" class="search-results">
            <p>Escriba una búsqueda para ver resultados.</p>
        </div>
    </article>
</section>
