<?php //echo anchor("grupo/listar/".$start, "<< ".$this->lang->line("volver"))?>
<br>
<h3><?php echo "Detalle del Grupo"; ?></h3> 
<table width="100%">
            <tr>
                 <td width="100px"><?php echo "Grupo"; ?>: </td> 
                 <td> <?php echo $grupo->c_nombre_grupo?></td>
            </tr>
            <tr>
                <td><?php echo "Descripcion"; ?>: </td> 
                <td>
                  <?php echo $grupo->c_descripcion?> </td>
            </tr>
            <tr>
              <td><?php echo "Activo"; ?>: </td> 
              <td><?php echo ($grupo->c_activo == 1 ? "Si" : "No"); ?></td>
            </tr>                    
            <tr>
                <td>&nbsp;</td> 
            </tr>          
        </table>

<h4><?php echo "Funciones Asociadas"; ?>:</h4>
       <table width="100%">
            <?php foreach($grupo->funciones as $funcion){ ?>
                    <tr>
                        <td><?php echo $funcion->c_nombre_funcion."<br>";?></td>
                    </tr>
            <?php }?>
                    <tr>
                        <td>&nbsp;</td> 
                    </tr>
                     <tr>
                         <td><input type="hidden" name="id" value=""></td>
                     </tr>
        </table>
<h4><?php echo "Usuarios Asociados"; ?>:</h4>
       <table width="100%">
            <?php foreach($grupo->usuarios as $usuario){ ?>
            <!--        <tr><td><?php //echo $usuario->cfkn_cedula." => ".$usuario->TTrabajador->c_nombre." ".$usuario->TTrabajador->c_apellido."<br>";?></td></tr>              -->
                    <tr><td><?php echo $usuario->c_usuario;?></td></tr>              
            <?php }?>
                    <tr><td>&nbsp;</td> </tr>
                     <tr>
                        <td>
                           <input type="hidden" name="id" value="">
                        </td>
                     </tr>
        </table>
<?php //echo anchor("grupo/", "<< ".$this->lang->line("volver"))?>
<?php echo anchor("grupo/listar/".$start, "<< ".$this->lang->line("volver"))?>
