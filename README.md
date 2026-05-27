# Archivo de Mundiales

Aplicación web desarrollada en PHP nativo orientado a objetos, usando el patrón MVC y conexión a base de datos MySQL mediante MySQLi.

## Tema

El sitio funciona como un archivo histórico de datos importantes de la Copa Mundial. Permite consultar la mayoría de ediciones, selecciones destacadas y ranking de campeones por orden de mayor cantidad de veces ganadas. También incluye un panel administrador para modificar datos almacenados en MySQL, aqui se puede acceder con las credenciales indicadas en el enunciado del proyecto.

## Secciones

- Inicio: presenta el tema del proyecto y las ediciones destacadas.
- Mundiales: muestra información de cada Mundial, a excepción de algunas ediciones, usando la variable "anio" en el GET. Cada edición tiene el año como su id de búsqueda.
- Top Selecciones: muestra información de cada selección destacada usando la variable "pais" en el GET.
- Ranking: muestra el ranking de campeones usando la variable "tipo" en el GET.
- Login/Admin: permite gestionar la información de las ediciones de Mundiales en la base de datos MYSQL (admin/admin).
- 404: se muestra cuando la sección o dato solicitado no existe.

## Herramientas utilizadas

- PHP nativo orientado a objetos.
- Patrón MVC.
- MySQLi para la conexión y las consultas con MySQL.
- Sentencias preparadas con MySQLi para operaciones con datos externos.
- JSON y XML como formatos de intercambio de datos.
- AJAX con "XMLHttpRequest" para consultar datos sin recargar la página.
- HTML y CSS.
- Manejo de sesiones de PHP para acceso administrador y cierre de sesión.

## Estructura principal
- "index.php": punto de entrada y enrutador mediante el parametro de sección.
- "config/conexion.ejemplo.php": archivo de ejemplo para crear la conexión a la base de datos.
- "config/conexion.php": configuración real de conexión a la base de datos. Este archivo no se sube a GitHub porque contiene datos privados del hosting.
- "controllers/PageController.php": controlador principal.
- "models/MundialModel.php": consultas y operaciones sobre mundiales y selecciones.
- "models/UsuarioModel.php": validación del usuario administrador.
- "views/": vistas del sitio.
  - "views/layout/header.php": encabezado general del sitio, incluye el menú de navegación, el nombre del proyecto y la imagen del trofeo.
  - "views/layout/footer.php": pie de página compartido por todas las secciones.
  - "views/inicio.php": página inicial del sitio, presenta el nombre del proyecto, las ediciones destacadas y accesos a selecciones.
  - "views/mundiales.php": vista de ediciones históricas, permite cambiar de Mundial por año mediante GET y muestra datos, resultado, campeón, subcampeón, imagen y buscador.
  - "views/selecciones.php": vista de Top Selecciones, permite consultar una selección por país mediante GET y muestra escudo, títulos, finales, años campeón y figuras.
  - "views/ranking.php": vista del ranking de campeones, ordena las selecciones por cantidad de títulos y permite ir al detalle de cada selección.
  - "views/login.php": formulario de ingreso al panel privado con usuario y password.
  - "views/admin.php": panel administrador para agregar, editar y eliminar ediciones guardadas en la base de datos.
  - "views/404.php": página de error que se muestra cuando la sección o el dato solicitado no existe.
- "assets/css/styles.css": estilos.
- "assets/js/search.js": búsqueda dinámica de mundiales.
- "assets/img/campeones/": fotos utilizadas en la sección Mundiales.
- "assets/img/selecciones/": escudos utilizados en la sección Selecciones y Ranking.
- "tincopa_sergio.sql": archivo SQL de la base de datos.

## Funcionalidades implementadas
- MySQL: el login, alta, modificación, baja y búsqueda usan sentencias preparadas con MySQLi.
- JSON: se utiliza para el buscador dinámico.
- XML: se genera desde el controlador como recurso técnico protegido, no visible en la navegación pública.
- AJAX: en la sección Mundiales hay un buscador que consulta datos sin recargar la página mediante "XMLHttpRequest".

## Base de datos
El script de base de datos se encuentra en:

- tincopa_sergio.sql

Tablas incluidas:

- "usuarios": tabla de usuarios.
- "mundiales": tabla de ediciones de Mundiales.
- "selecciones": tablas de selecciones destacadas y con mas mundiales ganados.

Usuario de acceso:

- usuario: admin
- password: admin

## Configuración local
En caso de querer ejecutar el código en un equipo local, descargar el código y seguir los siguientes pasos:

1. Copiar la carpeta del proyecto dentro de "htdocs".
2. Iniciar Apache y MySQL desde XAMPP.
3. Importar "tincopa_sergio.sql" desde phpMyAdmin.
4. Copiar "config/conexion.ejemplo.php", renombrarlo como "config/conexion.php" y revisar los datos de conexión.
5. Abrir:
http://localhost/modulo1_unidad2/index.php?seccion=inicio

## Configuración en InfinityFree
Para la instalación del código en un site de infinityfree, descargar el código y seguir los siguientes pasos:

1. Comprimir el contenido de la carpeta en un archivo ".zip" y cargarlo en la carpeta htdocs de infinityfree.
2. Crear una base de datos MySQL desde el panel de InfinityFree.
3. Importar el archivo "tincopa_sergio.sql" desde phpMyAdmin.
4. Copiar "config/conexion.ejemplo.php", renombrarlo como "config/conexion.php" y editarlo con los datos reales del hosting:

$servidor = "sqlXXX.infinityfree.com";
$usuario = "if0_XXXX";
$password = "password_del_panel";
$base_datos = "if0_XXXX_nombrebd";

Si phpMyAdmin no permite ejecutar "CREATE DATABASE", se puede importar el archivo ".sql" dentro de la base creada desde el panel y quitar las primeras lineas "CREATE DATABASE" y "USE".

## URL online
