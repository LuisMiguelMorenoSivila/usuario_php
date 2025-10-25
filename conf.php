<?php
    // definición de layout y módulo por defecto
    define ('LAYOUT_DEFECTO','layout.php');
    // define ('LAYOUT_DOS','layout2.php');
    define ('MODULO_DEFECTO','home');
    // declaración de rutas de archivos
    define ('MODULO_PATH', realpath('./modulos/'));
    define ('LAYOUT_PATH', realpath('./layouts/'));

    // array de módulos
    $conf['home'] = array(
        'archivo' => 'home.php',
        'titulo' => 'Todo IKA');
    $conf['menu'] = array(
        'archivo' => 'menu.php',
        'titulo' => 'Todo IKA');
    $conf['localizacion'] = array(
        'archivo' => 'localizacion.php',
        'titulo' => 'Todo IKA');
    $conf['contacto'] = array(
        'archivo' => 'contacto.php',
        'titulo' => 'Todo IKA');
    $conf['login'] = array(
        'archivo' => 'login.php',
        'titulo' => 'Todo IKA');
    $conf['crearcuenta'] = array(
        'archivo' => 'crear_cuenta.php',
        'titulo' => 'Todo IKA');
    // $conf['nombre_del_modul'] = array(
    //     'archivo' => 'nombre_del_archivo.php',
    //     'layout' => LAYAUT_EN_QUE_SE_VERA_EL_MODULO,
    //     'titulo' => 'Título_del_modulo');


?>
