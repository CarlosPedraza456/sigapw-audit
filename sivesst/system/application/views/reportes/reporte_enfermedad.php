<script type="text/javascript">
   $(document).ready(function(){
     
        /* activando el jquery de los campos fechas */
   
        $("#fechaEnfini").datepicker({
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


        $("#fechaEnffin").datepicker({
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
                    <td colspan="4"><label style="width: 120px"><?php echo "Rango de Fechas";?>:</label></td>
                </tr>                
                <tr>
                    <td><label><?php echo "Desde";?>:</label></td>
                    <td>
                        <input type="text" name="fechaEnfini" id="fechaEnfini" readonly="readonly" value="<?php echo set_value("fechaEnfini",$fechaEnfini)?>">
                    </td>
                    <td><label style="width: 50px"><?php echo "Hasta";?>:</label></td>                   
                    <td>
                        <input type="text" name="fechaEnffin" id="fechaEnffin" readonly="readonly" value="<?php echo set_value("fechaEnffin",$fechaEnffin)?>">                        
                    </td>   
                </tr>   
                <tr>
                    <td>&nbsp;</td>
                    <td><?php echo form_error('fechaEnfini'); ?></td>
                    <td>&nbsp;</td>
                    <td><?php echo form_error('fechaEnffin'); ?></td>
                </tr>            
                <tr>
                    <td colspan="4"><div class="lh"></div></td>
                </tr>                   
                <tr>
                    <td colspan="4">&nbsp;</td>
                </tr>   
                <tr>
                    <td colspan="2">&nbsp;</td>
                    <td colspan="2">Nota: Seleccionar hasta un maximo de 5 variables</td>
                </tr>                            
                <tr>
                    <td><label><?php echo "Cedula Trabajador";?>:</label></td>
                    <td>
                    <input type="text" id="cedula" name="cedula" value="<?php echo set_value("cedula",$cedula)?>"><?php echo form_error('cedula'); ?>
                    </td>
                    <td colspan="2"><input type="checkbox" name="varcedula" id="var_cedula" <?php echo ($varcedula == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>                            
                <tr>
                    <td style="vertical-align: top"><label><?php echo "Proyecto";?>:</label></td>
                    <td>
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
                    <td colspan="2" style="vertical-align: top"><input type="checkbox" name="varlocalidad" id="varlocalidad" <?php echo ($varlocalidad == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>                
                <tr>
                    <td><label><?php echo "Clasificacion de la Enf.";?>:</label></td>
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
                    <td colspan="2"><input type="checkbox" name="varclasificacion" id="varclasificacion" <?php echo ($varclasificacion == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>
                <tr>
                    <td><label><?php echo "Discapacidad";?>:</label></td>
                    <td>
                        <select name="incapacidad" id="incapacidad">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar_todos'); ?></option>
                                <?php foreach($incapacidad as $resultado):
                                    if ($select_incapacidad == $resultado->cpk_incapacidad){
                                ?>
                                    <option value="<?php echo $resultado->cpk_incapacidad?>" selected><?php echo $resultado->c_nombre_incapacidad?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_incapacidad?>" <?php echo set_select("incapacidad",$resultado->cpk_incapacidad,$resultado->cpk_incapacidad==$incapacidad)?>><?php echo $resultado->c_nombre_incapacidad?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('incapacidad'); ?>                                                 
                    </td>
                    <td colspan="2"><input type="checkbox" name="varincapacidad" id="varincapacidad" <?php echo ($varincapacidad == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>
                <tr>
                    <td colspan="4">&nbsp;</td>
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
        echo anchor("reporteenfermedad/index", "<< ".$this->lang->line("volver")); 
    }
?>