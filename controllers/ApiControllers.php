<?php

namespace Controllers;

use Model\Cita;
use Model\CitaServicios;
use Model\Servicio;

class ApiControllers{
    public static function index(){
        $servicios = Servicio::all();
        echo json_encode($servicios);
    }

    public static function guardar(){

    // Guardamos cita y tomamos su id
        $cita = new Cita($_POST);
        $resultado = $cita->guardar();

        $id = $resultado['id'];

    // Creamos el citaServicios    
        $idServicios = explode(",", $_POST['servicios']);

         foreach($idServicios as $idServicio){
            $args = [
                'servicioId' => $idServicio,
                'citasId' => $id
            ];
            $citaServicio = new CitaServicios($args);
            $citaServicio->guardar();
        } 

       echo json_encode(['resultado' => $resultado]);
    }

    public static function eliminar(){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id = $_POST['id'];
        $cita = Cita::find($id);

        $resultado = $cita->eliminar();

        header('Location:' . $_SERVER['HTTP_REFERER']);
    }
    }
}