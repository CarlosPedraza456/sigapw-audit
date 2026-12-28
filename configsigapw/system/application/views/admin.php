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
<?php //if ($volver){ echo anchor("gestor", "<< "."Volver"); }?>
    <br>
<?php echo "<$tag>". $this->lang->line("listado")?> <?php echo $cosas."</$tag>"; 

$colspan_opciones=count($links);
if(isset($links["agregar"])){
	$colspan_opciones--;
}

?>
<table id="rounded-corner" width="100%" border=0>
    <thead>
        <tr>
        	<?php 
        	$colspan=1;
        	if(count($titulos)==1){
        		$colspan=count($campos);
        	}
        	foreach ($titulos as $titulo) { ?>
            <th class="rounded-titulo" scope="col" width="500" align="left" colspan="<?php echo $colspan?>">
                <?php echo $titulo?>
            </th>
            
            <?php }
            
            ?>
            <th style="width:25%" align="center" class="rounded-q4" scope="col" colspan="<?php echo $colspan_opciones?>">
                <?php echo "Opciones"?>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php //$cantidad_registros = $listado->count();
              if ($num_registros > 0){
                  foreach ($listado as $item) { ?>
        <tr>
                <?php foreach ($campos as $campo) { ?>
            <td>
                        <?php echo ($columnas[$campo]["type"] == "timestamp" || $columnas[$campo]["type"] == "datetime" || $columnas[$campo]["type"] == "date" ? timestamp_fecha($item[$campo]) : $item[$campo]); ?>
            </td>
                <?php } ?>
             <?php if (isset($links["detalles"])) { ?>
                <td style="width:5%" align="center">
                    <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["detalles"]."/".$item[$campo_id])?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"Ver detalle"))?></a>
                </td>
        	<?php } ?>
            <?php if (isset($links["modificar"])) { ?>
                <td style="width:5%" align="center">
            		<a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["modificar"]."/".$item[$campo_id])?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"Modificar"))?></a>
                </td>
            <?php } ?>
            <?php if (isset($links["eliminar"])) { ?>
                <td style="width:5%" align="center">
                <a href="javascript: void(0)" onClick="eliminar('<?php echo $item[$campo_id]?>','<?php echo site_url($links["eliminar"])?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_eliminar.gif', "title"=>"Eliminar"))?></a>
                </td>
            <?php } ?>
            <?php if (isset($links["seleccionar"])) { ?>
                <td style="width:5%" align="center">
                        <?php
                        	if($campo_publicacion!=""){
								if ($item[$campo_publicacion] == 1) {?>
									<a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["publicar"]."/".$item[$campo_id]."/0")?>')"><?php echo img(array("src"=>'imagenes/admin/usuario_seleccionado.png', "title"=>"No Seleccionar"))?></a>
						<?php       //echo anchor($links["publicar"]."/".$item[$campo_id]."/0", img(array("src"=>'imagenes/img_check_list.gif', "title"=>"Desactivar")));
								} else { ?>
									<a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["publicar"]."/".$item[$campo_id]."/1")?>')"><?php echo img(array("src"=>'imagenes/admin/usuario.png', "title"=>"Seleccionar"))?></a>

						<?php										    //echo anchor($links["publicar"]."/".$item[$campo_id]."/1", img(array("src"=>'imagenes/img_adm_menos.gif', "title"=>"Activar")));
								}
                        	}
                            ?>
                </td>
                <?php } ?>
            <?php if (isset($links["publicar"])) { ?>
                <td style="width:5%" align="center">
                        <?php
                        	if($campo_publicacion!=""){
								if ($item[$campo_publicacion] == 1) {?>
									<a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["publicar"]."/".$item[$campo_id]."/0")?>')"><?php echo img(array("src"=>'imagenes/img_check_list.gif', "title"=>"Desactivar"))?></a>
						<?php       //echo anchor($links["publicar"]."/".$item[$campo_id]."/0", img(array("src"=>'imagenes/img_check_list.gif', "title"=>"Desactivar")));
								} else { ?>
									<a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["publicar"]."/".$item[$campo_id]."/1")?>')"><?php echo img(array("src"=>'imagenes/img_adm_menos.gif', "title"=>"Activar"))?></a>

						<?php										    //echo anchor($links["publicar"]."/".$item[$campo_id]."/1", img(array("src"=>'imagenes/img_adm_menos.gif', "title"=>"Activar")));
								}
                        	}
                            ?>
                </td>
                <?php } ?>                
        </tr>
        <?php }}else{ ?>    
                <tr>
                    <td colspan="<?php echo $colspan_opciones+2?>">
                        <b><?php echo $this->lang->line("no_registros"); ?></b>
                    </td>
                </tr>
        <?php } ?>        
        <?php if (isset($links["agregar"])) { ?>
                <tr>
                    <td colspan="<?php echo $colspan_opciones+2?>">
                        <?php echo anchor($links["agregar"], img('imagenes/admin/add.png')." "."Agregar")?>
                    </td>
                </tr>
        <?php } ?>
         <?php if (isset($links["paginado"])) { ?>
                <tr>
                    <td colspan="<?php echo sizeof($campos)+3?>">
                    <?php echo $this->pagination->create_links(); ?>
                    </td>
                </tr>
         <?php } ?>
    </tbody>
</table>
<br>
<?php //if ($volver){ echo anchor("gestor", "<< "."Volver"); }?>
