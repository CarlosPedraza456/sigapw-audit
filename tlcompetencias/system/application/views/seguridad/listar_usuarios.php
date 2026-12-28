<script>
function eliminar(id,url){
    preguntar('¿Esta usted seguro que desea eliminar este registro?',url+"/"+id);
}

function preguntar(mensaje, url){
	$.alerts.okButton="Aceptar";
	$.alerts.cancelButton="Cancelar";
       
    jConfirm(mensaje, "", function(r){
        if (r) {
            procesar_links(url);
        }
    });      
}
    
function procesar_links(url){
	document.location=url.replace("@","_");
} 
</script>

<?php //$usuario=unserialize($this->session->userdata("user")); ?>
<?php
/*if ($usuario->esAdmin()) {
    echo anchor("adminorden/busquedaOrdenes/1", "<< ".$this->lang->line("volver"));
} else {
    echo anchor("gestionusuario/mostrarBusqueda", "<< ".$this->lang->line("volver"));
}*/
?>
<br>
<h3><?php echo "Listado de Usuarios"?></h3>
<table id="rounded-corner" width="100%" border=0>
    <thead>
        <tr style="vertical-align:top">
            <!--<th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Cedula Usuario"; ?></th>-->
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Nombre Usuario"; ?></th>
            <th class="rounded-q4" scope="col" colspan="3">
           <!-- <th class="rounded-q4" scope="col" colspan="3"> -->
            <?php echo $this->lang->line("admin_opciones")?>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php if ($usuarios!=null && sizeof($usuarios)>0){?>
        <?php foreach($usuarios as $resultado){?>
        <tr style="vertical-align:top">
            <td><?php echo $resultado->c_usuario ?></td>
            <!--
            <td><?php //echo $resultado->cfkn_cedula ?></td>
            <td><?php //echo $resultado->TTrabajador->c_nombre." ".$resultado->TTrabajador->c_apellido ?></td>
            -->
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url("usuario/detalleUsuario/".$start."/".$resultado->cpk_usuario);?>')" ><?php echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"".$this->lang->line('ver').""))?></a>
            </td>
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url("usuario/modificarUsuario/".$start."/".$resultado->cpk_usuario);?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"".$this->lang->line('modificar').""))?></a>
            </td>
            <td align="center">
                <?php if ($resultado->c_activo == 1) {?>
                                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url("usuario/cambiar_estado/".$start."/".$resultado->cpk_usuario."/0")?>')"><?php echo img(array("src"=>'imagenes/img_check_list.gif', "title"=>"Desactivar"))?></a>
                <?php } else { ?>
                                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url("usuario/cambiar_estado/".$start."/".$resultado->cpk_usuario."/1")?>')"><?php echo img(array("src"=>'imagenes/img_adm_menos.gif', "title"=>"Activar"))?></a>
                <?php } ?>
             </td>            
            <!--
            <td align="center">
                <a href="javascript: void(0)" onClick="eliminar('<?php //echo $item[$campo_id]?>','<?php //echo site_url($links["eliminar"])?>')"><?php //echo img(array("src"=>'imagenes/admin/img_adm_eliminar.gif', "title"=>"".$this->lang->line('eliminar').""))?></a>
            </td>
            -->
        </tr>
        <?php }} else { ?> 
        <tr>
                    <td colspan="7">
                        <b><?php echo $this->lang->line("no_registros"); ?></b>
                    </td>
        </tr>
        <?php } ?>
        <tr>
            <td colspan="7">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url("usuario/agregar/".$start);?>')"><?php echo img('imagenes/admin/add.png')." ".$this->lang->line('agregar');?></a>
            </td>
        </tr> 
       <!-- <tr><td colspan="1"><?php //echo $this->pagination->create_links();?> </td></tr> -->
    </tbody>
</table>

<br>
<?php
/*if ($usuario->esAdmin()) {
    echo anchor("adminorden/busquedaOrdenes/1", "<< ".$this->lang->line("volver"));
} else {
    echo anchor("gestionusuario/mostrarBusqueda", "<< ".$this->lang->line("volver"));
}*/
?>