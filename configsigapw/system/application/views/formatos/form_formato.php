<script type="text/javascript">
    $(document).ready(function(){


                tinymce.init({
                    selector: "textarea",
                    theme: "modern",
                    plugins: [
                        "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                        "searchreplace wordcount visualblocks visualchars code fullscreen",
                        "insertdatetime media nonbreaking save table contextmenu directionality",
                        "emoticons template paste textcolor moxiemanager"
                    ],
                    toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
                    toolbar2: "print preview media | forecolor backcolor emoticons",
                    image_advtab: true,
                    templates: [
                        {title: 'Test template 1', content: 'Test 1'},
                        {title: 'Test template 2', content: 'Test 2'}
                    ]
                });

    
                $("#f_ini").datepicker({
                    dateFormat: "dd-mm-yy",
                    //altField: "#fechaAcc",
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

    
                $("#f_fin").datepicker({
                    dateFormat: "dd-mm-yy",
                    //altField: "#fechaAcc",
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



/*    
                 $("#f_ini").datepicker({dateFormat:'dd/mm/yy', altField:'#f_ini_o', altFormat:'yy-mm-dd',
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
            	"<?php echo $this->lang->line("dia_1");?>",
            	"<?php echo $this->lang->line("dia_2");?>",
            	"<?php echo $this->lang->line("dia_3");?>",
            	"<?php echo $this->lang->line("dia_4");?>",
            	"<?php echo $this->lang->line("dia_5");?>",
            	"<?php echo $this->lang->line("dia_6");?>",
            	"<?php echo $this->lang->line("dia_7");?>"
            ]
                 }); 
                 
                 $("#f_fin").datepicker({dateFormat:'dd/mm/yy', altField:'#f_fin_o', altFormat:'yy-mm-dd',
                        beforeShow:function(){
                           hoy = $("#f_ini").datepicker('getDate');
                           $(this).datepicker('option', 'minDate', hoy);
                        },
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
            	"<?php echo $this->lang->line("dia_1");?>",
            	"<?php echo $this->lang->line("dia_2");?>",
            	"<?php echo $this->lang->line("dia_3");?>",
            	"<?php echo $this->lang->line("dia_4");?>",
            	"<?php echo $this->lang->line("dia_5");?>",
            	"<?php echo $this->lang->line("dia_6");?>",
            	"<?php echo $this->lang->line("dia_7");?>"
            ]
                        });
*/                        
        
             });

</script>
<br>        
    <h3><?php echo "Ingresar/Modificar Formato"; ?></h3>
    <?php //echo validation_errors(); ?>
    <h5><b>Los campos marcados con * son obligatorios</b></h5>
    <?php echo form_open_multipart("formato/agregar", array('class' => 'der', 'id' => 'formulario')) ?>
    
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td><label><?php echo "Titulo"; ?>:</label></td>
                <td><input type="text" name="titulo" <?php if($formato_inf->cpk_informacion!="" && $formato_inf->cpk_informacion!=0){echo "readonly";}?> value="<?php echo set_value('titulo',$formato_inf->c_titulo_informacion); ?>">
                *<?php echo form_error('titulo'); ?>
                </td>
            </tr>
            <?php if (($formato_inf->cpk_informacion != "") && ($formato_inf->cpk_informacion > 0)){ ?>
            <tr>
                <td>&nbsp;</td>
                <td><?php echo "<b>NOTA:</b> Si no es necesario, no modificar el titulo de los formatos."; ?></td>
            </tr>
            <?php } ?>
            <tr>
                <td><label><?php echo "Fecha Ini_Pub" ?>:</label> </td> 
                <td><input type="text" name="f_ini" id="f_ini" readonly value="<?php echo set_value('f_ini', timestamp_fecha($formato_inf->c_ini_publicacion)); ?>"> *
                    <input type="hidden" name="f_ini_o" id="f_ini_o" value="<?php echo set_value('f_ini_o',$formato_inf->c_ini_publicacion); ?>">
                    <?php echo form_error('f_ini'); ?>
                </td>
            </tr>
            <tr><td><label><?php echo "Fecha Fin_Pub" ?>:</label> </td> 
                <td><input type="text" name="f_fin" id="f_fin" readonly value="<?php echo set_value('f_fin', timestamp_fecha($formato_inf->c_fin_publicacion)); ?>">
                    <input type="hidden" name="f_fin_o" id="f_fin_o" value="<?php echo set_value('f_fin_o', $formato_inf->c_fin_publicacion); ?>">
                    <?php echo form_error('f_fin'); ?>
                </td>
            </tr> 
            <tr><td colspan="2">&nbsp;</td></tr>
            <tr><td><label><?php echo "Descripcion" ?>:</label></td> 
                <td><textarea class="editor" style="width: 100%" rows="15" name="descripcion" id="descripcion"><?php echo set_value('descripcion',$formato_inf->c_contenido_pub); ?></textarea>
                    <?php echo form_error('descripcion'); ?>
                </td>
            </tr>      
            <tr><td colspan="2">&nbsp;</td></tr>
            <tr>
                <td><label><?php echo "Aplicacion" ?>:</label></td>                 
                <td>
                    <?php echo form_dropdown('aplicacion', $aplicaciones, $select_aplic, 'id="aplicacion"'); ?>
                </td>
            </tr>
            <tr><td colspan="2">&nbsp;</td></tr>
            <tr>
                <td colspan="2">
                   <input type="submit" value="Aceptar">
                   
                </td>
            </tr>
        </table>
        <input type="hidden" name="id" value="<?php echo set_value('id', $formato_inf->cpk_informacion); ?>">
</form>
<br>
<?php echo anchor("formato/index", "<< Volver") ?>