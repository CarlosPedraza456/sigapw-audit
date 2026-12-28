<script type="text/javascript">
   $(document).ready(function(){

     
        $("#localidad").change(function(){
            
            $.post("<?php echo site_url("reportecompetenciasxgerencia/consulta_gerencias/1")?>",
                    {
                        "e": $(this).val()
                    },
                    function(data){
                        $("#por_gerencia").html(data);
                    },
                    "html"
            );     
                
        })     

     
        $("#gerencias").live("click", function() {
        //$("#gerencias").live("change",function(){

            $.post("<?php echo site_url("reportecompetenciasxgerencia/consulta_departamentos/1")?>",
                    {
                        "e": $(this).val()
                    },
                    function(data){
                        $("#por_departamento").html(data);
                    },
                    "html"
            );     
                
        })     

        $("#departamentos").live("click", function() {
        //$("#departamentos").live("change",function(){

            $.post("<?php echo site_url("reportecompetenciasxgerencia/consulta_cargos/1")?>",
                    {
                        "e": $(this).val()
                    },
                    function(data){
                        $("#por_cargo").html(data);
                    },
                    "html"
            );     
                
        })         


   

     
   /*  
        $("#gerencias").live("change",function(){

            $.post("<?php echo site_url("reportecompetenciasxgerencia/consulta_departamentos/1")?>",
                    {
                        "e": $(this).val()
                    },
                    function(data){
                        $("#por_departamento").html(data);
                    },
                    "html"
            );     
                
        })       
     */   
        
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
        
/*        
          if ($('input[name=busqueda]:checked', '#formulario').val() == 2){
                $('#mostrar_busq2').show();                 
          }else{
                $('#mostrar_busq2').hide();                 
          }   

            $(".evento").click(function(){
                if($(this).val()=="2"){
                    $('#mostrar_busq2').show();                 
                }else{
                    $('#mostrar_busq2').hide();                 
                }
            });
*/        
        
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
                    <td>
                        <input type="radio" id="busqueda" name="busqueda" class="evento"  value="1" class="busqueda" <?php echo set_radio('busqueda', '1', ($busqueda=="1")); ?>><b><?php echo "Competencia Vs Trabajador"; ?></b>
                    </td>
                    <td>
                        <input type="radio" id="busqueda" name="busqueda" class="evento"  value="2" class="busqueda" <?php echo set_radio('busqueda', '2', ($busqueda=="2")); ?>><b><?php echo "Competencia Vs Posicion/Brecha"; ?></b>
                    </td>
                </tr>                 
        </table>
<br>
        <table border="0">
                <tr>
                    <td colspan="5"><label style="width: 200px"><?php echo "Periodo de Evaluacion";?>:</label></td>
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
<!--                
                <tr>
                    <td colspan="5">
                        
                    </td>
                </tr>  
                <tr>
                    <td colspan="5">
                        <input type="radio" id="tipoestadistica" name="tipoestadistica" value="2" class="tipoestadistica" <?php echo set_radio('tipoestadistica', '2', ($tipoestadistica=="2")); ?>><b><?php echo "Estadistica x Anos"; ?></b>
                    <?php echo form_error('tipoestadistica'); ?>
                    </td>
                </tr>  
-->                
                
                <tr>
                    <td colspan="5"><div class="lh"></div></td>
                </tr>                   
                <tr>
                    <td colspan="5">&nbsp;</td>
                </tr> 
                <tr>
                    <td><label><?php echo "Proyecto"; ?></label></td>
                    <td colspan="4">
                            <select name="localidad" id="localidad" >
                                <option selected="selected" value="0"><?php echo $this->lang->line('seleccionar_todos'); ?></option>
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
                <tr>
                    <td><label><?php echo "Gerencia"; ?></label></td>
                    <td id="por_gerencia" colspan="4">
                        <?php echo form_dropdown();?>
                    </td>
                    
                
<!--                
                <tr>
                    <td><label><?php echo "Gerencia";?>:</label></td>
                    <td colspan="4">
                        <select name="gerencias" id="gerencias" >
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($gerencia as $resultado):
                                    if ($select_gerencia == $resultado->cpk_gerencia){
                                ?>
                                    <option value="<?php echo $resultado->cpk_gerencia?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_gerencia?>" <?php echo set_select("gerencias",$resultado->cpk_gerencia,$resultado->cpk_gerencia==$gerencia)?>><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select>*<?php echo form_error('gerencias'); ?>  
                    </td>
                </tr>     
                <tr>
                <td><label><?php echo "Departamento"; ?></label></td>
                <td id="por_departamento" colspan="4">
                    <?php echo form_dropdown();?>
                </td>
                </tr> 
-->
                
                    
                </tr>
                <tr>
                    <td><label><?php echo "Departamento"; ?></label></td>
                    <td id="por_departamento" colspan="4">
                        <?php echo form_dropdown();?>
                    </td>
                </tr>
                <tr>
                    <td><label><?php echo "Cargo"; ?></label></td>
                    <td id="por_cargo" colspan="4">
                        <?php echo form_dropdown();?>
                    </td>
                </tr>
                <tr>
                    <td><label><?php echo "Competencia"; ?></label></td>
                    <td colspan="4">
                            <select name="competencia" id="competencia" >
                                <option selected="selected" value="0"><?php echo $this->lang->line('seleccionar_todos'); ?></option>
                                    <?php foreach($competencia as $resultado):
                                        if ($select_competencia == $resultado->cpk_competencia){
                                    ?>
                                        <option value="<?php echo $resultado->cpk_competencia?>" selected><?php echo $resultado->c_nombre_competencia?></option>
                                    <?php }else{ ?>
                                        <option value="<?php echo $resultado->cpk_competencia?>" <?php echo set_select("competencia",$resultado->cpk_competencia,$resultado->cpk_competencia==$competencia)?>><?php echo $resultado->c_nombre_competencia?></option>
                                    <?php } endforeach;?>
                            </select><?php echo form_error('competencia'); ?>                                                                                                                        
                    </td>
                </tr>
                <tr>
                    <td><label><?php echo "Escala Eval. Final"; ?></label></td>
                    <td id="por_cargo" colspan="4">
                        <select name="escala_eval" id="escala_eval" >
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar')." Escala"; ?></option>
                                <?php foreach($escala_eval as $resultado):
                                    if ($select_escala_eval== $resultado->cpk_escala_calificacion){
                                ?>
                                    <option value="<?php echo $resultado->cpk_escala_calificacion?>" selected><?php echo $resultado->c_nombre_escala?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_escala_calificacion?>" <?php echo set_select("escala_eval",$resultado->cpk_escala_calificacion,$resultado->cpk_escala_calificacion==$escala_eval)?>><?php echo $resultado->c_nombre_escala?></option>
                                <?php } endforeach;?>
                        </select>                                                                                                                        
                    </td>
                </tr>
        </table>
<!--<div id="mostrar_busq2"> -->
        <table>
                <tr>
                    <td><label><?php echo "Brecha"; ?></label></td>
                    <td style="vertical-align: bottom">
                        <input type="checkbox" id="signo" name="signo" value="-" class="signo" <?php echo ($signo == "-" ? "checked" : ""); ?>><?php echo "-"; ?>
                    </td>
                    <td style="vertical-align: bottom">
                        <input type="checkbox" id="signo" name="signo" value="+" class="signo" <?php echo ($signo == "+" ? "checked" : ""); ?>><?php echo "+"; ?>
                    </td>
                    <td>
                        <select name="rangos" id="rangos" style="width: 80px">
                               <option selected="selected" value="0"><?php echo $this->lang->line('seleccionar_todos'); ?></option>
                                <?php foreach($rangos as $resultado):
                                    if ($select_rango == $resultado){
                                ?>
                                    <option value="<?php echo $resultado?>" selected><?php echo $resultado?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado?>" <?php echo set_select("rangos",$resultado,$resultado==$rangos)?>><?php echo $resultado?></option>
                                <?php } endforeach;?>
                        </select><?php echo form_error('rangos'); ?>  
                    </td>
                </tr> 
            </table>
<!-- </div>    -->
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
        echo anchor("reportecompetenciasxgerencia/index", "<< ".$this->lang->line("volver")); 
    }
?>