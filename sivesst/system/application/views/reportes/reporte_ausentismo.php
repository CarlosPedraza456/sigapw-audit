<script type="text/javascript">
   $(document).ready(function(){

        /* activando el jquery de los campos fechas */
   
        $("#fechaini").datepicker({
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


          if ($('input[name=tipo]:checked', '#formulario').val() == "0"){
                //alert("t0");
                    $('#busqueda_clasificacion_reposo').hide();                 
                    $('#mostrar_clasificacion_accidentes').hide();                 
                    $('#mostrar_clasificacion_enfermedades').hide();                 
                    $('#mostrar_motivos_permiso').hide();                 
          }   
          if ($('input[name=tipo]:checked', '#formulario').val() == "1"){
                //alert("t1");
                    $('#busqueda_clasificacion_reposo').show();                 
                    $('#mostrar_clasificacion_accidentes').hide();                 
                    $('#mostrar_clasificacion_enfermedades').hide();  
                    $('#mostrar_motivos_permiso').hide();                 
          }
          if ($('input[name=tipo]:checked', '#formulario').val() == "2"){
                //alert("t2");
                    $('#busqueda_clasificacion_reposo').hide();                 
                    $('#mostrar_clasificacion_accidentes').hide();                 
                    $('#mostrar_clasificacion_enfermedades').hide();                 
                    $('#mostrar_motivos_permiso').show();                 
          }

        $(".tipo").click(function(){
                if($(this).val()=="1"){
                    $('#busqueda_clasificacion_reposo').show();                 
                    $('#mostrar_clasificacion_accidentes').hide();                 
                    $('#mostrar_clasificacion_enfermedades').hide();                 
                    $('#mostrar_motivos_permiso').hide();                 
                }
                if($(this).val()=="2"){
                    $('#busqueda_clasificacion_reposo').hide();                 
                    $('#mostrar_clasificacion_accidentes').hide();                 
                    $('#mostrar_clasificacion_enfermedades').hide();                 
                    $('#mostrar_motivos_permiso').show();                 
                }
                if($(this).val()=="0"){
                    $('#busqueda_clasificacion_reposo').hide();                 
                    $('#mostrar_clasificacion_accidentes').hide();                 
                    $('#mostrar_clasificacion_enfermedades').hide();                 
                    $('#mostrar_motivos_permiso').hide();                 
                }
        }); 
        
        
          if (($('input[name=tipo]:checked', '#formulario').val() == "1")&&($('input[name=clasificacion]:checked', '#formulario').val() == "0")){
                    $('#mostrar_clasificacion_accidentes').hide();                 
                    $('#mostrar_clasificacion_enfermedades').hide();                 
                //alert("e");
          }   
          if (($('input[name=tipo]:checked', '#formulario').val() == "1")&&($('input[name=clasificacion]:checked', '#formulario').val() == "1")){
                //alert("a");
                    $('#mostrar_clasificacion_accidentes').show();                 
                    $('#mostrar_clasificacion_enfermedades').hide();                 
          }
          if (($('input[name=tipo]:checked', '#formulario').val() == "1")&& ($('input[name=clasificacion]:checked', '#formulario').val() == "2")){
                    alert("aaaa");
                    $('#mostrar_clasificacion_accidentes').hide();                 
                    $('#mostrar_clasificacion_enfermedades').show();           
          }

        
        
        $(".clasificacion").click(function(){
                if($(this).val()=="1"){
                    $('#mostrar_clasificacion_accidentes').show();                 
                    $('#mostrar_clasificacion_enfermedades').hide();                 
                }
                if($(this).val()=="2"){
                    //alert("xxxxxxxxxx");
                    $('#mostrar_clasificacion_accidentes').hide();                 
                    $('#mostrar_clasificacion_enfermedades').show();                 
                }
                if($(this).val()=="0"){
                    $('#mostrar_clasificacion_accidentes').hide();                 
                    $('#mostrar_clasificacion_enfermedades').hide();                 
                }
        });         
        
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

    
</script>

<br>

<form action="" method="post" id="formulario" name="formulario" class="der">             

<h3><?php //echo "Registro de Accidentes"?></h3>    
        <table border="0">
                <tr>
                    <td><input type="radio" id="tipo" name="tipo" value="0" class="tipo" <?php echo set_radio('tipo', '0', ($tipo=="0")); ?>><?php echo "Todos"; ?>
                        <?php //echo "Labor Habitual"; ?> <!--<input type="checkbox" name="labor" id="labor" <?php //echo ($labor == 1 ? "checked" : ""); ?> ><?php //echo form_error('labor'); ?> -->
                    </td> 
                    <td><input type="radio" id="tipo" name="tipo" value="1" class="tipo" <?php echo set_radio('tipo', '1', ($tipo=="1")); ?>><?php echo "Reposo"; ?>
                        <?php //echo "Labor Habitual"; ?> <!--<input type="checkbox" name="labor" id="labor" <?php //echo ($labor == 1 ? "checked" : ""); ?> ><?php //echo form_error('labor'); ?> -->
                    </td> 
                    <td><input type="radio" id="tipo" name="tipo" value="2" class="tipo" <?php echo set_radio('tipo', '2', ($tipo=="2")); ?>><?php echo "Permiso"; ?>
                        <?php //echo "Labor Habitual"; ?> <!--<input type="checkbox" name="labor" id="labor" <?php //echo ($labor == 1 ? "checked" : ""); ?> ><?php //echo form_error('labor'); ?> -->
                    </td> 
                    <td>&nbsp;</td>                    
                </tr>                
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>                    
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>     
                <tr>
                    <td colspan="5"><label style="width: 120px"><?php echo "Rango de Fechas";?>:</label></td>
                </tr>                
                <tr>
                    <td><label><?php echo "Desde";?>:</label></td>
                    <td colspan="2">
                        <input type="text" name="fechaini" id="fechaini" readonly="readonly" value="<?php echo set_value("fechaini",$fechaini)?>">
                    </td>
                    <td><label style="width: 50px"><?php echo "Hasta";?>:</label></td>                   
                    <td>
                        <input type="text" name="fechafin" id="fechafin" readonly="readonly" value="<?php echo set_value("fechafin",$fechafin)?>">                        
                    </td>   
                </tr>   
                <tr>
                    <td>&nbsp;</td>
                    <td colspan="2"><?php echo form_error('fechaini'); ?></td>
                    <td>&nbsp;</td>                   
                    <td><?php echo form_error('fechafin'); ?></td>
                </tr>   
                <tr>
                    <td colspan="5"><div class="lh"></div></td>
                </tr>                   
                <tr>
                    <td colspan="5">&nbsp;</td>
                </tr>               
                <tr>
                    <td><label><?php echo "Cedula Trabajador";?>:</label></td>
                    <td colspan="2">
                    <input type="text" id="cedula" name="cedula" value="<?php echo set_value("cedula",$cedula)?>"><?php echo form_error('cedula'); ?>
                    </td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>                            
                <tr>
                    <td style="vertical-align: top"><label><?php echo "Proyecto";?>:</label></td>
                    <td colspan="2">
                        <select name="localidad" id="localidad" >
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($localidad as $resultado):
                                    if ($select_localidad == $resultado->cpk_localidad){
                                ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" <?php echo set_select("localidad",$resultado->cpk_localidad,$resultado->cpk_localidad==$localidad)?>><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select><?php echo form_error('localidad'); ?>                                                                                                                        
                    </td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>  
            </table>
<div id="mostrar_motivos_permiso">
        <table border="0">
                <tr>
                    <td><label><?php echo "Motivo del Permiso";?>:</label></td>
                    <td colspan="2">
                        <select name="motivo" id="motivo">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($motivo as $resultado):
                                    if ($select_motivo == $resultado->cpk_motivo){
                                ?>
                                    <option value="<?php echo $resultado->cpk_motivo?>" selected><?php echo $resultado->c_nombre_permiso?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_motivo?>" <?php echo set_select("motivo",$resultado->cpk_motivo,$resultado->cpk_motivo==$motivo)?>><?php echo $resultado->c_nombre_permiso?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('motivo'); ?>                       </td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>  
            </table>
</div>
<br>
<div id="busqueda_clasificacion_reposo">
        <table border="0">
                <tr>
                    <td><input type="radio" id="clasificacion" name="clasificacion" value="0" class="clasificacion" <?php echo set_radio('tipo', '0', ($clasificacion=="0")); ?>><?php echo "Todos"; ?>
                        <?php //echo "Labor Habitual"; ?> <!--<input type="checkbox" name="labor" id="labor" <?php //echo ($labor == 1 ? "checked" : ""); ?> ><?php //echo form_error('labor'); ?> -->
                    </td> 
                    <td><input type="radio" id="clasificacion" name="clasificacion" value="1" class="clasificacion" <?php echo set_radio('tipo', '1', ($clasificacion=="1")); ?>><?php echo "Clasificacion de Accidentes"; ?>
                        <?php //echo "Labor Habitual"; ?> <!--<input type="checkbox" name="labor" id="labor" <?php //echo ($labor == 1 ? "checked" : ""); ?> ><?php //echo form_error('labor'); ?> -->
                    </td> 
                    <td><input type="radio" id="clasificacion" name="clasificacion" value="2" class="clasificacion" <?php echo set_radio('tipo', '2', ($clasificacion=="2")); ?>><?php echo "Clasificacion de Enfermedades"; ?>
                        <?php //echo "Labor Habitual"; ?> <!--<input type="checkbox" name="labor" id="labor" <?php //echo ($labor == 1 ? "checked" : ""); ?> ><?php //echo form_error('labor'); ?> -->
                    </td> 
                    <td>&nbsp;</td>                    
                </tr>                
                
            </table>
</div>    
<br>
<div id="mostrar_clasificacion_accidentes">
            <table border="0">
                <tr>
                    <td><label><?php echo "Clasif. Acc.";?>:</label></td>
                    <td colspan="2">
                        <select name="clasificacion_accidente" id="clasificacion_accidente">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($clasificacion_accidente as $resultado):
                                    if ($select_clasificacion_accidente == $resultado->cpk_clasificacion){
                                ?>
                                    <option value="<?php echo $resultado->cpk_clasificacion?>" selected><?php echo $resultado->c_nombre_clasificacion?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_clasificacion?>" <?php echo set_select("clasificacion_accidente",$resultado->cpk_clasificacion,$resultado->cpk_clasificacion==$clasificacion_accidente)?>><?php echo $resultado->c_nombre_clasificacion?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('clasificacion_accidente'); ?>                          
                    </td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>  
            </table>
</div>
<div id="mostrar_clasificacion_enfermedades">
        <table border="0">
                <tr>
                    <td><label><?php echo "Clasif. Enf.";?>:</label></td>
                    <td colspan="2">
                        <select name="clasificacion_enfermedad" id="clasificacion_enfermedad">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($clasificacion_enfermedad as $resultado):
                                    if ($select_clasificacion_enfermedad == $resultado->cpk_clasificacion){
                                ?>
                                    <option value="<?php echo $resultado->cpk_clasificacion?>" selected><?php echo $resultado->c_nombre_clasificacion?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_clasificacion?>" <?php echo set_select("clasificacion_enfermedad",$resultado->cpk_clasificacion,$resultado->cpk_clasificacion==$clasificacion_enfermedad)?>><?php echo $resultado->c_nombre_clasificacion?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('clasificacion_enfermedad'); ?>                          
                    </td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>  
            </table>
</div>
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
                    </td>
                </tr>      
        <?php }?>
        </table>
        <input type="hidden" name="url" id="url" value="<?php echo $url?>"> 
        <input type="hidden" name="urlpdf" id="urlpdf" value="<?php echo $urlpdf?>"> 
        <input type="hidden" name="nombre_reporte" id="nombre_reporte" value="<?php echo $nombre_reporte;?>"> 
        <input type="hidden" name="id" id="id" value="<?php echo $id?>">         
        <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
        
</form>
<br>
<?php 
    if (!$exportar){ 
        echo anchor("reporteausentismo/index", "<< ".$this->lang->line("volver")); 
    }
?>