<script type="text/javascript">
    function ir_agregar(){        
            //var url=$("#url").val();
            //$('#formulario').attr("action", url);
            $('#formulario').submit();
    }        
</script>

<h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>
<?php //echo validation_errors(); ?>
<?php echo form_open_multipart("tipopatologia/agregar", array('class' => 'der', 'id' => 'formulario'))?>
        <table style="border:0px; width:100%">
                <tr>
                    <td><label><?php echo "Nombre";?></label></td>
                    <td><input type="text" id="nombre" name="nombre" value="<?php echo set_value("nombre",$tipo->c_nombre_tipo_patologia)?>">&nbsp;*<?php echo form_error('nombre'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label><?php echo "Descripcion";?></label></td>
                    <td><textarea cols="3" rows="3" name="descripcion" id="descripcion"><?php echo set_value('descripcion',$tipo->c_descripcion); ?></textarea>&nbsp;*<?php echo form_error('descripcion'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                
                <tr>
                    <td><label><?php echo "Orden"; ?> </label></td>
                    <td><input type="text" name="c_orden" value="<?php echo set_value("c_orden",$tipo->c_orden);?>"> *</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label><?php echo "Patologia Padre"; ?> </label></td>
                    <td>
                        <select name="c_tipo_padre" id="c_tipo_padre">                
                            <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                            <?php foreach($tipos_select as $resultado):
                                if ($tipo->c_tipo_patologia_padre == $resultado->cpk_tipo_patologia){
                            ?>
                            <option value="<?php echo $resultado->cpk_tipo_patologia?>" selected><?php echo $resultado->c_nombre_tipo_patologia?></option>
                            <?php }else{ ?>
                                <option value="<?php echo $resultado->cpk_tipo_patologia?>"><?php echo $resultado->c_nombre_tipo_patologia?></option>
                            <?php } endforeach;?>                
                        </select> 
                    </td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>                    
                </tr>
                <tr>
                    <td><label><?php echo "Activar";?></label></td>
                    <td><input type="checkbox" name="activo" id="activo" <?php echo ($tipo->c_activo == 1 ? "checked" : ""); ?> ></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
        </table>                
        <br>
        <table style="border:0px; width:100%; text-align: right">                
                <tr><td>
                    <input type="hidden" name="id" value="<?php echo set_value('id', $tipo->cpk_tipo_patologia); ?>">
                    <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))." ".$this->lang->line('aceptar');?></a>

<!--                    <input type="submit" value="<?php //echo $this->lang->line("guardar"); ?>"> -->                   
                </td></tr>                
        </table>
</form>
<br>
<?php echo anchor("tipopatologia/index", "<< ".$this->lang->line("volver"))?>

