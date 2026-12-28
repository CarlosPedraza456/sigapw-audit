<script type="text/javascript">
 
   var variables = "";
 
$(document).ready(function(){    
     
            /* activar buscardor multiple*/
            $("select[multiple]").asmSelect({
                addItemTarget: 'bottom',
                removeLabel: 'eliminar',					// Text used in the "remove" link
                animate: false,
                highlight: false,
                sortable: true
            }); 
            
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


        $("#fechaAccfin").datepicker({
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
            
                    
        variables_trab = "cedula_elaborador=" + $("#cedula_elaborador").val();
        //alert(variables_trab);
        $.post("<?php echo site_url("indicadoraccidentabilidad/consulta_trabajadores")?>",
                variables_trab,
                function(data){
                    $("#por_trabajador").html(data);
                },
                "html"
        );    
            
/*            
        $('#nombre_elab').change(function(){
            var $selectedOption = $(this).find('option:selected');            
            alert($selectedOption.val());
            
        });    
*/          
                      
    
});   


    function ir_exportar(){
        verificar_datos(1); 
    }

   
    function verificar_datos(ind){ 
    
            variables = "fechaAccini=" + $("#fechaAccini").val();
            variables+= "&fechaAccfin=" + $("#fechaAccfin").val();
            variables+= "&localidad=" + $("#localidad").val();
            variables+= "&accion=" + $("#accion").val();
            
            $.post("<?php echo site_url("indicadoraccidentabilidad/verificar_reporte_registrado")?>",
                    variables,
                    function(data){
                         //alert(data);
                        if (data!=0){
                            alert('El indicador para este periodo y proyecto(s) ya fue registrado - Ir Listado');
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

/*
    function ir_exportar(){        
            var url=$("#url").val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();
    }
*/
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
                
                variables = "nombre_reporte_indicador=" + $("#nombre_reporte").val();
                variables+= "&fecha_reporte=" + $("#fecha_reporte").val();
                variables+= "&fechaAccini=" + $("#fechaAccini").val();
                variables+= "&fechaAccfin=" + $("#fechaAccfin").val();
                variables+= "&id_localidad=" + $("#id_localidad").val();
                variables+= "&localidad_reporte=" + $("#localidad_reporte").val();
                variables+= "&accion=" + $("#accion").val();
                variables+= "&id_reporte=" + $("#id_reporte").val();
                variables+= "&analisis=" + $("#analisis").val();
                variables+= "&causas=" + $("#causas").val();
                variables+= "&accion_cor=" + $("#accion_correctiva").val();
                variables+= "&observacion=" + $("#observacion").val();
                variables+= "&cedula_elaborador=" + $("#cedula_elaborador").val();
                variables+= "&revisadopor=" + $("#nombre_rev").val();
                variables+= "&cargo_rev=" + $("#cargo").val();

                //alert(variables);
                
                $.post("<?php echo site_url("indicadoraccidentabilidad/guardar_reporte_pdf")?>",
                        variables,
                        function(data){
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
<br>
<form action="" method="post" id="formulario" name="formulario" class="der">             

<h3><?php //echo "Estadistica Accidentabilidad x Proyectos"?></h3>    
<table border="0">
                <tr>
                    <td colspan="4"><label style="width: 120px"><?php echo "Rango de Fechas";?>:</label></td>
                </tr>                
                <tr>
                    <td><label style="width: 100px"><?php echo "Desde";?>:</label></td>
                    <td>
                        <input type="text" name="fechaAccini" id="fechaAccini" readonly="readonly" value="<?php echo set_value("fechaAccini",$fechaAccini)?>">
                    </td>
                    <td>&nbsp;&nbsp;<label style="width: 40px"><?php echo "Hasta";?>:</label></td>                   
                    <td>
                        <input type="text" name="fechaAccfin" id="fechaAccfin" readonly="readonly" value="<?php echo set_value("fechaAccfin",$fechaAccfin)?>">                        
                    </td>   
                </tr>   
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        <?php echo form_error('fechaAccini'); ?>
                    </td>
                    <td>&nbsp;</td>                   
                    <td>
                        <?php echo form_error('fechaAccfin'); ?>                        
                    </td>   
                </tr>  
</table>
        <table border="0">
<!--            
                <tr>
                    <td><label><?php echo "Periodo:";?></label></td>
                    <td>
                        <select name="mes" id="mes" style="width: 60px" >
                            <option value=""> <?php echo "Mes";?> </option>
                            <?php for($m = 1 ; $m <= 12; $m++)
                            {
                            ?>
                            <option value="<?php echo $m; ?>" <?php echo set_select("mes",$m,$m==$mes)?>> <?php echo $m; ?></option>
                            <?php } ?>
                        </select> 
                    </td>
                    <td>
                        <select name="ano" id="ano" >
                            <option value=""> <?php echo "Seleccionar el ano";?> </option>
                            <?php for($a = 1995 ; $a <= (date("Y")); $a++)
                            {
                            ?>
                            <option value="<?php echo $a; ?>" <?php echo set_select("ano",$a,$a==$ano)?>> <?php echo $a; ?></option>
                            <?php } ?>
                        </select> 
                    </td>
                </tr>   
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        <?php echo form_error('mes'); ?>                    
                    </td>
                    <td>
                        <?php echo form_error('ano'); ?>                    
                    </td>
                </tr>   
-->                
                <tr>
                    <td style="vertical-align: top"><label><?php echo "Proyecto:";?></label></td>
                    <td colspan="2">
                        <select id="localidad" multiple="multiple" name="localidad[]" title="<?php echo $this->lang->line('seleccionar_todos'); ?>">                                        
                            <?php foreach($localidad as $resultado): ?>
                                <?php $selected = false; ?>                          
                                <?php foreach($select_localidad as $resultado1): ?>
                                    <?php if ($resultado1->cpk_localidad == $resultado->cpk_localidad){ ?>
                                            <option value="<?php echo $resultado1->cpk_localidad?>" selected><?php echo $resultado1->c_nombre?></option>
                                        <?php $selected = true; ?>
                                    <?php } ?>
                                 <?php endforeach;?>                                    
                                <?php //if ((!$selected) && ($accion == "Agregar")){ ?>
                                <?php if (!$selected){ ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" <?php echo set_select("localidad",$resultado->cpk_localidad,$resultado->cpk_localidad==$localidad)?>><?php echo $resultado->c_nombre;?></option>                                                                            
                                <?php } ?>
                             <?php endforeach;?>                                       
                        </select> 
                        
                    </td>
                </tr>                  
                <tr>
                    <td><label><?php echo "Analisis:";?></label></td>
                    <td colspan="2">
                        <textarea style="width: 400px" cols="3" rows="3" name="analisis" id="analisis"><?php echo set_value('analisis',$analisis); ?></textarea><?php echo form_error('analisis'); ?>
                    </td>
                </tr>                  
                <tr>
                    <td><label><?php echo "Causas:";?></label></td>
                    <td colspan="2">
                        <textarea style="width: 400px" cols="3" rows="3" name="causas" id="causas"><?php echo set_value('causas',$causas); ?></textarea><?php echo form_error('causas'); ?>
                    </td>
                </tr>                  
                <tr>
                    <td><label><?php echo "Acciones:";?></label></td>
                    <td colspan="2">
                        <textarea style="width: 400px" cols="3" rows="3" name="accion_correctiva" id="accion_correctiva"><?php echo set_value('accion_correctiva',$accion_correctiva); ?></textarea><?php echo form_error('accion_correctiva'); ?>
                    </td>
                </tr>                  
                <tr>
                    <td><label style="width: 100px"><?php echo "Observaciones:";?></label></td>
                    <td colspan="2">
                        <textarea style="width: 400px" cols="3" rows="3" name="observacion" id="observacion"><?php echo set_value('observacion',$observacion); ?></textarea><?php echo form_error('observacion'); ?>
                    </td>
                </tr>  
                <tr>
                    <td><label style="width: 100px"><?php echo "Elaborado Por";?></label></td>
                    <td id="por_trabajador" colspan="2">
                        <?php echo form_dropdown();?>  
                    </td>
                </tr>  
<!--                
                <tr>
                    <td><label style="width: 100px"><?php echo "Elaborado Por";?></label></td>
                    <td colspan="2">
                        <select name="nombre_elab" id="nombre_elab" >
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($coordinador as $resultado):
                                    if ($select_coordinador == $resultado->cpk_cedula){
                                ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" selected><?php echo $resultado->c_apellido." ".$resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" <?php echo set_select("nombre_elab",$resultado->cpk_cedula,$resultado->cpk_cedula==$coordinador)?>><?php echo $resultado->c_apellido." ".$resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select><?php echo form_error('nombre_elab'); ?>                      
                    </td>
                </tr>  
-->
                <tr>
                    <td><label style="width: 100px"><?php echo "Revisador Por";?></label></td>
                    <td colspan="2">
                        <input type="text" id="nombre_rev" name="nombre_rev" value="<?php echo set_value("nombre_rev",$nombre_rev)?>"><?php echo form_error('nombre_rev'); ?>
                    </td>
                </tr>  
                <tr>
                    <td><label style="width: 100px"><?php echo "Cargo:";?></label></td>
                    <td colspan="2">
                        <input type="text" id="cargo" name="cargo" value="<?php echo set_value("cargo",$cargo)?>"><?php echo form_error('cargo'); ?>
                    </td>
                </tr>  
                <tr>
                    <td colspan="3">&nbsp;</td>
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
                        &nbsp;&nbsp;<a href="javascript: void(0)" onClick="ir_exportar()"><?php echo img(array("src"=>'imagenes/admin/chart.png',"border"=>'0',"title"=>'Exportar'))?></a>
                        &nbsp;&nbsp;&nbsp;
                        </td>
                    </tr>        
            <?php }else{?>
                    <tr>            
                        <td align="right">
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
        <input type="hidden" name="id_localidad" id="id_localidad" value="<?php echo $id_localidad;?>"> 
        <input type="hidden" name="localidad_reporte" id="localidad_reporte" value="<?php echo $localidad_reporte;?>"> 
        <input type="hidden" name="id" id="id" value="<?php echo $id?>">         
        <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
        <input type="hidden" name="id_reporte" id="id_reporte" value="<?php echo $id_reporte?>">
        <input type="hidden" name="cedula_elaborador" id="cedula_elaborador" value="<?php echo $cedula_elaborador?>">
</form>
<br>
<?php 
    if (!$exportar){ 
        echo anchor("indicadoraccidentabilidad/index", "<< ".$this->lang->line("volver")); 
    }
?>