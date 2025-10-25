

<h3 class="text-center" style="color: #ff9900">Crear una Cuenta</h3>

<form action="lib/lib.php" method="post" class="form-inline" style="width:30rem">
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
    <div class="justify-end"><input type="submit" name="newReg" value="Crear Cuenta" onclick="encriptar()"></div>
    <div class="info"><a href="list/listado.php"><input type="button" value="informacion"></a></div>
</form>

<div class="mensajes text-center" style="color:#ff0">
    <?=@$_GET['m']?>
</div>

<script>
function encriptar(){
    cadenaaEncriptar = document.getElementById('mail').value;    
    document.getElementById('clave').value = hex_sha1(cadenaaEncriptar.trim());
}
</script>