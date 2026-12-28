        <script src="<?echo base_url()?>js/jquery.js"></script>
        <script>
            $(document).ready(function(){
                $("#agregar").click(function(){
                    $("#select1 option:selected").appendTo("#select2");
                });
                $("#eliminar").click(function(){
                    $("#select2 option:selected").appendTo("#select1");
                });
                
                $("#agregar_proyecto").click(function(){
                    $("#selectP1 option:selected").appendTo("#selectP2");
                });
                $("#eliminar_proyecto").click(function(){
                    $("#selectP2 option:selected").appendTo("#selectP1");
                });                

                $("#agregar_aplicacion").click(function(){
                    $("#selectA1 option:selected").appendTo("#selectA2");
                });
                $("#eliminar_aplicacion").click(function(){
                    $("#selectA2 option:selected").appendTo("#selectA1");
                });                

                $("#ingresar").click(function(){
                 //alert('ALGO');
                  $("#select2").each(function(){
                        $("#select2 option").attr("selected", "selected");
                  });
                  $("#select1").each(function(){
                        $("#select1 option").attr("selected", "selected");
                  });
                //return false;
                });

                $("#check").change(function(){
                        if($("#usuario").val() != "" && $("#is_suscriptor").val()==1){
                            $("#motivo").toggle();
                        }

                });

                if(!$("#check").attr("checked") && $("#is_suscriptor").val()==1){
                    $("#motivo").show();
                }
                
                
            });
            
            
            
        function ir_agregar(){        
                //var url=$("#url").val();
                //$('#formulario').attr("action", url);
                $('#formulario').submit();
        }             

        </script>
<?php //echo anchor("usuario/listar/".$start, "<< ".$this->lang->line("volver")) ?>
<br>
    <h3><?php echo "Ingresar/Modificar Usuario"; ?></h3>
     <h5><b>Los campos marcados con * son obligatorios</b></h5>
        <?php
        //echo validation_errors();
       // echo form_open("usuario/guardar", array('class' => 'der'))
        echo form_open_multipart("usuario/guardar", array('class' => 'der', 'id' => 'formulario')) ?>
     
    <table style="border:0px; width:100%">
            <tr>
                <td><label><?php echo "Usuario"; ?>:</label></td>
                <td>
                    <?php if ($accion != "Modificar"){ ?>    
                        <input type="text" name="nombre_usuario" value="<?php echo set_value("nombre_usuario",$nombre_usuario);?>"> *<?php echo form_error('nombre_usuario'); ?>
                    <?php }else{ ?>    
                        <input type="text" readonly name="nombre_usuario" value="<?php echo set_value("nombre_usuario",$nombre_usuario);?>"> *<?php echo form_error('nombre_usuario'); ?>
                    <?php } ?>    
                </td>
            </tr>
            <!--
            <tr>
                <td><label><?php //echo "Cedula"; ?>:</label></td>
                <td>
                    <select name="cedula" id="cedula">                
                        <option selected="selected" value=""><?php //echo "Seleccionar Trabajador"; ?></option>
                        <?php //foreach($trabajadores as $resultado):
                            //if ($c_trabajador_selected == $resultado->cpk_cedula){
                        ?>
                        <option value="<?php //echo $resultado->cpk_cedula?>" selected><?php //echo $resultado->c_nombre." ".$resultado->c_apellido?></option>
                        <?php //}else{ ?>
                            <option value="<?php //echo $resultado->cpk_cedula?>"><?php //echo $resultado->c_nombre." ".$resultado->c_apellido?></option>
                        <?php //} endforeach;?>                
                    </select> *                    
                </td>
            </tr>
            -->
            <tr>
                <td><label><?php echo "Clave"; ?>:</label></td>
                <td><input type="password" name="c_clave" value="<?php echo set_value("c_clave",$c_clave);?>"> *<?php echo form_error('c_clave'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Confirmar Clave"; ?>:</label></td>
                <td><input type="password" name="c_clave_conf" value="<?php echo set_value("c_clave_conf",$c_clave_conf);?>"> *<?php echo form_error('c_clave_conf'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Activo"; ?>:</label></td>
                <td><input type="checkbox" name="c_activo" value="1" <?php echo set_checkbox('c_activo', $c_activo,$c_activo == 1); ?> id="check"/><?php echo form_error('c_activo'); ?></td>
            </tr>
        </table>

        <br/>
        <h4><?php echo "Aplicaciones Asociadas"; ?> </h4>
        <br/>
        <table style="border:0px; width:100%">
            <tr>
                <td width="30%"><label><?php echo "Aplicaciones No Asociadas"; ?></label></td>
                <td width="5%" align="left">&nbsp;</td>
                <td width="65%"><label><?php echo "Aplicaciones Asociadas"; ?></label></td>
            </tr>
            <tr>
                <td>
                        <select multiple size="5" id="selectA1" name="aplicacionnoselect[]">                                        
                            <?php foreach($aplicaciones as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_aplicacion'];?>"><?php echo $resultado['c_nombre_aplicacion'];?></option>
                             <?php endforeach;?>
                        </select>                    
                </td>
                <td>
                    <input type="button" id="agregar_aplicacion" value=">>">
                    </br>
                    <input type="button" id="eliminar_aplicacion" value="<<">
                </td>
                <td>
                        <select multiple size="5" id="selectA2" name="aplicacionselect[]">                                        
                            <?php foreach($aplicacionselect as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_aplicacion'];?>" selected><?php echo $resultado['c_nombre_aplicacion'];?></option>
                             <?php endforeach;?>
                        </select>*<?php echo form_error('aplicacionselect[]'); ?>                    
                </td>
            </tr>
        </table>
     
        <br/>
        <h4><?php echo "Proyectos Asociados"; ?> </h4>
        <br/>
        <table style="border:0px; width:100%">
            <tr>
                <td width="30%"><label><?php echo "Proyectos NoAsociados"; ?></label></td>
                <td width="5%" align="left">&nbsp;</td>
                <td width="65%"><label><?php echo "Proyectos Asociados"; ?></label></td>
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
                        <select multiple size="5" id="selectP1" name="proyectonoselect[]">                                        
                            <?php foreach($proyectos as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_localidad'];?>"><?php echo $resultado['c_nombre'];?></option>
                             <?php endforeach;?>
                        </select>                    
                </td>
                <td>
                    <input type="button" id="agregar_proyecto" value=">>">
                    </br>
                    <input type="button" id="eliminar_proyecto" value="<<">
                </td>
                <td>
                        <select multiple size="5" id="selectP2" name="proyectoselect[]">                                        
                            <?php foreach($proyectoselect as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_localidad'];?>" selected><?php echo $resultado['c_nombre'];?></option>
                             <?php endforeach;?>
                        </select>*<?php echo form_error('proyectoselect[]'); ?>                    
<!--                     <select multiple size="5" id="select2" name="gruposelect[]">
                        <?php //foreach($gruposelect as $grupo_select):?>
                        <option value="<?//=$grupo_select['c_grupo'];?>"><?//=$grupo_select['c_grupo'];?></option>
                        <?php //endforeach;?>
                    </select>
-->
                </td>
            </tr>
        </table>
     
        <br/>
        <h4><?php echo "Grupos Asociados"; ?> </h4>
        <br/>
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
                        </select>* <?php echo form_error('gruposelect[]'); ?>                     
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

        <input type="hidden" name="id" value="<?php echo $id;?>" id="id">
        <input type="hidden" name="estado" value="<?php echo $estado;?>" id="estado">
        <input type="hidden" name="start" value="<?php echo $start;?>">
        <input type="hidden" name="accion" value="<?php echo $accion;?>">
        
        </form>
        <br>
        <?php echo anchor("usuario/listar/".$start, "<< ".$this->lang->line("volver")) ?>