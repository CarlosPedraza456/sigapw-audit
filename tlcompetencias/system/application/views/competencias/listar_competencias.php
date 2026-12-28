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
<?php //echo $trabajador_select->cfkn_cedula; ?>
<h3><?php echo "Listado de Competencias"?></h3>
<table id="rounded-corner" width="100%" border=0>
    <thead>
        <tr style="vertical-align:top">
            <th class="rounded-titulo" scope="col" width="200" align="center"><?php echo "Fecha Evaluacion"; ?></th>
            <th class="rounded-titulo" scope="col" width="1900" align="left"><?php echo "Perfil de la Competencia"; ?></th>
            <th class="rounded-titulo" scope="col" width="200" align="center"><?php echo "Tipo Competencia"; ?></th>
            <th class="rounded-titulo" scope="col" width="100" align="center"><?php echo "Nivel Dominio (T)"; ?></th>
            <th class="rounded-titulo" scope="col" width="100" align="center"><?php echo "Nivel Dominio (P)"; ?></th>
            <th class="rounded-titulo" scope="col" width="100" align="center"><?php echo "Brecha (%)"; ?></th>
            <th class="rounded-q4" scope="col" colspan="1">
            <?php echo $this->lang->line("admin_opciones")?>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php if ($t_tcDAO!=null && sizeof($t_tcDAO)>0){?>
        <?php foreach($t_tcDAO as $tc){?>
        <tr style="vertical-align:top">
            <td align="center"><?php $fecha_evaluacion = date('d-m-Y', strtotime($tc->c_fecha_evaluacion)); echo $fecha_evaluacion;?></td>
            <td><?php echo $tc->TCompetencium->c_nombre_competencia; ?></td>
            <td align="center"><?php echo $tc->TCompetencium->TTipoCompetencium->c_nombre_tipo_competencia; ?></td>
            <td align="center"><?php echo $tc->TNivelDominio->c_valor_dominio; ?></td>                     
            <td align="center">
                <?php 
                
                    $cargocomp = new TCargoCompetencium();
                    $valordominio = $cargocomp->obtener_valor_dominio($tc->TAntecedenteLaborale->cfkn_cargo_confurca, $tc->TCompetencium->cpk_competencia);
                    $niveldominio = new TNivelDominio();
                    $ndpuesto = $niveldominio->obtener_valor($valordominio);
                    echo $ndpuesto; 
                ?>
            </td>                     
            <td align="center">
                <?php
                    if ($tc->TNivelDominio->c_valor_dominio < $ndpuesto){
                        echo "-".$tc->c_brecha;
                    }else{
                        if ($tc->TNivelDominio->c_valor_dominio > $ndpuesto){
                            echo "+".$tc->c_brecha;
                        }else{
                            echo $tc->c_brecha;
                        }
                    }
             ?></td>                     
            <!--
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php //echo site_url($links["detalles"]."/".$accidente->cpk_accidente);?>')" ><?php //echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"".$this->lang->line('ver').""))?></a>
            </td>
            -->
            
            
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["modificar"]."/".$tc->c_fecha_evaluacion);?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"".$this->lang->line('modificar').""))?></a>
            </td>
            
            
            <!-- 031012
            <td align="center">
                <a href="javascript: void(0)" onClick="procesar_links('<?php //echo site_url($links["exportar"]."/".$fecha_evaluacion);?>')"><?php //echo img(array("src"=>'imagenes/admin/img_adm_descargar.png', "title"=>"Exportar"))?></a>
            </td>
            
            -->
            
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
        <?php //if ($trabajador_select != null){ ?>
        <tr>
            <td colspan="7">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["agregar"]);?>')"><?php echo img('imagenes/admin/add.png')." ".$this->lang->line('agregar');?></a>
            </td>
        </tr>    
        <?php //} ?>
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