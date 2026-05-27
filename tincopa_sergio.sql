CREATE DATABASE IF NOT EXISTS `tincopa_sergio` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `tincopa_sergio`;

DROP TABLE IF EXISTS `usuarios`;
DROP TABLE IF EXISTS `selecciones`;
DROP TABLE IF EXISTS `mundiales`;

--En caso de error al importar el script se debe crear la BD manualmente y luego ejecutar el script sin la parte de creación de la BD. (lineas anteriores)

CREATE TABLE `usuarios` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `usuario` VARCHAR(50) NOT NULL UNIQUE,
    `clave` VARCHAR(255) NOT NULL,
    `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mundiales` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `anio` VARCHAR(4) NOT NULL UNIQUE,
    `sede` VARCHAR(120) NOT NULL,
    `campeon` VARCHAR(120) NOT NULL,
    `subcampeon` VARCHAR(120) NOT NULL,
    `resultado_final` VARCHAR(160) NOT NULL,
    `descripcion` TEXT NOT NULL,
    `imagen` VARCHAR(160) NOT NULL DEFAULT '',
    `destacado` TINYINT(1) NOT NULL DEFAULT 0,
    `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `selecciones` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `codigo` VARCHAR(80) NOT NULL UNIQUE,
    `nombre` VARCHAR(120) NOT NULL,
    `escudo` VARCHAR(160) NOT NULL DEFAULT '',
    `titulos` INT UNSIGNED NOT NULL DEFAULT 0,
    `finales` INT UNSIGNED NOT NULL DEFAULT 0,
    `anios_campeon` VARCHAR(160) NOT NULL,
    `figuras` VARCHAR(255) NOT NULL,
    `resumen` TEXT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `usuarios` (`usuario`, `clave`) VALUES
('admin', '$2y$10$kRPOSWtJmjKKnhfLemgBMOlVB1Te/erE3PwnqXDaagKfKrF7IsJv6');

INSERT INTO `mundiales` (`anio`, `sede`, `campeon`, `subcampeon`, `resultado_final`, `descripcion`, `imagen`, `destacado`) VALUES
('1930', 'Uruguay', 'Uruguay', 'Argentina', 'Uruguay 4 - 2 Argentina', 'Fue la primera Copa Mundial de la FIFA y se disputó con 13 selecciones.', 'assets/img/campeones/campeon1930.jpg', 0),
('1950', 'Brasil', 'Uruguay', 'Brasil', 'Uruguay 2 - 1 Brasil', 'El partido decisivo en el Maracaná quedó en la historia como el Maracanazo.', 'assets/img/campeones/campeon1950.jpg', 0),
('1970', 'México', 'Brasil', 'Italia', 'Brasil 4 - 1 Italia', 'Brasil consiguió su tercer título mundial con un equipo considerado uno de los mejores de la historia.', 'assets/img/campeones/campeon1970.webp', 0),
('1978', 'Argentina', 'Argentina', 'Países Bajos', 'Argentina 3 - 1 Países Bajos', 'Argentina consiguió su primer título mundial como local.', 'assets/img/campeones/campeon1978.jpg', 0),
('1982', 'España', 'Italia', 'Alemania Federal', 'Italia 3 - 1 Alemania Federal', 'Italia levantó su tercer título mundial en una edición recordada por grandes partidos y figuras.', 'assets/img/campeones/campeon1982.jpg', 0),
('1986', 'México', 'Argentina', 'Alemania Federal', 'Argentina 3 - 2 Alemania Federal', 'Diego Maradona fue la figura central de una edición inolvidable.', 'assets/img/campeones/campeon1986.jpg', 1),
('1990', 'Italia', 'Alemania Federal', 'Argentina', 'Alemania Federal 1 - 0 Argentina', 'Alemania Federal se consagró campeona en una final muy cerrada frente a Argentina.', 'assets/img/campeones/campeon1990.jpg', 0),
('1994', 'Estados Unidos', 'Brasil', 'Italia', 'Brasil 0 - 0 Italia (3 - 2 en penales)', 'Brasil obtuvo su cuarto Mundial tras una final definida por penales.', 'assets/img/campeones/campeon1994.jpg', 0),
('1998', 'Francia', 'Francia', 'Brasil', 'Francia 3 - 0 Brasil', 'Francia levantó su primer Mundial jugando en casa.', 'assets/img/campeones/campeon1998.jpg', 0),
('2002', 'Corea del Sur y Japón', 'Brasil', 'Alemania', 'Brasil 2 - 0 Alemania', 'Brasil logró su quinto título con Ronaldo como goleador del torneo.', 'assets/img/campeones/campeon2002.jpg', 1),
('2006', 'Alemania', 'Italia', 'Francia', 'Italia 1 - 1 Francia (5 - 3 en penales)', 'Italia consiguió su cuarto título mundial después de vencer a Francia en la definición por penales.', 'assets/img/campeones/campeon2006.jpg', 0),
('2010', 'Sudáfrica', 'España', 'Países Bajos', 'España 1 - 0 Países Bajos', 'España ganó su primer Mundial con gol de Andrés Iniesta en tiempo suplementario.', 'assets/img/campeones/campeon2010.jpg', 0),
('2014', 'Brasil', 'Alemania', 'Argentina', 'Alemania 1 - 0 Argentina', 'Alemania consiguió su cuarto título en una final definida en el alargue.', 'assets/img/campeones/campeon2014.jpg', 0),
('2018', 'Rusia', 'Francia', 'Croacia', 'Francia 4 - 2 Croacia', 'Francia obtuvo su segundo campeonato mundial.', 'assets/img/campeones/campeon2018.jpg', 0),
('2022', 'Qatar', 'Argentina', 'Francia', 'Argentina 3 - 3 Francia (4 - 2 en penales)', 'Argentina ganó su tercera estrella en una de las finales más emocionantes.', 'assets/img/campeones/campeon2022.jpg', 1);

INSERT INTO `selecciones` (`codigo`, `nombre`, `escudo`, `titulos`, `finales`, `anios_campeon`, `figuras`, `resumen`) VALUES
('argentina', 'Argentina', 'assets/img/selecciones/argentina.svg', 3, 6, '1978, 1986, 2022', 'Mario Kempes, Diego Maradona, Lionel Messi', 'Una selección histórica, reconocida por sus grandes talentos ofensivos y finales memorables.'),
('brasil', 'Brasil', 'assets/img/selecciones/brasil.png', 5, 7, '1958, 1962, 1970, 1994, 2002', 'Pelé, Ronaldo, Ronaldinho', 'Es la selección con más Copas del Mundo y un símbolo del fútbol creativo.'),
('alemania', 'Alemania', 'assets/img/selecciones/alemania.png', 4, 8, '1954, 1974, 1990, 2014', 'Franz Beckenbauer, Miroslav Klose, Philipp Lahm', 'Una potencia mundialista marcada por su regularidad competitiva.'),
('italia', 'Italia', 'assets/img/selecciones/italia.png', 4, 6, '1934, 1938, 1982, 2006', 'Paolo Rossi, Roberto Baggio, Fabio Cannavaro', 'Una de las selecciones más ganadoras, asociada con orden táctico y grandes defensores.'),
('francia', 'Francia', 'assets/img/selecciones/francia.png', 2, 4, '1998, 2018', 'Zinedine Zidane, Thierry Henry, Kylian Mbappé', 'Una selección moderna y protagonista frecuente desde fines de los años noventa.'),
('uruguay', 'Uruguay', 'assets/img/selecciones/uruguay.png', 2, 2, '1930, 1950', 'Obdulio Varela, Juan Alberto Schiaffino, Diego Forlán', 'Un país pequeño con una enorme tradición mundialista y dos conquistas históricas.');
