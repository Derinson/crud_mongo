<?php
ob_start(); // inicia el buffer

require_once "../clases/Conexion.php";
require_once "../clases/Crud.php";

$crud = new Crud();
$datos = $crud->mostrarDatos();
$total = iterator_count($datos);

$xml = new SimpleXMLElement('<personas></personas>');

foreach ($crud->mostrarDatos() as $persona) {
    $item = $xml->addChild('persona');
    $item->addChild('paterno', $persona->paterno);
    $item->addChild('materno', $persona->materno);
    $item->addChild('nombre', $persona->nombre);
    $item->addChild('fecha_nacimiento', $persona->fecha_nacimiento);
}

$xml->addChild('total', $total);
$xml->addChild('porcentaje', ($total > 0) ? round(100 * $total / $total, 2) : 0);

ob_end_clean(); // elimina cualquier salida previa
header('Content-Type: text/xml');
echo $xml->asXML();
