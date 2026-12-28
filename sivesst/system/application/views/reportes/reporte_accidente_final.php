<script type="text/javascript">
    
   new YAHOO.Hack.FixIESelectWidth( 'severidadHumanaR' ); // siendo combojuegos el ID del combo para ampliar combos ex IE
   new YAHOO.Hack.FixIESelectWidth( 'severidadHumanaP' ); // siendo combojuegos el ID del combo para ampliar combos ex IE
   new YAHOO.Hack.FixIESelectWidth( 'severidadAmbienteR' ); // siendo combojuegos el ID del combo para ampliar combos ex IE
   new YAHOO.Hack.FixIESelectWidth( 'severidadAmbienteP' ); // siendo combojuegos el ID del combo para ampliar combos ex IE
   new YAHOO.Hack.FixIESelectWidth( 'severidadMaterialR' ); // siendo combojuegos el ID del combo para ampliar combos ex IE
   new YAHOO.Hack.FixIESelectWidth( 'severidadMaterialP' ); // siendo combojuegos el ID del combo para ampliar combos ex IE
   
   var variables = "";
   
   $(document).ready(function(){
     
        /* activando el jquery de los campos fechas */
   
        $("#fechaAccini").datepicker({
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

        $("#cedula").change(function(){
                verificar_datos(0); 
        });    

   });
    
    //function ir_exportar(extension){        
    function ir_exportar(){        
        verificar_datos(1); 
    }

   
    function verificar_datos(ind){ 
    
            variables = "cedula=" + $("#cedula").val();
            variables+= "&fecha_acc=" + $("#fechaAccini").val();
            variables+= "&accion=" + $("#accion").val();
            //alert(variables);
            $.post("<?php echo site_url("reporteaccidentefinal/verificar_reporte_registrado")?>",
                    /*{
                        "e": $("#cedula_medico").val()
                    },*/
                    variables,
                    function(data){
                        //alert(data);
                        if (data!=0){
                            alert('El reporte final para este evento ya fue registrado - Ir Listado');
                        }else{
                            if (ind == 1){
                                var url=$("#url").val();
                                $('#formulario').attr("action", url);
                                $('#formulario').submit();
                            }
                        }
                    }
            ); 
                
                
    }

    function obtener_pdf(){        
            var url=$("#urlpdf").val()+"/"+$("#nombre_reporte").val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();
    }
    
    function ir_listado(){
            var url=$("#urllistado").val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();        
    }

    function guardar_reporte_pdf(){ 
        //alert($("#url_guardar_reporte_pdf").val()+" - " + $("#nombre_reporte").val());
            //var url=$("#url_guardar_reporte_pdf").val()+"/"+$("#nombre_reporte").val();
            //$('#formulario').attr("action", url);
            //$('#formulario').submit();
            
	$.alerts.okButton="Aceptar";
	$.alerts.cancelButton="Cancelar";

        jConfirm("¿Esta usted seguro que desea guardar este reporte?", "", function(r){
            if (r) {
                //procesar_links(url);
                
                variables = "nombre_reporte_accidente=" + $("#nombre_reporte").val();
                variables+= "&fecha_reporte=" + $("#fecha_reporte").val();
                variables+= "&loc_reporte=" + $("#localidad_acc").val();
                variables+= "&id_acc_trab=" + $("#id_acc_trab").val();
                variables+= "&accion=" + $("#accion").val();
                variables+= "&id_reporte=" + $("#id_reporte").val();
                
                //alert(variables);
                
                $.post("<?php echo site_url("reporteaccidentefinal/guardar_reporte_pdf")?>",
                        variables,
                        function(data){
                            //alert(data);
                            if (data == true){
                                alert("El reporte se ha guardado exitosamente.");
                            }else{
                                alert("Error al guardar el reporte.");
                            }
                        },
                        "html"
                ); 
                
            }
        }); 
            
            
    }

    
</script>
<form action="" method="post" id="formulario" name="formulario" class="der">             

<h3><?php //echo "Registro de Accidentes"?></h3>   
<table style="width: 100%" border="0">
                <tr>
                    <td><label><?php echo "Fecha Accidente";?>:</label></td>
                    <td colspan="3">
                        <input type="text" name="fechaAccini" id="fechaAccini" readonly="readonly" value="<?php echo set_value("fechaAccini",$fechaAccini)?>"><?php echo form_error('fechaAccini'); ?>
                    </td>
                </tr>  
                <tr>
                    <td><label><?php echo "Cedula Trabajador";?>:</label></td>
                    <td colspan="3">
                    <input type="text" id="cedula" name="cedula" value="<?php echo set_value("cedula",$cedula)?>"><?php echo form_error('cedula'); ?>
                    </td>
                </tr>                            
                <tr>
                    <td colspan="4"><div class="lh"></div></td>
                </tr>                   
                <tr>
                    <td colspan="4">&nbsp;</td>
                </tr>                   
                <tr>
                    <td><label><?php echo "Antecedentes";?></label></td>
                    <td colspan="2"><textarea style="width: 450px" cols="3" rows="3" name="antecedente" id="antecedente"><?php echo set_value('antecedente',$antecedente); ?></textarea></td>
                    <td>&nbsp;</td>
                </tr>    
                <tr>
                    <td><label><?php echo "Diagnostico Medico";?></label></td>
                    <td colspan="2"><textarea style="width: 450px" cols="3" rows="3" name="diag_medico" id="diag_medico"><?php echo set_value('diag_medico',$diag_medico); ?></textarea></td>
                    <td>&nbsp;</td>
                </tr>    
                <tr>
                    <td><label><?php echo "Anexa Esquema?";?></label></td>
                    <td style="width: 10%">
                        <input type="radio" id="esquema" name="esquema" value="SI" class="esquema" <?php echo ($esquema == "SI" ? "checked" : ""); ?>><?php echo "SI"; ?> 
                    </td> 
                    <td>
                        <input type="radio" id="esquema" name="esquema" value="NO" class="esquema" <?php echo ($esquema == "NO" ? "checked" : ""); ?>><?php echo "NO"; ?>                    
                    </td> 
                    <td>&nbsp;</td> 
                </tr>                   
                <tr>
                    <td><label><?php echo "Accion Inmediata";?></label></td>
                    <td colspan="2"><textarea style="width: 450px" cols="3" rows="3" name="accion_inmediata" id="accion_inmediata"><?php echo set_value('accion_inmediata',$accion_inmediata); ?></textarea></td>
                    <td>&nbsp;</td>
                </tr>    
                <tr>
                    <td><label><?php echo "Severidad:";?></label></td>
                    <td colspan="3">
                        &nbsp;
                    </td>
                </tr>    
                <tr>
                    <td><label><?php echo "Consecuencia Humana";?></label></td>
                    <td colspan="2">
                        <span class="select-box">                          
                            <?php echo form_dropdown('severidadHumanaR', $severidadHumana, $select_severidadHumanaR,"id='severidadHumanaR'; style='font-size: 10px'");?>
                        </span> 
                        &nbsp;
                        <?php echo form_dropdown('nivelSeveridadhr', $nivelSeveridad, $select_nivelSeveridadhr,"id='nivelSeveridadht'; style='width: 45px; font-size: 10px'",$nombre_nivelSeveridad);?>                        
                        <?php echo "N. Real";?>
                        <br>
                        <span class="select-box">                          
                        <?php echo form_dropdown('severidadHumanaP', $severidadHumana, $select_severidadHumanaP,"id='severidadHumanaP'; style='font-size: 10px'");?>
                        </span> 
                        &nbsp;
                        <?php echo form_dropdown('nivelSeveridadhp', $nivelSeveridad, $select_nivelSeveridadhp,"id='nivelSeveridadhp'; style='width: 45px; font-size: 10px'", $nombre_nivelSeveridad);?>
                        <?php echo "N. Potencial";?>
                    </td>
                    <td>&nbsp;</td>
                </tr>    
                <tr>
                    <td><label><?php echo "Consecuencia Ambiental";?></label></td>
                    <td colspan="2">
                        <span class="select-box">                          
                        <?php echo form_dropdown('severidadAmbienteR', $severidadAmbiente, $select_severidadAmbienteR,"id='severidadAmbienteR'; style='font-size: 10px'");?>
                        </span> 
                        &nbsp;
                        <?php echo form_dropdown('nivelSeveridadar', $nivelSeveridad, $select_nivelSeveridadar,"id='nivelSeveridadar'; style='width: 45px; font-size: 10px'", $nombre_nivelSeveridad);?>                        
                        <?php echo "N. Real";?>
                        <br>
                        <span class="select-box">                          
                        <?php echo form_dropdown('severidadAmbienteP', $severidadAmbiente, $select_severidadAmbienteP,"id='severidadAmbienteP'; style='font-size: 10px'");?>
                        </span> 
                        &nbsp;
                        <?php echo form_dropdown('nivelSeveridadap', $nivelSeveridad, $select_nivelSeveridadap,"id='nivelSeveridadap'; style='width: 45px; font-size: 10px'", $nombre_nivelSeveridad);?>
                        <?php echo "N. Potencial";?>
                    </td>
                    <td>&nbsp;</td>
                </tr>    
                <tr>
                    <td><label><?php echo "Consecuencia Material";?></label></td>
                    <td colspan="2">
                        <span class="select-box">                          
                        <?php echo form_dropdown('severidadMaterialR', $severidadMaterial, $select_severidadMaterialR,"id='severidadMaterialR'; style='font-size: 10px'");?>
                        </span> 
                        &nbsp;
                        <?php echo form_dropdown('nivelSeveridadmr', $nivelSeveridad, $select_nivelSeveridadmr,"id='nivelSeveridadmr'; style='width: 45px; font-size: 10px'", $nombre_nivelSeveridad);?>                        
                        <?php echo "N. Real";?>
                        <br>
                        <span class="select-box">                          
                        <?php echo form_dropdown('severidadMaterialP', $severidadMaterial, $select_severidadMaterialP,"id='severidadMaterialP'; style='font-size: 10px'");?>
                        </span> 
                        &nbsp;
                        <?php echo form_dropdown('nivelSeveridadmp', $nivelSeveridad, $select_nivelSeveridadmp,"id='nivelSeveridadmp'; style='width: 45px; font-size: 10px'", $nombre_nivelSeveridad);?>
                        <?php echo "N. Potencial";?>
                    </td>
                    <td>&nbsp;</td>
                </tr>    
                <tr>
                    <td><label><?php echo "Anexa Arbol de Causa?";?></label></td>
                    <td style="width: 10%">
                        <input type="radio" id="arbol" name="arbol" value="SI" class="arbol" <?php echo ($arbol == "SI" ? "checked" : ""); ?>><?php echo "SI"; ?> 
                    </td> 
                    <td>
                        <input type="radio" id="arbol" name="arbol" value="NO" class="arbol" <?php echo ($arbol == "NO" ? "checked" : ""); ?>><?php echo "NO"; ?>                    
                    </td> 
                    <td>&nbsp;</td> 
                </tr>                   
                <tr>
                    <td><label><?php echo "Conclusion del Comite";?></label></td>
                    <td colspan="2"><textarea style="width: 450px" cols="3" rows="3" name="conclusion" id="conclusion"><?php echo set_value('conclusion',$conclusion); ?></textarea></td>
                    <td><?php echo form_error('conclusion'); ?></td>
                </tr>    
            </table>
        <br>

        <table align="center" border="0px" width="100%">
            
          <?php if ($exportar){ ?>
                <tr>            
                    <td align="right">
                    <b><?php echo "Ir Listado:";?></b>
                    &nbsp;&nbsp; <a href="javascript: void(0)" onClick="ir_listado()"><?php echo img(array("src"=>'imagenes/admin/documents.png',"border"=>'0',"title"=>'Ir Listado'))?></a>                       
                    &nbsp;&nbsp;
                    <b><?php echo "Exportar:";?></b>
                    &nbsp;&nbsp;
                    <a href="javascript: void(0)" onClick="ir_exportar()"><?php echo img(array("src"=>'imagenes/admin/chart.png',"border"=>'0',"title"=>'Exportar'))?></a>
                    &nbsp;&nbsp;&nbsp;
                    </td>
                </tr>        
        <?php }else{?>
                <tr>            
                    <td align="right">
                    <!--<b><?php //echo "Reiniciar:";?></b><a href="javascript: void(0)" onClick="reiniciar()"><?php //echo img(array("src"=>'imagenes/admin/redo.png',"border"=>'0',"title"=>'Reniciar'))?></a>-->
                    <?php echo $preview_web; ?>
                    &nbsp;&nbsp;<a href="javascript: void(0)" onClick="obtener_pdf()"><?php echo img(array("src"=>'imagenes/admin/pdf.png',"border"=>'0',"title"=>'Exportar a Pdf'))?></a>
                    &nbsp;&nbsp;<a href="javascript: void(0)" onClick="guardar_reporte_pdf()"><?php echo img(array("src"=>'imagenes/admin/save.png',"border"=>'0',"title"=>'Guardar Reporte Pdf'))?></a>
                    </td>
                </tr>      
        <?php }?>
        </table>
        <input type="hidden" name="url" id="url" value="<?php echo $url?>"> 
        <input type="hidden" name="urlpdf" id="urlpdf" value="<?php echo $urlpdf?>"> 
        <input type="hidden" name="urllistado" id="urllistado" value="<?php echo $urllistado?>"> 
        <input type="hidden" name="nombre_reporte" id="nombre_reporte" value="<?php echo $nombre_reporte;?>"> 
        <input type="hidden" name="fecha_reporte" id="fecha_reporte" value="<?php echo $fecha_reporte;?>"> 
        <input type="hidden" name="localidad_acc" id="localidad_acc" value="<?php echo $localidad_acc;?>"> 
        <input type="hidden" name="id_acc_trab" id="id_acc_trab" value="<?php echo $id_acc_trab?>">         
        <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
        <input type="hidden" name="id_reporte" id="id_reporte" value="<?php echo $id_reporte?>">
        <input type="hidden" name="mostrar_inf_evento" id="mostrar_inf_evento" value="<?php echo site_url("reporteaccidentefinal/mostrar_form_accidente////");?>">
</form>
<br>
<?php 
    if (!$exportar){ 
        echo anchor("reporteaccidentefinal/index", "<< ".$this->lang->line("volver")); 
    }
?>