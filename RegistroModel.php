<?php
class RegistroModel extends Query {

    public function __construct() {
        parent::__construct();
    }

    // ✅ Registrar usuario nuevo
    public function registrarse($nombre, $apellido, $usuario, $correo, $hash, $rol) {
        $sql = "INSERT INTO usuarios(nombre, apellido, usuario, correo, clave, rol) VALUES (?,?,?,?,?,?)";
        return $this->insert($sql, [$nombre, $apellido, $usuario, $correo, $hash, $rol]);
    }

    // ✅ Validar existencia de usuario o correo
    public function validarUnique($item, $valor, $id_usuario = 0) {
        if ($id_usuario == 0) {
            $sql = "SELECT * FROM usuarios WHERE $item = ?";
            return $this->select($sql, [$valor]);
        } else {
            $sql = "SELECT * FROM usuarios WHERE $item = ? AND id != ?";
            return $this->select($sql, [$valor, $id_usuario]);
        }
    }
}
?>
