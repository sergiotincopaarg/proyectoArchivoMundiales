<section class="page-title">
    <h1>Ranking de campeones</h1>
    <p>Puedes ver el ranking de las selecciones más exitosas en la historia del fútbol.</p>
</section>

<section class="ranking-list">
    <?php $position = 1; ?>
    <?php foreach ($ranking as $country => $team): ?>
        <article class="ranking-row">
            <span class="position">#<?php echo $position; ?></span>
            <?php if (!empty($team['escudo'])): ?>
                <img class="ranking-logo" src="<?php echo htmlspecialchars($team['escudo']); ?>" alt="Escudo de <?php echo htmlspecialchars($team['nombre']); ?>">
            <?php endif; ?>
            <div>
                <h2><?php echo htmlspecialchars($team['nombre']); ?></h2>
                <p><?php echo htmlspecialchars($team['anios_campeon']); ?></p>
            </div>
            <strong class="title-count"><?php echo htmlspecialchars((string) $team['titulos']); ?> títulos</strong>
            <a href="index.php?seccion=selecciones&pais=<?php echo urlencode($country); ?>">Ver selección</a>
        </article>
        <?php $position++; ?>
    <?php endforeach; ?>
</section>
