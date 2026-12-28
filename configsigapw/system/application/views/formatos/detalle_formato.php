<br>
        <h3><?php echo $this->lang->line("formato_etiqueta_titulo_pag"); ?></h3>
        
        <table width="100%" >
            <tr><td width="15%"><?php echo "Titulo" ?>:</td> <td width="90%"><?php echo $formato->c_titulo_informacion; ?></td></tr>
            <tr><td><?php echo "Fecha Ini_Pub" ?>: </td> <td><?php echo  timestamp_fecha($formato->c_ini_publicacion); ?></td></tr>
            <tr><td><?php echo "Fecha Fin_Pub"  ?>: </td> <td><?php echo timestamp_fecha($formato->c_fin_publicacion); ?></td></tr>
            
                <tr> <td colspan="2"><?php echo $formato->c_resumen_pub; ?></td></tr>
            <tr><td colspan="2"><b><?php echo "Descripcion" ?>:</b> </td>
                </tr><tr><td colspan="2">
                  <?php echo ($formato->c_contenido_pub != "" && $formato->c_contenido_pub != " " && $formato->c_contenido_pub != NULL ? $formato->c_contenido_pub : "&nbsp;"); ?>
            <tr><td>&nbsp;</td></tr>
            <tr><td>
                   <input type="hidden" name="id" value="">                   
             </td></tr>
        </table>
<?php echo anchor("formato/", "<< ".$this->lang->line("volver"))?>
