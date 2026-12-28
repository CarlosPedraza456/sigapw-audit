        <script>
        function ir_agregar(){        
                //var url=$("#url").val();
                //$('#formulario').attr("action", url);
                $('#formulario').submit();
        }             

        </script>
<br><br>
<center>
    <?php echo img(array("src"=>'../../imagenes_index/aplicaciones/configuracion_web.png',"border"=>'0',"align"=>'middle'));?>
    <BR><BR>    
        <h2><?php echo "Ingresar al Modulo de Configuracion General"; ?></h2>
        <?php 
            //echo validation_errors();
            //echo form_open('login/login_user', array('class' => 'central', 'style' => 'width:50%')); 
            echo form_open_multipart("login/login_user", array('class' => 'central', 'style' => 'width:50%', 'id' => 'formulario'));             
         ?>
            <br>
            <table style="width:100%" border="0px">        
                <tr>            
                    <td><?php echo "Usuario"; ?>:</td>
                    <td><?php echo form_input('usuario', set_value('usuario')); ?></td>
                    <td><?php echo form_error('usuario'); ?></td>
                </tr>
                <tr>
                    <td><?php echo "Clave"; ?>:</td>
                    <td><?php echo form_password('password', set_value('password')); ?></td>
                    <td><?php echo form_error('password'); ?></td>
                </tr>
            </table>
            <br>
            <table align="center">
                <tr>  
                   <!-- <td align="center"><?php //echo form_submit('submit', "ENTRAR"); ?></td>-->
                    <td align="center">
                        <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/login.png',"border"=>'0'))." Ingresar";?></a>                    
                        <?php 
                            /*
                            $image_properties = array(
                              'src' => 'imagenes/admin/login.png',
                              'border' => "0px",
                            );
                            //echo anchor($links["agregar"], img($image_properties)." "."Ingresar")
                            echo anchor("trabajador", img($image_properties)." "."Ingresar")*/ 
                        ?>
                         </td>
                         
                </tr>        
            </table>
        <br>        
        </form>
</center>
<br><br><br><br>