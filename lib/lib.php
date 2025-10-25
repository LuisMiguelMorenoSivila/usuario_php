<?php
/* ****** Este archivo es una Librería de Operaciones sobre la Base de Datos ********* */
/*  Primero cargamos el archivo de conexión a la base de datos: "conex.php"            */
/*  de allí vendrá: $conex="si" si la conexión fue exitosa o $conex="no" si falló      */
/*                                                                                     */
/*  A la hora de realizar consultas debemos diferenciar entre aquellas que devuelven   */
/*  conjunto de datos (SELECT) de aquellas de acción que no los devuelven              */
/*  En INSERT, UPDATE, DELETE el método exec() devuelve el n° de registros afectados   */
/*  mientras que SELECT devuelve un objeto de tipo PDOStatement que deberemos recorrer */
/*  INSERT: Recibe datos de un formaulario cuyo name del submit será (name="newreg")   */
/*  UPDATE: Recibe datos de un formaulario cuyo name del submit será (name="editreg")  */
/*  DELETE: Recibe datos de un formaulario cuyo name del submit será (name="delreg")   */
/*  Estos datos vienen ocultos via post, por eso se utiliza la variable global $_POST  */
/*  que es un array asociativo y trae todos los datos enviados por el formulario       */
/* *********************************************************************************** */

include ("conex.php");							// carga archivo de conexión
if ($conexdb == "si"){							// si tiene éxito, busca operación a realizar...
	//var_dump ($_POST);
	//exit;
	/* ****************************************************************************** */
	/*           Script hacer un INSERT (ALTA en la base de datos)                    */
	/* ****************************************************************************** */
	if (isset($_POST['newreg1'])){				// <======= Si en $_POST existe 'newreg'
		$apnom_u = trim($_POST["ap_usuario"]).", ".trim($_POST["nom_usuario"]);// Recuperamos datos para hacer un INSERT
		$tipo_u =$_POST["tipo"];
		$mail_u =$_POST["mail"];
		$clave_u =$_POST["clave"];

		$insert = "INSERT INTO usuario (nombre_usuario,clave,tipo,correo_electronico) VALUES ('$apnom_u','$clave_u','$tipo_u','$mail_u')";
		$num_reg = $link->exec($insert);	// ejecuta la consulta y devuelve el n° de registros afectados
		$msg = $num_reg ? "Registro satisfactorio. ($num_reg Registros agregado)." : "La clave ya existe";
	}
	/* ****************************************************************************** */
	/*           Script hacer un UPDATE (MODIFICACIÓN en la base de datos)            */
	/* ****************************************************************************** */

	if (isset($_POST['editreg1'])){				// <======= Si en $_POST existe 'editreg'
		$apnom_u = trim($_POST["ap_usuario"]).", ".trim($_POST["nom_usuario"]);				// Recuperamos datos para hacer un UPDATE
		$tipo_u =$_POST["tipo"];
		$mail_u =$_POST["mail"];
		$clave_u =$_POST["clave"];
		$update = "UPDATE usuario SET nombre_usuario='$apnom_u',clave=$clave_u, tipo=$tipo_u, correo_electronico=$mail WHERE clave=$clave_u";
		$num_reg = $link->exec($update);	// ejecuta la consulta y devuelve el n° de registros afectados
		$msg = $num_reg ? "Registro Actualizado. ($num_reg Registros Modificado)." : "";
	}

	/* ****************************************************************************** */
	/*                Script hacer un DELETE (BAJA en la base de datos)               */
	/* ****************************************************************************** */
	if (isset($_GET['delreg1'])){				// <======= Si en $_POST existe 'delreg'
		$mail_u = $_GET['delreg1'];				// Recuperamos datos para hacer un UPDATE
		$update = "DELETE FROM usuario WHERE correo_electronico ='$mail_u'";
		$num_reg = $link->exec($update);	// ejecuta la consulta y devuelve el n° de registros afectados
		$msg = $num_reg ? "Registro Eliminado. ($num_reg Registros Eliminado)." : "";
	}
}else{
	$msg = "Se perdió la conexión con la Base de Datos, Inténtelo más tarde"; // mensaje de Error
	//-------- Redirecciona al modulo_de_retorno llevando por $_GET el mensaje -----
	header("Location: ../?id=modulo_de_retorno&m=$msg");
}
// En cualquiera de los casos estoy regresando al home llevando el mensaje
header("Location: ../?id=crearcuenta&m=$msg");
?>

