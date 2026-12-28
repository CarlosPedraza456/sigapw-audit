    <script>
        $(document).ready(function(){
            $("#agregar").click(function(){
                $("#select1 option:selected").appendTo("#select2");
            });
            $("#eliminar").click(function(){
                $("#select2 option:selected").appendTo("#select1");
            });
            $("#ingresar").click(function(){
                  $("#select2").each(function(){
                        $("#select2 option").attr("selected", "selected");
                  });
                  $("#select1").each(function(){
                        $("#select1 option").attr("selected", "selected");
                  });
            });

        });
        
        function ir_agregar(){        
                //var url=$("#url").val();
                //$('#formulario').attr("action", url);
                $('#formulario').submit();
        }          
    </script>
<?php //echo anchor("funcion/listar/".$start, "<< ".$this->lang->line("volver")) ?>
<br>
          <h3><?php echo "Ingresar/Modificar Funcion"; ?></h3>
          <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>

        <?php
       //echo validation_errors();
        echo form_open_multipart("funcion/guardar", array('class' => 'der', 'id' => 'formulario'))
        //echo form_open("funcion/guardar", array('class' => 'der'))?>
      <table style="border:0px; width:100%">
      <tr>
        <td><label><?php echo "Funcion"; ?>: </label></td>
        <td><input type="text" name="c_nombre_funcion" value="<?php echo set_value("c_nombre_funcion",$c_nombre_funcion);?>"> *<?php echo form_error('c_nombre_funcion'); ?></td>
      </tr>
      <tr>
        <td><label><?php echo "Descripcion"; ?>: </label></td>
        <td><input type="text" name="c_descripcion_funcion" value="<?php echo set_value("c_descripcion_funcion",$c_descripcion_funcion);?>"> *<?php echo form_error('c_descripcion_funcion'); ?></td>
      </tr>
      <tr>
        <td><label><?php echo "Url"; ?>: </label></td>
        <td><input type="text" name="c_url_funcion" value="<?php echo set_value("c_url_funcion",$c_url_funcion);?>"> *<?php echo form_error('c_url_funcion'); ?></td>
      </tr>
       <tr>
        <td><label><?php echo "Menu"; ?>: </label></td>
        <td>
            <select name="c_menu" id="c_menu">
                <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                <?php foreach($menus as $resultado):
                    if ($c_menu == $resultado->cpk_menu){
                ?>
                <option value="<?php echo $resultado->cpk_menu?>" selected><?php echo $resultado->c_nombre_menu?></option>
                <?php }else{ ?>
                    <option value="<?php echo $resultado->cpk_menu?>"><?php echo $resultado->c_nombre_menu?></option>
                <?php } endforeach;?>                                
            </select> *
        </td>
       </tr>
      <tr>
        <td><label><?php echo "Orden"; ?>: </label></td>
        <td><input type="text" name="c_orden" value="<?php echo set_value("c_orden",$c_orden);?>"> *</td>
      </tr>
      <tr>
        <td><label><?php echo "Funcion Padre"; ?>: </label></td>
        <td>
            <select name="c_funcion_padre" id="c_funcion_padre">                
                <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                <?php foreach($funciones_select as $resultado):
                    if ($c_funcion_padre == $resultado->cpk_funcion){
                ?>
                <option value="<?php echo $resultado->cpk_funcion?>" selected><?php echo $resultado->c_nombre_funcion?></option>
                <?php }else{ ?>
                    <option value="<?php echo $resultado->cpk_funcion?>"><?php echo $resultado->c_nombre_funcion?></option>
                <?php } endforeach;?>                
            </select> *
        </td>
      </tr>
      <tr>
        <td><label><?php echo "Protegida"; ?>: </label></td>
        <td><input type="checkbox" name="c_protegida" <?php echo ($c_protegida == 1 ? "checked" : ""); ?> /> *</td>
       </tr>
      <tr>
        <td><label><?php echo "Activo"; ?>: </label></td>
        <td><input type="checkbox" name="c_activo" <?php echo ($c_activo == 1 ? "checked" : ""); ?> /> *</td>
       </tr>
   </table>

        <br>
        <h4><?php echo "Grupos"; ?> : </h4>

        <table style="border:0px; width:100%">
            <tr>
                <td width="30%"><label><?php echo "Grupos NoAsociados"; ?></label></td>
                <td width="5%" align="left">&nbsp;</td>
                <td width="65%"><label><?php echo "Grupos Asociados"; ?></label></td>
            </tr>
            <tr>
                <td>
                    <!--
                    <select multiple size="5" id="select1" name="gruponoselect[]">
                        <?php //foreach($grupos as $grupo):?>
                        <option value="<?//=$grupo['c_grupo'];?>"><?//=$grupo['c_grupo'];?></option>
                        <?php //endforeach;?>
                    </select>
                    --> 
                        <select multiple size="5" id="select1" name="gruponoselect[]">                                        
                            <?php foreach($grupos as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_grupo'];?>"><?php echo $resultado['c_nombre_grupo'];?></option>
                             <?php endforeach;?>
                        </select>                    
                </td>
                <td>
                    <input type="button" id="agregar" value=">>">
                    </br>
                    <input type="button" id="eliminar" value="<<">
                </td>
                <td>
                        <select multiple size="5" id="select2" name="gruposelect[]">                                        
                            <?php foreach($gruposelect as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_grupo'];?>" selected><?php echo $resultado['c_nombre_grupo'];?></option>
                             <?php endforeach;?>
                        </select>                    
<!--                     <select multiple size="5" id="select2" name="gruposelect[]">
                        <?php //foreach($gruposelect as $grupo_select):?>
                        <option value="<?//=$grupo_select['c_grupo'];?>"><?//=$grupo_select['c_grupo'];?></option>
                        <?php //endforeach;?>
                    </select>
-->
                </td>
            </tr>
        </table>
        <table style="border:0px; width:100%; text-align: right">                
                <tr><td>
                    <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))." ".$this->lang->line('aceptar');?></a>

<!--                    <input type="submit" value="<?php //echo $this->lang->line("guardar"); ?>"> -->                   
                </td></tr>                
        </table>

        <input type="hidden" name="cpk_funcion" value="<?php echo $cpk_funcion;?>">
        <input type="hidden" name="start" value="<?php echo $start;?>">
        </form>
<br>
<?php echo anchor("funcion/listar/".$start, "<< ".$this->lang->line("volver")) ?>