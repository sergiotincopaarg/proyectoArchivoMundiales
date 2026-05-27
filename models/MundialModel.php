<?php

class MundialModel
{
    private $conexion;

    public function __construct()
    {
        include __DIR__ . '/../config/conexion.php';
        $this->conexion = $conexion_db;
    }

    public function obtenerMundiales()
    {
        $consulta_db = mysqli_query($this->conexion, $this->consultaMundiales() . ' ORDER BY anio ASC');
        return $this->agruparPor($this->obtenerTodos($consulta_db), 'anio');
    }

    public function mundialesDestacados()
    {
        $consulta_db = mysqli_query($this->conexion, $this->consultaMundiales() . ' WHERE destacado = 1 ORDER BY anio DESC LIMIT 3');
        return $this->obtenerTodos($consulta_db);
    }

    public function buscarPorAnio($anio)
    {
        $consulta = $this->consultaMundiales() . ' WHERE anio = ? LIMIT 1';
        $stmt = mysqli_prepare($this->conexion, $consulta);

        if (!$stmt) {
            return null;
        }

        mysqli_stmt_bind_param($stmt, 's', $anio);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $edition = $this->obtenerUno($resultado);
        mysqli_stmt_close($stmt);

        return $edition;
    }

    public function buscarPorId($id)
    {
        $consulta = $this->consultaMundiales() . ' WHERE id = ? LIMIT 1';
        $stmt = mysqli_prepare($this->conexion, $consulta);

        if (!$stmt) {
            return null;
        }

        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $edition = $this->obtenerUno($resultado);
        mysqli_stmt_close($stmt);

        return $edition;
    }

    public function obtenerMundialesAdmin()
    {
        $consulta_db = mysqli_query($this->conexion, $this->consultaMundiales() . ' ORDER BY anio DESC');
        return $this->obtenerTodos($consulta_db);
    }

    public function crearMundial($data)
    {
        $anio = $data['anio'];
        $sede = $data['sede'];
        $campeon = $data['campeon'];
        $subcampeon = $data['subcampeon'];
        $resultadoFinal = $data['resultado_final'];
        $descripcion = $data['descripcion'];
        $destacado = (int) $data['destacado'];

        $sql = 'INSERT INTO mundiales (anio, sede, campeon, subcampeon, resultado_final, descripcion, destacado)
                VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = mysqli_prepare($this->conexion, $sql);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'ssssssi', $anio, $sede, $campeon, $subcampeon, $resultadoFinal, $descripcion, $destacado);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $result;
    }

    public function actualizarMundial($id, $data)
    {
        $anio = $data['anio'];
        $sede = $data['sede'];
        $campeon = $data['campeon'];
        $subcampeon = $data['subcampeon'];
        $resultadoFinal = $data['resultado_final'];
        $descripcion = $data['descripcion'];
        $destacado = (int) $data['destacado'];

        $sql = 'UPDATE mundiales
                SET anio = ?,
                    sede = ?,
                    campeon = ?,
                    subcampeon = ?,
                    resultado_final = ?,
                    descripcion = ?,
                    destacado = ?
                WHERE id = ?';
        $stmt = mysqli_prepare($this->conexion, $sql);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'ssssssii', $anio, $sede, $campeon, $subcampeon, $resultadoFinal, $descripcion, $destacado, $id);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $result;
    }

    public function eliminarMundial($id)
    {
        $sql = 'DELETE FROM mundiales WHERE id = ?';
        $stmt = mysqli_prepare($this->conexion, $sql);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'i', $id);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $result;
    }

    public function selecciones()
    {
        $consulta_db = mysqli_query($this->conexion, $this->consultaSelecciones() . ' ORDER BY nombre ASC');
        return $this->agruparPor($this->obtenerTodos($consulta_db), 'codigo');
    }

    public function buscarSeleccion($pais)
    {
        $consulta = $this->consultaSelecciones() . ' WHERE codigo = ? LIMIT 1';
        $stmt = mysqli_prepare($this->conexion, $consulta);

        if (!$stmt) {
            return null;
        }

        mysqli_stmt_bind_param($stmt, 's', $pais);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $team = $this->obtenerUno($resultado);
        mysqli_stmt_close($stmt);

        return $team;
    }

    public function rankingCampeones()
    {
        $consulta_db = mysqli_query($this->conexion, $this->consultaSelecciones() . ' ORDER BY titulos DESC, finales DESC, nombre ASC');
        return $this->agruparPor($this->obtenerTodos($consulta_db), 'codigo');
    }

    public function buscarMundiales($term)
    {
        $term = '%' . $term . '%';
        $consulta = $this->consultaMundiales() . ' WHERE anio LIKE ? OR sede LIKE ? OR campeon LIKE ? ORDER BY anio DESC';
        $stmt = mysqli_prepare($this->conexion, $consulta);

        if (!$stmt) {
            return [];
        }

        mysqli_stmt_bind_param($stmt, 'sss', $term, $term, $term);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $editions = $this->obtenerTodos($resultado);
        mysqli_stmt_close($stmt);

        return $editions;
    }

    private function consultaMundiales()
    {
        return 'SELECT id,
                       anio,
                       sede,
                       campeon,
                       subcampeon,
                       resultado_final,
                       descripcion,
                       imagen,
                       destacado
                FROM mundiales';
    }

    private function consultaSelecciones()
    {
        return 'SELECT id,
                       codigo,
                       nombre,
                       escudo,
                       titulos,
                       finales,
                       anios_campeon,
                       figuras,
                       resumen
                FROM selecciones';
    }

    private function obtenerTodos($resultado)
    {
        $datos = [];

        if (!$resultado) {
            return $datos;
        }

        while ($fila = mysqli_fetch_assoc($resultado)) {
            $datos[] = $fila;
        }

        return $datos;
    }

    private function obtenerUno($resultado)
    {
        if (!$resultado || mysqli_num_rows($resultado) === 0) {
            return null;
        }

        return mysqli_fetch_assoc($resultado);
    }

    private function agruparPor($items, $key)
    {
        $grouped = [];

        foreach ($items as $item) {
            $grouped[$item[$key]] = $item;
        }

        return $grouped;
    }
}
