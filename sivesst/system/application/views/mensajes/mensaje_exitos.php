<center>
<div id="mensajes">
    <h4><?php echo $nombre_mensaje; ?>:</h4>
    <li><b><?php echo $mensaje_exito; ?></b></li>
    <br>
    <br>
    <?php
        if (($ir_a != " ") && ($mensaje_enlace != " ")){
            echo anchor($ir_a, $mensaje_enlace);
        }
    ?>
</div>
</center>
<br>