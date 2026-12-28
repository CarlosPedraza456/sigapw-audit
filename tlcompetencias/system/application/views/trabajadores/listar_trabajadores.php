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
<h3><?php echo "Listado de Trabajadores"?></h3>
<table id="rounded-corner" width="100%" border=0>
    <thead>
        <tr style="vertical-align:top">
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Cedula"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Nombre"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Cargo"; ?></th>
<!--             <th class="rounded-titulo" scope="col" width="500" align="left"><?php //echo "Departamento"; ?></th> -->
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Proyecto"; ?></th>
<!--             <th class="rounded-titulo" scope="col" width="500" align="left"><?php //echo "Estatus"; ?></th>  -->
            <th class="rounded-q4" scope="col" colspan="3">
           <!-- <th class="rounded-q4" scope="col" colspan="3"> -->
            <?php echo $this->lang->line("admin_opciones")?>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php if ($t_trabajadoresDAO!=null && sizeof($t_trabajadoresDAO)>0){?>
        <?php foreach($t_trabajadoresDAO as $trabajador){?>
        <tr style="vertical-align:top">
            <td><?php echo $trabajador->cpk_cedula?></td>
            <td><?php echo $trabajador->c_nombre." ".$trabajador->c_apellido?></td>
            <?php 
                    $q=Doctrine_Query::create()
                    ->from("TAntecedenteLaborale a")
                    ->where("a.cfkn_cedula=?",$trabajador->cpk_cedula)
                    ->addWhere("a.c_estado<>?","R")
                    ->addWhere("a.c_trabajo_actual=?",1)
                    //->addWhere("a.c_confurca=?",1)
                    ->execute()->getFirst();
                    $antecedentes = $q;
            ?> 
            <!--
            <td>
                
            <?php 
                    //echo $antecedentes->TDepartamento->c_nombre;
            ?>                  
            </td>
            -->
            <td>
                
            <?php 
                    echo $antecedentes->TCargo->c_nombre;
            ?>                  
            </td>
            <td><?php echo $antecedentes->TLocalidad->c_nombre;?></td>
            <!--
            <td><?php /*
                    if ($antecedentes->c_estado == "A"){
                        echo "Activo";
                    }
                    if ($antecedentes->c_estado == "R"){
                        echo "Retirado";
                    }                    
                    if ($antecedentes->c_estado == "V"){
                        echo "Vacaciones";
                    }  
             */
                ?>
            </td>
            -->
            <td align="center"> 
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["detalles"]."/".$trabajador->cpk_cedula)?>')" ><?php echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"".$this->lang->line('ver').""))?></a>
            </td>
            <?php if (!$this->usuario_admin){ ?>
                <td align="center">
                        <?php if ($trabajador_seleccionado) {?>
                            <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["seleccionar"]."/".$trabajador->cpk_cedula)?>')"><?php echo img(array("src"=>'imagenes/admin/usuario_seleccionado.png', "title"=>"No Seleccionar"))?></a>
                        <?php } else { ?>
                            <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["seleccionar"]."/".$trabajador->cpk_cedula)?>')"><?php echo img(array("src"=>'imagenes/admin/usuario.png', "title"=>"Registrar Evento"))?></a>
                        <?php } ?>
                </td>
                <td align="center"> 
                    <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["ver_competencias"]."/0/".$trabajador->cpk_cedula)?>')" ><?php echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"Ver Competencias"))?></a>
                </td>                
            <?php }else{ ?>
                <td align="center">
                    <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["modificar"]."/".$trabajador->cpk_cedula);?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"".$this->lang->line('modificar').""))?></a>
                </td>            
            <?php } ?>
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
        <?php if ($this->usuario_admin){ ?>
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