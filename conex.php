<?php
    $dsn = 'mysql:dbname=dbpdouser;host=localhost';
    $usuario = 'root';
    $contrasenia = '';
    try {
        $link = new PDO ($dsn,$usuario,$contrasenia );
        $conexdb = "si";
    }catch (PDOExeption $e){
        echo 'Fallo la conexion: ' - $e->getMessage();
        $conexdb = "no";
    }
?>