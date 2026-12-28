<script type="text/javascript">
   $(document).ready(function(){
     
     

        /* activando y desactivando los campos del formulario de acuerdo a la accion: Agregar/Ver/Modificar */

        if($('#accion').val()=="Agregar"){
            $('#ir_agregar_comp').show();        
            $('#ir_modificar_lista').hide();        
            $('#ir_modificar_ver').hide();                 
        }
        
        /*
        if($('#accion').val()=="Ver"){                     
            inactivar_objetos();                        
        }else{           
            activar_objetos();            
        }
        */

        if($('#accion').val()=="Modificar"){
            document.formulario.action =$('#url').val();
            $('#ir_agregar_comp').hide();        
            $('#ir_modificar_lista').show();        
            $('#ir_modificar_ver').hide();                 
        }   
     
        /* activando todos los jquery de los campos fechas */
   
        $("#fechaEval").datepicker({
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

/*
    function inactivar_objetos(){   


          $("#fechaEval").datepicker('disable');          
          $('#observacion').attr('disabled','disabled');
          document.getElementById('localidad').disabled = true;
          $('#dias_perdidos').attr('disabled', 'disabled');
          $('#total_costo').attr('disabled', 'disabled');
                            
          $('#ir_agregar_comp').hide();        
          $('#ir_modificar_lista').hide();        
          $('#ir_modificar_ver').show();              
          
    }     
        
     
    function activar_objetos(){        
         
            
          $("#fechaEval").datepicker('enable');        
          $('#observacion').attr('disabled', '');
        
          document.getElementById('localidad').disabled = false;
          $('#total_costo').attr('disabled', '');
                      
            
            if($('#accion').val()=="Ver"){                     
                $('#ir_agregar_comp').hide();        
                $('#ir_modificar_lista').show();        
                $('#ir_modificar_ver').hide();        
            }                
          
    } 
    */
     
    function ir_agregar(){        
            var url=$("#url").val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();
    }
        
   
    
    
</script>
        <br>
        <!--<h1><?php //echo $titulo_busqueda?></h1>        -->
        <?php //echo validation_errors();?>
        <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>        
        <form action="" method="post" id="formulario" name="formulario" class="der">             
        <h3><?php //echo "Registro de Accidentes"?></h3>    
        <table border="0">
                <tr>
                    <td><label><?php echo "Fecha de la Evaluacion:";?></label></td>
                    <td>
                    <?php //if ($accion != "Modificar"){ ?>    
                    <?php if ($accion != "Modificar"){ ?>    
                        <input type="text" name="fechaEval" id="fechaEval" readonly="readonly" value="<?php echo set_value("fechaEval",$fechaEval)?>"> *
                    <?php }else{ ?>    
                        <input type="text" name="fecha" id="fecha" readonly="readonly" value="<?php echo set_value("fecha",$fecha)?>"> *
                    <?php } ?>    
                    <?php echo form_error('fechaEval'); ?>
                    </td>
                </tr>  
            </table>
        <br>
        <table border="0">
                <tr>
                    <td><h4><?php echo "Competencias Conductuales:";?></h4></td>
                    <td><?php echo "Nivel Obtenido:";?></td>
                </tr>    
                <?php 
                    //$i = 1;
                    //$name = "nivel_dominioc".$i;
                    
                    if ($competenciaconductualselect != null && sizeOf($competenciaconductualselect) > 0){
                        
                        foreach($competenciaconductualselect as $resultadoccs): 
                        //foreach($competencia_conductual as $resultadocc): 
                ?>
                            <tr>
                            <td><input style="width: 500px" readonly type="text" id="competencia_conductual<?php echo $resultadoccs->TCompetencium->cpk_competencia; ?>" name="competencia_conductual<?php echo $resultadoccs->TCompetencium->cpk_competencia; ?>" value="<?php echo set_value("competencia_conductual",$resultadoccs->TCompetencium->c_nombre_competencia)?>"><?php echo form_error('competencia_conductual'); ?></td>
                            <td>
                                <select name="nivel_dominio_conductual<?php echo $resultadoccs->TCompetencium->cpk_competencia; ?>" id="nivel_dominio_conductual<?php echo $resultadoccs->TCompetencium->cpk_competencia; ?>" style="width: 60px">
                                    <!--<option selected="selected" value=""><?php //echo "Sel:"; ?></option>-->
                                        <?php foreach($nivel_dominio as $resultado):
                                            if ($resultadoccs->cfkn_nivel_dominio== $resultado->cpk_nivel_dominio){
                                        ?>
                                            <option value="<?php echo $resultado->cpk_nivel_dominio?>" selected><?php echo $resultado->c_valor_dominio?></option>
                                        <?php }else{ ?>
                                            <option value="<?php echo $resultado->cpk_nivel_dominio?>" <?php echo set_select("nivel_dominio",$resultado->cpk_nivel_dominio,$resultado->cpk_nivel_dominio==$nivel_dominio)?>><?php echo $resultado->c_valor_dominio?></option>
                                        <?php } endforeach;?>
                                </select>

                            <!-- <?php //echo form_dropdown('parte_lesionada', $parte_lesionada, '-1',"id='parte_lesionada'");?> -->
                            </td>
                            </tr>
                    <?php endforeach; ?>
                <?php }else{ ?>
                           
                            
                    <?php
                        foreach($competenciasconductuales as $resultadocc): 
                    ?>
                            <tr>
                            <td><input style="width: 500px" readonly type="text" id="competencia_conductual<?php echo $resultadocc->cpk_competencia; ?>" name="competencia_conductual<?php echo $resultadocc->cpk_competencia; ?>" value="<?php echo set_value("competencia_conductual",$resultadocc->c_nombre_competencia)?>"><?php echo form_error('competencia_conductual'); ?></td>
                            <td>
                                <select name="nivel_dominio_conductual<?php echo $resultadocc->cpk_competencia; ?>" id="nivel_dominio_conductual<?php echo $resultadocc->cpk_competencia; ?>" style="width: 60px">
                                    <!--<option selected="selected" value=""><?php //echo "Sel:"; ?></option>-->
                                        <?php foreach($nivel_dominio as $resultado): ?>
                                            <option value="<?php echo $resultado->cpk_nivel_dominio?>" <?php echo set_select("nivel_dominio",$resultado->cpk_nivel_dominio,$resultado->cpk_nivel_dominio==$nivel_dominio)?>><?php echo $resultado->c_valor_dominio?></option>
                                        <?php endforeach;?>
                                </select>

                            <!-- <?php //echo form_dropdown('parte_lesionada', $parte_lesionada, '-1',"id='parte_lesionada'");?> -->
                            </td>
                            </tr>
                    <?php endforeach; ?>
                <?php } ?>
            </table>
        <br>
        <table border="0">
                <tr>
                    <td><h4><?php echo "Competencias Tecnicas:";?></h4></td>
                    <td>&nbsp;</td>
                </tr>    
                    <?php foreach($competenciatecnicaselect as $resultadoct): ?>
                <tr>
                    <td><input style="width: 500px" readonly type="text" id="competencia_tecnica<?php echo $resultadoct->TCompetencium->cpk_competencia; ?>" name="competencia_tecnica<?php echo $resultadoct->TCompetencium->cpk_competencia; ?>" value="<?php echo set_value("competencia_tecnica",$resultadoct->TCompetencium->c_nombre_competencia)?>"><?php echo form_error('competencia_tecnica'); ?></td>
                    <td>
                        <select name="nivel_dominio_tecnico<?php echo $resultadoct->TCompetencium->cpk_competencia; ?>" id="nivel_dominio_tecnico<?php echo $resultadoct->TCompetencium->cpk_competencia; ?>" style="width: 60px">
                               <!--<option selected="selected" value=""><?php //echo "Sel:"; ?></option>-->
                                <?php foreach($nivel_dominio as $resultado):
                                    if ($resultadoct->cfkn_nivel_dominio== $resultado->cpk_nivel_dominio){
                                ?>
                                    <option value="<?php echo $resultado->cpk_nivel_dominio?>" selected><?php echo $resultado->c_valor_dominio?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_nivel_dominio?>" <?php echo set_select("nivel_dominio",$resultado->cpk_nivel_dominio,$resultado->cpk_nivel_dominio==$nivel_dominio)?>><?php echo $resultado->c_valor_dominio?></option>
                                <?php } endforeach;?>
                        </select>
                        
                       <!-- <?php //echo form_dropdown('parte_lesionada', $parte_lesionada, '-1',"id='parte_lesionada'");?> -->
                    </td>
                    <?php endforeach; ?>
                </tr>
            </table>        
        <br>

        <table border="0">
                <tr>
                    <td><label><?php echo "Escala Evaluacion Final:";?></label></td>
                    <td>
                        <select name="escala_eval" id="escala_eval" >
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar')." Escala"; ?></option>
                                <?php foreach($escala_eval as $resultado):
                                    if ($select_escala_eval== $resultado->cpk_escala_calificacion){
                                ?>
                                    <option value="<?php echo $resultado->cpk_escala_calificacion?>" selected><?php echo $resultado->c_nombre_escala?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_escala_calificacion?>" <?php echo set_select("escala_eval",$resultado->cpk_escala_calificacion,$resultado->cpk_escala_calificacion==$escala_eval)?>><?php echo $resultado->c_nombre_escala?></option>
                                <?php } endforeach;?>
                        </select>*<?php echo form_error('escala_eval'); ?>                                                                                                                        
                    </td>
                </tr>  
            </table>
        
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
                        <div id="ir_agregar_comp">
                            <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('aceptar');?></a>
                            <!-- <a href="javascript:formulario.submit()"> <?php //echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0')).$this->lang->line('aceptar');?></a> -->
                            <input type="hidden" name="url" id="url" value="<?php echo site_url("trabajadorcompetencia/registro_competencias");?>">
                        </div>
                        <div id="ir_modificar_lista">
                            <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('modificar');?></a>
                            <!-- <a href="javascript:formulario.submit()"> <?php //echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0')).$this->lang->line('modificar');?></a> -->
                            <input type="hidden" name="url" id="url" value="<?php echo site_url("trabajadorcompetencia/registro_competencias");?>">
                        </div>
                        <!--
                        <div id="ir_modificar_ver">
                            <a href="javascript: void(0)" onClick="activar_objetos()"> <?php //echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0'))?>&nbsp;<?php //echo $this->lang->line('modificar');?></a>
                            <input type="hidden" name="url" id="url" value="<?php //echo site_url("accidente/registro_accidente");?>">
                        </div>
                        -->
                    </td>
                </tr>        
            </table>
<!--             <input type="hidden" name="id" id="id" value="<?php //echo $id?>">         -->
             <input type="hidden" name="fecha" id="fecha" value="<?php echo $fecha?>">         
            <!--<input type="hidden" name="url" id="url" value="<?php //echo $url?>">       -->        
            <!--<input type="hidden" name="submenu" id="submenu" value="<?php //echo $submenu?>">            -->
            <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
            <input type="hidden" name="id_antecedente_trab" id="id_antecedente_trab" value="<?php echo $id_antecedente_trab?>">           
            
            </form>
<br>
<?php echo anchor("trabajadorcompetencia/listar/".$start, "<< ".$this->lang->line("volver")) ?>
