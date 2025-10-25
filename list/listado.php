<?php
    include ('../lib/conex.php');
    $tablaBody="";
    if ($conexdb=="si"){
        $result = $link -> query('SELECT * FROM usuario');
        while ($usuario = $result -> fetch(PDO::FETCH_OBJ)){
            $a_cod = $usuario -> codigo_usuario;
            $a_nom = $usuario -> nombre_usuario;
            $a_clave = $usuario -> clave;
            $a_tipo = $usuario -> tipo;
            $a_correo = $usuario -> correo_electronico;
            $tablaBody .= "<tr><td>$a_cod</td><td>$a_nom</td><td>$a_clave</td><td>$a_tipo</td><td>$a_correo</td><td>";
            $tablaBody .= "<td><a href=\"#\" onclick=\"jsedit('".$a_nom."','".$a_tipo."','".$a_correo."')\">Editar</a> ";
            $tablaBody .= "<a href=\"#\" onclick=\"jsdel('".$a_correo."')\">Borrar</a></td></tr>";
        }
    }else{
        echo "No se pudo conectar";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuario</title>
    <link rel="stylesheet" href="model.css">
    
</head>
<body>
    
<form action="../lib/lib.php" method="post" class="form-inline" style="width:30rem">
<div><label for="ap_usuario">Apellido: </label><input type="text" id="ap_usuario" name="ap_usuario"></div>
<div><label for="nom_usuario">Nombres: </label><input type="text" id="nom_usuario" name="nom_usuario"></div>
    <div>
        <label for="tipo">Tipo: </label>
        <select name="tipo" id="tipo">
            <option value="empleado">Empleado</option>
            <option value="gerente">Gerente General</option>
        </select>
    </div>
    <div><label for="mail">Correo Electrónico: </label><input type="mail" id="mail" name="mail"></div>
    <hr>
    <input type="hidden" name="clave" id="clave">
    <input type="button" id="editreg1" value = "Guardar Cambios">
    <input type="button" id="cancel1" value = "Cancelar">
    <hr>
</form>

<table>
    <section>
            <tr>
                <th>Codigo</th><th>Apellido<th>clave</th><th>tipo</th><th>correo</th><th>Opciones</th>
            </tr>
            <?=$tablaBody; ?> 
        </table>
        <br><br><br>
        <?@$_GET['m']; ?> 
    </section>
    <script>
        const b_apellido = document.querySelector('#ap_usuario');
        const b_nombre = document.querySelector('#nom_usuario');
        const b_clave = document.querySelector('#clave');
        const b_tipo = document.querySelector('#tipo');
        const b_correo = document.querySelector('#mail');
        const b_editreg = document.querySelector('#editreg1');
        const b_cancel = document.querySelector('#cancel1');
        /*
        function jsedit (nom_usuario,a,b){
            alert(nom_usuario);            
        }
*/
       jsedit = (nom_usuario, tipo, mail) => { 
            array_nombre=nom_usuario.split(", ");
            app=array_nombre['0'];
            nom=array_nombre['1'];
            b_apellido.value = app;
            b_nombre.value = nom; 
            b_tipo.value = tipo; 
            b_correo.value = mail; 
            // b_editreg.name = "editreg1"; 
            // b_editreg.value = "Guardar Cambios";
        }
        
        b_cancel.onclick=() =>{
            b_apellido.value = "";
            b_nombre.value = "";
            b_tipo.value = "";
            b_correo.value = "";
            // b_editreg.name = "newreg1";   
            // b_editreg.value = "Agregar";
        }
        
        jsdel = (mail) => { 
            if (confirm("Eliminar Registro con correo: " + mail + "?")) {
                location.href = "../lib/lib.php?delreg1=" + mail; 
            } 
        }
        /*
        jsedit = (ap_usuario,nom_usuario,clave,tipo,mail) => {
            b_apellido.value = ap_usuario
            b_nombre.value = nom_usuario;
            b_clave.value = clave;
            b_tipo.value = tipo;
            b_correo.value = mail;
            b_newreg.name = "editreg1"; 
            b_newreg.value = "Guardar Cambios";
        }
        
        
        
        jsdel = (del_id) =>{
            if (confirm("Eliminar Registro?" + del_id)){
                location.href="../lib/lib.php?delreg1="+del_id;
            }
        }
        */
    </script>
</body>
</html>