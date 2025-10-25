alert ("hola");
const b_nombre = document.querySelector('#nom_usuario');
const b_clave = document.querySelector('#clave');
const b_tipo = document.querySelector('#tipo');
const b_correo = document.querySelector('#mail');
const b_newreg = document.querySelector('#newreg');
const b_cancel = document.querySelector('#cancel1');


b_cancel.onclick=() =>{
    b_nombre.value = "";
    b_tipo.value = "";
    b_correo.value = "";
    b_newreg.name = "newreg1";   
    b_newreg.value = "Agregar";
}
/*
jsedit = (nom_usuario, tipo, mail) => { 
    b_nombre.value = nom_usuario; 
    b_tipo.value = tipo; 
    b_correo.value = mail; 
    b_newreg.name = "editreg1"; 
    b_newreg.value = "Guardar Cambios";
    alert (nom_usuario);
    alert (tipo);
    alert (mail);
}
*/
function jsedit (nom_usuario,tipo,mail){
    alert (nom_usuario);
    alert (tipo);
    alert (mail);
}
/*jsedit = (ap_usuario,nom_usuario,clave,tipo,mail) => {
    b_apellido.value = ap_usuario
    b_nombre.value = nom_usuario;
    b_clave.value = clave;
    b_tipo.value = tipo;
    b_correo.value = mail;
    b_newreg.name = "editreg1"; 
    b_newreg.value = "Guardar Cambios";
}
*/
jsdel = (mail) => { 
    if (confirm("Eliminar Registro con correo: " + mail + "?")) {
        location.href = "../lib/lib.php?delreg1=" + mail; 
    } 
}
/*
jsdel = (del_id) =>{
    if (confirm("Eliminar Registro?" + del_id)){
        location.href="../lib/lib.php?delreg1="+del_id;
    }
}
*/