<?php

require_once __DIR__ . '/../vendor/autoload.php'; // Carga Composer

use MongoDB\Client;

class Conexion {
    public static function conectar() {
        // Obtiene la URI desde variable de entorno
        $cadenaConexion = getenv("MONGO_URI");

        // Crea el cliente de MongoDB
        $cliente = new Client($cadenaConexion);

        // Retorna la base de datos (asegúrate que el nombre sea correcto y en minúsculas)
        return $cliente->selectDatabase("crud");
    }
}
