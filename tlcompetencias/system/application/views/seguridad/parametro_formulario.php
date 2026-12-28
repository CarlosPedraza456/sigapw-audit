    <script>
        function ir_agregar(){        
                //var url=$("#url").val();
                //$('#formulario').attr("action", url);
                $('#formulario').submit();
        }          
    </script>
<?php //echo anchor("parametro/", "<< ".$this->lang->line("volver")) ?>
<br>
          <h3><?php echo "Ingresar/Modificar Parametros"; ?></h3>
          <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>

        <?php
       //echo validation_errors();
        echo form_open_multipart("parametro/guardar", array('class' => 'der', 'id' => 'formulario'))
        //echo form_open("parametro/guardar", array('class' => 'der'))?>
      <table width="100%">
      <tr>
        <td><label><?php echo "Nombre"; ?>: </label></td>
        <td><input type="text" name="c_nombre" value="<?php echo set_value("c_nombre",$c_nombre);?>"> *<?php echo form_error('c_nombre'); ?></td>
      </tr>
      <tr>
        <td><label><?php echo "Descripcion"; ?>: </label></td>
        <td><input type="text" name="c_descripcion" value="<?php echo set_value("c_descripcion",$c_descripcion);?>"> *<?php echo form_error('c_descripcion'); ?></td>
      </tr>
      <tr>
        <td><label><?php echo "Tipo Valor"; ?>: </label></td>
        <td>
            <select name="c_tipo_valor" style="width: 40px">
              <option value="N" <?php if($c_tipo_valor == "N"){echo " selected";} ?> >N</option>
              <option value="A" <?php if($c_tipo_valor == "A"){echo " selected";} ?> >A</option>
              <option value="R" <?php if($c_tipo_valor == "R"){echo " selected";} ?> >R</option>
          </select>
        </td>
      </tr>
      <tr>
        <td><label><?php echo "Valor Numerico"; ?>: </label></td>
        <td><input type="text" name="c_valor_numerico" value="<?php echo set_value("c_valor_numerico",$c_valor_numerico);?>"><?php echo form_error('c_valor_numerico'); ?></td>
      </tr>
      <tr>
        <td><label><?php echo "Valor Alfabetico"; ?>: </label></td>
        <td><input type="text" name="c_valor_alfa" value="<?php echo set_value("c_valor_alfa",$c_valor_alfa);?>"><?php echo form_error('c_valor_alfa'); ?></td>
      </tr>
      <tr>
        <td><label><?php echo "Valor Minimo"; ?>: </label></td>
        <td><input type="text" name="c_valor_min" value="<?php echo set_value("c_valor_min",$c_valor_min);?>"><?php echo form_error('c_valor_min'); ?></td>
      </tr>
      <tr>
        <td><label><?php echo "Valor Maximo"; ?>: </label></td>
        <td><input type="text" name="c_valor_max" value="<?php echo set_value("c_valor_max",$c_valor_max);?>"><?php echo form_error('c_valor_max'); ?></td>
      </tr>
      <tr>
        <td><label><?php echo "Activo"; ?>: </label></td>
        <td><input type="checkbox" name="c_activo" <?php echo ($c_activo == 1 ? "checked" : ""); ?> /><?php //echo form_error('c_nc_activoombre_grupo'); ?></td>
       </tr>
       </table>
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
<?php //echo anchor("parametro/", "<< ".$this->lang->line("volver")) ?>
<?php echo anchor("parametro/listar/".$start, "<< ".$this->lang->line("volver")) ?>