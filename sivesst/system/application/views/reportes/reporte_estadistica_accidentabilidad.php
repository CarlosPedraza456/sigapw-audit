<script type="text/javascript">
   $(document).ready(function(){
     
        /* activar buscardor multiple*/
        $("select[multiple]").asmSelect({
                addItemTarget: 'bottom',
                removeLabel: 'eliminar',					// Text used in the "remove" link
                animate: false,
                highlight: false,
                sortable: true
        });  
     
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


<form action="" method="post" id="formulario" name="formulario" class="der">             

<h3><?php //echo "Estadistica Accidentabilidad x Proyectos"?></h3>    

<table border="0">
                <tr>
                    <td>
                        <input type="radio" id="tipoestadistica" name="tipoestadistica" value="1" class="tipoestadistica" <?php echo set_radio('tipoestadistica', '1', ($tipoestadistica=="1")); ?>><b><?php echo "Estadistica x Proyecto"; ?></b>
                    </td>
                    <td>
                        <input type="radio" id="tipoestadistica" name="tipoestadistica" value="2" class="tipoestadistica" <?php echo set_radio('tipoestadistica', '2', ($tipoestadistica=="2")); ?>><b><?php echo "Estadistica x Anos"; ?></b>
                    <?php echo form_error('tipoestadistica'); ?>
                    </td>
                </tr>  
                <tr>
                    <td colspan="2">&nbsp;</td>
                </tr>                
</table>
                
<table border="0">
                <tr>
                    <td>&nbsp;</td>
                    <td colspan="4"><label style="width: 120px"><?php echo "Rango de Fechas";?>:</label></td>
                </tr>                
                <tr>
                    <td>&nbsp;</td>
                    <td><label><?php echo "Desde";?>:</label></td>
                    <td>
                        <input type="text" name="fechaAccini" id="fechaAccini" readonly="readonly" value="<?php echo set_value("fechaAccini",$fechaAccini)?>"><?php echo form_error('fechaAccini'); ?>
                    </td>
                    <td><label><?php echo "Hasta";?>:</label></td>                   
                    <td>
                        <input type="text" name="fechaAccfin" id="fechaAccfin" readonly="readonly" value="<?php echo set_value("fechaAccfin",$fechaAccfin)?>"><?php echo form_error('fechaAccfin'); ?>                        
                    </td>   
                </tr>   
                <tr>
                    <td colspan="5">&nbsp;</td>
                </tr>    
                <tr>
                    <td>&nbsp;</td>
                    <td style="vertical-align: top"><label><?php echo "Proyecto";?>:</label></td>
                    <td>
                        <select id="localidad" multiple="multiple" name="localidad[]"  title="<?php echo $this->lang->line('seleccionar_todos'); ?>">                                        
                                <?php foreach($localidad as $resultado):
                                    if ($select_localidad == $resultado->cpk_localidad){
                                ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" <?php echo set_select("localidad",$resultado->cpk_localidad,$resultado->cpk_localidad==$localidad)?>><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select><?php echo form_error('localidad'); ?>  
                    </td>
                    <td colspan="2">&nbsp;</td>
                </tr>                
                
<!--                
                <tr>
                    <td colspan="5">&nbsp;</td>
                </tr>                
                <tr>
                    <td colspan="5">
                        <input type="radio" id="tipoestadistica" name="tipoestadistica" value="2" class="tipoestadistica" <?php echo set_radio('tipoestadistica', '2', ($tipoestadistica=="2")); ?>><b><?php echo "Estadistica x Anos"; ?></b>
                    <?php //echo form_error('tipoestadistica'); ?>
                    </td>
                </tr>  
                <tr>
                    <td colspan="5">&nbsp;</td>
                </tr>                                
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>
                        <select name="tiempo" id="tiempo" >
                            <option value=""> <?php //echo "Seleccionar el Periodo"; ?> </option>
                            <?php //for($ano = 2 ; $ano <= 5; $ano++)
                            {
                            ?>
                            <option value="<?php //echo $ano; ?>"> <?php echo $ano; ?></option>
                            <?php


                            }
                            ?>
                        </select> 
                        <?php //echo form_error('tiempo'); ?>
                    </td>
                    <td><label><?php //echo "A partir del";?>:</label></td>                   
                    <td>
                        <select name="ano" id="ano" >
                            <option value=""> <?php //echo "Seleccionar el ano";?> </option>
                            <?php //for($ano = 1995 ; $ano <= (date("Y"))-1; $ano++)
                            {
                            ?>
                            <option value="<?php //echo $ano; ?>"> <?php //echo $ano; ?></option>
                            <?php


                            }
                            ?>
                        </select> 
                        <?php //echo form_error('ano'); ?>
                    </td>   
                </tr>   
                <tr>
                    <td colspan="5">&nbsp;</td>
                </tr>  

-->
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
                    <!--<b><?php echo "Reiniciar:";?></b><a href="javascript: void(0)" onClick="reiniciar()"><?php //echo img(array("src"=>'imagenes/admin/redo.png',"border"=>'0',"title"=>'Reniciar'))?></a>-->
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
        echo anchor($base_url, "<< ".$this->lang->line("volver")); 
    }
?>