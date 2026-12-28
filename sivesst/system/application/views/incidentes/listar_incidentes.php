<script>
function eliminar(url){
    //alert(url);
    preguntar('¿Esta usted seguro que desea eliminar este registro?',url);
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
<br><br>
<h3><?php echo "Listado de Incidentes"?></h3>
<table id="rounded-corner" width="100%" border=0>
    <thead>
        <tr style="vertical-align:top">
            <th class="rounded-titulo" scope="col" width="600" align="left"><?php echo "Codigo Inc."; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Fecha Inc."; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Hora Inc."; ?></th>
            <!--<th class="rounded-titulo" scope="col" width="700" align="left"><?php //echo "Clasificacion"; ?></th>-->
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Labor"; ?></th>
            <th class="rounded-titulo" scope="col" width="700" align="left"><?php echo "Proyecto"?></th>            
            <?php if ($usuario->esAdmin() || $usuario->esGerente()){ ?>       
            <th class="rounded-q4" scope="col" colspan="3">
            <?php } else { ?>    
            <th class="rounded-q4" scope="col" colspan="2">
            <?php } ?>
            <?php echo $this->lang->line("admin_opciones")?>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php if ($t_incidentesDAO!=null && sizeof($t_incidentesDAO)>0){?>
        
            <?php foreach($t_incidentesDAO as $incidente){?>

               <tr style="vertical-align:top">
        
                <?php 
                    // si esta seleccionado un trabajador muestro los datos del incidente del trabajador
                    if ($trabajador_select != null){  
                ?>

                        <td><?php echo $incidente->TAccidente->TLocalidad->c_nombre."-".$incidente->TAccidente->cpk_accidente;?></td>
                        <td><?php echo date('d-m-Y', strtotime($incidente->TAccidente->c_fecha_accidente));?></td>
                        <td><?php echo $incidente->TAccidente->c_hora_accidente?></td>
                        <!--<td><?php
                                //echo $accidente->TAccidente->TClasificacionAccidente->c_nombre_clasificacion;
                            ?>
                        </td>-->
                        <td><?php   
                                    if ($incidente->c_labor_trabajador == "H"){echo "Habitual";}
                                    if ($incidente->c_labor_trabajador == "NH"){echo "No Habitual";}
                                    if ($incidente->c_labor_trabajador == "I"){echo "Itinere";}
                                    if ($incidente->c_labor_trabajador == "C"){echo "Acc. Comun";}                        
                            ?>
                        </td>
                        <td><?php echo $incidente->TAccidente->TLocalidad->c_nombre?></td>            

                        <td align="center">
                            <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["detalles"]."/".$incidente->TAccidente->cpk_accidente);?>')" ><?php echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"".$this->lang->line('ver').""))?></a>
                        </td>
                        <td align="center">
                            <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["modificar"]."/".$incidente->TAccidente->cpk_accidente);?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"".$this->lang->line('modificar').""))?></a>
                        </td>            
                        <?php if ($usuario->esAdmin() || $usuario->esGerente()){ ?>       
                        <td align="center">
                            <a href="javascript: void(0)" onClick="eliminar('<?php echo site_url($links["eliminar"]."/".$incidente->TAccidente->cpk_accidente);?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_eliminar.gif', "title"=>"".$this->lang->line('eliminar').""))?></a>
                        </td>
                        <?php } ?>

                <?php 
                    // si no esta seleccionado el trabajador, muestro los datos solo del incidente
                    }else{  
                ?>

                        <td><?php echo $incidente->TLocalidad->c_nombre."-".$incidente->cpk_accidente;?></td>
                        <td><?php echo date('d-m-Y', strtotime($incidente->c_fecha_accidente));?></td>
                        <td><?php echo $incidente->c_hora_accidente?></td>
                        <!--<td><?php
                                //echo $accidente->TClasificacionAccidente->c_nombre_clasificacion;
                            ?>
                        </td>-->
                        <td><?php   
                                    if ($incidente->c_labor_acc == "H"){echo "Habitual";}
                                    if ($incidente->c_labor_acc == "NH"){echo "No Habitual";}
                                    if ($incidente->c_labor_acc == "I"){echo "Itinere";}
                                    if ($incidente->c_labor_acc == "C"){echo "Acc. Comun";}                        
                            ?>
                        </td>
                        <td><?php echo $incidente->TLocalidad->c_nombre?></td>            

                        <td align="center">
                            <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["detalles"]."/".$incidente->cpk_accidente);?>')" ><?php echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"".$this->lang->line('ver').""))?></a>
                        </td>
                        <td align="center">
                            <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["modificar"]."/".$incidente->cpk_accidente);?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"".$this->lang->line('modificar').""))?></a>
                        </td>
                        <?php if ($usuario->esAdmin() || $usuario->esGerente()){ ?>       
                        <td align="center">
                            <a href="javascript: void(0)" onClick="eliminar('<?php echo site_url($links["eliminar"]."/".$incidente->cpk_accidente);?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_eliminar.gif', "title"=>"".$this->lang->line('eliminar').""))?></a>
                        </td>
                        <?php } ?>
                                                
                <?php } ?>

            </tr>
                    
            
            <?php } ?> 
                    
        <?php 
            // si la consulta no trajo registros
            }else{ 
        ?> 
            <tr>
                <td colspan="7">
                    <b><?php echo $this->lang->line("no_registros"); ?></b>
                </td>
            </tr>
        <?php } ?>   
            
        <?php if ($trabajador_select != null){  ?>
            <tr>
                <td colspan="7">
                    <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["agregar"]);?>')"><?php echo img('imagenes/admin/add.png')." ".$this->lang->line('agregar');?></a>
                </td>
            </tr>    
        <?php } ?>
            
    </tbody>
</table>
<br>