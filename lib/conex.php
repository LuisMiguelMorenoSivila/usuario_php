<?php
	/* ******* Este archivo es para Conexión a la Base de Datos ******** */
	/*  Para conectarse a la Base de Datos necesita primero conectarse   */
	/*  con el servidor, Para esto se requiere la siguiente información: */
	/* ***************************************************************** */

	/* ******* Conectar a una DB de MySQL con PDO al controlador *************
	*                                                                        *
	* - Origen de datos (DSN o Data Source Name): Un string que indica       *
	*   el controlador a utilizar (MySQL), seguido de dos puntos, el nombre  *
	*   del servidor de base de datos (localhost) y el nombre de la DB       *
    * - El usuario de la base de datos y ...                                 *
	* - La contraseña de la base de datos                                    *
	*********************************************************************** */
	$dsn = 'mysql:dbname=bd_ika;host=localhost';
	$usuario = 'root';
	$contrasenia = '';

	try {
		$link = new PDO($dsn, $usuario, $contrasenia);
		$conexdb = "si";
	} catch (PDOException $e) {
		echo 'Falló la conexión: ' . $e->getMessage();
		$conexdb = "no";
	}
?>