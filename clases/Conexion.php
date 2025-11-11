<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/crud_mongo/vendor/autoload.php";

class Conexion {
    public static function conectar() {
        try {
            // URI de conexión a MongoDB Atlas con host real
            $cadenaConexion = "mongodb+srv://Derinson:AGUAdulce12@cluster0.30k0ago.mongodb.net/crud?retryWrites=true&w=majority";

            // Crear cliente MongoDB
            $cliente = new MongoDB\Client($cadenaConexion);

            // Seleccionar base de datos
            return $cliente->selectDatabase("crud");
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
}
