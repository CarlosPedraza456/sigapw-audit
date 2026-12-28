<script>
 
   $(document).ready(function(){
     
        /* activando todos los jquery de los campos fechas */
   
        $("#fecha_nacimiento").datepicker({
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
          <h3><?php echo "Ingresar/Modificar Trabajadores"; ?></h3>
          <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>

        <?php
       //echo validation_errors();
        echo form_open_multipart("trabajador/guardar", array('class' => 'der', 'id' => 'formulario'))
        //echo form_open("grupo/guardar", array('class' => 'der'))?>
          
          <br>
<!-- comentada porque para la aplicacion sivesst no se activara esta funcionalidad de cargar trabajadores automaticamente de listados excel        
    Se activara solo a la aplicacion de talento humano que es el ente responsable de la carga de trabajadores 
<?php if ($this->usuario_administrador){ ?>
    <p>
    <table width="80%">
            <tr>
                <td style="width: 55%">
                    Seleccionar Excel: <input type="file" name="file" id="file">                     
                </td>
                <td style="width: 25%; text-align: left">
                    <input type="submit" value="Importar List.">                    
                </td>
            </tr>
        </table>
    </p>      
<div class="hr"><hr /></div> 
          <br>
  <br>        
<?php } ?> -->   
  
        <table width="100%">
            <tr>
                <td><label><?php echo "Cedula"; ?>: </label></td>
                <td>
                    <?php if ($accion != "Modificar"){ ?>
                        <input type="text" name="cedula" id="cedula" value="<?php echo set_value("cedula",$cedula);?>">*
                    <?php }else{ ?>
                        <input type="text" name="cedula" id="cedula" readonly value="<?php echo set_value("cedula",$cedula);?>">*
                    <?php } ?>
                    <?php echo form_error('cedula'); ?>
                </td>
            </tr>
            <tr>
                <td><label><?php echo "Nombres"; ?>: </label></td>
                <td><input type="text" name="nombre" id="nombre" value="<?php echo set_value("nombre",$nombre);?>">*<?php echo form_error('nombre'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Apellidos"; ?>: </label></td>
                <td><input type="text" name="apellido" id="apellido" value="<?php echo set_value("apellido",$apellido);?>">*<?php echo form_error('apellido'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Fecha Nacimiento"; ?>: </label></td>
                    <td>
                    <input type="text" name="fecha_nacimiento" id="fecha_nacimiento" readonly="readonly" value="<?php echo set_value("fecha_nacimiento",$fecha_nacimiento)?>">
                    <?php echo form_error('fecha_nacimiento'); ?>
                      <!--<input type="hidden" id="fechaAcc" name="fechaAcc" value="<?php //echo set_value("fechaAcc",$fechaAcc)?>"> -->
                    </td>
            </tr>
            <tr>
                <td><label><?php echo "Lugar de Nacimiento"; ?>: </label></td>
                <td><textarea cols="3" rows="3" name="lugar" id="lugar"><?php echo set_value('lugar',$lugar); ?></textarea>&nbsp;<?php echo form_error('lugar'); ?>
                </td>
            </tr>
            <tr>
                <td><label><?php echo "Nacionalidad"; ?>: </label></td>
                <td><input type="radio" id="nacionalidad" name="nacionalidad" value="V" class="nacionalidad" <?php echo set_radio('nacionalidad', 'V', ($nacionalidad=="V")); ?>><?php echo "Venezolano"; ?></td>
            </tr>            
            <tr>
                <td>&nbsp;</td>
                <td><input type="radio" id="nacionalidad" name="nacionalidad" value="E" class="nacionalidad" <?php echo set_radio('nacionalidad', 'E', ($nacionalidad=="E")); ?>><?php echo "Extranjero"; ?></td>
            </tr>   
            <tr>
                <td><label><?php echo "Estado Civil"; ?>: </label></td>
                    <td>
                        <select name="estado_civil" id="estado_civil">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($estado_civil as $key => $resultado):
                                    if ($select_estado_civil == $key){
                                ?>
                                    <option value="<?php echo $key?>" selected><?php echo $resultado?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $key?>" <?php echo set_select("estado_civil",$key,$key==$estado_civil)?>><?php echo $resultado?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('estado_civil'); ?>                          
                    </td>
            </tr>            
            <tr>
                <td><label><?php echo "Nivel Educativo"; ?>: </label></td>
                    <td>
                        <select name="nivel_educativo" id="nivel_educativo">
<!--                               <option selected="selected" value=""><?php //echo $this->lang->line('seleccionar'); ?></option> -->
                                <?php foreach($nivel_educativo as $resultado):
                                    if ($select_nivel_educativol == $resultado->cpk_nivel_educativo){
                                ?>
                                    <option value="<?php echo $resultado->cpk_nivel_educativo?>" selected><?php echo $resultado->c_nombre_nivel_educativo?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_nivel_educativo?>" <?php echo set_select("nivel_educativo",$resultado->cpk_nivel_educativo,$resultado->cpk_nivel_educativo==$nivel_educativo)?>><?php echo $resultado->c_nombre_nivel_educativo?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('nivel_educativo'); ?>                          
                    </td>
            </tr>            
            <tr>
                <td><label><?php echo "Direccion"; ?>: </label></td>
                <td><textarea cols="3" rows="3" name="direccion" id="direccion"><?php echo set_value('direccion',$direccion); ?></textarea>&nbsp;<?php echo form_error('direccion'); ?>
                 <!--   <textarea name="c_nombre_grupo" cols="16" rows="3" value="<?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?>"><?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?></textarea> *<?php //echo form_error('c_nombre_grupo'); ?> -->
                </td>
            </tr>
            <tr>
                <td><label><?php echo "Telefonos"; ?>: </label></td>
                <td><input type="text" name="telefono" id="telefono" value="<?php echo set_value("telefono",$telefono);?>"> <?php echo form_error('telefono'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Numero Hijos"; ?>: </label></td>
                <td><input type="text" name="num_hijo" id="num_hijo" value="<?php echo set_value("num_hijo",$num_hijo);?>"> <?php echo form_error('num_hijo'); ?></td>
            </tr>            
            <tr>
                <td><label><?php echo "Correo"; ?>: </label></td>
                <td><input type="text" name="correo" id="correo" value="<?php echo set_value("correo",$correo);?>"> <?php echo form_error('correo'); ?></td>
            </tr>    
            <tr>
                <td><label><?php echo "Dominio Mano"; ?>: </label></td>
                <td><input type="radio" id="dominio_mano" name="dominio_mano" value="D" class="dominio_mano" <?php echo set_radio('dominio_mano', 'D', ($dominio_mano=="D")); ?>><?php echo "Derecho"; ?></td>
            </tr>            
            <tr>
                <td>&nbsp;</td>
                <td><input type="radio" id="dominio_mano" name="dominio_mano" value="Z" class="dominio_mano" <?php echo set_radio('dominio_mano', 'Z', ($dominio_mano=="Z")); ?>><?php echo "Zurdo"; ?></td>
            </tr>   
            <tr>
                <td>&nbsp;</td>
                <td><input type="radio" id="dominio_mano" name="dominio_mano" value="A" class="dominio_mano" <?php echo set_radio('dominio_mano', 'A', ($dominio_mano=="A")); ?>><?php echo "Ambidiestro"; ?></td>
            </tr>   
            <tr>
                <td><label><?php echo "Grupo Sanguineo"; ?>: </label></td>
                    <td>
                        <select name="grupo_sangre" id="grupo_sangre">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($grupo_sangre as $key => $resultado):
                                    if ($select_grupo_sangre == $key){
                                ?>
                                    <option value="<?php echo $key?>" selected><?php echo $resultado?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $key?>" <?php echo set_select("grupo_sangre",$key,$key==$grupo_sangre)?>><?php echo $resultado?></option>
                                <?php } endforeach;?>
                        </select> <?php echo form_error('grupo_sangre'); ?>                          
                    </td>
            </tr>                        
            <tr>
                <td><label><?php echo "Sexo"; ?>: </label></td>
                <td><input type="radio" id="sexo" name="sexo" value="M" class="sexo" <?php echo ($sexo == "M" ? "checked" : ""); ?>><?php echo "Masculino"; ?></td>
            </tr>            
            <tr>
                <td>&nbsp;</td>
                <td><input type="radio" id="sexo" name="sexo" value="F" class="sexo" <?php echo ($sexo == "F" ? "checked" : ""); ?>><?php echo "Femenino"; ?></td>
            </tr>   
            <tr>
                <td><label><?php echo "Profesion"; ?>: </label></td>
                <td><input type="text" name="profesion" id="profesion" value="<?php echo set_value("profesion",$profesion);?>"> <?php echo form_error('profesion'); ?></td>
            </tr>                        
            <tr>
                <td><label><?php echo "Estado"; ?>: </label></td>
                <td><input type="radio" id="estado" name="estado" value="A" class="estado" <?php echo set_radio('estado', 'A', ($estado=="A")); ?>><?php echo "Activo"; ?></td>
            </tr>            
            <tr>
                <td>&nbsp;</td>
                <td><input type="radio" id="estado" name="estado" value="R" class="estado" <?php echo set_radio('estado', 'R', ($estado=="R")); ?>><?php echo "Retirado"; ?></td>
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
        <input type="hidden" id="trabajador" name="trabajador" value="<?php echo $trabajador?>">            
        <input type="hidden" id="start" name="start" value="<?php echo $start?>">
        <input type="hidden" name="irdetalle" id="irdetalle" value="<?php echo $irdetalle?>">
        <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
        
        </form>
        
<br>
<?php
	echo anchor($base_url,"<< ".$this->lang->line("volver"))
?>