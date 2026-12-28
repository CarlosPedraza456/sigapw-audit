
<script type="text/javascript">
    /*
		$(document).ready(function(){
                        $('#autocomplete').autocomplete({
				source:'<?php echo site_url('autocomplete/ajax'); ?>',
				select: function(event, ui) {
					alert(ui.item ? "Selected: " + ui.item.id : "Nothing selected, input was " + this.value );
				}
			});
		});
*/                
                function buscar_trabajador(){
                
                    if($('#cedula').val()!=""){
                        alert($("#cedula").val());
                        //$.post("<?php //echo site_url("trabajador/consulta_trabajador_cedula/0")?>",
                        $.post("<?php echo site_url("trabajador/consulta_trabajador_cedula")?>",
                                {
                                    "e": $("#cedula").val()
                                },
                                function(data){
                                    $("#por_nombre").html(data);
                                },
                                "html"
                        );  
                      }else{
                          alert(0);
                      }      
                    /*}else{
                        if($('#nombre').val()!=""){        
                            $.post("<?php //echo site_url("trabajador/consulta_trabajador_nombre/0")?>",
                                    {
                                        "e": $("#nombre").val()
                                    },
                                    function(data){
                                        $("#por_cedula").html(data);
                                    },
                                    "html"
                            );  

                        }                    
                    }*/
        
                    if($('#evento').val()=="Accidente"){
                        procesar_links('accidente/index');
                    }
                    if($('#evento').val()=="Enfermedad"){
                        procesar_links('enfermedad/index');
                    }
                    if($('#evento').val()=="Permiso"){
                        procesar_links('permiso/index');
                    }
                    if($('#evento').val()=="Reposo"){
                        procesar_links('reposo/index');
                    }
                        
                } 
                
                function procesar_links(url){
                        document.location=url.replace("@","_");
                }                
                
</script>

<center>
    <table style="width:100%; text-align: left" border="0px">        
        <tr>
            <td style="width:80%">
                <h2><?php echo $titulo_evento; ?></h2>        
            </td>            
            <td style="width:20%">                
        <?php echo form_open('login/login_user', array('class' => 'busq', 'style' => 'width:100%')); ?>
        <!--            
	<label for="tags">Tags: </label>
	<input id="tags" name="tags">
        
<p><label for='autocomplete'>Nombre de Usuario: </label><input type='text' id='autocomplete'></p>        
 -->
            <table style="width:50%" border="0px">        
                <tr>            
                    <td><label><?php echo "Cedula";?>:</label></td>
                    <td id="por_cedula"><input style="width:100px" type="text" id="cedula" name="cedula" value="<?php echo set_value("cedula",$cedula)?>"></td>
                    <td><label><?php echo "Nombre";?>:</label></td>
                    <td id="por_nombre"><input readonly type="text" id ="nombre" name="nombre" value="<?php echo set_value("nombre",$nombre)?>"></td>
                    <td><a href="javascript: void(0)" onClick="buscar_trabajador()"><?php echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"Buscar", "border"=>"0"))?></a></td>
                </tr>
            </table>
            <input type="hidden" name="evento" id="evento" value="<?php echo $evento?>">          
            </form>
            </td>
        </tr>
    </table>        
</center>
<div class="hr"><hr /></div>