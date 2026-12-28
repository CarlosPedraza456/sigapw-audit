<script type="text/javascript">
    
   var variables = "";
   
    function eliminar_reporte_pdf(start, url_eliminar, url_listado, id_reporte, nombre_reporte){ 
        //alert(id_reporte);
	$.alerts.okButton="Aceptar";
	$.alerts.cancelButton="Cancelar";

        jConfirm("¿Esta usted seguro que desea eliminar este reporte?", "", function(r){
            if (r) {
                //procesar_links(url);
                
                variables = "id_reporte=" + id_reporte;
                variables+= "&nombre_reporte_indicador=" + nombre_reporte;
               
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
                var id_localidad="0";
                url+="/"+id_localidad;
                var localidad_reporte="0";
                url+="/"+localidad_reporte;
                var cedula_elaborador="0";
                url+="/"+cedula_elaborador;
                url+="/"+id_reporte;
                url+="/Modificar";
                //alert(url);
                procesar_links(url);
            }
        }); 
            
    }    

    //function mostrar_form_indicador($html="",$nombre_reporte="", $fecha_reporte="", $id_localidad="", $localidad_reporte = "",$id_reporte = 0, $accion="Agregar") {


    function obtener_pdf(url){        
            //var url="<?php //echo site_url("reporteaccidentefinal/exportar_pdf")?>"+"/"+nombre_reporte;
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
            <th class="rounded-titulo" scope="col" width="300" align="left">&nbsp;</th>
            <th class="rounded-q4" scope="col" colspan="2" width="800" align="center"><?php echo "Periodo Indicador"; ?></th>
            <th class="rounded-titulo" scope="col" width="2000" align="left">&nbsp;</th>
            <th class="rounded-q4" scope="col" colspan="3">&nbsp;</th>
        </tr>
        <tr style="vertical-align:top">
            <th class="rounded-titulo" scope="col" width="300" align="left"><?php echo "Fecha Elab. Reporte"; ?></th>
            <th class="rounded-titulo" scope="col" width="400" align="center"><?php echo "Desde"; ?></th>
            <th class="rounded-titulo" scope="col" width="400" align="center"><?php echo "Hasta"; ?></th>
            <th class="rounded-titulo" scope="col" width="2000" align="left"><?php echo "Proyecto(s)"; ?></th>
            <th class="rounded-q4" scope="col" colspan="3">
           <!-- <th class="rounded-q4" scope="col" colspan="3"> -->
            <?php echo $this->lang->line("admin_opciones")?>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php if ($t_reporte_ind_accDAO!=null && sizeof($t_reporte_ind_accDAO)>0){?>
        
            <?php foreach($t_reporte_ind_accDAO as $t_reporte){?>

            <tr style="vertical-align:top">        
                        <td><?php echo date('d-m-Y', strtotime($t_reporte->c_fecha_reporte));?></td>
                        <td style="text-align: center"><?php echo date('d-m-Y', strtotime($t_reporte->c_fechadesde));?></td>
                        <td style="text-align: center"><?php echo date('d-m-Y', strtotime($t_reporte->c_fechahasta));?></td>
                        <td><?php echo $t_reporte->c_descrip_localidad?></td>            
                        <td align="center">
                            <a href="javascript: void(0)" onClick="obtener_pdf('<?php echo site_url($links["descargar"]."/".$t_reporte->c_nombre_reporte."/1");?>')" ><?php echo img(array("src"=>'imagenes/admin/img_adm_descargar.png', "title"=>"".$this->lang->line('descargar').""))?></a>
                        </td>
                        <td align="center">
                            <a href="javascript: void(0)" onClick="modificar_reporte_pdf('<?php echo $start;?>','<?php echo site_url($links["modificar"]);?>','<?php echo site_url($links["listado"]);?>','<?php echo $t_reporte->cpk_reporte_ind;?>','<?php echo $t_reporte->c_nombre_reporte;?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_modificar.gif', "title"=>"".$this->lang->line('modificar').""))?></a>
                        </td>                                    
                        <td align="center">
                            <a href="javascript: void(0)" onClick="eliminar_reporte_pdf('<?php echo $start;?>','<?php echo site_url($links["eliminar"]);?>','<?php echo site_url($links["listado"]);?>','<?php echo $t_reporte->cpk_reporte_ind;?>','<?php echo $t_reporte->c_nombre_reporte;?>')"><?php echo img(array("src"=>'imagenes/admin/img_adm_eliminar.gif', "title"=>"".$this->lang->line('eliminar').""))?></a>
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
<?php echo anchor("indicadoraccidentabilidad", "<< ".$this->lang->line("volver")) ?>