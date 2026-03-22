<h1 class="nombre-pagina">Restablecer Contraseña</h1>

<p class="descripcion-pagina">Restablece tu contraseña escribiendo tu correo a continuación</p>

<?php include_once __DIR__ . '/../template/alertas.php'; ?>

<form class="formulario" method="post">

    <div class="campo">
        <label for="email">Correo</label>
            <input 
            type="email"
            id="email"
            placeholder="Tu Correo"
            name="email"
            />
    </div>
    <input type="submit" class="boton" value="Enviar Instrucciones">
</form>

<div class="acciones">
    <a href="/">Ya tengo cuenta</a>
    <a href="/crear-cuenta">¿Aún no tienes cuenta?</a>
</div>