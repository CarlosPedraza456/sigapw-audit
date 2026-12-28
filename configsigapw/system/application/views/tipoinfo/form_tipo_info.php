<script src="<?echo base_url()?>js/jquery.js"></script>
<script>
        function ir_agregar(){        
                $('#formulario').submit();
        }             

</script>
<br>
    <h3><?php echo "Ingresar/Modificar Tipo de Informacion"; ?></h3>
    <?php //echo validation_errors(); ?>
    <h5><b>Los campos marcados con * son obligatorios</b></h5>
    <?php echo form_open_multipart("tipoinformacion/agregar", array('class' => 'der', 'id' => 'formulario')) ?>

    <table style="border:0px; width:60%">
            <tr>
                <td><label><?php echo "Nombre"; ?>:</label></td>
                <td>
                    <input type="text" name="nombre" value="<?php echo set_value("nombre", $tinfo->c_nombre_tipo_informacion); ?>">
                    *<?php echo form_error('descripcion'); ?><br>
                </td>
            </tr>
    </table>    
    
        <input type="hidden" name="id" value="">
        <br>
        <table style="border:0px; width:100%; text-align: right">                
                <tr><td>
                    <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))." ".$this->lang->line('aceptar');?></a>

<!--                    <input type="submit" value="<?php //echo $this->lang->line("guardar"); ?>"> -->                   
                </td></tr>                
        </table>
        <input type="hidden" name="id" id="id" value="<?php echo set_value("id", $tinfo->cpk_tipo_informacion); ?>" >
        <input type="hidden" name="estado" id="estado" value="<?php echo $estado;?>">
        <input type="hidden" name="start" value="<?php echo $start;?>">
        <input type="hidden" name="accion" value="<?php echo $accion;?>">        
        </form>
        <br>
        <?php echo anchor("tipoinformacion/listar/".$start, "<< ".$this->lang->line("volver")) ?>
    </body>
</html>