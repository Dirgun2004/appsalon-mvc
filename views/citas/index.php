<?php  date_default_timezone_set('America/Caracas');  ?>
<h1 class="nombre-pagina">Crea una Cita</h1>

<p class="descripcion-pagina">Crea tu nueva cita escogiendo los servicios a continuacion</p>

<?php include_once __DIR__ . '../../template/barra.php'; ?>

<div class="" id="app">

    <nav class="tabs">
        <button type="button" data-paso="1">Servicios</button>
        <button type="button" data-paso="2">Información Cita</button>
        <button type="button" data-paso="3">Resumen</button>
    </nav>

    <div class="seccion" id="paso-1">
        <h2>Servicios</h2>
        <p class="text-center" >Elige tus servicios</p>
        <div class="listado-servicios" id="servicios"></div>
    </div>

    <div class="seccion" id="paso-2">
        <h2>Tus Datos y Citas</h2>
        <p class="text-center" >Coloca tus Datos y Fecha de tu Cita</p>

        <form class="formulario">

            <div class="campo">
                <label for="nombre">Nombre</label>
                    <input 
                    type="nombre"
                    id="nombre"
                    placeholder="Nombre del cliente"
                    name="nombre"
                    value="<?php echo $nombre; ?>"
                    disabled
                    />
            </div>

            <div class="campo">
                <label for="fecha">Fecha</label>
                    <input 
                    type="date"
                    id="fecha"
                    name="fecha"
                    min="<?php echo date('Y-m-d', strtotime('+1 day'));?>"
                    />
            </div>

            <div class="campo">
                <label for="hora">Hora</label>
                    <input 
                    type="time"
                    id="hora"
                    name="hora"
                    />
            </div>

            <input type="hidden" id="id" value="<?php echo $id; ?>">

        </form>

    </div>

    <div class="seccion contenido-resumen" id="paso-3">
        <h2>Resumen</h2>
        <p class="text-center" >Verifica que la informacion sea correcta</p>
    </div>

    <div class="paginacion">
        <button type="button" id="anterior" class="boton">&laquo;Anterior</button>
        <button type="button" id="siguiente" class="boton">Siguiente &raquo;</button>
    </div>
</div>

<?php 
$script = " 
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script src='build/js/app.js'></script> 

    "
?>


