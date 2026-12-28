<script type="text/javascript">
   $(document).ready(function(){
     
	$("#parte_lesionada").mcDropdown("#parte_lesionada_menu");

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

        if ($('input[name=tiporeporte]:checked', '#formulario').val() == "1"){
            //alert("1");
            $('#mostrar_datos_trabajador1').hide();                 
            $('#mostrar_datos_trabajador2').hide();                 
        }
        if ($('input[name=tiporeporte]:checked', '#formulario').val() == "2"){
            //alert("2");
            $('#mostrar_datos_trabajador1').show();                 
            $('#mostrar_datos_trabajador2').show();                 
        }           

        $(".tiporeporte").click(function(){
                if($(this).val()=="1"){
                    //alert("1");
                    $('#mostrar_datos_trabajador1').hide();                 
                    $('#mostrar_datos_trabajador2').hide();                 
                }
                if($(this).val()=="2"){
                    //alert("2");
                    $('#mostrar_datos_trabajador1').show();                 
                    $('#mostrar_datos_trabajador2').show();                 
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
                                <input type="radio" id="tiporeporte" name="tiporeporte" value="1" class="tiporeporte" <?php echo set_radio('tiporeporte', '1', ($tiporeporte=="1")); ?>><b><?php echo "Reporte x Accidente"; ?></b>
                            </td>
                            <td>
                                <input type="radio" id="tiporeporte" name="tiporeporte" value="2" class="tiporeporte" <?php echo set_radio('tiporeporte', '2', ($tiporeporte=="2")); ?>><b><?php echo "Reporte x Trabajador"; ?></b>
                            <?php echo form_error('tiporeporte'); ?>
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
                        <input type="text" name="fechaAccini" id="fechaAccini" readonly="readonly" value="<?php echo set_value("fechaAccini",$fechaAccini)?>">*
                    </td>
                    <td><label style="width: 50px"><?php echo "Hasta";?>:</label></td>                   
                    <td>
                        <input type="text" name="fechaAccfin" id="fechaAccfin" readonly="readonly" value="<?php echo set_value("fechaAccfin",$fechaAccfin)?>">*                        
                    </td>   
                </tr>  
                <tr>
                    <td>&nbsp;</td>
                    <td colspan="2"><?php echo form_error('fechaAccini'); ?></td>
                    <td>&nbsp;</td>
                    <td><?php echo form_error('fechaAccfin'); ?></td>
                </tr>                   
                <tr>
                    <td colspan="5"><div class="lh"></div></td>
                </tr>                   
                <tr>
                    <td colspan="5">&nbsp;</td>
                </tr>                   
                <tr>
                    <td>&nbsp;</td>
                    <td colspan="2">&nbsp;</td>
                    <td colspan="2">Nota: Seleccionar hasta un maximo de 5 variables</td>
                </tr>                            
                <tr>
                    <td><label><?php echo "Codigo Acc.";?>:</label></td>
                    <td colspan="2">
                        <select name="codigo_acc" id="codigo_acc">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar');  ?></option>
                                <?php foreach($codigo_acc as $resultado):
                                    if ($select_acc == $resultado->cpk_accidente){
                                ?>
                                    <option value="<?php echo $resultado->cpk_accidente?>" selected><?php echo $resultado->TLocalidad->c_nombre."-".$resultado->cpk_accidente;?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_accidente?>" <?php echo set_select("codigo_acc",$resultado->cpk_accidente,$resultado->cpk_accidente==$codigo_acc)?>><?php echo $resultado->TLocalidad->c_nombre."-".$resultado->cpk_accidente?></option>
                                <?php } endforeach;?>
                        </select><?php echo form_error('codigo_acc'); ?>                                                                                                                        
                        <?php echo form_error('codigo_acc'); ?>                                                                                                                        
                    </td>
                    <td colspan="2">&nbsp;<!--<input type="checkbox" name="varcodigoacc" id="varcodigoacc" <?php //echo ($varcodigoacc == 1 ? "checked" : ""); ?> ><?php //echo "Cruzar Variable"; ?>--></td>
                </tr>    
    </table>
                
    <div id="mostrar_datos_trabajador1">
        <table border="0">              
                
                <tr>
                    <td><label><?php echo "Cedula Trabajador";?>:</label></td>
                    <td colspan="2">
                    <input type="text" id="cedula" name="cedula" value="<?php echo set_value("cedula",$cedula)?>"><?php echo form_error('cedula'); ?>
                    </td>
                    <td colspan="2"><input type="checkbox" name="varcedula" id="var_cedula" <?php echo ($varcedula == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>   
    </table>
    </div>

        <table border="0">              
                
                <tr>
                    <td style="vertical-align: top"><label><?php echo "Proyecto";?>:</label></td>
                    <td colspan="2">
                        <select id="localidad" multiple="multiple" name="localidad[]"  title="<?php echo $this->lang->line('seleccionar_todos'); ?>">                                        
                                <?php foreach($localidad as $resultado):
                                    if ($select_localidad == $resultado->cpk_localidad){
                                ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" <?php echo set_select("localidad",$resultado->cpk_localidad,$resultado->cpk_localidad==$localidad)?>><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select><?php echo form_error('localidad'); ?>  
                        
                        <!--
                        <select name="localidad[]" id="localidad" multiple="multiple">
                               <option selected="selected" value=""><?php //echo $this->lang->line('seleccionar_todos'); ?></option>
                                <?php //foreach($localidad as $resultado):
                                    //if ($select_localidad == $resultado->cpk_localidad){
                                ?>
                                    <option value="<?php //echo $resultado->cpk_localidad?>" selected><?php //echo $resultado->c_nombre?></option>
                                <?php //}else{ ?>
                                    <option value="<?php //echo $resultado->cpk_localidad?>" selected <?php //echo set_select("localidad",$resultado->cpk_localidad,$resultado->cpk_localidad==$localidad)?>><?php //echo $resultado->c_nombre?></option>
                                <?php //} endforeach;?>
                        </select><?php //echo form_error('localidad'); ?>  
                        -->
                    </td>
                    <td colspan="2" style="vertical-align: top"><input type="checkbox" name="varlocalidad" id="varlocalidad" <?php echo ($varlocalidad == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>                
                <tr>
                    <td><label><?php echo "Clasificacion del Acc.";?>:</label></td>
                    <td colspan="2">
                        <select name="clasificacion" id="clasificacion">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar_todos'); ?></option>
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
                    <td><label><?php echo "Causas del Acc.";?>:</label></td>
                    <td colspan="2">
                        <select name="causa" id="causa">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar_todos'); ?></option>
                                <?php foreach($causa as $resultado):
                                    if ($select_causa == $resultado->cpk_causa){
                                ?>
                                    <option value="<?php echo $resultado->cpk_causa?>" selected><?php echo $resultado->c_nombre_causa?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_causa?>" <?php echo set_select("causa",$resultado->cpk_causa,$resultado->cpk_causa==$causa)?>><?php echo $resultado->c_nombre_causa?></option>
                                <?php } endforeach;?>
                        </select>  <?php echo form_error('causa'); ?>                                                                        
                    </td>
                    <td colspan="2"><input type="checkbox" name="varcausa" id="varcausa" <?php echo ($varcausa == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>
                <tr>
                    <td><label><?php echo "Tipo de Acc.";?>:</label></td>
                    <td colspan="2">
                        <select name="tipo_evento" id="tipo_evento">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar_todos'); ?></option>
                                <?php foreach($tipo_evento as $resultado):
                                    if ($select_tipo_evento == $resultado->cpk_tipo_evento){
                                ?>
                                    <option value="<?php echo $resultado->cpk_tipo_evento?>" selected><?php echo $resultado->c_nombre_tipo_evento?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_tipo_evento?>" <?php echo set_select("tipo_evento",$resultado->cpk_tipo_evento,$resultado->cpk_tipo_evento==$tipo_evento)?>><?php echo $resultado->c_nombre_tipo_evento?></option>
                                <?php } endforeach;?>
                        </select>  <?php echo form_error('tipo_evento'); ?>                                                                          
                    </td>
                    <td colspan="2"><input type="checkbox" name="vartipoevento" id="vartipoevento" <?php echo ($vartipoevento == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>                
                <tr>
                    <td><label><?php echo "Condicion Insegura";?>:</label></td>
                    <td colspan="2">
                        <select name="condicion" id="condicion">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar_todos'); ?></option>
                                <?php foreach($condicion as $resultado):
                                    if ($select_condicion == $resultado->cpk_condicion){
                                ?>
                                    <option value="<?php echo $resultado->cpk_condicion?>" selected><?php echo $resultado->c_nombre_condicion?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_condicion?>" <?php echo set_select("condicion",$resultado->cpk_condicion,$resultado->cpk_condicion==$condicion)?>><?php echo $resultado->c_nombre_condicion?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('condicion'); ?>                                                                                                
                    </td>
                    <td colspan="2"><input type="checkbox" name="varcondicion" id="varcondicion" <?php echo ($varcondicion == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>
                <tr>
                    <td><label><?php echo "Desviacion de Seguridad";?>:</label></td>
                    <td colspan="2">
                        <select name="desviacion" id="desviacion">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar_todos'); ?></option>
                                <?php foreach($desviacion as $resultado):
                                    if ($select_desviacion == $resultado->cpk_desviacion){
                                ?>
                                    <option value="<?php echo $resultado->cpk_desviacion?>" selected><?php echo $resultado->c_nombre_desviacion?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_desviacion?>" <?php echo set_select("desviacion",$resultado->cpk_desviacion,$resultado->cpk_desviacion==$desviacion)?>><?php echo $resultado->c_nombre_desviacion?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('desviacion'); ?>                                                                        
                    </td>
                    <td colspan="2"><input type="checkbox" name="vardesviacion" id="vardesviacion" <?php echo ($vardesviacion == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>    
                <tr>                  
                    <td><label><?php echo "Agentes Causales";?>:</label></td>
                    <td colspan="2">
                        <select name="agente" id="agente">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($agente as $resultado):
                                    if ($select_agente == $resultado->cpk_agente){
                                ?>
                                    <option value="<?php echo $resultado->cpk_agente?>" selected><?php echo $resultado->c_nombre_agente?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_agente?>"><?php echo $resultado->c_nombre_agente?></option>
                                <?php } endforeach;?>
                        </select>   <?php echo form_error('agente'); ?>                                                                        
                    </td>
                    <td colspan="2"><input type="checkbox" name="varagente" id="varagente" <?php echo ($varagente == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>                    
                </tr>
    </table>
                
    <div id="mostrar_datos_trabajador2">
        <table border="0">              
                <tr>
                    <td><label><?php echo "Parte del Cuerpo Lesionada";?>:</label></td>
                    <td colspan="2">
                        <ul id="parte_lesionada_menu" class="mcdropdown_menu"> 

                                <?php 

                                $listado=Doctrine_Query::create()
                                ->from("TParteCuerpoLesionada l")
                                ->where("l.c_activo = 1")
                                ->addWhere("l.c_parte_lesionada_padre is NULL or l.c_parte_lesionada_padre=''")
                                ->orderBy("l.c_orden asc")
                                ->execute();        

                                $nh=0; 

                                ?>
                                <?php foreach($listado as $item) {
                                    $hijos=$item->hijos()->count();
                                ?>
                                <li rel='<?php echo $item->cpk_parte_lesionada;?>'>
                                    <?php
                                echo $item->c_nombre_parte_lesionada;
                                    ?>
                                        <?php
                                        if($hijos) {

                                echo "<ul>";
                                            $item_hijos=$item->hijos();
                                            foreach($item_hijos as $hijo) {?>
                                    <li rel='<?php echo $hijo->cpk_parte_lesionada;?>'>
                                                    <?php 
                                        echo $hijo->c_nombre_parte_lesionada;
                                                    ?>
                                    </li>
                                            <?php }
                                echo "</ul>";
                                        }?>
                                    </li>
                                <?php }?>
                        </ul>          

                        <input type="text" id="parte_lesionada" name="parte_lesionada" value="<?php echo $select_parte_lesionada?>">
                        <?php echo form_error('parte_lesionada'); ?>
                    </td>
                    <td colspan="2"><input type="checkbox" name="varpartelesionada" id="varpartelesionada" <?php echo ($varpartelesionada == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>   
                <tr>
                    <td><label><?php echo "Discapacidad";?>:</label></td>
                    <td colspan="2">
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
        </table>              
    </div>            
    <table border="0">              
                <tr>
                    <td><label>&nbsp;</td>
                    <td><input type="radio" id="labor" name="labor" value="H" class="labor" <?php echo ($labor == "H" ? "checked" : ""); ?>><?php echo "Labor Habitual"; ?>
                        <?php //echo "Labor Habitual"; ?> <!--<input type="checkbox" name="labor" id="labor" <?php //echo ($labor == 1 ? "checked" : ""); ?> ><?php //echo form_error('labor'); ?> -->
                    </td> 
                    <td><input type="radio" id="labor" name="labor" value="NH" class="labor" <?php echo ($labor == "NH" ? "checked" : ""); ?>><?php echo "Labor No Habitual"; ?>
                        <?php //echo "Labor Habitual"; ?> <!--<input type="checkbox" name="labor" id="labor" <?php //echo ($labor == 1 ? "checked" : ""); ?> ><?php //echo form_error('labor'); ?> -->
                    </td> 
                    <td colspan="2"><input type="checkbox" name="varlabor" id="varlabor" <?php echo ($varlabor == 1 ? "checked" : ""); ?> ><?php echo "Cruzar Variable"; ?></td>
                </tr>                
                <tr>
                    <td><label>&nbsp;</td>
                    <td><input type="radio" id="labor" name="labor" value="I" class="labor" <?php echo ($labor == "I" ? "checked" : ""); ?>><?php echo "Itinere"; ?>
                        <?php //echo "Labor Habitual"; ?> <!--<input type="checkbox" name="labor" id="labor" <?php //echo ($labor == 1 ? "checked" : ""); ?> ><?php //echo form_error('labor'); ?> -->
                    </td> 
                    <td><input type="radio" id="labor" name="labor" value="C" class="labor" <?php echo ($labor == "C" ? "checked" : ""); ?>><?php echo "Comun"; ?>
                        <?php //echo "Labor Habitual"; ?> <!--<input type="checkbox" name="labor" id="labor" <?php //echo ($labor == 1 ? "checked" : ""); ?> ><?php //echo form_error('labor'); ?> -->
                    </td> 
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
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
        echo anchor("reporteaccidente/index", "<< ".$this->lang->line("volver")); 
    }
?>