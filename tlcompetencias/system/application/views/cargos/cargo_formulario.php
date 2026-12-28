
    <script>
        $(document).ready(function(){
            
          /* activar buscarlos multiple de comite */
            $("#competenciaconductual").asmSelect({
                addItemTarget: 'bottom',
                animate: false,
                highlight: false,
                sortable: true,
		removeLabel: ''					
                
            }); 
            
            $("#competenciatecnica").asmSelect({
                addItemTarget: 'bottom',
                animate: false,
                highlight: false,
                sortable: true                
            }); 
            
                        /*
                        var nextinput = 0;            
   
			// track changes with our own event
			$("#competenciaconductual").change(function(e, data) {

                                if(data.type != 'drop'){
                                nextinput++;
                                //campo = '<input type="text" size="20" id="campo' + nextinput + '"  name="campo' + nextinput + '"  />';
                                
                                campo = '<select name="nivel_dominio_cc' + nextinput + '" id="nivel_dominio_cc' + nextinput + '" style="width: 60px"> <?php foreach($nivel_dominio as $resultado):if ($select_nivel_dominio== $resultado->cpk_nivel_dominio){?><option value="<?php echo $resultado->cpk_nivel_dominio?>" selected><?php echo $resultado->c_valor_dominio?></option><?php }else{ ?><option value="<?php echo $resultado->cpk_nivel_dominio?>" <?php echo set_select("nivel_dominio_cc"+ nextinput,$resultado->cpk_nivel_dominio,$resultado->cpk_nivel_dominio==$nivel_dominio)?>><?php echo $resultado->c_valor_dominio?></option><?php } endforeach;?></select>';                                 
                                
                                $("#camposcc").append(campo);
                                }
                                
                                if(data.type == 'drop'){
                                $("#nivel_dominio_cc"+nextinput).remove();
                                nextinput--;
                                }                                
                                
			});     */
                        
                        
                        //var nextinput_tec = 0;            
                        
			// track changes with our own event
			$("#competenciatecnica").change(function(e, data) {

                                if(data.type != 'drop'){
                                //nextinput_tec++;
                                
                                campo = '<select name="nivel_dominio_ct' + data.value + '" id="nivel_dominio_ct' + data.value + '" style="width: 60px"> <?php foreach($nivel_dominio as $resultado):if ($select_nivel_dominio== $resultado->cpk_nivel_dominio){?><option value="<?php echo $resultado->cpk_nivel_dominio?>" selected><?php echo $resultado->c_valor_dominio?></option><?php }else{ ?><option value="<?php echo $resultado->cpk_nivel_dominio?>" <?php echo set_select("nivel_dominio_ct"+ data.value,$resultado->cpk_nivel_dominio,$resultado->cpk_nivel_dominio==$nivel_dominio)?>><?php echo $resultado->c_valor_dominio?></option><?php } endforeach;?></select>';                                 
                                
                                $("#camposct").append(campo);
                                }
                                
                                if(data.type == 'drop'){
                                $("#nivel_dominio_ct"+data.value).remove();
                                //nextinput_tec--;
                                }                                
                                
			});                            
                        
			// track changes with our own event
			/*$("select[multiple]").change(function(e, data) {

                                if(data.type != 'drop'){
                                nextinput++;
                                //campo = '<input type="text" size="20" id="campo' + nextinput + '"  name="campo' + nextinput + '"  />';
                                
                                campo = '<select name="nivel_dominio' + nextinput + '" id="nivel_dominio' + nextinput + '" style="width: 60px"> <?php foreach($nivel_dominio as $resultado):if ($select_nivel_dominio== $resultado->cpk_nivel_dominio){?><option value="<?php echo $resultado->cpk_nivel_dominio?>" selected><?php echo $resultado->c_valor_dominio?></option><?php }else{ ?><option value="<?php echo $resultado->cpk_nivel_dominio?>" <?php echo set_select("nivel_dominio"+ nextinput,$resultado->cpk_nivel_dominio,$resultado->cpk_nivel_dominio==$nivel_dominio)?>><?php echo $resultado->c_valor_dominio?></option><?php } endforeach;?></select>';                                 
                                
                                $("#campos").append(campo);
                                }
                                
                                if(data.type == 'drop'){
                                $("#nivel_dominio"+nextinput).remove();
                                nextinput--;
                                }                                
                                
			});      */                  
               
            
            
            $("#agregar").click(function(){
                $("#selectcompetencia1 option:selected").appendTo("#selectcompetencia2");
            });
            $("#eliminar").click(function(){
                $("#selectcompetencia2 option:selected").appendTo("#selectcompetencia1");
            });
            
            $("#ingresar").click(function(){
                  $("#selectcompetencia2").each(function(){
                        $("#selectcompetencia2 option").attr("selected", "selected");
                  });
                  $("#selectcompetencia22").each(function(){
                        $("#selectcompetencia22 option").attr("selected", "selected");
                  });
                  $("#select1").each(function(){
                        $("#select1 option").attr("selected", "selected");
                  });
                  $("#selectcompetencia12").each(function(){
                        $("#selectcompetencia12 option").attr("selected", "selected");
                  });
            });
            
            $("#agregarcompetencia1").click(function(){
                $("#selectcompetencia12 option:selected").appendTo("#selectcompetencia22");
            });
            $("#eliminarcompetencia1").click(function(){
                $("#selectcompetencia22 option:selected").appendTo("#selectcompetencia12");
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
          <h3><?php echo "Ingresar/Modificar Cargos"; ?></h3>
          <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>

        <?php
       //echo validation_errors();
        echo form_open_multipart("cargo/guardar", array('class' => 'der', 'id' => 'formulario'))
        //echo form_open("grupo/guardar", array('class' => 'der'))?>
        <table width="100%">
            <tr>
                <td><label><?php echo "Cargo"; ?>: </label></td>
                <td><input type="text" name="nombre" id="nombre" value="<?php echo set_value("nombre",$nombre);?>"> *<?php echo form_error('nombre'); ?></td>
            </tr>
            <tr>
                <td><label><?php echo "Descripcion"; ?>: </label></td>
                <td><textarea cols="3" rows="3" name="descripcion" id="descripcion"><?php echo set_value('descripcion',$descripcion); ?></textarea>&nbsp;*<?php echo form_error('descripcion'); ?>
                 <!--   <textarea name="c_nombre_grupo" cols="16" rows="3" value="<?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?>"><?php //echo set_value("c_nombre_grupo", $c_nombre_grupo);?></textarea> *<?php //echo form_error('c_nombre_grupo'); ?> -->
                </td>
            </tr>
            <tr>
                <td><label><?php echo "Activo"; ?>: </label></td>
                <td><input type="checkbox" name="c_activo" <?php echo ($c_activo == 1 ? "checked" : ""); ?> /><?php echo form_error('c_nc_activo'); ?></td>
            </tr>
       </table>

<div style="display: none">
        <br>
        <h4><?php echo "Departamentos Asociados"; ?> : </h4>

        <table width="100%">
            <tr>
                <td width="30%"><?php echo "Departamentos No Asociadas"; ?></td>
                <td width="5%" align="left">&nbsp;</td>
                <td width="65%"><?php echo "Departamentos Asociadas"; ?></td>
            </tr>
            <tr>
                <td>
                        <select multiple size="5" id="select12" name="departamentonoselect[]">                                        
                            <?php foreach($departamentos as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_departamento'];?>"><?php echo $resultado['c_nombre'];?></option>
                             <?php endforeach;?>
                        </select>                    
                    <!--
                    <select multiple size="5" id="select12" name="funcionnoselect[]">
                        <?php //foreach($funciones as $funcion):?>
                        <option value="<?php //echo $funcion['cpk_funcion']; ?>"><?php// echo $this->lang->line($funcion['c_nombre_funcion']);?></option>
                        <?php //endforeach;?>
                    </select> -->
                </td>
                <td>
                    <input type="button" id="agregar1" value=">>">
                    </br>
                    <input type="button" id="eliminar1" value="<<">
                </td>
                <td>
                        <select multiple size="5" id="select22" name="departamentoselect[]">                                        
                            <?php foreach($departamentoselect as $resultado): ?>
                                <option value="<?php echo $resultado['cpk_departamento'];?>" selected><?php echo $resultado['c_nombre'];?></option>
                             <?php endforeach;?>
                        </select>  
                    <!--
                    <select multiple size="5" id="select22" name="funcionselect[]">
                        <?php //foreach($funcionselect as $fun_select):?>
                        <option value="<?php //echo $fun_select['cpk_funcion'];?>"><?php //echo $this->lang->line($fun_select['c_nombre_funcion']);?></option>
                        <?php //endforeach;?>
                    </select>
                    
                    -->
                </td>
            </tr>
        </table>
    </div>   
          <br>
        <table style="width: 600px" border="0px">
            <tr>
                <td style="width: 540px">
                    <h5><?php echo "Competencias Conductuales"; ?> : </h5>
                </td>
                <td style="width: 60px">
                    <h5><?php echo "Dominio"; ?> : </h5>
                </td>
            <tr>
                <td style="width: 540px">
                        <select id="competenciaconductual" multiple="multiple" name="competenciaconductual[]" title="Seleccione Competencias:">
                            <?php foreach($competenciasconductuales as $resultado): ?>
                                <?php $selected = false; ?>
                                <?php foreach($competenciaconductualselect as $resultado1): ?>
                                    <?php if($existencc) { ?>
                                        <?php if ($resultado1->cfkn_competencia == $resultado->cpk_competencia){ ?>
                                            <option value="<?php echo $resultado1->TCompetencium->cpk_competencia?>" selected><?php echo $resultado1->TCompetencium->c_nombre_competencia;?></option>
                                        <?php $selected = true; } ?>                                            
                                    <?php }else{ ?>            
                                        <?php if ($resultado1->cpk_competencia == $resultado->cpk_competencia){ ?>
                                            <option value="<?php echo $resultado1->cpk_competencia?>" selected><?php echo $resultado1->c_nombre_competencia;?></option>
                                        <?php $selected = true; } ?>                                            
                                    <?php } ?>            
                                <?php endforeach;?>
                                <?php if (!$selected && $accion != "Ver"){ ?>
                                    <option value="<?php echo $resultado->cpk_competencia?>" <?php echo set_select("competencia",$resultado->cpk_competencia,$resultado->cpk_competencia==$competenciasconductuales)?>><?php echo $resultado->c_nombre_competencia;?></option>                                                                            
                                <?php } ?>
                             <?php endforeach;?>                                    
                        </select> <?php echo form_error('competenciaconductual'); ?>
            </td>
            <td style="width: 60px" style="vertical-align: top">
                           
                           <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                           <!-- <div id="camposcc"></div>   -->

            <?php foreach($competenciaconductualselect as $resultadocc): ?>
                           
                <?php if($existencc) { ?>
                           
                    <select name="nivel_dominio_cc<?php echo $resultadocc->cfkn_competencia;?>" id="nivel_dominio_cc<?php echo $resultadocc->cfkn_competencia;?>" style="width: 60px"> 
                        <?php foreach($nivel_dominio as $resultado):
                            if ($resultado->cpk_nivel_dominio == $resultadocc->cfkn_nivel_dominio){?>
                                <option value="<?php echo $resultado->cpk_nivel_dominio?>" selected><?php echo $resultado->c_valor_dominio?></option>
                            <?php }else{ ?>
                                <option value="<?php echo $resultado->cpk_nivel_dominio?>" <?php echo set_select("nivel_dominio_cc".$resultadocc->cfkn_competencia,$resultado->cpk_nivel_dominio,$resultado->cpk_nivel_dominio==$nivel_dominio)?>><?php echo $resultado->c_valor_dominio?></option>
                            <?php } ?>
                        <?php endforeach;?>
                    </select>                            

                <?php }else{?>      

                    <select name="nivel_dominio_cc<?php echo $resultadocc->cpk_competencia;?>" id="nivel_dominio_cc<?php echo $resultadocc->cpk_competencia;?>" style="width: 60px"> 
                        <?php foreach($nivel_dominio as $resultado): ?>
                                <option value="<?php echo $resultado->cpk_nivel_dominio?>" <?php echo set_select("nivel_dominio_cc".$resultadocc->cpk_competencia,$resultado->cpk_nivel_dominio,$resultado->cpk_nivel_dominio==$nivel_dominio)?>><?php echo $resultado->c_valor_dominio?></option>
                        <?php endforeach;?>
                    </select>                            

                <?php }?> 
            <?php endforeach;?>      
                           
                           
                           
            </td>
           </tr>              
          </table>          
        <br>
        <br>                 
        <table style="width: 600px" border="0px">
            <tr>
                <td style="width: 540px">
                    <h5><?php echo "Competencias Tecnicas"; ?> : </h5>
                </td>
                <td style="width: 60px">
                    <h5><?php echo "Dominio"; ?> : </h5>
                </td>
            <tr>
                <td style="width: 540px">
                        <select id="competenciatecnica" multiple="multiple" name="competenciatecnica[]" title="Seleccione Competencias:">
                            <?php foreach($competenciastecnicas as $resultado): ?>
                                <?php $selected = false; ?>                          
                                <?php foreach($competenciatecnicaselect as $resultado1): ?>
                                    <?php if ($resultado1->cfkn_competencia == $resultado->cpk_competencia){ ?>
                                            <option value="<?php echo $resultado1->cfkn_competencia?>" selected><?php echo $resultado1->TCompetencium->c_nombre_competencia;?></option>
                                    <?php $selected = true; } ?>                                            
                                 <?php endforeach;?>                                    
                                <?php if (!$selected && $accion != "Ver"){ ?>
                                    <option value="<?php echo $resultado->cpk_competencia?>" <?php echo set_select("competencia",$resultado->cpk_competencia,$resultado->cpk_competencia==$competenciastecnicas)?>><?php echo $resultado->c_nombre_competencia;?></option>                                                                            
                                <?php } ?>
                             <?php endforeach;?>                                    
                        </select> <?php echo form_error('competenciatecnica'); ?>
            </td>
            <td style="width: 60px" style="vertical-align: top">
                           
                           <br>
                <div id="camposct">
                <?php if($competenciatecnicaselect != null && sizeOf($competenciatecnicaselect) > 0) {  ?>
                
                    <?php foreach($competenciatecnicaselect as $resultadoct): ?>
                           
                        <select name="nivel_dominio_ct<?php echo $resultadoct->cfkn_competencia;?>" id="nivel_dominio_ct<?php echo $resultadoct->cfkn_competencia;?>" style="width: 60px"> 
                            <?php foreach($nivel_dominio as $resultado):
                                if ($resultado->cpk_nivel_dominio == $resultadoct->cfkn_nivel_dominio){?>
                                    <option value="<?php echo $resultado->cpk_nivel_dominio?>" selected><?php echo $resultado->c_valor_dominio?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_nivel_dominio?>" <?php echo set_select("nivel_dominio_ct".$resultadoct->cfkn_competencia,$resultado->cpk_nivel_dominio,$resultado->cpk_nivel_dominio==$nivel_dominio)?>><?php echo $resultado->c_valor_dominio?></option>
                                <?php } ?>
                            <?php endforeach;?>
                        </select>                            

                    <?php endforeach;?>      
                            
                <?php }?>
                </div>              
                            
            </td>
           </tr>              
          </table>
        <br>
        <br>
        <table style="border:0px; width:100%; text-align: right">                
                <tr><td>
                    <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))." ".$this->lang->line('aceptar');?></a>

<!--                    <input type="submit" value="<?php //echo $this->lang->line("guardar"); ?>"> -->                   
                </td></tr>                
        </table>
        <input type="hidden" id="cargo" name="cargo" value="<?php echo $cargo->cpk_cargo;?>">            
        <input type="hidden" id="start" name="start" value="<?php echo $start;?>">
        <input type="hidden" id="accion" name="accion" value="<?php echo $accion;?>">        
        </form>
<br>
<?php //echo anchor("grupo/", "<< ".$this->lang->line("volver")) ?>
<?php echo anchor("cargo/listar/".$start, "<< ".$this->lang->line("volver")) ?>