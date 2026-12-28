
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


            /* activando todos los jquery de los campos fechas */

            $("#fechainicio").datepicker({
                dateFormat: "dd-mm-yy",
                //altField: "#fechaAcc",
                //altFormat: "yy-mm-dd",
                duration: '',
                beforeShow: function(){
                    var fecha=new Date();
                    $(this).datepicker("option","maxDate",fecha);
                }
                ,
                monthNames: [
                    "<?php echo $this->lang->line("mes_1");?>",
                    "<?php echo $this->lang->line("mes_2");?>",
                    "<?php echo $this->lang->line("mes_3");?>",
                    "<?php echo $this->lang->line("mes_4");?>",
                    "<?php echo $this->lang->line("mes_5");?>",
                    "<?php echo $this->lang->line("mes_6");?>",
                    "<?php echo $this->lang->line("mes_7");?>",
                    "<?php echo $this->lang->line("mes_8");?>",
                    "<?php echo $this->lang->line("mes_9");?>",
                    "<?php echo $this->lang->line("mes_10");?>",
                    "<?php echo $this->lang->line("mes_11");?>",
                    "<?php echo $this->lang->line("mes_12");?>"
                ],
                dayNamesMin: [
                    "<?php echo $this->lang->line("f_dia_1");?>",
                    "<?php echo $this->lang->line("f_dia_2");?>",
                    "<?php echo $this->lang->line("f_dia_3");?>",
                    "<?php echo $this->lang->line("f_dia_4");?>",
                    "<?php echo $this->lang->line("f_dia_5");?>",
                    "<?php echo $this->lang->line("f_dia_6");?>",
                    "<?php echo $this->lang->line("f_dia_7");?>"
                ]
            });


            $("#fechafin").datepicker({
                dateFormat: "dd-mm-yy",
                //altField: "#fechaAcc",
                //altFormat: "yy-mm-dd",
                duration: '',
                beforeShow: function(){
                    var fecha=new Date();
                    $(this).datepicker("option","maxDate",fecha);
                }
                ,
                monthNames: [
                    "<?php echo $this->lang->line("mes_1");?>",
                    "<?php echo $this->lang->line("mes_2");?>",
                    "<?php echo $this->lang->line("mes_3");?>",
                    "<?php echo $this->lang->line("mes_4");?>",
                    "<?php echo $this->lang->line("mes_5");?>",
                    "<?php echo $this->lang->line("mes_6");?>",
                    "<?php echo $this->lang->line("mes_7");?>",
                    "<?php echo $this->lang->line("mes_8");?>",
                    "<?php echo $this->lang->line("mes_9");?>",
                    "<?php echo $this->lang->line("mes_10");?>",
                    "<?php echo $this->lang->line("mes_11");?>",
                    "<?php echo $this->lang->line("mes_12");?>"
                ],
                dayNamesMin: [
                    "<?php echo $this->lang->line("f_dia_1");?>",
                    "<?php echo $this->lang->line("f_dia_2");?>",
                    "<?php echo $this->lang->line("f_dia_3");?>",
                    "<?php echo $this->lang->line("f_dia_4");?>",
                    "<?php echo $this->lang->line("f_dia_5");?>",
                    "<?php echo $this->lang->line("f_dia_6");?>",
                    "<?php echo $this->lang->line("f_dia_7");?>"
                ]
            });


            /*$('#mostrar_ff').hide(); */

                if ($('input[name=c_activo]:checked', '#formulario').val() == 1){
                        $('#mostrar_ff').hide();                  
                }else{
                        $('#mostrar_ff').show();                  
                }           

            $("#c_activo").click(function(){
                if ($(this).is(':checked')){        
                    $('#mostrar_ff').hide();   
                }else{
                    $('#mostrar_ff').show();                   
                }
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
          <h3><?php echo "Ingresar/Modificar Proyectos"; ?></h3>
          <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>

        <?php
       //echo validation_errors();
        echo form_open_multipart("localidad/guardar", array('class' => 'der', 'id' => 'formulario'))
        //echo form_open("grupo/guardar", array('class' => 'der'))?>
        <table width="100%">
            <tr>
                <td><label><?php echo "Proyecto"; ?>: </label></td>
                <td><input type="text" name="nombre" id="nombre" value="<?php echo set_value("nombre",$nombre);?>"> <?php echo form_error('nombre'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Descripcion"; ?>: </label></td>
                <td><textarea cols="3" rows="3" name="descripcion" id="descripcion"><?php echo set_value('descripcion',$descripcion); ?></textarea>&nbsp;<?php echo form_error('descripcion'); ?>
                 <!--   <textarea name="c_nombre_grupo" cols="16" rows="3" value="<?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?>"><?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?></textarea> *<?php //echo form_error('c_nombre_grupo'); ?> -->
                </td>
            </tr>
                <tr>
                    <td><label><?php echo "Fecha Inicio";?>:</label></td>
                    <td>
                        <input type="text" name="fechainicio" id="fechainicio" readonly="readonly" value="<?php echo set_value("fechainicio",$fechainicio)?>">
                        <?php echo form_error('fechainicio'); ?>
                    </td>
            </tr>            
            <tr>
                <td><label><?php echo "Direccion"; ?>: </label></td>
                <td><textarea cols="3" rows="3" name="direccion" id="direccion"><?php echo set_value('direccion',$direccion); ?></textarea>&nbsp;<?php echo form_error('direccion'); ?>
                 <!--   <textarea name="c_nombre_grupo" cols="16" rows="3" value="<?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?>"><?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?></textarea> *<?php //echo form_error('c_nombre_grupo'); ?> -->
                </td>
            </tr>
            <tr>
                <td><label><?php echo "Telefonos"; ?>: </label></td>
                <td><input type="text" name="telefono" id="telefono" value="<?php echo set_value("telefono",$telefono);?>"> <?php echo form_error('telefono'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Nombre Cliente"; ?>: </label></td>
                <td><input type="text" name="nombre_cliente" id="nombre_cliente" value="<?php echo set_value("nombre_cliente",$nombre_cliente);?>"> <?php echo form_error('nombre_cliente'); ?></td>
            </tr>            
            <tr>
                <td><label><?php echo "Nro. Trabajadores"; ?>: </label></td>
                <td><input type="text" name="num_trabajadores" id="num_trabajadores" value="<?php echo set_value("num_trabajadores",$num_trabajadores);?>"> <?php echo form_error('num_trabajadores'); ?></td>
            </tr>            
            <tr>
                <td><label><?php echo "Gerente proyecto"; ?>: </label></td>
                <td>
                        <select name="gerente" id="gerente">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($gerente as $resultado):
                                    if ($select_gerente == $resultado->cpk_cedula){
                                ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" <?php echo set_select("gerente",$resultado->cpk_cedula,$resultado->cpk_cedula==$gerente)?>><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('gerente'); ?>                          
                </td>
            </tr>
            <tr>
                <td><label><?php echo "Coordinador SST"; ?>: </label></td>
                <td>
                        <select name="coordinador" id="coordinador">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($coordinador as $resultado):
                                    if ($select_coordinador == $resultado->cpk_cedula){
                                ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" <?php echo set_select("coordinador",$resultado->cpk_cedula,$resultado->cpk_cedula==$coordinador)?>><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('coordinador'); ?>                          
                </td>
            </tr>
            <tr>
                <td><label><?php echo "Medico Ocupacional"; ?>: </label></td>
                <td>
                        <select name="medico" id="medico">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($medico as $resultado):
                                    if ($select_medico == $resultado->cpk_cedula){
                                ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" <?php echo set_select("medico",$resultado->cpk_cedula,$resultado->cpk_cedula==$medico)?>><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('medico'); ?>                          
                </td>
            </tr>
            <tr>
                <td><label><?php echo "Tenico SST"; ?>: </label></td>
                <td>
                        <select name="tecnico" id="tecnico">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($tecnico as $resultado):
                                    if ($select_tecnico == $resultado->cpk_cedula){
                                ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" <?php echo set_select("tecnico",$resultado->cpk_cedula,$resultado->cpk_cedula==$tecnico)?>><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('tecnico'); ?>                          
                </td>
            </tr>
            <tr>
                <td><label><?php echo "Activo"; ?>: </label></td>
                <td><input type="checkbox" name="c_activo" id="c_activo" value="1" <?php echo ($c_activo == 1 ? "checked" : ""); ?> <?php echo set_checkbox('c_activo', '1'); ?> /><?php echo form_error('c_activo'); ?></td>
            </tr>
            <tr id="mostrar_ff">
                        <td><label><?php echo "Fecha Fin";?></label></td>
                        <td>
                        <input type="text" name="fechafin" id="fechafin" readonly value="<?php echo set_value("fechafin",$fechafin)?>"> <?php echo form_error('fechafin'); ?>
                        </td>
                    </tr>                                                        
            <tr>
            
       </table>


        <br>
        <h4><?php echo "Departamentos Asociados"; ?> : </h4>

        <table width="100%">
            <tr>
                <td width="30%"><?php echo "Departamentos No Asociadas"; ?></td>
                <td width="5%" align="left">&nbsp;</td>
                <td width="65%"><?php echo "Departamentos Asociadas"; ?></td>
            </tr>
            <tr>
                <td>
                        <select multiple size="5" id="select12" name="departamentonoselect[]">                                        
                            <?php foreach($departamentos as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_departamento'];?>"><?php echo $resultado['c_nombre'];?></option>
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
                        <select multiple size="5" id="select22" name="departamentoselect[]">                                        
                            <?php foreach($departamentoselect as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_departamento'];?>" selected><?php echo $resultado['c_nombre'];?></option>
                             <?php endforeach;?>
                        </select> <?php echo form_error('departamentoselect'); ?> 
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
        <table style="border:0px; width:100%; text-align: right">                
                <tr><td>
                    <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))." ".$this->lang->line('aceptar');?></a>

<!--                    <input type="submit" value="<?php //echo $this->lang->line("guardar"); ?>"> -->                   
                </td></tr>                
        </table>
        <input type="hidden" id="localidad" name="localidad" value="<?php echo $localidad;?>">            
        <input type="hidden" id="start" name="start" value="<?php echo $start;?>">
        
        </form>
        
<br>
<?php //echo anchor("grupo/", "<< ".$this->lang->line("volver")) ?>
<?php echo anchor("localidad/listar/".$start, "<< ".$this->lang->line("volver")) ?>