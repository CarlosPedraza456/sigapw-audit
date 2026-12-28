<script type="text/javascript">
   $(document).ready(function(){
     
   
            /* activando todos los jquery de los campos fechas */
            $("#fechaEnf").datepicker({
                dateFormat: "dd-mm-yy",
                //altField: "#fechaEnf",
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

        $("#fechaMuerte").datepicker({
            dateFormat: "dd-mm-yy",
            //altField: "#fechaMuerte",
            //altFormat: "yy-mm-dd",
            duration: '',
            beforeShow: function(){
                var fecha3=new Date();
                $(this).datepicker("option","maxDate",fecha3);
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

        $("#fechaRetiro").datepicker({
            dateFormat: "dd-mm-yy",
            //altField: "#fechaMuerte",
            //altFormat: "yy-mm-dd",
            duration: '',
            beforeShow: function(){
                var fecha3=new Date();
                $(this).datepicker("option","maxDate",fecha3);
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


        if ($('input[name=retiro]:checked', '#formulario').val() == 1){
                $('#mostrar_fr').show();                 
        }else{
                $('#mostrar_fr').hide();                 
        }   

        $("#retiro").click(function(){
                if ($(this).is(':checked')){
                    $('#mostrar_fr').show();                 
                }else{
                    $('#mostrar_fr').hide();                 
                } 
        }); 
        
        
        if ($('input[name=muerte]:checked', '#formulario').val() == 1){
                $('#mostrar_fm').show();                 
        }else{
                $('#mostrar_fm').hide();                 
        }   

        $("#muerte").click(function(){
                if ($(this).is(':checked')){
                    $('#mostrar_fm').show();                 
                }else{
                    $('#mostrar_fm').hide();                 
                } 
        }); 
        

/*
        $('#mostrar_fm').hide();   
        $("#muerte").click(function(){
            if ($(this).is(':checked')){        
                $('#mostrar_fm').show();   
            }else{
                $('#mostrar_fm').hide();                   
            }
        }); 
        
        $('#mostrar_fr').hide();   
        $("#retiro").click(function(){
            if ($(this).is(':checked')){        
                $('#mostrar_fr').show();   
            }else{
                $('#mostrar_fr').hide();                   
            }
        }); 

*/

        /* activando y desactivando los campos del formulario de acuerdo a la accion: Agregar/Ver/Modificar */
        if($('#accion').val()=="Agregar"){
            $('#ir_agregar_enf').show();        
            $('#ir_modificar_lista').hide();        
            $('#ir_modificar_ver').hide();                 
        }

        if($('#accion').val()=="Ver"){                     
            inactivar_objetos();                        
        }else{                        
            activar_objetos();            
        }
        
        
        if($('#accion').val()=="Modificar"){
            document.formulario.action =$('#url').val();
            $('#ir_agregar_enf').hide();        
            $('#ir_modificar_lista').show();        
            $('#ir_modificar_ver').hide();                 
        }           
        
/*        
        if($('#accion').val()=="Agregar"){
            alert('prueba');
            //$('#greatphoto').attr('action', 'Beijing Brush Seller');
            //$("#formulario").setAttribute("action", 'accidente/registro_accidente');
            //$('formulario').get(0).setAttribute('action', 'accidente/registro_accidente');
            //document.formulario.action ="accidente/registro_accidente";
        }            
*/




      
   });


    function inactivar_objetos(){   
    
          //$('#observacion').attr('readonly', 'readonly');
          $('#observacion').attr('disabled','disabled');
          //$('#accion_correctiva').attr('readonly', 'readonly');
          $('#accion_correctiva').attr('disabled','disabled');
          //$('#descripcion').attr('readonly', 'readonly');
          $('#descripcion').attr('disabled','disabled');
          $('#medico').attr('readonly', 'readonly');
          //$('#dias_ta').attr('readonly', 'readonly');
          $('#dias_ta').attr('disabled','disabled');
          $('#comun').attr('disabled','disabled');
          $('#muerte').attr('disabled','disabled');
          $('#retiro').attr('disabled','disabled');
          document.getElementById('localidad').disabled = true;
          document.getElementById('clasificacion').disabled = true;
          document.getElementById('incapacidad').disabled = true;
          document.getElementById('medico').disabled = true;
          document.getElementById('agente').disabled = true;
          document.getElementById('diagnostico').disabled = true;
          $("#fechaEnf").datepicker('disable');
          $("#fechaRetiro").datepicker('disable');
          $("#fechaMuerte").datepicker('disable');
          //$('#comite').attr('disabled','disabled');
          
            $('#ir_agregar_enf').hide();        
            $('#ir_modificar_lista').hide();        
            $('#ir_modificar_ver').show();              
   
    }     
        
     
    function activar_objetos(){        
        
          $('#observacion').attr('disabled','');        
          $('#accion_correctiva').attr('disabled', '');
          $('#descripcion').attr('disabled', '');
          $('#medico').attr('readonly', '');
          $('#dias_ta').attr('disabled', '');
          $('#comun').attr('disabled','');
          $('#muerte').attr('disabled','');
          $('#retiro').attr('disabled','');
          document.getElementById('localidad').disabled = false;
          document.getElementById('clasificacion').disabled = false;
          document.getElementById('incapacidad').disabled = false;
          document.getElementById('medico').disabled = false;
          document.getElementById('agente').disabled = false;
          document.getElementById('diagnostico').disabled = false;
          $("#fechaEnf").datepicker('enable');
          
            /* activar buscarlos multiple de comite */
            $("select[multiple]").asmSelect({
                addItemTarget: 'bottom',
                removeLabel: 'eliminar',					// Text used in the "remove" link
                animate: false,
                highlight: false,
                sortable: true
            });          
            
            if($('#accion').val()=="Ver"){                     
                $('#ir_agregar_enf').hide();        
                $('#ir_modificar_lista').show();        
                $('#ir_modificar_ver').hide();        
            }     
            
    } 
    
     
    function ir_agregar(){        
            var url=$("#url").val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();
    }
        
    
    
</script>

<br>
        <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>

        <!--<br>
        <h1><?php //echo $titulo_busqueda?></h1>        -->
        <?php //echo validation_errors();?>
        <?php //echo form_open("accidente/registro_accidente",array('class' => 'der'))?>
        <?php //echo form_open('',array("id"=>"formulario","name"=>"formulario","class"=>"der"))?>
        <form style="width: 99%; padding: 2px" action="" method="post" id="formulario" name="formulario" class="der">               
            <br>
            <table border="0px">
                <tr>
                    <td><label><?php echo "Proyecto";?></label></td>
                    <td>
                        <select name="localidad" id="localidad" >
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($localidad as $resultado):
                                    if ($select_localidad == $resultado->cpk_localidad){
                                ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>"><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('localidad'); ?>                                                                                                                        
                    </td>
                    <td>*</td>
                    <td><label><?php echo "Clasificacion de la Enf.";?></label></td>
                    <td>
                        
                        <select name="clasificacion" id="clasificacion">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($clasificacion as $resultado):
                                    if ($select_clasificacion == $resultado->cpk_clasificacion){
                                ?>
                                    <option value="<?php echo $resultado->cpk_clasificacion?>" selected><?php echo $resultado->c_nombre_clasificacion?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_clasificacion?>" <?php echo set_select("clasificacion",$resultado->cpk_clasificacion,$resultado->cpk_clasificacion==$clasificacion)?>><?php echo $resultado->c_nombre_clasificacion?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('clasificacion'); ?>                          
                    </td>
                    <td>*</td>
                    <!--<td><?php //echo "Enfermedad Comun"; ?><input type="checkbox" name="comun" id="comun" value="1" <?php //echo ($comun == 1 ? "checked" : ""); ?> <?php //echo set_checkbox('comun', '1'); ?> ><?php //echo form_error('comun'); ?></td>-->
                </tr>            
                <tr>
                    <td><label><?php echo "Fecha de Diagnostico";?></label></td>
                    <td>
                    <?php if ($accion != "Modificar"){ ?>    
                    <input type="text" name="fechaEnf" id="fechaEnf" readonly="readonly" value="<?php echo set_value("fechaEnf",$fechaEnf)?>">
                    <?php }else{ ?>    
                    <input type="text" name="fecha" id="fecha" readonly="readonly" value="<?php echo set_value("fecha",$fecha)?>">
                    <?php } ?>    
                    <?php echo form_error('fechaEnf'); ?> 
                    <!-- <input type="hidden" id="fechaEnf" name="fechaEnf" value="<?php //echo set_value("fechaEnf",$fechaEnf)?>"> -->
                    </td>
                    <td>*</td>
                    
                    <td><label><?php echo "Discapacidad";?></label></td>
                    <td>
                        <select name="incapacidad" id="incapacidad">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($incapacidad as $resultado):
                                    if ($select_incapacidad == $resultado->cpk_incapacidad){
                                ?>
                                    <option value="<?php echo $resultado->cpk_incapacidad?>" selected><?php echo $resultado->c_nombre_incapacidad?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_incapacidad?>" <?php echo set_select("incapacidad",$resultado->cpk_incapacidad,$resultado->cpk_incapacidad==$incapacidad)?>><?php echo $resultado->c_nombre_incapacidad?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('incapacidad'); ?>                                                 
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label><?php echo "Medico Tratante";?></label></td>
                    <td>
                    <input type="text" id="medico" name="medico" value="<?php echo set_value("medico",$medico)?>">
                    <?php echo form_error('medico'); ?> 
                        
<!--                        
                        <select name="medico" id="medico">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php /*foreach($medico as $resultado):
                                    if ($select_medico == $resultado->cpk_medico){
                                ?>
                                    <option value="<?php echo $resultado->cpk_medico?>" selected><?php echo $resultado->TTrabajador->c_nombre." ".$resultado->TTrabajador->c_apellido;?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_medico?>"><?php echo $resultado->TTrabajador->c_nombre." ".$resultado->TTrabajador->c_apellido;?></option>
                                <?php } endforeach;*/?>
                        </select>    
-->
                    </td>
                    <td>*</td>
                    
                    <td><label><?php echo "Agente Causal";?></label></td>
                    <td>
                        <input type="text" id="agente" name="agente" value="<?php echo set_value("agente",$agente)?>">
                        <?php echo form_error('agente'); ?> 
                        
                        <!--
                        <select name="agente" id="agente">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($agente as $resultado):
                                    if ($select_agente == $resultado->cpk_agente){
                                ?>
                                    <option value="<?php echo $resultado->cpk_agente?>" selected><?php echo $resultado->c_nombre_agente?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_agente?>" <?php echo set_select("agente",$resultado->cpk_agente,$resultado->cpk_agente==$agente)?>><?php echo $resultado->c_nombre_agente?></option>
                                <?php } endforeach;?>
                        </select>   <?php echo form_error('agente'); ?>                                                                        
                    -->
                    </td>
                    <td>&nbsp;</td>
                </tr>
<!--                
                <tr>
                    <td><label><?php //echo "Diagnostico";?></label></td>
                    <td>
                        <input type="text" id="diagnostico" name="diagnostico" value="<?php echo set_value("diagnostico",$diagnostico)?>">
                         <?php //echo form_error('diagnostico'); ?> 
                        
                        <select name="diagnostico" id="diagnostico">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php /*foreach($diagnostico as $resultado):
                                    if ($select_diagnostico == $resultado->cpk_diagnostico){
                                ?>
                                    <option value="<?php echo $resultado->cpk_diagnostico?>" selected><?php echo $resultado->c_nombre_diagnostico?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_diagnostico?>"><?php echo $resultado->c_nombre_diagnostico?></option>
                                <?php } endforeach;*/?>
                        </select>   

                    </td>
                    <td>*</td>
                    <td colspan="3">&nbsp;</td>
                </tr>   
                -->
                <tr>
                    <td><label><?php echo "Diagnostico";?></label></td>
                    <td colspan="4"><textarea style="width: 510px" name="diagnostico" id="diagnostico"><?php echo set_value('diagnostico',$diagnostico); ?></textarea> <?php echo form_error('diagnostico'); ?></td>
                    <td>*</td>
                </tr>
                <tr>
                    <td><label><?php echo "Descripcion";?></label></td>
                    <td colspan="4"><textarea style="width: 510px" name="descripcion" id="descripcion"><?php echo set_value('descripcion',$descripcion); ?></textarea> <?php echo form_error('descripcion'); ?></td>
                    <td>*</td>
                </tr>
                <tr>
                    <td><label><?php echo "Observacion";?></label></td>
                    <td colspan="4"><textarea style="width: 510px" name="observacion" id="observacion"><?php echo set_value('observacion',$observacion); ?></textarea> <?php echo form_error('observacion'); ?></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><?php echo "Retiro"; ?></td>
                    <td><input type="checkbox" name="retiro" id="retiro" value="1" <?php echo ($retiro == 1 ? "checked" : ""); ?> <?php echo set_checkbox('retiro', '1'); ?> ><?php echo form_error('retiro'); ?></td>
                    <td>&nbsp;</td>
                </tr>
                <tr id="mostrar_fr">
                        <td><label><?php echo "Fecha Retiro";?></label></td>
                        <td>
                        <input type="text" name="fechaRetiro" id="fechaRetiro" readonly value="<?php echo set_value("fechaRetiro",$fechaRetiro)?>"> <?php echo form_error('fechaRetiro'); ?>
                        </td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>                                                        
                <tr>
                    <td><?php echo "Muerte"; ?></td>
                    <td><input type="checkbox" name="muerte" id="muerte"  value="1" <?php echo ($muerte == 1 ? "checked" : ""); ?> <?php echo set_checkbox('muerte', '1'); ?> ><?php echo form_error('muerte'); ?></td>
                    <td>&nbsp;</td>
                </tr>
                <tr id="mostrar_fm">
                        <td><label><?php echo "Fecha Muerte";?></label></td>
                        <td>
                        <input type="text" name="fechaMuerte" id="fechaMuerte" readonly value="<?php echo set_value("fechaMuerte",$fechaMuerte)?>"> <?php echo form_error('fechaMuerte'); ?>
                        </td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>                                        
            </table>
            <br>
        <table border="0">
                <tr>
                    <td colspan="4" style="font-weight: bold"><?php echo "ACCIONES:";?></td>
                </tr>
                <tr>
                    <td colspan="4">&nbsp;</td>
                </tr>  
                <tr>
                    <td><label><?php echo "Acciones Correctivas";?></label></td>
                    <td colspan="3"><textarea style="width: 510px" name="accion_correctiva" id="accion_correctiva"><?php echo set_value('accion_correctiva',$accion_correctiva); ?></textarea> <?php echo form_error('accion_correctiva'); ?></td>
                    <td>&nbsp;</td>
                </tr>
        </table>
        <table border="0">
                <tr>
                    <td colspan="5">&nbsp;</td>
                </tr>  
                <tr>
                    <td><label><?php echo "Comite de Investigacion";?></label></td>
                    <td>
                        <select id="comite" multiple="multiple" name="comite[]" title="Seleccione Comite:">
                            <?php foreach($comite as $resultado): ?>
                                <?php $selected = false; ?>                          
                                <?php foreach($comite_seleccionado as $resultado1): ?>
                                    <?php if ($resultado1->cfkn_cedula == $resultado->cpk_cedula){ ?>
                                            <option value="<?php echo $resultado1->cfkn_cedula?>" selected><?php echo $resultado1->TAntecedenteLaborale->TTrabajador->c_apellido." ".$resultado1->TAntecedenteLaborale->TTrabajador->c_nombre;?></option>
                                    <?php $selected = true; } ?>                                            
                                 <?php endforeach;?>                                    
                                <?php if (!$selected && $accion != "Ver"){ ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" <?php echo set_select("comite",$resultado->cpk_cedula,$resultado->cpk_cedula==$comite)?>><?php echo $resultado->c_apellido." ".$resultado->c_nombre;?></option>                                                                            
                                   <!-- <option value="<?php //echo $resultado->cpk_cedula?>"><?php //echo $resultado->c_nombre." ".$resultado->c_apellido;?></option>                                                                            -->
                                <?php } ?>
                             <?php endforeach;?>                                    
                        </select> <?php echo form_error('comite'); ?>
                    </td>
                    <td>*</td>
                    <td><input type="checkbox" name="aplica" id="aplica" value="1" <?php echo ($aplica == 1 ? "checked" : ""); ?> <?php echo set_checkbox('aplica', '1'); ?> ><?php echo "No Aplica"; ?><?php echo form_error('aplica'); ?></td>
                    <td>&nbsp;</td>                 
                </tr>                
            </table>

            
<br>
            <table align="center" style="border:0px; width:100%">
                <tr>            
                   <!-- <td align="center"><?php //echo form_submit('submit', "ENTRAR"); ?></td>-->
                    <td align="right">
                        <?php /*
                            $image_properties1 = array(
                              'src' => 'imagenes/admin/add.png',
                              'border' => "0px"
                            );
                            //echo anchor($links["agregar"], img($image_properties)." "."Ingresar")
                            echo anchor("login/login_user", img($image_properties1)." ".$this->lang->line('ver'))
                        */
                         ?>
                         
                        &nbsp;&nbsp;
                            <div id="ir_agregar_enf">
                                <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('aceptar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php echo site_url("enfermedad/registro_enfermedad");?>">
                            </div>
                            <div id="ir_modificar_lista">
                                <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('modificar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php echo site_url("enfermedad/registro_enfermedad");?>">
                            </div>
                        <!--
                            <div id="ir_modificar_ver">
                                <a href="javascript: void(0)" onClick="activar_objetos()"> <?php //echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0'))?>&nbsp;<?php //echo $this->lang->line('modificar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php //echo site_url("enfermedad/registro_enfermedad");?>">
                            </div>
                        -->
                    </td>
                </tr>        
            </table>
             <input type="hidden" name="id" id="id" value="<?php echo $id?>">         
            <!--<input type="hidden" name="url" id="url" value="<?php //echo $url?>">       -->        
            <input type="hidden" name="submenu" id="submenu" value="<?php echo $submenu?>">            
            <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
            
            </form>
<br>
<?php echo anchor("enfermedad/listar/".$start, "<< ".$this->lang->line("volver")) ?>
<?php //echo anchor("enfermedad/", "<< ".$this->lang->line("volver")) ?>        
