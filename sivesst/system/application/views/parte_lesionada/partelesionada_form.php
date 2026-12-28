<script type="text/javascript">
    function ir_agregar(){        
            //var url=$("#url").val();
            //$('#formulario').attr("action", url);
            $('#formulario').submit();
    }        
</script>

<h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>
<?php //echo validation_errors(); ?>
<?php echo form_open_multipart("partelesionada/agregar", array('class' => 'der', 'id' => 'formulario'))?>
        <table style="border:0px; width:100%">
                <tr>
                    <td><label><?php echo "Nombre";?></label></td>
                    <td><input type="text" id="nombre" name="nombre" value="<?php echo set_value("nombre",$parte->c_nombre_parte_lesionada)?>">&nbsp;*<?php echo form_error('nombre'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label><?php echo "Descripcion";?></label></td>
                    <td><textarea cols="3" rows="3" name="descripcion" id="descripcion"><?php echo set_value('descripcion',$parte->c_descripcion); ?></textarea>&nbsp;*<?php echo form_error('descripcion'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                
                <tr>
                    <td><label><?php echo "Orden"; ?>: </label></td>
                    <td><input type="text" name="c_orden" value="<?php echo set_value("c_orden",$parte->c_orden);?>"> *</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label><?php echo "Parte Lesionada Padre"; ?>: </label></td>
                    <td>
                        <select name="c_parte_padre" id="c_parte_padre">                
                            <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                            <?php foreach($partes_select as $resultado):
                                if ($parte->c_parte_lesionada_padre == $resultado->cpk_parte_lesionada){
                            ?>
                            <option value="<?php echo $resultado->cpk_parte_lesionada?>" selected><?php echo $resultado->c_nombre_parte_lesionada?></option>
                            <?php }else{ ?>
                                <option value="<?php echo $resultado->cpk_parte_lesionada?>"><?php echo $resultado->c_nombre_parte_lesionada?></option>
                            <?php } endforeach;?>                
                        </select> *
                    </td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>                    
                </tr>
                <tr>
                    <td><label><?php echo "Nivel de Estadistica"; ?>: </label></td>
                    <td><input type="text" name="nivel" value="<?php echo set_value("nivel",$parte->c_nivel_estadistica);?>"> *</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                
                <tr>
                    <td><label><?php echo "Activar";?></label></td>
                    <td><input type="checkbox" name="activo" id="activo" <?php echo ($parte->c_activo == 1 ? "checked" : ""); ?> ></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
        </table>                
        <br>
        <table style="border:0px; width:100%; text-align: right">                
                <tr><td>
                    <input type="hidden" name="id" value="<?php echo set_value('id', $parte->cpk_parte_lesionada); ?>">
                    <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))." ".$this->lang->line('aceptar');?></a>

<!--                    <input type="submit" value="<?php //echo $this->lang->line("guardar"); ?>"> -->                   
                </td></tr>                
        </table>
</form>
<br>
<?php echo anchor("partelesionada/index", "<< ".$this->lang->line("volver"))?>

