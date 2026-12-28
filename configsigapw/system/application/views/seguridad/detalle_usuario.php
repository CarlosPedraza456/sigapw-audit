<?php //echo anchor("funcion/listar/".$start, "<< ".$this->lang->line("volver"))?>
<br>
<h3><?php echo "Detalle del Usuario"; ?></h3> 
<table width="100%">
    <tr>
        <td width="100px"><?php echo "Usuario"; ?>:</td>
        <td><?php echo $usuario->c_usuario?></td>
    </tr>
<!--
    <tr>
        <td width="100px"><?php //echo "Cedula usuario"; ?>:</td>
        <td><?php //echo $usuario->cfkn_cedula?></td>
    </tr>
    <tr>
        <td><?php //echo "Nombre Usuario";?>:</td>
        <td><?php //echo $usuario->TTrabajador->c_nombre." ".$usuario->TTrabajador->c_apellido?></td>
    </tr>
-->
    <tr>
        <td><?php echo "Activo"; ?>:</td>
        <td><?php echo ($usuario->c_activo == 1 ? "Si" : "No");?></td>
    </tr>
</table>
</br>
<h3><?php echo "Aplicaciones Asociadas" ?>:</h3>
       <table width="100%">
            <?php foreach($usuario->TAplicacionUsuario as $aplicaciones){ ?>
                    <tr><td><?php echo $aplicaciones->TAplicacion->c_nombre_aplicacion."<br>";?></td></tr>
            <?php }?>
       </table>
</br>
<h3><?php echo "Proyectos Asociados" ?>:</h3>
       <table width="100%">

            <?php foreach($usuario->localidades as $proyecto){ ?>
                    <tr><td><?php echo $proyecto->c_nombre."<br>";?></td></tr>
            <?php }?>
       </table>
</br>
<h3><?php echo "Grupos Asociados" ?>:</h3>
       <table width="100%">

            <?php foreach($usuario->grupos as $grupo){ ?>
                    <tr><td><?php echo $grupo->c_nombre_grupo."<br>";?></td></tr>
            <?php }?>
                    <tr><td>&nbsp;</td> </tr>
                     <tr>
                        <td>
                           <input type="hidden" name="id" value="">                              
                        </td>
                     </tr>
       </table>
<?php echo anchor("usuario/listar/".$start, "<< ".$this->lang->line("volver"))?>