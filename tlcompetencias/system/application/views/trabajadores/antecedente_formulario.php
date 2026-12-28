<script>
        
   $(document).ready(function(){
     
     
        // activar datos para antecedentes de confurca o antecedentes de otras empresas
        if($(".lugar:checked").val()=="1"){
            $(".confurca").show();
            $(".empresaexterna").hide();
        }else{
            $(".confurca").hide();
            $(".empresaexterna").show();        
        } 


        $(".lugar").click(function(){
            //alert($(this).val());
            if($(this).val()=="1"){ // aparece datos de confurca
                $(".confurca").show();
                $(".empresaexterna").hide();
            }else{
                $(".confurca").hide();
                $(".empresaexterna").show();
            }
        });   
        
        
  
        
     
        /* activando todos los jquery de los campos fechas */
   
        $("#fechaingreso").datepicker({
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
        
        $("#fechaegreso").datepicker({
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

        function ir_agregar(){        
                //var url=$("#url").val();
                //$('#formulario').attr("action", url);
                $('#formulario').submit();
        }            
</script>
<br>
          <h3><?php echo "Ingresar/Modificar Antecedentes del Trabajador"; ?></h3>
          <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>

        <?php
       //echo validation_errors();
        echo form_open_multipart("trabajador/guardarAntecedente", array('class' => 'der', 'id' => 'formulario'))
        //echo form_open("grupo/guardar", array('class' => 'der'))?>
        <table width="100%">
            <tr>
                <td><label><?php echo "Antecedente"; ?>: </label></td>
                <td><input type="radio" id="lugar" name="lugar" value="1" class="lugar" <?php echo set_radio('persona', '1', TRUE); ?>><?php echo "Confurca"; ?></td>
            </tr>            
            <tr>
                <td>&nbsp;</td>
                <td><input type="radio" id="lugar" name="lugar" value="2" class="lugar" <?php echo set_radio('persona', '2'); ?>><?php echo " Otras Empresa"; ?></td>
            </tr>               
            <tr class="confurca">
                <td><label><?php echo "Proyecto"; ?>: </label></td>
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
            </tr>
            <tr class="empresaexterna">
                <td><label><?php echo "Nombre Empresa"; ?>: </label></td>
                <td><input type="text" name="empresa" id="empresa" value="<?php echo set_value("empresa",$empresa);?>"> <?php echo form_error('empresa'); ?></td>
            </tr>
            <tr class="empresaexterna">
                <td><label><?php echo "Direccion"; ?>: </label></td>
                <td><textarea cols="3" rows="3" name="direccion" id="direccion"><?php echo set_value('direccion',$direccion); ?></textarea>&nbsp;<?php echo form_error('direccion'); ?>
                 <!--   <textarea name="c_nombre_grupo" cols="16" rows="3" value="<?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?>"><?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?></textarea> *<?php //echo form_error('c_nombre_grupo'); ?> -->
                </td>
            </tr>
            <tr class="empresaexterna">
                <td><label><?php echo "Telefonos"; ?>: </label></td>
                <td><input type="text" name="telefono" id="telefono" value="<?php echo set_value("telefono",$telefono);?>"> <?php echo form_error('telefono'); ?></td>
            </tr>
            <tr>
                    <td><label><?php echo "Fecha de Ingreso";?></label></td>
                    <td>
                        <input type="text" name="fechaingreso" id="fechaingreso" readonly="readonly" value="<?php echo set_value("fechaingreso",$fechaingreso)?>">
                        <?php echo form_error('fechaingreso'); ?>
                      <!--<input type="hidden" id="fechaAcc" name="fechaAcc" value="<?php //echo set_value("fechaAcc",$fechaAcc)?>"> -->
                    </td>
            </tr>
            <tr>
                    <td><label><?php echo "Fecha de Egreso";?></label></td>
                    <td>
                        <input type="text" name="fechaegreso" id="fechaegreso" readonly="readonly" value="<?php echo set_value("fechaegreso",$fechaegreso)?>">
                        <?php echo form_error('fechaingreso'); ?>
                      <!--<input type="hidden" id="fechaAcc" name="fechaAcc" value="<?php //echo set_value("fechaAcc",$fechaAcc)?>"> -->
                    </td>
            </tr>
            <tr class="confurca">
                <td><label><?php echo "Cargo"; ?>: </label></td>
                <td>
                        <select name="cargo" id="cargo">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($cargo as $resultado):
                                    if ($select_cargo == $resultado->cpk_cargo){
                                ?>
                                    <option value="<?php echo $resultado->cpk_cargo?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_cargo?>" <?php echo set_select("cargo",$resultado->cpk_cargo,$resultado->cpk_cargo==$cargo)?>><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('cargo'); ?>                          
                </td>
            </tr>
            <tr class="empresaexterna">
                <td><label><?php echo "Cargo"; ?>: </label></td>
                <td><input type="text" name="cargoexterno" id="cargoexterno" value="<?php echo set_value("cargoexterno",$cargoexterno);?>"> <?php echo form_error('cargoexterno'); ?></td>
            </tr>
            <tr class="empresaexterna">
                <td><label><?php echo "Departamento"; ?>: </label></td>
                <td><input type="text" name="departamento" id="departamento" value="<?php echo set_value("departamento",$departamento);?>"> <?php echo form_error('departamento'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Jefe Departamento"; ?>: </label></td>
                <td><input type="text" name="jefedepto" id="jefedepto" value="<?php echo set_value("jefedepto",$jefedepto);?>"> <?php echo form_error('jefedepto'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Supervisor"; ?>: </label></td>
                <td><input type="text" name="supervisor" id="supervisor" value="<?php echo set_value("supervisor",$supervisor);?>"> <?php echo form_error('supervisor'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Años Experiencia"; ?>: </label></td>
                <td><input type="text" name="anosexp" id="anosexp" value="<?php echo set_value("anosexp",$anosexp);?>"> <?php echo form_error('anosexp'); ?></td>
            </tr>            
            <tr>
                <td><label><?php echo "Salario"; ?>: </label></td>
                <td><input type="text" name="salario" id="salario" value="<?php echo set_value("salario",$salario);?>"> <?php echo form_error('salario'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Nomina"; ?>: </label></td>
                <td>
                        <select name="nomina" id="nomina">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($nomina as $key => $resultado):
                                    if ($select_nomina == $key){
                                ?>
                                    <option value="<?php echo $key?>" selected><?php echo $resultado?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $key?>" <?php echo set_select("estado_civil",$key,$key==$estado_civil)?>><?php echo $resultado?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('nomina'); ?>                          
                </td>
            </tr>
            <tr>
                <td><label><?php echo "Estado"; ?>: </label></td>
                <td>
                        <select name="estado" id="estado">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($estado as $key => $resultado):
                                    if ($select_estado == $key){
                                ?>
                                    <option value="<?php echo $key?>" selected><?php echo $resultado?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $key?>" <?php echo set_select("estado",$key,$key==$estado)?>><?php echo $resultado?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('estado'); ?>                          
                </td>
            </tr>
            
            <tr>
                <td><label><?php echo "Trabajo Actual"; ?>: </label></td>
                <td><input type="checkbox" name="actual" id="actual" value="<?php echo $actual; ?>" <?php echo ($actual == 1 ? "checked" : ""); ?> ><?php echo form_error('actual'); ?></td>            
            </tr>            
       </table>
        <br>
        <table style="border:0px; width:100%; text-align: right">                
                <tr><td>
                    <?php if ($accion != "Modificar"){ ?>
                        <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))." ".$this->lang->line('aceptar');?></a>
                    <?php }else{ ?>
                        <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))." ".$this->lang->line('modificar');?></a>
                    <?php } ?>
                </td></tr>                
        </table>
        <input type="hidden" id="trabajador" name="trabajador" value="<?php echo $trabajador;?>">            
        <input type="hidden" id="antecedente" name="antecedente" value="<?php echo $antecedente;?>">            
        <input type="hidden" id="start" name="start" value="<?php echo $start;?>">
        <input type="hidden" id="base_url" name="base_url" value="<?php echo $base_url;?>">
        <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
        
        </form>
        
<br>
<?php
	echo anchor($base_url,"<< ".$this->lang->line("volver"))
?>