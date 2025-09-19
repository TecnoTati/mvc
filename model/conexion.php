<?php

if (!class_exists('Conexion')) {
    class Conexion {
        private $conn;

        public function __construct() {
            $host = "127.0.0.1"; // usar IP para evitar problemas de socket
            $user = "root";   
            $pass = "";       
            $db   = "mvc_project";  // nombre correcto de tu base de datos
            $port = 3306;     // puerto que estás usando

            $this->conn = new mysqli($host, $user, $pass, $db, $port);
            if ($this->conn->connect_error) {
                die("Error de conexión: " . $this->conn->connect_error);
            }
        }

        // método de instancia
        public function getConexion() {
            return $this->conn;
        }

        public static function conectar() {
            $c = new self();
            return $c->getConexion();
        }
    }
}

if (!isset($conexion) || !($conexion instanceof mysqli)) {
    $conexion = Conexion::conectar();
}
