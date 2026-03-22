<h1 class="nombre-pagina">Edita un Servicio</h1>

<p class="descripcion-pagina">Edita el servicio a continuacion</p>

<?php include_once __DIR__ . '../../template/barra.php'; ?>
<?php include_once __DIR__ . '/../template/alertas.php' ?>

<form class="formulario" method="post">

    <?php include_once __DIR__ . '../../servicios/formulario.php'; ?>
    <input type="submit" class="boton" value="Actualizar Servicio">

</form>