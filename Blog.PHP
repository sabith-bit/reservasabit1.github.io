<?php
class Blog extends Controller {
    public function __construct() {
        parent::__construct();
    }

    public function index() {
      $data['title'] ='Blog';
      $data['subtitle'] ='entradas';

      $this->views->getview('principal/blog/index', $data);

    }
}
?>

