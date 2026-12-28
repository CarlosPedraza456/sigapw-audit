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
<h3><?php echo "Listado de Horas Hombre Trabajadas"?></h3>
<table id="rounded-corner" width="100%" border=0>
    <thead>
        <tr style="vertical-align:top">
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Proyecto"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Fecha Inicial"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Fecha Final"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Valor"; ?></th>
            <th class="rounded-q4" scope="col" colspan="2">
           <!-- <th class="rounded-q4" scope="col" colspan="3"> -->
            <?php echo $this->lang->line("admin_opciones")?>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php if ($t_hhtDAO!=null && sizeof($t_hhtDAO)>0){?>
        <?php foreach($t_hhtDAO as $hht){?>
        <tr style="vertical-align:top">
            <td><?php echo $hht->TLocalidad->c_nombre?></td>
            <td><?php echo date('d-m-Y', strtotime($hht->c_fechaini_mes));?></td>
            <td><?php echo date('d-m-Y', strtotime($hht->c_fechafin_mes));?></td>
            <td><?php echo $hht->c_valor?></td>                        
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["modificar"]."/".$hht->cpk_hh_trabajadas);?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"".$this->lang->line('modificar').""))?></a>
            </td>
            <td align="center">
                <a href="javascript: void(0)" onClick="eliminar('<?php echo $hht->cpk_hh_trabajadas?>','<?php echo site_url($links["eliminar"])?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_eliminar.gif', "title"=>"".$this->lang->line('eliminar').""))?></a>
            </td>
        </tr>
        <?php }} else { ?> 
        <tr>
                    <td colspan="6">
                        <b><?php echo $this->lang->line("no_registros"); ?></b>
                    </td>
        </tr>
        <?php } ?>   
        <tr>
            <td colspan="6">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["agregar"]);?>')"><?php echo img('imagenes/admin/add.png')." ".$this->lang->line('agregar');?></a>
            </td>
        </tr>    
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