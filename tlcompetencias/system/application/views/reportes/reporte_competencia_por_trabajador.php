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

    function obtener_excel(){        
            var url=$("#urlexcel").val()+"/"+$("#nombre_reporte").val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();
    }

    function Abrir_ventana (pagina) {
        var opciones="toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=1060, height=780, top=20, left=80";
        /*window.open("http://localhost/sivesst/reportes/php/IndicadordeAccidentabilidad1.html","",opciones);*/
        window.open(pagina,"",opciones);

    }

        
    /* var checkBoxs = $('#formulario').children('input[type="checkbox"]:checked');
 alert(checkBoxs.length);

      */  

    
    
</script>

<br>
<h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>

<form action="" method="post" id="formulario" name="formulario" class="der">             

<h3><?php //echo "Registro de Accidentes"?></h3>    
        <table border="0">              
                <tr>
                    <td colspan="4"><label style="width: 200px"><?php echo "Periodo de Evaluacion";?>:</label></td>
                </tr>                
                <tr>
                    <td><label><?php echo "Desde";?>:</label></td>
                    <td>
                        <input type="text" name="fechaini" id="fechaini" readonly="readonly" value="<?php echo set_value("fechaini",$fechaini)?>">*
                    </td>
                    <td><label style="width: 50px"><?php echo "Hasta";?>:</label></td>                   
                    <td>
                        <input type="text" name="fechafin" id="fechafin" readonly="readonly" value="<?php echo set_value("fechafin",$fechafin)?>">*
                    </td>   
                </tr>  
                <tr>
                    <td>&nbsp;</td>
                    <td><?php echo form_error('fechaini'); ?></td>
                    <td>&nbsp;</td>
                    <td><?php echo form_error('fechafin'); ?></td>
                </tr>      
                <tr>
                    <td><label><?php echo "Cedula Trabajador";?>:</label></td>
                    <td>
                    <input type="text" id="cedula" name="cedula" value="<?php echo set_value("cedula",$cedula)?>">*
                    <?php echo form_error('cedula'); ?>
                    </td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>      
        </table>
<!--
        <table border="0">
                <tr>
                    <td><label><?php echo " Fecha de Eval";?>:</label></td>
                    <td colspan="2">
                        <input type="text" name="fechaini" id="fechaini" readonly="readonly" value="<?php echo set_value("fechaini",$fechaini)?>">*
                    </td>
                    <td><?php echo form_error('fechaini'); ?></td>                    
                </tr>  
                <tr>
                    <td><label><?php echo "Cedula";?>:</label></td>
                    <td colspan="2">
                    <input type="text" id="cedula" name="cedula" value="<?php echo set_value("cedula",$cedula)?>">*
                    </td>
                    <td><?php echo form_error('cedula'); ?></td>                    
                </tr>                            
            </table>
-->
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
                    <!--<b><?php echo "Reiniciar:";?></b><a href="javascript: void(0)" onClick="reiniciar()"><?php //echo img(array("src"=>'imagenes/admin/redo.png',"border"=>'0',"title"=>'Reniciar'))?></a>-->
                    <?php echo $preview_web; ?>
                    &nbsp;&nbsp;<a href="javascript: void(0)" onClick="obtener_pdf()"><?php echo img(array("src"=>'imagenes/admin/pdf.png',"border"=>'0',"title"=>'Exportar a Pdf'))?></a>
                    &nbsp;&nbsp;<a href="javascript: void(0)" onClick="obtener_excel()"><?php echo img(array("src"=>'imagenes/admin/excel.png',"border"=>'0',"title"=>'Exportar a Excel'))?></a>
                    </td>
                </tr>      
        <?php }?>
        </table>
        <input type="hidden" name="url" id="url" value="<?php echo $url?>"> 
        <input type="hidden" name="urlpdf" id="urlpdf" value="<?php echo $urlpdf?>"> 
        <input type="hidden" name="urlexcel" id="urlexcel" value="<?php echo $urlexcel?>"> 
        <input type="hidden" name="nombre_reporte" id="nombre_reporte" value="<?php echo $nombre_reporte;?>"> 
        <input type="hidden" name="id" id="id" value="<?php echo $id?>">         
        <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
</form>
<br>
<?php 
    if (!$exportar){ 
        echo anchor("reportecompetenciasxtrabajador/index", "<< ".$this->lang->line("volver")); 
    }
?>