<?php
session_start();

include "../clases/Conexion.php";
include "../clases/Crud.php";

$Crud = new Crud();

$datos = array(
    "paterno" => $_POST['paterno'],
    "materno" => $_POST['materno'],
    "nombre" => $_POST['nombre'],
    "fecha_nacimiento" => $_POST['fechaNacimiento']
);

$respuesta = $Crud->insertarDatos($datos);

// Validar que la respuesta sea un objeto con el método getInsertedId
if ($respuesta && method_exists($respuesta, 'getInsertedId')) {
    $_SESSION['mensaje_crud'] = 'insert';
    header("location:../index.php");
    exit;
} else {
    echo "<pre>Error al insertar:</pre>";
    print_r($respuesta);
}
?>
