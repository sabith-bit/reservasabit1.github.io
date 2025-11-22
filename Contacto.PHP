<?php
class Contacto extends Controller {
    public function __construct() {
        parent::__construct();
    }

    public function index() {
      $data['title'] ='contactos';
      $data['subtitle'] ='contactenos';

      $this->views->getview('principal/contacto/index', $data);

    }
}
?>

