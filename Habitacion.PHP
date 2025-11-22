<?php
class Habitacion extends Controller {
    public function __construct() {
        parent::__construct();
    }

    public function index() {
      $data['title'] ='habitaciones';
      $data['subtitle'] ='habitaciones con estilo';

      $this->views->getview('principal/habitacion/index', $data);

    }
}
?>

