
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
                  $("#select22").each(function(){
                        $("#select22 option").attr("selected", "selected");
                  });
                  $("#select1").each(function(){
                        $("#select1 option").attr("selected", "selected");
                  });
                  $("#select12").each(function(){
                        $("#select12 option").attr("selected", "selected");
                  });
            });

            $("#agregar1").click(function(){
                $("#select12 option:selected").appendTo("#select22");
            });
            $("#eliminar1").click(function(){
                $("#select22 option:selected").appendTo("#select12");
            });           

        });
        
        function ir_agregar(){        
                //var url=$("#url").val();
                //$('#formulario').attr("action", url);
                $('#formulario').submit();
        }            
    </script>
<?php //echo anchor("grupo/listar/".$start, "<< ".$this->lang->line("volver")) ?>
<br>
          <h3><?php echo "Ingresar/Modificar Departamento"; ?></h3>
          <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>

        <?php
       //echo validation_errors();
        echo form_open_multipart("departamento/guardar", array('class' => 'der', 'id' => 'formulario'))
        //echo form_open("grupo/guardar", array('class' => 'der'))?>
        <table width="100%">
            <tr>
                <td><label><?php echo "Departamento"; ?>: </label></td>
                <td><input type="text" name="nombre" id="nombre" value="<?php echo set_value("nombre",$nombre);?>"> *<?php echo form_error('nombre'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Descripcion"; ?>: </label></td>
                <td><textarea cols="3" rows="3" name="descripcion" id="descripcion"><?php echo set_value('descripcion',$descripcion); ?></textarea>&nbsp;*<?php echo form_error('descripcion'); ?>
                 <!--   <textarea name="c_nombre_grupo" cols="16" rows="3" value="<?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?>"><?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?></textarea> *<?php //echo form_error('c_nombre_grupo'); ?> -->
                </td>
            </tr>
            <tr>
                <td><label><?php echo "Activo"; ?>: </label></td>
                <td><input type="checkbox" name="c_activo" <?php echo ($c_activo == 1 ? "checked" : ""); ?> /><?php echo form_error('c_nc_activo'); ?></td>
            </tr>
       </table>


        <br>
        <h4><?php echo "Cargos Asociados"; ?> : </h4>

        <table width="100%">
            <tr>
                <td width="30%"><?php echo "Cargos No Asociadas"; ?></td>
                <td width="5%" align="left">&nbsp;</td>
                <td width="65%"><?php echo "Cargos Asociadas"; ?></td>
            </tr>
            <tr>
                <td>
                        <select multiple size="5" id="select12" name="cargonoselect[]">                                        
                            <?php foreach($cargos as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_cargo'];?>"><?php echo $resultado['c_nombre'];?></option>
                             <?php endforeach;?>
                        </select>                    
                    <!--
                    <select multiple size="5" id="select12" name="funcionnoselect[]">
                        <?php //foreach($funciones as $funcion):?>
                        <option value="<?php //echo $funcion['cpk_funcion']; ?>"><?php// echo $this->lang->line($funcion['c_nombre_funcion']);?></option>
                        <?php //endforeach;?>
                    </select> -->
                </td>
                <td>
                    <input type="button" id="agregar1" value=">>">
                    </br>
                    <input type="button" id="eliminar1" value="<<">
                </td>
                <td>
                        <select multiple size="5" id="select22" name="cargoselect[]">                                        
                            <?php foreach($cargoselect as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_cargo'];?>" selected><?php echo $resultado['c_nombre'];?></option>
                             <?php endforeach;?>
                        </select>  
                    <!--
                    <select multiple size="5" id="select22" name="funcionselect[]">
                        <?php //foreach($funcionselect as $fun_select):?>
                        <option value="<?php //echo $fun_select['cpk_funcion'];?>"><?php //echo $this->lang->line($fun_select['c_nombre_funcion']);?></option>
                        <?php //endforeach;?>
                    </select>
                    
                    -->
                </td>
            </tr>
        </table>
        
        <br>
        <h4><?php echo "Proyectos"; ?> : </h4>

        <table width="100%">
            <tr>
                <td width="30%"><?php echo "Proyectos No Asociados"; ?></td>
                <td width="5%" align="left">&nbsp;</td>
                <td width="65%"><?php echo "Proyectos Asociados"; ?></td>
            </tr>
            <tr>
                <td>
                        <select multiple size="5" id="select1" name="localidadnoselect[]">                                        
                            <?php foreach($localidades as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_localidad'];?>"><?php echo $resultado['c_nombre'];?></option>
                             <?php endforeach;?>
                        </select>                    
                    <!--
                    <select multiple size="5" id="select1" name="usuarionoselect[]">
                        <?php //foreach($usuarios as $usuario):?>
                        <option value="<?//=$usuario['c_usuario'];?>"><?//=$usuario['c_usuario'];?></option>
                        <?php //endforeach;?>
                    </select>
                    -->
                </td>
                <td>
                    <input type="button" id="agregar" value=">>">
                    </br>
                    <input type="button" id="eliminar" value="<<">
                </td>
                <td>
                    
                        <select multiple size="5" id="select2" name="localidadselect[]">                                        
                            <?php foreach($localidadselect as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_localidad'];?>" selected><?php echo $resultado['c_nombre'];?></option>
                             <?php endforeach;?>
                        </select>
                    
                    <!--
                    <select multiple size="5" id="select2" name="usuarioselect[]">
                        <?php //foreach($usuarioselect as $usuario):?>
                        <option value="<?//=$usuario['c_usuario'];?>"><?//=$usuario['c_usuario'];?></option>
                        <?php //endforeach;?>
                    </select>
                    -->
                </td>
            </tr>
        </table>
        <br>
        <table style="border:0px; width:100%; text-align: right">                
                <tr><td>
                    <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))." ".$this->lang->line('aceptar');?></a>

<!--                    <input type="submit" value="<?php //echo $this->lang->line("guardar"); ?>"> -->                   
                </td></tr>                
        </table>
        <input type="hidden" id="departamento" name="departamento" value="<?php echo $departamento;?>">            
        <input type="hidden" id="start" name="start" value="<?php echo $start;?>">
        
        </form>
<br>
<?php //echo anchor("grupo/", "<< ".$this->lang->line("volver")) ?>
<?php echo anchor("departamento/listar/".$start, "<< ".$this->lang->line("volver")) ?>