<h1 class="nombre-pagina">Servicios</h1>

<?php include_once __DIR__ . '../../template/barra.php'; ?>


    <ul class="servicios">
    <?php foreach($servicios as $servicio) : ?>
        <li>
            <p>Nombre: <span><?php echo $servicio->nombre; ?></span></p>
            <p>Precio: <span><?php echo $servicio->precio; ?></span></p>
            <div class="acciones">
                <a href="/servicios/actualizar?id=<?php echo $servicio->id;?>" class="boton-editar">Editar</a>
                
                <form action="/servicios/eliminar" method="post">
                    <input type="hidden" name="id" value="<?php echo $servicio->id;?>">
                    <input type="submit" value="Eliminar" class="boton-eliminar">
                </form>
            </div>
        </li>
    <?php endforeach; ?>    
    </ul>    
