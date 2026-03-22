<h1 class="nombre-pagina">Login</h1>

<p class="descripcion-pagina">Inicia sesion con tus datos</p>

<?php include_once __DIR__ . '/../template/alertas.php' ?>

<form class="formulario" method="post">

    <div class="campo">
        <label for="nombre">Nombre</label>
            <input 
            type="nombre"
            id="nombre"
            placeholder="Tu Nombre"
            name="nombre"
            value="<?php echo s($usuario->nombre) ?>"
            />
    </div>

    <div class="campo">
        <label for="apellido">Apellido</label>
            <input 
            type="apellido"
            id="apellido"
            placeholder="Tu Apellido"
            name="apellido"
            value="<?php echo s($usuario->apellido) ?>"
            />
    </div>

    <div class="campo">
        <label for="telefono">Telefono</label>
            <input 
            type="tel"
            id="telefono"
            placeholder="Tu telefono"
            name="telefono"
            value="<?php echo s($usuario->telefono) ?>"
            />
    </div>

    <div class="campo">
        <label for="email">Correo</label>
            <input 
            type="email"
            id="email"
            placeholder="Tu Correo"
            name="email"
            value="<?php echo s($usuario->email) ?>"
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
    <a href="/">Ya tengo cuenta</a>
    <a href="/olvide">¿Olvidaste tu Contraseña?</a>
</div>