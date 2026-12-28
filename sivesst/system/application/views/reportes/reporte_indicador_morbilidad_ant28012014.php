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
            
   //$("#buscar").change(function(){   
       
        $.post("<?php echo site_url("indicadormorbilidad/consulta_trabajadores")?>",
                {
                    "e": $(this).val()
                },
                function(data){
                    $("#por_trabajador").html(data);
                },
                "html"
        );    
            
   //});          
    
});    

    //function ir_exportar(extension){        
    function ir_exportar(){        
            //var url=$("#url").val()+"/"+extension;
            var url=$("#url").val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();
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
                
                variables = "nombre_reporte_ind_morb=" + $("#nombre_reporte").val();
                variables+= "&fecha_reporte=" + $("#fecha_reporte").val();
                variables+= "&loc_reporte=" + $("#localidad_reporte").val();
                
                //alert(variables);
                
                $.post("<?php echo site_url("indicadormorbilidad/guardar_reporte_pdf")?>",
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
<table style="width: 100%" border="0">
                <tr>
                    <td>
                        <a href="javascript: void(0)" onClick="ir_listado()"><?php echo img(array("src"=>'imagenes/admin/documents.png',"border"=>'0',"title"=>'Ir Listado'))?></a>&nbsp;&nbsp;<b><?php echo "Ir Listado";?></b>                        
                    </td>
                </tr>  
</table>
<br>
<form action="" method="post" id="formulario" name="formulario" class="der">             

<h3><?php //echo "Estadistica Accidentabilidad x Proyectos"?></h3>    
        <table border="0">
                <tr>
                    <td colspan="3">&nbsp;</td>
                </tr>                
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
                <tr>
                    <td style="vertical-align: top"><label><?php echo "Proyecto:";?></label></td>
                    <td colspan="2">
                         <select id="localidad" multiple="multiple" name="localidad[]"  title="<?php echo $this->lang->line('seleccionar_todos'); ?>">                                        
                                <?php foreach($localidad as $resultado):
                                    if ($select_localidad == $resultado->cpk_localidad){
                                ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" ><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select><?php echo form_error('localidad'); ?>  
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
                    <!--<b><?php //echo "Exportar:";?></b>&nbsp;&nbsp;<a href="javascript: void(0)" onClick="ir_exportar('html')"><?php //echo img(array("src"=>'imagenes/admin/html.png',"border"=>'0',"title"=>'Exportar'))?></a> -->
                    <b><?php echo "Exportar:";?></b>&nbsp;&nbsp;<a href="javascript: void(0)" onClick="ir_exportar()"><?php echo img(array("src"=>'imagenes/admin/chart.png',"border"=>'0',"title"=>'Exportar'))?></a>
                    <!--&nbsp;<a href="javascript: void(0)" onClick="Abrir_ventana('<?php //echo "http://localhost/sivesst/reportes/php/ReporteAccidentes07092012-133716PM1.html";?>')" ><?php //echo img(array("src"=>'imagenes/admin/html.png', "title"=>"ver"))?></a>-->
                    <!--&nbsp;<a href="javascript: void(0)" onClick="ir_exportar('pdf')"><?php //echo img(array("src"=>'imagenes/admin/pdf.png',"border"=>'0',"title"=>'Pdf'))?></a>-->
                    <!--&nbsp;<a href="javascript: void(0)" onClick="ir_exportar('xls')"><?php //echo img(array("src"=>'imagenes/admin/excel.png',"border"=>'0',"title"=>'Excel'))?></a> -->
                    &nbsp;&nbsp;&nbsp;<?php //echo $preview_web; ?>
                    </td>
                    <!--
                    <td align="right">
                        <a href="<?php //echo $url_html; ?>" target="_blank"><?php//echo img(array("src"=>'imagenes/admin/open_browser.png',"border"=>'0'))?>&nbsp;<?php //echo "Abrir Web";?></a>
                    </td>
                    <td align="right">
                            <a href="javascript: void(0)" onClick="ir_exportar()"> <?php //echo //img(array("src"=>'imagenes/admin/chart.png',"border"=>'0'))?>&nbsp;<?php //echo "Generar Reporte";?></a>
                            <input type="hidden" name="url" id="url" value="<?php //echo site_url("reporteaccidente/exportar_accidentes");?>">
                    </td>
                    -->
              <!--<input type="hidden" name="url" id="url" value="<?php //echo site_url("reporteaccidente/exportar_accidentes");?>"> -->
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
        <input type="hidden" name="localidad_reporte" id="localidad_reporte" value="<?php echo $localidad_reporte;?>"> 
        <input type="hidden" name="id" id="id" value="<?php echo $id?>">         
        <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
</form>
<br>
<?php 
    if (!$exportar){ 
        echo anchor("indicadormorbilidad/index", "<< ".$this->lang->line("volver")); 
    }
?>