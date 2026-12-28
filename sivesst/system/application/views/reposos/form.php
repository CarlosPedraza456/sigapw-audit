<script type="text/javascript">
   $(document).ready(function(){
     
            /* activando todos los jquery de los campos fechas */
            $("#fechareposo").datepicker({
                dateFormat: "dd-mm-yy",
                //altField: "#fechapermiso",
                //altFormat: "yy-mm-dd",
                duration: '',
                /*beforeShow: function(){
                    var fecha=new Date();
                    $(this).datepicker("option","maxDate",fecha);
                }
                ,*/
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

            $("#fechaincorporacion").datepicker({
                dateFormat: "dd-mm-yy",
                //altField: "#fechareingreso",
                //altFormat: "yy-mm-dd",
                duration: '',
                /*beforeShow: function(){
                    var fecha=new Date();
                    $(this).datepicker("option","maxDate",fecha);
                }
                ,*/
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


          //alert($(".evento").val());
          if ($('input[name=tipo]:checked', '#formulario').val() == 1){
                //alert("a");
          //if($("#tipo").val()==1){
                $('#ir_fecha_accidente').show();                 
                $('#ir_fecha_enfermedad').hide();                  
          }else{
                //alert("e");
                $('#ir_fecha_accidente').hide();                 
                $('#ir_fecha_enfermedad').show();                  
          }   

        $(".evento").click(function(){
                if($(this).val()=="1"){
                    $('#ir_fecha_accidente').show();                 
                    $('#ir_fecha_enfermedad').hide();                 
                }else{
                    $('#ir_fecha_accidente').hide();                 
                    $('#ir_fecha_enfermedad').show();                 
                }
        });     

        /* activando y desactivando los campos del formulario de acuerdo a la accion: Agregar/Ver/Modificar */
        if($('#accion').val()=="Agregar"){
            $('#ir_agregar_rep').show();        
            $('#ir_modificar_lista').hide();        
            //$('#ir_modificar_ver').hide();
            if($("input[name=tipo]:checked").val()=="1"){
                $('#ir_fecha_accidente').show();                 
                $('#ir_fecha_enfermedad').hide();                  
            }else {
                if($("input[name=tipo]:checked").val()=="2"){
                    $('#ir_fecha_accidente').hide();                 
                    $('#ir_fecha_enfermedad').show(); 
                }else {
                    $('#ir_fecha_accidente').hide();                 
                    $('#ir_fecha_enfermedad').hide();                             
                }                
            }
            
            /*
            if($('#evento').val()!=""){
                if($('#evento').val()=="A"){
                        $('#ir_fecha_accidente').show();                 
                        $('#ir_fecha_enfermedad').hide();  
                }else{
                        $('#ir_fecha_accidente').hide();                 
                        $('#ir_fecha_enfermedad').show(); 
                }
            }else{
                $('#ir_fecha_accidente').hide();                 
                $('#ir_fecha_enfermedad').hide();                             
            }       
*/
        }


        if($('#accion').val()=="Modificar"){
            document.formulario.action =$('#url').val();
            $('#ir_agregar_rep').hide();        
            $('#ir_modificar_lista').show();        
            //$('#ir_modificar_ver').hide();                 
        }   


        if($('#accion').val()=="Ver"){
            inactivar_objetos();                        
        }else{                
            activar_objetos();            
        }
        
        

      
   });


    function inactivar_objetos(){   
    
          document.getElementById('causa').disabled = true;
          $("#fechareposo").datepicker('disable');
          $("#fechaincorporacion").datepicker('disable');
          $('#dias_perdidos').attr('disabled','disabled');
          $('#observacion').attr('disabled','disabled');
          $('input[name=tipo]').attr('disabled','disabled');
          document.getElementById('fecha_accidente').disabled = true;
          document.getElementById('fecha_enfermedad').disabled = true;
/*          
          if ($('input[name=tipo]:checked', '#formulario').val() == 1){
                //alert("a");
                $('#ir_fecha_accidente').show();                 
                $('#ir_fecha_enfermedad').hide();                  
          }else{
                //alert("e");
                $('#ir_fecha_accidente').hide();                 
                $('#ir_fecha_enfermedad').show();                  
          }   
          */
          
            if ($(this).is(':checked')){        
                $('#mostrar_fm').show();   
            }else{
                $('#mostrar_fm').hide();                   
            }          
          
          $('#ir_agregar_rep').hide();        
          $('#ir_modificar_lista').hide();        
          //$('#ir_modificar_ver').show();           
                     
    }     
        
     
    function activar_objetos(){        
                 
          document.getElementById('causa').disabled = false;
          $("#fechareposo").datepicker('enable');
          $("#fechaincorporacion").datepicker('enable');
          $('#dias_perdidos').attr('disabled','');
          $('#observacion').attr('disabled','');
          $('input[name=tipo]').attr('disabled','');
          document.getElementById('fecha_accidente').disabled = false;
          document.getElementById('fecha_enfermedad').disabled = false;          
          /*
            if($('#accion').val()=="Ver"){                     
                $('#ir_agregar_rep').hide();        
                $('#ir_modificar_lista').show();        
                $('#ir_modificar_ver').hide(); 
            }   
            */
            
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
        <form action="" method="post" id="formulario" name="formulario" class="der">               
        <table style="border:0px">
                <tr>
                    <td><label><?php echo "Fecha de Reposo";?></label></td>
                    <td>
                    <?php if ($accion != "Modificar"){ ?>    
                        <input type="text" name="fechareposo" id="fechareposo" readonly="readonly" value="<?php echo set_value("fechareposo",$fechareposo)?>">
                    <?php }else{ ?>    
                        <input type="text" name="fecha" id="fecha" readonly="readonly" value="<?php echo set_value("fecha",$fecha)?>">
                    <?php } ?>    
                     <?php echo form_error('fechareposo'); ?>
                     <?php echo form_error('error_fecha_accidente'); ?>
                     <?php echo form_error('error_fecha_enfermedad'); ?>
                    </td>
                    <td>*</td>
                </tr>
                <tr>
                    <td><label><?php echo "Fecha de Incorporacion";?></label></td>
                    <td>
                        <input type="text" name="fechaincorporacion" id="fechaincorporacion" readonly="readonly" value="<?php echo set_value("fechaincorporacion",$fechaincorporacion)?>">
                        <?php echo form_error('fechaincorporacion'); ?>
                       <!-- <input type="hidden" id="fechareingreso" name="fechareingreso" value="<?php //echo set_value("fechareingreso",$fechareingreso)?>"> -->
                    </td>
                    <td>*</td>
                </tr>
                <?php if ($accion == "Ver"){?>
                <tr>
                    <td><label><?php echo "Causa del Reposo";?></label></td>
                    <td><input type="text" id="causa" name="causa" value="<?php echo set_value("causa",$causa)?>"></td>
                    <td>*</td>
                </tr>        
                <tr>
                    <td><label><?php echo "Dias Perdidos";?></label></td>
                    <td><input type="text" id="dias_perdidos" name="dias_perdidos" value="<?php echo set_value("dias_perdidos",$dias_perdidos)?>"></td>
                    <td>*</td>
                </tr>        
                <?php } ?>                
                <tr>
                    <td><label><?php echo "Observacion";?></label></td>
                    <td><textarea cols="3" rows="3" name="observacion" id="observacion"><?php echo set_value('observacion',$observacion); ?></textarea><?php echo form_error('observacion'); ?></td>
                    <td>&nbsp;</td>
                </tr>   
                <tr>
                    <td><label><?php echo "Tipo Evento"?>:</label></td>
                    <!--<td><input type="radio" name="tipo_evento" id="tipo_evento2" value="1" <?php //if($tipo_evento == 1){echo set_radio('tipo_evento', '1', TRUE);}else{echo set_radio('tipo_evento', '1');}?> /> <?php //echo "Enfermedad";?></td> -->
                    <!-- <td><input type="radio" id="tipo" name="tipo" value="2" class="labor" <?php //echo ($tipo == "2" ? "checked" : ""); ?>><?php //echo "Enfermedad"; ?></td>  -->
                     <td><input type="radio" name="tipo" id="tipo" class="evento" value="2" <?php echo set_radio('tipo', '2', ($tipo=="E")); ?>><?php echo "Enfermedad";?></td>
                    <td>&nbsp;</td>                    
                    <td>&nbsp;</td>                    
                 </tr>
<!--
                <tr>
                    <td>&nbsp;</td>
                    <!--<td><input type="radio" name="tipo_evento" id="tipo_evento1" value="1" <?php //if($tipo_evento == 1){echo set_radio('tipo_evento', '1',TRUE);}else{echo set_radio('tipo_evento', '1');}?> /> <?php //echo "Accidente";?></td> -->
                    
                   <!--  <td><input type="radio" id="tipo" name="tipo" value="1" class="labor" <?php //echo ($tipo == "1" ? "checked" : ""); ?>><?php //echo "Accidente"; ?></td> -->
<!--                    
                    <td><input type="radio" name="tipo" id="tipo" class="evento" value="1" <?php echo set_radio('tipo', '1', ($tipo=="A")); ?>><?php echo "Accidente";?></td> 
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
				
-->
                <tr>
                    <td>&nbsp;</td>                    
                    <td><?php echo form_error('tipo'); ?></td>
                    <td>&nbsp;</td>                    
                    <td>&nbsp;</td>                    
                 </tr>
            </table>
    <div id="ir_fecha_accidente">
            <table style="border:0px">
                    <tr>
                        <td><label><?php echo "Escoger Fecha Accidente";?></label></td>
                        <td>
                            <select name="fecha_accidente" id="fecha_accidente">
                                <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                    <?php foreach($accidentes as $resultado):
                                        if ($select_accidentes == $resultado->cpk_accidente){
                                    ?>
                                        <option value="<?php echo $resultado->cpk_accidente?>" selected><?php echo date('d-m-Y', strtotime($resultado->c_fecha_accidente))?></option>
                                    <?php }else{ ?>
                                        <option value="<?php echo $resultado->cpk_accidente?>" <?php echo set_select("fecha_accidente",$resultado->cpk_accidente,$resultado->cpk_accidente==$accidentes)?>><?php echo date('d-m-Y', strtotime($resultado->c_fecha_accidente))?></option>
                                    <?php } endforeach;?>
                            </select> <?php echo form_error('fecha_accidente'); ?>                       
                        </td>
                    <td>*</td>
                    </tr>
            </table>     
    </div>       
    <div id="ir_fecha_enfermedad">
            <table style="border:0px">
                    <tr>
                        <td><label><?php echo "Escoger Fecha Enfermedad";?></label></td>
                        <td>
                            <select name="fecha_enfermedad" id="fecha_enfermedad">
                                <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                    <?php foreach($enfermedades as $resultado):
                                        if ($select_enfermedades == $resultado->cpk_enfermedad){
                                    ?>
                                        <option value="<?php echo $resultado->cpk_enfermedad?>" selected><?php echo date('d-m-Y', strtotime($resultado->c_fecha_diagnostico))?></option>
                                    <?php }else{ ?>
                                        <option value="<?php echo $resultado->cpk_enfermedad?>" <?php echo set_select("fecha_enfermedad",$resultado->cpk_enfermedad,$resultado->cpk_enfermedad==$enfermedades)?>><?php echo date('d-m-Y', strtotime($resultado->c_fecha_diagnostico))?></option>
                                    <?php } endforeach;?>
                            </select> <?php echo form_error('fecha_enfermedad'); ?>                        
                        </td>
                    <td>*</td>
                    </tr>
            </table>     
    </div> 
<br>
            <table align="center" style="border:0px; width:100%">
                <tr>            
                    <td align="right">
                        &nbsp;&nbsp;
                            <div id="ir_agregar_rep">
                                <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('aceptar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php echo site_url("reposo/registro_reposo");?>">
                            </div>
                            <div id="ir_modificar_lista">
                                <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('modificar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php echo site_url("reposo/registro_reposo");?>">
                            </div>
                            <!--<div id="ir_modificar_ver">
                                <a href="javascript: void(0)" onClick="activar_objetos()"> <?php //echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0'))?>&nbsp;<?php //echo $this->lang->line('modificar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php //echo site_url("reposo/registro_reposo");?>">
                            </div>
                            -->
                    </td>
                </tr>        
            </table>
             <input type="hidden" name="id" id="id" value="<?php echo $id?>">         
            <!--<input type="hidden" name="url" id="url" value="<?php //echo $url?>">             
            <input type="hidden" name="submenu" id="submenu" value="<?php //echo $submenu?>">   -->           
            <input type="hidden" name="evento" id="evento" value="<?php echo $evento?>">
            <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
            
            </form>
<br>
<?php echo anchor("reposo/listar/".$start, "<< ".$this->lang->line("volver")) ?>
<?php //echo anchor("reposo/index", "<< ".$this->lang->line("volver")) ?>        
