
    <script>
        $(document).ready(function(){
     


            /* activando todos los jquery de los campos fechas */

            $("#fechainicio").datepicker({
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


            /*$('#mostrar_ff').hide(); */

                if ($('input[name=c_activo]:checked', '#formulario').val() == 1){
                        $('#mostrar_ff').hide();                  
                }else{
                        $('#mostrar_ff').show();                  
                }           

            $("#c_activo").click(function(){
                if ($(this).is(':checked')){        
                    $('#mostrar_ff').hide();   
                }else{
                    $('#mostrar_ff').show();                   
                }
            }); 

 

        });
        
        
        
        
        function ir_agregar(){        
                //var url=$("#url").val();
                //$('#formulario').attr("action", url);
                $('#formulario').submit();
        }            
    </script>
<?php //echo anchor("grupo/listar/".$start, "<< ".$this->lang->line("volver")) ?>
<br>
          <h3><?php echo "Ingresar/Modificar Horas Trabajadas"; ?></h3>
          <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>

        <?php
       //echo validation_errors();
        echo form_open_multipart("localidad/guardarhorastrabajadas", array('class' => 'der', 'id' => 'formulario'))
        //echo form_open("grupo/guardar", array('class' => 'der'))?>
        <table width="100%">
            <tr>
                <td><label><?php echo "Fecha Mes Inicio";?>:</label></td>
                <td>
                        <input type="text" name="fechainicio" id="fechainicio" readonly="readonly" value="<?php echo set_value("fechainicio",$fechainicio)?>">
                        <?php echo form_error('fechainicio'); ?>
                </td>
            </tr>            
            <tr>
                <td><label><?php echo "Fecha Mes Fin";?>:</label></td>
                <td>
                        <input type="text" name="fechafin" id="fechafin" readonly="readonly" value="<?php echo set_value("fechafin",$fechafin)?>">
                        <?php echo form_error('fechafin'); ?>
                </td>
            </tr>            
            <tr>
                <td><label><?php echo "Valor"; ?>: </label></td>
                <td><input type="text" name="valor" id="valor" value="<?php echo set_value("valor",$valor);?>"> <?php echo form_error('valor'); ?></td>
            </tr>
       </table>

        <table style="border:0px; width:100%; text-align: right">                
                <tr><td>
                    <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))." ".$this->lang->line('aceptar');?></a>

<!--                    <input type="submit" value="<?php //echo $this->lang->line("guardar"); ?>"> -->                   
                </td></tr>                
        </table>
        <?php echo $hhtrabajadas;?>
        <input type="hidden" id="hhtrabajadas" name="hhtrabajadas" value="<?php echo $hhtrabajadas;?>">            
        <input type="hidden" id="localidad" name="localidad" value="<?php echo $localidad;?>">            
        <input type="hidden" id="start" name="start" value="<?php echo $start;?>">
        
        </form>
        
<br>
<?php //echo anchor("grupo/", "<< ".$this->lang->line("volver")) ?>
<?php echo anchor("localidad/detalles/".$start."/".$localidad, "<< ".$this->lang->line("volver")) ?>