<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/formulario.css">
    <link rel="stylesheet" href="css/formato.css">
    <script src="js/sha1.js"></script>
    <title><?=$titulo?></title>
</head>
<body>
    <div class="cabecera">
        <div class="logo">
            <a href="?id=home">
            <img src="images/Ika.png" alt="" style="height:8em; width:20em">
            </a>
        </div>
        <div class="menu">
            <a href="?id=home" class="menu-link">Inicio</a> 
            <a href="?id=menu" class="menu-link">Menu</a> 
            <a href="https://www.google.com/maps/place/Todo+Ika+Repuestos/@-24.1926195,-65.300834,19z/data=!3m1!4b1!4m6!3m5!1s0x941b0f457c08456f:0xa90d536e1cf933ec!8m2!3d-24.1926195!4d-65.3001903!16s%2Fg%2F1tj97hm0?entry=ttu&g_ep=EgoyMDI0MTExOC4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="menu-link">Localizacion</a> 
            <a href="?id=contacto" class="menu-link">Contactos</a> 
            <a href="?id=login" class="menu-link">Iniciar sesion</a> 
            <a href="?id=crearcuenta" class="menu-link">Crear Cuenta</a> 
        </div>
    </div>
    
            <?php 
            if (file_exists( $path_modulo )){	// si encuentra el módulo
                include( $path_modulo );		// lo carga.
            }else{								// sino, avisa que no existe, muestra mensaje
                die('Error al cargar el módulo <b>'.$modulo.'</b> inténtelo más tarde');
            }
            ?>
    
</body>
</html>