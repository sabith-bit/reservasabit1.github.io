<?php
class Controller {
    protected $model, $views;

    public function __construct() {
        $this->views = new views();
        $this->cargarModel();
    }

    public function cargarModel() {
        $nombreModel = get_class($this) . 'Model'; // Ej: PrincipalModel
        $directorio = strtolower(str_replace('Model', '', $nombreModel)); // Ej: principal
        $ruta = 'models/' . $directorio . '/' . $nombreModel . '.php';

        if (file_exists($ruta)) {
            require_once $ruta;
            $this->model = new $nombreModel(); // Instancia del modelo
        }
    }
}
?>
