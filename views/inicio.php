<section class="hero">
    <div class="hero-content">
        <div class="hero-title">
            <img src="assets/img/trofeo-mundial.svg" alt="Trofeo mundial">
            <h1>Archivo de Mundiales</h1>
        </div>
        <p>
            Un recorrido por ediciones históricas, campeones y selecciones protagonistas
            de la Copa Mundial.
        </p>
        <a class="button" href="index.php?seccion=mundiales&anio=2022">Explorar mundiales</a>
    </div>
    <div class="hero-poster" aria-hidden="true">
        <span class="poster-label">1930 - 2022</span>
        <span class="poster-cup"></span>
        <span class="poster-line">Finales</span>
        <span class="poster-line">Campeones</span>
        <span class="poster-line">Selecciones</span>
    </div>
</section>

<section class="section">
    <h2>Ediciones destacadas</h2>
    <div class="card-grid">
        <?php foreach ($mundialesDestacados as $edition): ?>
            <article class="card">
                <?php if (!empty($edition['imagen'])): ?>
                    <img class="card-image" src="<?php echo htmlspecialchars($edition['imagen']); ?>" alt="Campeón del Mundial <?php echo htmlspecialchars($edition['anio']); ?>">
                <?php endif; ?>
                <span class="stat"><?php echo htmlspecialchars($edition['anio']); ?></span>
                <h3><?php echo htmlspecialchars($edition['sede']); ?></h3>
                <p><?php echo htmlspecialchars($edition['descripcion']); ?></p>
                <a href="index.php?seccion=mundiales&anio=<?php echo urlencode($edition['anio']); ?>">Ver edición</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <h2>Selecciones para consultar</h2>
    <div class="team-strip">
        <?php foreach ($selecciones as $key => $team): ?>
            <a href="index.php?seccion=selecciones&pais=<?php echo urlencode($key); ?>">
                <?php echo htmlspecialchars($team['nombre']); ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
