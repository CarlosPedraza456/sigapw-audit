<script type="text/javascript">
   $(document).ready(function(){
     
        
            /* activando todos los jquery de los campos fechas */
            $("#fechaini").datepicker({
                dateFormat: "dd-mm-yy",
                //altField: "#fechapermiso",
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
                //altField: "#fechapermiso",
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


        /* activando y desactivando los campos del formulario de acuerdo a la accion: Agregar/Ver/Modificar */
        if($('#accion').val()=="Agregar"){
            $('#ir_agregar_rep').show();        
            $('#ir_modificar_lista').hide();        
            $('#ir_modificar_ver').hide();
        }
        
        if($('#accion').val()=="Modificar"){
            document.formulario.action =$('#url').val();
            $('#ir_agregar_rep').hide();        
            $('#ir_modificar_lista').show();        
            $('#ir_modificar_ver').hide();                 
        }   


    });   
     
    function ir_agregar(){        
            var url=$("#url").val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();
    }
        
    
    
</script>

<br>
        <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>
        <form action="" method="post" id="formulario" name="formulario" class="der">               
            <table style="width: 50%" border="0">
                <tr>
                    <td><label><?php echo "Proyecto";?></label></td>
                    <td>
                    <?php if ($accion != "Modificar"){ ?>    
                        <select name="localidad" id="localidad">
                    <?php }else{ ?>    
                            <select name="localidad" id="localidad" disabled="disabled">
                    <?php } ?>    
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($localidad as $resultado):
                                    if ($select_localidad == $resultado->cpk_localidad){
                                ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" <?php echo set_select("localidad",$resultado->cpk_localidad,$resultado->cpk_localidad==$localidad)?>><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select>                           
                    </td>
                    <td>*</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td colspan="2"><?php echo form_error('localidad'); ?></td>
                </tr>   
                <tr>
                    <td><label><?php echo "Mes";?>:</label></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label><?php echo "Fecha Inicio";?></label></td>
                    <td>
                    <?php if ($accion != "Modificar"){ ?>    
                        <input type="text" name="fechaini" id="fechaini" readonly="readonly" value="<?php echo set_value("fechaini",$fechaini)?>">
                       <!-- <input type="hidden" id="fechapermiso" name="fechapermiso" value="<?php //echo set_value("fechapermiso",$fechapermiso)?>"> -->
                    <?php }else{ ?>    
                    <input type="text" name="fecha_ini" id="fecha_ini" readonly="readonly" value="<?php echo set_value("fecha_ini",$fecha_ini)?>">
                    <?php } ?>    
                    </td>
                    <td>*</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td colspan="2"><?php echo form_error('fechaini'); ?></td>
                </tr>   
                <tr>
                    <td><label><?php echo "Fecha Final";?></label></td>
                    <td>
                    <?php if ($accion != "Modificar"){ ?>    
                        <input type="text" name="fechafin" id="fechafin" readonly="readonly" value="<?php echo set_value("fechafin",$fechafin)?>">
                       <!-- <input type="hidden" id="fechapermiso" name="fechapermiso" value="<?php //echo set_value("fechapermiso",$fechapermiso)?>"> -->
                    <?php }else{ ?>    
                    <input type="text" name="fecha_fin" id="fecha_fin" readonly="readonly" value="<?php echo set_value("fecha_fin",$fecha_fin)?>">
                    <?php } ?>    
                    </td>
                    <td>*</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td colspan="2"><?php echo form_error('fechafin'); ?></td>
                </tr>   
                <tr>
                    <td><label><?php echo "Valor";?></label></td>
                    <td><input type="text" id="valor" name="valor" value="<?php echo set_value("valor",$valor)?>"></td>
                    <td>*</td>
                </tr>   
                <tr>
                    <td>&nbsp;</td>
                    <td colspan="2"><?php echo form_error('valor'); ?></td>
                </tr>   
            </table>
<br>
            <table align="center" style="border:0px; width:100%">
                <tr>            
                    <td align="right">
                        &nbsp;&nbsp;
                            <div id="ir_agregar_rep">
                                <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('aceptar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php echo site_url("horashombre_trabajadas/registro_hhtrabajadas");?>">
                            </div>
                            <div id="ir_modificar_lista">
                                <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('modificar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php echo site_url("horashombre_trabajadas/registro_hhtrabajadas");?>">
                            </div>
                            <!--<div id="ir_modificar_ver">
                                <a href="javascript: void(0)" onClick="activar_objetos()"> <?php //echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0'))?>&nbsp;<?php //echo $this->lang->line('modificar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php //echo site_url("reposo/registro_reposo");?>">
                            </div>
                            -->
                    </td>
                </tr>        
            </table>
             <input type="hidden" name="id_hht" id="id_hht" value="<?php echo $id_hht?>">         
            <!--<input type="hidden" name="url" id="url" value="<?php //echo $url?>">             
            <input type="hidden" name="submenu" id="submenu" value="<?php //echo $submenu?>">   -->           
            <input type="hidden" name="evento" id="evento" value="<?php echo $evento?>">
            <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
            
            </form>
<br>
<?php echo anchor("horashombre_trabajadas/listar/".$start, "<< ".$this->lang->line("volver")) ?>
<?php //echo anchor("reposo/index", "<< ".$this->lang->line("volver")) ?>        
