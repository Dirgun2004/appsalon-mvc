<h1 class="nombre-pagina">Restablecer Contraseña</h1>

<p class="descripcion-pagina">Restablece tu contraseña escribiendo tu nueva contraseña a continuación</p>

<?php include_once __DIR__ . '/../template/alertas.php';

if($error){
    return;
}
?>

<form class="formulario" method="post">

    <div class="campo">
        <label for="password">Contraeña</label>
            <input 
            type="password"
            id="password"
            placeholder="Tu Nueva Contraeña"
            name="password"
            />
    </div>
    <input type="submit" class="boton" value="Actualizar Contraseña">
</form>

<div class="acciones">
    <a href="/">Ya tengo cuenta</a>
    <a href="/crear-cuenta">¿Aún no tienes cuenta?</a>
</div>