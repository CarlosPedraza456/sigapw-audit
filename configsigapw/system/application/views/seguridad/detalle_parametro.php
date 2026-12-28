<?php //echo anchor("parametro/", "<< ".$this->lang->line("volver"))?>
<br>
<table width="100%">
    <tr>
        <td><?php echo "Nombre"; ?>:</td>
        <td><?php echo $parametro->c_nombre?></td>
    </tr>
    <tr>
        <td><?php echo "Descripcion"; ?>:</td>
        <td><?php echo $parametro->c_descripcion?></td>
    </tr>
    <tr>
        <td><?php echo "Tipo Valor"; ?>:</td>
        <td><?php echo $parametro->c_tipo_valor?></td>
    </tr>
    <tr>
        <td><?php echo "Valor Numerico"; ?>:</td>
        <td><?php echo $parametro->c_valor_numerico?></td>
    </tr>
    <tr>
        <td><?php echo "Valor Alfabetico"; ?>:</td>
        <td><?php echo $parametro->c_valor_alfa?></td>
    </tr>
    <tr>
        <td><?php echo "Valor Minimo"; ?>:</td>
        <td><?php echo $parametro->c_valor_minimo?></td>
    </tr>
    <tr>
        <td><?php echo "Valor Maximo"; ?>:</td>
        <td><?php echo $parametro->c_valor_maximo?></td>
    </tr>

    <tr>
        <td><?php echo "Activo"; ?>:</td>
        <td><?php echo ($parametro->c_activo == 1 ? "Si" : "No");?></td>
    </tr>
</table>
       <table width="100%">

                    <tr><td>&nbsp;</td> </tr>
                     <tr>
                        <td>
                           <input type="hidden" name="id" value="">
                        </td>
                     </tr>
       </table>
<?php echo anchor("parametro/listar/".$start, "<< ".$this->lang->line("volver"))?>
<?php //echo anchor("parametro/", "<< ".$this->lang->line("volver"))?>