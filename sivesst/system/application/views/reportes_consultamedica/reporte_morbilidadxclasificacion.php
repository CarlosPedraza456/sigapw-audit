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


          if ($('input[name=clasificacion]:checked', '#formulario').val() == 1){
                $('#ir_clasificacion_preventivas').show();                 
                $('#ir_clasificacion_origen').hide();                  
          }else{
                $('#ir_clasificacion_preventivas').hide();                 
                $('#ir_clasificacion_origen').show();                  
          }   

        $(".clasificacion").click(function(){
                if($(this).val()=="1"){
                    $('#ir_clasificacion_preventivas').show();                 
                    $('#ir_clasificacion_origen').hide();                 
                }else{
                    $('#ir_clasificacion_preventivas').hide();                 
                    $('#ir_clasificacion_origen').show();                 
                }
        });   
        
        
   });

    function ir_exportar(){        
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
                    <td>
                        <input type="radio" id="clasificacion" name="clasificacion" value="1" class="clasificacion" <?php echo set_radio('clasificacion', '1', ($clasificacion=="1")); ?>><b><?php echo "Evaluaciones Preventivas"; ?></b>
                    </td>
                    <td>
                        <input type="radio" id="clasificacion" name="clasificacion" value="2" class="clasificacion" <?php echo set_radio('clasificacion', '2', ($clasificacion=="2")); ?>><b><?php echo "Patologias segun Origen"; ?></b>
                    <?php echo form_error('tipoestadistica'); ?>
                    </td>
                </tr>  
                <tr>
                    <td colspan="2">&nbsp;</td>
                </tr>                
</table>

<table border="0">              
                <tr>
                    <td colspan="5"><label style="width: 120px"><?php echo "Rango de Fechas";?>:</label></td>
                </tr>                
                <tr>
                    <td><label><?php echo "Desde";?>:</label></td>
                    <td colspan="2">
                        <input type="text" name="fechaini" id="fechaini" readonly="readonly" value="<?php echo set_value("fechaini",$fechaini)?>">*
                    </td>
                    <td><label style="width: 50px"><?php echo "Hasta";?>:</label></td>                   
                    <td>
                        <input type="text" name="fechafin" id="fechafin" readonly="readonly" value="<?php echo set_value("fechafin",$fechafin)?>">*                        
                    </td>   
                </tr>  
                <tr>
                    <td>&nbsp;</td>
                    <td colspan="2"><?php echo form_error('fechaini'); ?></td>
                    <td>&nbsp;</td>
                    <td><?php echo form_error('fechafin'); ?></td>
                </tr>                   
</table>                
<table border="0">                              
                <tr>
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
                </tr>  
</table>                
<div id="ir_clasificacion_preventivas">                
<table border="0">                              
                <tr>
                    <td><label><?php echo "Tipo de Clasf.";?>:</label></td>
                    <td>
                        <select name="tipoclasif_preventiva" id="tipoclasif_preventiva">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar_todos'); ?></option>
                                <?php foreach($tipoclasif_preventiva as $resultado):
                                    if ($select_tipoclasif_preventiva == $resultado->cpk_tipo_consulta){
                                ?>
                                    <option value="<?php echo $resultado->cpk_tipo_consulta?>" selected><?php echo $resultado->c_nombre_tipo_consulta?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_tipo_consulta?>" <?php echo set_select("tipoclasif_preventiva",$resultado->cpk_tipo_consulta,$resultado->cpk_tipo_consulta==$tipoclasif_preventiva)?>><?php echo $resultado->c_nombre_tipo_consulta?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('tipoclasif_preventiva'); ?>                          
                    </td>
                </tr>
    </table>
</div>
<div id="ir_clasificacion_origen">                
<table border="0">                              
                <tr>
                    <td><label><?php echo "Tipo de Clasf.";?>:</label></td>
                    <td>
                        <select name="tipoclasif_org" id="tipoclasif_org">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar_todos'); ?></option>
                                <?php foreach($tipoclasif_org as $resultado):
                                    if ($select_tipoclasif_origen == $resultado->cpk_tipo_consulta){
                                ?>
                                    <option value="<?php echo $resultado->cpk_tipo_consulta?>" selected><?php echo $resultado->c_nombre_tipo_consulta?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_tipo_consulta?>" <?php echo set_select("tipoclasif_org",$resultado->cpk_tipo_consulta,$resultado->cpk_tipo_consulta==$tipoclasif_org)?>><?php echo $resultado->c_nombre_tipo_consulta?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('tipoclasif_org'); ?>                          
                    </td>
                </tr>
    </table>
</div>
<br>
<br>
    <table border="0">                              
                <tr>
                    <td style="vertical-align: top"><label><b><?php echo "Ordenar Por";?>:</b></label></td>
                    <td><input type="radio" id="orderby" name="orderby" value="fecha" class="orderby" <?php echo ($orderby == "fecha" ? "checked" : ""); ?>><?php echo "Fecha"; ?></td> 
                    <td><input type="radio" id="orderby" name="orderby" value="proyecto" class="orderby" <?php echo ($orderby == "proyecto" ? "checked" : ""); ?>><?php echo "Proyecto"; ?></td> 
                    <td><input type="radio" id="orderby" name="orderby" value="tipo" class="orderby" <?php echo ($orderby == "tipo" ? "checked" : ""); ?>><?php echo "tipo"; ?></td> 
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
        echo anchor("reportemorbilidadxclasificacion/index", "<< ".$this->lang->line("volver")); 
    }
?>