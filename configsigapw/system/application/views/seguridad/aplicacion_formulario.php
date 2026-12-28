<script type="text/javascript">
    function ir_agregar(){        
            //var url=$("#url").val();
            //$('#formulario').attr("action", url);
            $('#formulario').submit();
    }        
</script>
<br>
<h3><?php echo "Ingresar/Modificar Aplicacion"; ?></h3>
<h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>
<?php //echo validation_errors(); ?>
<?php echo form_open_multipart("aplicacion/agregar", array('class' => 'der', 'id' => 'formulario'))?>
        <table style="border:0px; width:100%">
                <tr>
                    <td><label><?php echo "Nombre";?></label></td>
                    <td><input type="text" id="nombre" name="nombre" value="<?php echo set_value("nombre",$nombre)?>">&nbsp;*<?php echo form_error('nombre'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label><?php echo "Descripcion";?></label></td>
                    <td><textarea cols="3" rows="3" name="descripcion" id="descripcion"><?php echo set_value('descripcion',$descripcion); ?></textarea>&nbsp;*<?php echo form_error('descripcion'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label><?php echo "Activar";?></label></td>
                    <td><input type="checkbox" name="activo" id="activo" <?php echo ($activo == 1 ? "checked" : ""); ?> ></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
        </table>                
        <br>
        <table style="border:0px; width:100%; text-align: right">                
                <tr><td>
                    <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))." ".$this->lang->line('aceptar');?></a>

<!--                    <input type="submit" value="<?php //echo $this->lang->line("guardar"); ?>"> -->                   
                </td></tr>                
        </table>
        <input type="hidden" name="id" value="<?php echo $id;?>">
        <input type="hidden" name="start" value="<?php echo $start;?>">
</form>
<br>
<?php echo anchor("menu/index", "<< ".$this->lang->line("volver"))?>

