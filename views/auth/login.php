<h1 class="nombre-pagina">Login</h1>

<p class="descripcion-pagina">Inicia sesion con tus datos</p>

<?php include_once __DIR__ . '/../template/alertas.php' ?>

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

    <div class="campo">
        <label for="password">Contraseña</label>
            <input 
            type="password"
            id="password"
            placeholder="Tu contraseña"
            name="password"
            />
    </div>
    <input type="submit" class="boton" value="Iniciar Sesion">

    
</form>

<div class="acciones">
    <a href="/crear-cuenta">¿Aún no tienes cuenta?</a>
    <a href="/olvide">¿Olvidaste tu Contraseña?</a>
</div>