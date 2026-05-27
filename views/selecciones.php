<section class="page-title">
    <h1>Selecciones destacadas</h1>
    <p>Puedes obtener información detallada sobre cada selección seleccionando su nombre.</p>
</section>

<section class="tabs">
    <?php foreach ($selecciones as $country => $team): ?>
        <a class="<?php echo $paisSeleccionado === $country ? 'selected' : ''; ?>" href="index.php?seccion=selecciones&pais=<?php echo urlencode($country); ?>">
            <?php echo htmlspecialchars($team['nombre']); ?>
        </a>
    <?php endforeach; ?>
</section>

<section class="detail-panel team-profile">
    <div class="team-intro">
        <?php if (!empty($seleccionElegida['escudo'])): ?>
            <img class="team-logo" src="<?php echo htmlspecialchars($seleccionElegida['escudo']); ?>" alt="Escudo de <?php echo htmlspecialchars($seleccionElegida['nombre']); ?>">
        <?php endif; ?>
        <div>
            <span class="stat"><?php echo htmlspecialchars((string) $seleccionElegida['titulos']); ?> títulos</span>
            <h2><?php echo htmlspecialchars($seleccionElegida['nombre']); ?></h2>
            <p><?php echo htmlspecialchars($seleccionElegida['resumen']); ?></p>
        </div>
    </div>
    <dl>
        <div>
            <dt>Finales jugadas</dt>
            <dd><?php echo htmlspecialchars((string) $seleccionElegida['finales']); ?></dd>
        </div>
        <div>
            <dt>Años campeón</dt>
            <dd><?php echo htmlspecialchars($seleccionElegida['anios_campeon']); ?></dd>
        </div>
        <div>
            <dt>Figuras</dt>
            <dd><?php echo htmlspecialchars($seleccionElegida['figuras']); ?></dd>
        </div>
    </dl>
</section>
