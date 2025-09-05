<?php

namespace App\Controllers;
use App\Models\MascotaModel;

class MascotasController {

    private $model;

    public function __construct() {

        $this->model = new MascotaModel();
    }    

    public function index() {
        $title = 'Mascotas';
        $content = '../app/Views/Mascotas/index.php';
        require '../app/Views/layout.php';
    } 
    
    public function crear(){
        $title = 'Crear Estudiante';
        $content = '../app/Views/Mascotas/crear.php';
        require '../app/Views/layout.php';
    }
    
    public function guardar(){

        $this->model->Id= $_POST["id"];
        $this->model->Nombre = $_POST['nombre'];
        $this->model->Tipo = $_POST['tipo'];
        $this->model->Raza = $_POST['raza'];
        $this->model->Edad = $_POST['edad'];
        $this->model->NombreDuenio = $_POST['nombreduenio'];
        $this->model->Telefono = $_POST['telefono'];


        $this->model->guardar(); 

        header('Location: ' . BASE_URL . '/mascotas');
        
    }
}