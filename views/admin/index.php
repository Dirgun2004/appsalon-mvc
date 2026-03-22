<h1 class="nombre-pagina">Administrador</h1>

<?php include_once __DIR__ . '../../template/barra.php'; ?>

<h2>Buscar Citas</h2>
<div class="busqueda">
    <form class="formulario">
        <div class="campo">
            <label for="fecha">Fecha:</label>
            <input 
            type="date"
            id="fecha"
            name="fecha"
            value="<?php echo $fecha ?? ''; ?>"
            />
        </div>
    </form>

    <?php if(count($citas) === 0) : ?>
    <h2>NO HAY CITAS EN ESTA FECHA</h2>
    <?php endif; ?>

    <div class="" id="citas-admin">
        <ul class="citas">
            <?php
            $Idcita = 0;
            foreach($citas as $key => $cita) : 
                    if($Idcita !== $cita->id) :
                        $total = 0;
                    ?>
                    <li>
                        <p>Id: <span><?php echo $cita->id ;?></span></p>
                        <p>Hora: <span><?php echo $cita->hora ;?></span></p>
                        <p>Cliente: <span><?php echo $cita->cliente ;?></span></p>
                        <p>Correo: <span><?php echo $cita->email ;?></span></p>
                        <p>Telefono: <span><?php echo "+58 " . $cita->telefono ;?></span></p>

                        <h3>Servicios</h3>
                        
                    <?php 
                    $Idcita = $cita->id; 
                    endif; 
                    $total += $cita->precio;    
                    ?>
                        <p class="servicio"><?php echo $cita->servicio . " " . $cita->precio; ?></p>
                        <?php 
                        $actual = $cita->id;
                        $proximo = $citas[$key + 1]->id ?? 0;

                        if(esUltimo($actual, $proximo)){ ?>
                            <p class="total">Total: $ <span><?php echo $total; ?></span></p>

                            <form action="/api/eliminar" method="post">
                                <input type="hidden" name="id" value="<?php echo 
                                $cita->id; ?>">
                                <input type="submit" value="Eliminar Cita" class="boton-eliminar">
                            </form>

                        <?php
                        }
                        ?>
            <?php endforeach; ?>    
        </ul>
    </div>
</div>

<?php $script = "<script src='build/js/buscador.js'></script>" ?>