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
<h3><?php echo "Listado de Enfermedades"?></h3>
<table id="rounded-corner" width="100%" border=0>
    <thead>
        <tr style="vertical-align:top">
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Fecha Diagnotico"; ?></th>
            <th class="rounded-titulo" scope="col" width="750" align="left"><?php echo "Diagnostico"; ?></th>
            <th class="rounded-titulo" scope="col" width="750" align="left"><?php echo "Clasificacion"; ?></th>
            <!--<th class="rounded-titulo" scope="col" width="500" align="center"><?php //echo "Comun"; ?></th>-->
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Proyecto"; ?></th>
            <th class="rounded-q4" scope="col" colspan="3">
           <!-- <th class="rounded-q4" scope="col" colspan="3"> -->
            <?php echo $this->lang->line("admin_opciones")?>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php if ($t_enfermedadesDAO!=null && sizeof($t_enfermedadesDAO)>0){?>
        <?php foreach($t_enfermedadesDAO as $enfermedad){?>
        <tr style="vertical-align:top">
            <td><?php echo date('d-m-Y', strtotime($enfermedad->c_fecha_diagnostico));?></td>
            <td><?php echo $enfermedad->c_diagnostico?></td>
            <td><?php
                    //consultando clasificacion de la enfermedad
                    $q=Doctrine_Query::create()
                    ->from("TClasificacionEnfermedad c")
                    ->where("c.cpk_clasificacion=?",$enfermedad->cfkn_clasificacion)
                    ->execute()->getFirst();
                    $clasificacion = $q->c_nombre_clasificacion;

                    echo $clasificacion;
                ?>
            </td>
            <!--
            <td style="text-align: center"><?php /*  if ($enfermedad->c_comun == 1){
                            echo $this->lang->line("si");
                        }else{
                            echo $this->lang->line("no");
                        }*/
                ?>
            </td>
            -->
            <td><?php echo $enfermedad->TLocalidad->c_nombre?></td>            
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["detalles"]."/".$enfermedad->cpk_enfermedad);?>')" ><?php echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"".$this->lang->line('ver').""))?></a>
            </td>
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["modificar"]."/".$enfermedad->cpk_enfermedad);?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"".$this->lang->line('modificar').""))?></a>
            </td>
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["agregar_reposo"]."/".$enfermedad->cpk_enfermedad);?>')"><?php echo img(array("src"=>'imagenes/admin/tratamiento.png', "title"=>"".$this->lang->line('agregar_reposo').""))?></a>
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