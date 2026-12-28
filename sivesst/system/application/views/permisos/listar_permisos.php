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
<br><br>
<h3><?php echo "Listado de Permisos"?></h3>
<table id="rounded-corner" width="100%" border=0>
    <thead>
        <tr style="vertical-align:top">
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Fecha del Permiso"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Motivo"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Fecha Reingreso"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Tiempo Ausencia"; ?></th>
            <th class="rounded-q4" scope="col" colspan="2">
           <!-- <th class="rounded-q4" scope="col" colspan="3"> -->
            <?php echo $this->lang->line("admin_opciones")?>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php if ($t_permisosDAO!=null && sizeof($t_permisosDAO)>0){?>
        <?php foreach($t_permisosDAO as $permiso){?>
        <tr style="vertical-align:top">
            <td><?php echo date('d-m-Y', strtotime($permiso->c_fecha_permiso));?></td>
            <td><?php
                    //consultando clasificacion de la enfermedad
                    $q=Doctrine_Query::create()
                    ->from("TMotivoPermiso m")
                    ->where("m.cpk_motivo=?",$permiso->cfkn_motivo)
                    ->execute()->getFirst();
                    $motivo = $q->c_nombre_permiso;

                    echo $motivo;
                ?>
            </td>
            <td><?php echo date('d-m-Y', strtotime($permiso->c_fecha_reingreso));?></td>
            <td><?php echo $permiso->c_tiempo_ausencia?></td>
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["detalles"]."/".$permiso->cpk_permiso);?>')" ><?php echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"".$this->lang->line('ver').""))?></a>
            </td>
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["modificar"]."/".$permiso->cpk_permiso);?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"".$this->lang->line('modificar').""))?></a>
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
        <?php if ($trabajador_select != null){ ?>        
        <tr>
            <td colspan="7">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["agregar"]);?>')"><?php echo img('imagenes/admin/add.png')." ".$this->lang->line('agregar');?></a>
            </td>
        </tr> 
        <?php } ?>        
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