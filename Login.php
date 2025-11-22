<?php
class Login extends Controller
{
  public function __construct()
  {
    parent::__construct();

    // ✅ Cargar el modelo correcto
    require_once 'models/principal/LoginModel.php';
    $this->model = new LoginModel();
  }

  public function index()
  {
    $data['title'] = 'Login';
    $data['subtitle'] = 'Inicio de sesión';
    $this->views->getView('principal/login', $data);
  }

  public function verify()
  {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      if (validarCampos(['usuario', 'clave'])) {
        $usuario = strClean($_POST['usuario']);
        $clave   = strClean($_POST['clave']);

        // ✅ Verificar si existe el usuario o correo
        $verificar = $this->model->validarAcceso($usuario);

        if (empty($verificar)) {
          $res = ['tipo' => 'warning', 'msg' => 'El usuario no existe'];
        } else {
          // ✅ Validar contraseña
          if (password_verify($clave, $verificar['clave'])) {
            // Crear sesión si es necesario
            $_SESSION['usuario'] = $verificar['usuario'];
            $res = ['tipo' => 'success', 'msg' => 'Bienvenido'];
          } else {
            $res = ['tipo' => 'warning', 'msg' => 'Contraseña incorrecta'];
          }
        }
      } else {
        $res = ['tipo' => 'warning', 'msg' => 'Todos los campos son requeridos'];
      }

      echo json_encode($res, JSON_UNESCAPED_UNICODE);
      die();
    }
  }
}
?>
