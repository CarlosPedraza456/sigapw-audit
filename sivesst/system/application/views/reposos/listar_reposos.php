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
<h3><?php echo "Listado de Reposos"?></h3>
<table id="rounded-corner" width="100%" border=0>
    <thead>
        <tr style="vertical-align:top">
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Fecha Reposo"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Fecha Reingreso"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="center"><?php echo "Dias Perdidos"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Causas"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="center"><?php echo "Tipo Evento"; ?></th>
            <th class="rounded-q4" scope="col" colspan="2">
           <!-- <th class="rounded-q4" scope="col" colspan="3"> -->
            <?php echo $this->lang->line("admin_opciones")?>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php 
            // contar los registros para listar
            $count=0;
            foreach($rep as $item){
                $count++;
            }
            if ($count > 0){ ?>
        <?php foreach($t_repososDAO as $reposo){ ?>
        <tr style="vertical-align:top">
            <td><?php echo date('d-m-Y', strtotime($reposo['c_fecha_reposo']));?></td>
            <td><?php echo date('d-m-Y', strtotime($reposo['c_fecha_incorporacion']));?></td>
            <td align="center"><?php echo $reposo['c_dias_perdidos']?></td>
            <td><?php
                    if ($reposo['c_evento'] == "A"){
                            //consultando clasificacion del accidente como causa del reposo
                            $q=Doctrine_Query::create()
                            ->from("TClasificacionAccidente ca")
                            ->where("ca.cpk_clasificacion=?",$reposo['c_causa'])
                            ->execute()->getFirst();
                            $causa_reposo_accidente = $q->c_nombre_clasificacion;

                            echo $causa_reposo_accidente;
                    }else{
                            //consultando clasificacion de la enfermedad como causa del reposo
                            $q=Doctrine_Query::create()
                            ->from("TClasificacionEnfermedad ce")
                            ->where("ce.cpk_clasificacion=?",$reposo['c_causa'])
                            ->execute()->getFirst();
                            $causa_reposo_enfermedad = $q->c_nombre_clasificacion;

                            echo $causa_reposo_enfermedad;
                    }
                ?>
            </td>
            <td align="center"><?php echo $reposo['c_evento']?></td>
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["detalles"]."/".$reposo['cpk_reposo']);?>')" ><?php echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"".$this->lang->line('ver').""))?></a>
            </td>
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["modificar"]."/".$reposo['cpk_reposo']);?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"".$this->lang->line('modificar').""))?></a>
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