<?php 
foreach($alertas as $key => $mensajes){ 
    foreach($mensajes as $mensaje){ ?>

    <p class="alertas alertas-<?php echo $key; ?>"><?php echo $mensaje; ?></p>


    <?php } 
} ?>