<script type="text/javascript">
    
   var variables = "";
   
    function eliminar_reporte_pdf(start, url_eliminar, url_listado, id_reporte, nombre_reporte){ 
        //alert(url_eliminar);
	$.alerts.okButton="Aceptar";
	$.alerts.cancelButton="Cancelar";

        jConfirm("¿Esta usted seguro que desea eliminar este reporte?", "", function(r){
            if (r) {
                //procesar_links(url);
                
                variables = "id_reporte=" + id_reporte;
                variables+= "&nombre_reporte_incidente=" + nombre_reporte;
               
                //alert(variables);
                
                $.post(url_eliminar,
                        variables,
                        function(data){
                            if (data == true){
                                alert("El reporte se ha eliminado exitosamente.");
                                procesar_links(url_listado+"/"+start);
                            }else{
                                alert("Error al eliminar el reporte o acceso denegado a la funcion.");
                            }
                        },
                        "html"
                ); 
                
            }
        }); 
            
    }   
    
    function modificar_reporte_pdf(start, url_modificar, url_listado, id_reporte, nombre_reporte){    
        //alert(url_eliminar);
	$.alerts.okButton="Aceptar";
	$.alerts.cancelButton="Cancelar";

        jConfirm("¿Esta usted seguro que desea modificar este reporte?", "", function(r){
            if (r) {
                var url=url_modificar;
                var html="0";
                url+="/"+html;
                var nombre_reporte="0";
                url+="/"+nombre_reporte;
                var fecha_reporte=0;
                url+="/"+fecha_reporte;
                var localidad_inc=0;
                url+="/"+localidad_inc;
                var id_inc=0;
                url+="/"+id_inc;
                url+="/"+id_reporte;
                url+="/Modificar";
                procesar_links(url);
            }
        }); 
            
    }    


    function obtener_pdf(url){        
            //var url="<?php //echo site_url("reporteincidentefinal/exportar_pdf")?>"+"/"+nombre_reporte;
            //alert(url);
            procesar_links(url);
    }


    
function procesar_links(url){
	document.location=url.replace("@","_");
} 
</script>
<br>
<h3><?php echo "Listado de Reportes"?></h3>
<table id="rounded-corner" width="100%" border=0>
    <thead>
        <tr style="vertical-align:top">
            <th class="rounded-titulo" scope="col" width="200" align="left"><?php echo "Nro.Inc"; ?></th>
            <th class="rounded-titulo" scope="col" width="300" align="left"><?php echo "Fecha Inc."; ?></th>
            <th class="rounded-titulo" scope="col" width="300" align="left"><?php echo "Cedula Trab."; ?></th>
            <th class="rounded-titulo" scope="col" width="1000" align="left"><?php echo "Proyecto"; ?></th>
            <th class="rounded-q4" scope="col" colspan="3">
            <?php echo $this->lang->line("admin_opciones")?>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php if ($t_reporte_inc_finalDAO!=null && sizeof($t_reporte_inc_finalDAO)>0){?>
        
            <?php foreach($t_reporte_inc_finalDAO as $t_reporte){?>

            <tr style="vertical-align:top">        
                        <td><?php echo $t_reporte['cpk_accidente'];?></td>
                        <td><?php echo date('d-m-Y', strtotime($t_reporte['c_fecha_accidente']));?></td>
                        <td><?php echo $t_reporte['cfkn_cedula'];?></td>
                        <td><?php 
                            $loc= Doctrine :: getTable("TLocalidad")->findOneByCpk_localidad($t_reporte['cfkn_localidad']); 
                            echo $loc->c_nombre;
                            ?></td>            
                        <td align="center">
                            <a href="javascript: void(0)" onClick="obtener_pdf('<?php echo site_url($links["descargar"]."/".$t_reporte['c_nombre_reporte']."/1");?>')" ><?php echo img(array("src"=>'imagenes/admin/img_adm_descargar.png', "title"=>"".$this->lang->line('descargar').""))?></a>
                        </td>
                        <td align="center">
                            <a href="javascript: void(0)" onClick="modificar_reporte_pdf('<?php echo $start;?>','<?php echo site_url($links["modificar"]);?>','<?php echo site_url($links["listado"]);?>','<?php echo $t_reporte['cpk_reporte'];?>','<?php echo $t_reporte['c_nombre_reporte'];?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"".$this->lang->line('modificar').""))?></a>
                        </td>                                    
                        <td align="center">
                            <a href="javascript: void(0)" onClick="eliminar_reporte_pdf('<?php echo $start;?>','<?php echo site_url($links["eliminar"]);?>','<?php echo site_url($links["listado"]);?>','<?php echo $t_reporte['cpk_reporte'];?>','<?php echo $t_reporte['c_nombre_reporte'];?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_eliminar.gif', "title"=>"".$this->lang->line('eliminar').""))?></a>
                        </td>                                    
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
            
    </tbody>
</table>

<br>
<?php echo anchor("reporteincidentefinal/index", "<< ".$this->lang->line("volver")); ?>