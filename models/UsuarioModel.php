<?php

class UsuarioModel
{
    private $conexion;

    public function __construct()
    {
        include __DIR__ . '/../config/conexion.php';
        $this->conexion = $conexion_db;
    }

    public function validarLogin($usuario, $clave)
    {
        $consulta = 'SELECT id, usuario, clave FROM usuarios WHERE usuario = ? LIMIT 1';
        $stmt = mysqli_prepare($this->conexion, $consulta);

        if (!$stmt) {
            return null;
        }

        mysqli_stmt_bind_param($stmt, 's', $usuario);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id, $usuarioDb, $claveDb);

        if (!mysqli_stmt_fetch($stmt)) {
            mysqli_stmt_close($stmt);
            return null;
        }

        mysqli_stmt_close($stmt);

        if (!password_verify($clave, $claveDb)) {
            return null;
        }

        return [
            'id' => $id,
            'usuario' => $usuarioDb,
        ];
    }
}
