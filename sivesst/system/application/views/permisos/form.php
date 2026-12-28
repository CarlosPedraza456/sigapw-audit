<script type="text/javascript">
   $(document).ready(function(){
     
   
            /* activando todos los jquery de los campos fechas */
            $("#fechapermiso").datepicker({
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

            $("#fechareingreso").datepicker({
                dateFormat: "dd-mm-yy",
                //altField: "#fechareingreso",
                //altFormat: "yy-mm-dd",
                duration: '',
                /*beforeShow: function(){
                    var fecha=new Date();
                    $(this).datepicker("option","maxDate",fecha);
                }
                ,*/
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
            $('#ir_agregar_per').show();        
            $('#ir_modificar_lista').hide();        
            $('#ir_modificar_ver').hide();                 
        }

        if($('#accion').val()=="Ver"){                     
            inactivar_objetos();                        
        }else{                        
            activar_objetos();            
        }
        
        
        if($('#accion').val()=="Modificar"){
            document.formulario.action =$('#url').val();
            $('#ir_agregar_per').hide();        
            $('#ir_modificar_lista').show();        
            $('#ir_modificar_ver').hide();                 
        }           
        
      
   });


    function inactivar_objetos(){   
    
          document.getElementById('motivo').disabled = true;
          $("#fechapermiso").datepicker('disable');
          $("#fechareingreso").datepicker('disable');
          $('#tiempo_ausencia').attr('disabled','disabled');
          
          $('#ir_agregar_per').hide();        
          $('#ir_modificar_lista').hide();        
          $('#ir_modificar_ver').show();              
                     
    }     
        
     
    function activar_objetos(){        
        
          document.getElementById('motivo').disabled = false;
          $("#fechapermiso").datepicker('enable');
          $("#fechareingreso").datepicker('enable');
          $('#tiempo_ausencia').attr('disabled', '');
          
            if($('#accion').val()=="Ver"){                     
                $('#ir_agregar_per').hide();        
                $('#ir_modificar_lista').show();        
                $('#ir_modificar_ver').hide();        
            }     
            
    } 
    
     
    function ir_agregar(){        
            var url=$("#url").val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();
    }
        
    
    
</script>

<br>
        <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>
        <!--<br>
        <h1><?php //echo $titulo_busqueda?></h1>        -->
        <?php //echo validation_errors();?>
        <?php //echo form_open("accidente/registro_accidente",array('class' => 'der'))?>
        <?php //echo form_open('',array("id"=>"formulario","name"=>"formulario","class"=>"der"))?>
        <form action="" method="post" id="formulario" name="formulario" class="der">               
        <table border="0px">
                <tr>
                    <td><label><?php echo "Fecha de Permiso";?></label></td>
                    <td>
                    <?php if ($accion != "Modificar"){ ?>    
                        <input type="text" name="fechapermiso" id="fechapermiso" readonly="readonly" value="<?php echo set_value("fechapermiso",$fechapermiso)?>">
                    <?php }else{ ?>    
                        <input type="text" name="fecha" id="fecha" readonly="readonly" value="<?php echo set_value("fecha",$fecha)?>">
                    <?php } ?>    
                    <?php echo form_error('fechapermiso'); ?>
                    </td>
                    <td>*</td>
                </tr>
                <tr>
                    <td><label><?php echo "Fecha de Reingreso";?></label></td>
                    <td>
                        <input type="text" name="fechareingreso" id="fechareingreso" readonly="readonly" value="<?php echo set_value("fechareingreso",$fechareingreso)?>">
                       <!-- <input type="hidden" id="fechareingreso" name="fechareingreso" value="<?php //echo set_value("fechareingreso",$fechareingreso)?>"> -->
                    <?php echo form_error('fechareingreso'); ?>
                    </td>
                    <td>*</td>
                </tr>
                <?php if ($accion == "Ver"){?>
                <tr>
                    <td><label><?php echo "Tiempo de Ausencia";?></label></td>
                    <td><input type="text" id="tiempo_ausencia" name="tiempo_ausencia" value="<?php echo set_value("tiempo_ausencia",$tiempo_ausencia)?>"></td>
                    <td>*</td>
                </tr>                
                <?php } ?>
                <tr>
                    <td><label><?php echo "Motivo del Permiso";?></label></td>
                    <td>
                        
                        <select name="motivo" id="motivo">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($motivo as $resultado):
                                    if ($select_motivo == $resultado->cpk_motivo){
                                ?>
                                    <option value="<?php echo $resultado->cpk_motivo?>" selected><?php echo $resultado->c_nombre_permiso?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_motivo?>" <?php echo set_select("motivo",$resultado->cpk_motivo,$resultado->cpk_motivo==$motivo)?>><?php echo $resultado->c_nombre_permiso?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('motivo'); ?>                          
                    </td>
                    <td>*</td>
                </tr>
            </table>
<br>
            <table align="center" style="border:0px; width:100%">
                <tr>            
                   <!-- <td align="center"><?php //echo form_submit('submit', "ENTRAR"); ?></td>-->
                    <td align="right">
                        <?php /*
                            $image_properties1 = array(
                              'src' => 'imagenes/admin/add.png',
                              'border' => "0px"
                            );
                            //echo anchor($links["agregar"], img($image_properties)." "."Ingresar")
                            echo anchor("login/login_user", img($image_properties1)." ".$this->lang->line('ver'))
                        */
                         ?>
                         
                        &nbsp;&nbsp;
                            <div id="ir_agregar_per">
                                <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('aceptar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php echo site_url("permiso/registro_permiso");?>">
                            </div>
                            <div id="ir_modificar_lista">
                                <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('modificar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php echo site_url("permiso/registro_permiso");?>">
                            </div>
                        <!--
                            <div id="ir_modificar_ver">
                                <a href="javascript: void(0)" onClick="activar_objetos()"> <?php //echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0'))?>&nbsp;<?php //echo $this->lang->line('modificar');?></a>
                                <input type="hidden" name="url" id="url" value="<?php //echo site_url("permiso/registro_permiso");?>">
                            </div>
                        -->
                    </td>
                </tr>        
            </table>
             <input type="hidden" name="id" id="id" value="<?php echo $id?>">         
            <!--<input type="hidden" name="url" id="url" value="<?php //echo $url?>">       -->        
            <input type="hidden" name="submenu" id="submenu" value="<?php echo $submenu?>">            
            <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
            
            </form>
<br>
<?php echo anchor("permiso/listar/".$start, "<< ".$this->lang->line("volver")) ?>
<?php //echo anchor("permiso/index", "<< ".$this->lang->line("volver")) ?>        
