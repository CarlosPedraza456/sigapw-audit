<?php //echo anchor("funcion/listar/".$start, "<< ".$this->lang->line("volver"))?>
<br>
<h3><?php echo "Detalle de la Funcion"; ?></h3> 
<table width="100%">
    <tr>
        <td width="100px"><?php echo "Funcion"; ?>:</td>
        <td><?php echo $funcion->c_nombre_funcion?></td>
    </tr>
    <tr>
        <td><?php echo "Descripcion";?>:</td>
        <td><?php echo $funcion->c_descripcion_funcion?></td>
    </tr>
    <tr>
        <td><?php echo "Url"; ?>:</td>
        <td><?php echo utf8_encode($funcion->c_url_funcion)?></td>
    </tr>
    <tr>
        <td><?php echo "Protegida"; ?>:</td>
        <td><?php echo ($funcion->c_protegida == 1 ? "Si" : "No");?></td>
    </tr>
    <tr>
        <td><?php echo "Menu"; ?>:</td>
        <td><?php echo $funcion->TMenu->c_nombre_menu;?></td>
    </tr>
    <tr>
        <td><?php echo "Orden"; ?>:</td>
        <td><?php echo ($funcion->c_orden);?></td>
    </tr>
    <tr>
        <td><?php echo "Funcion Padre"; ?>:</td>
        <td><?php echo $funcionPadre;?></td>
    </tr>
    <tr>
        <td><?php echo "Activo"; ?>:</td>
        <td><?php echo ($funcion->c_activo == 1 ? "Si" : "No");?></td>
    </tr>
</table>
</br>
<h3><?php echo "Grupos Asociados" ?>:</h3>
       <table width="100%">

            <?php foreach($funcion->grupos as $grupo){ ?>
                    <tr><td><?php echo $grupo->c_nombre_grupo."<br>";?></td></tr>
            <?php }?>
                    <tr><td>&nbsp;</td> </tr>
                     <tr>
                        <td>
                           <input type="hidden" name="id" value="">                              
                        </td>
                     </tr>
       </table>
<?php echo anchor("funcion/listar/".$start, "<< ".$this->lang->line("volver"))?>