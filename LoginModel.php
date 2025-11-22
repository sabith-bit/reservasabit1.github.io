<?php
class LoginModel extends Query
{
    public function __construct()
    {
        parent::__construct();
    }

    // ✅ Validar existencia de usuario o correo
    public function validarAcceso($usuario)
    {
        // Corregido: se agregan paréntesis y la comilla faltante
        $sql = "SELECT * FROM usuarios WHERE estado = 1 AND (usuario = '$usuario' OR correo = '$usuario')";
        return $this->select($sql);
    }
}
?>
