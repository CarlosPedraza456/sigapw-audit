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


/*
 
    
if (navigator.javaEnabled()) {
    alert(1);
    userDomain = java.net.InetAddress.getLocalHost().getHostAddress();
    alert(userDomain.toString())
} else {
    alert(0);
} 
 
 **/

//var ip=Server.RequestVariables("remote_addr")
//var ip = java.net.InetAddress.getLocalHost().getHostAddress();
//alert(ip);
//document.writeln('Tu IP es: "' + ip + '"') 


/*url = document.location.href; 
partes = url.split('/');
var ser = partes[partes.length-4];
alert(ser);*/


</script>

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

<br>
<h3><?php echo "Listado de Trabajadores"?></h3>
<table id="rounded-corner" width="100%" border=0>
    <thead>
        <tr style="vertical-align:top">
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Cedula"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Nombre"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Departamento"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Proyecto"; ?></th>
            <th class="rounded-titulo" scope="col" width="500" align="left"><?php echo "Estatus"; ?></th>
            <?php if ($this->usuario_gerente){ ?>
                <th class="rounded-q4" scope="col" colspan="3">
            <?php }else{ ?>
                <th class="rounded-q4" scope="col" colspan="2">
            <?php } ?>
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
            <td>
            <?php echo $trabajador->depto;
            ?>                  
            </td>
            <td><?php echo $trabajador->proyecto;?></td>
            <td><?php 
                    if ($trabajador->estado_al == "A"){
                        echo "Activo";
                    }
                    if ($trabajador->estado_al == "R"){
                        echo "Retirado";
                    }                    
                    if ($trabajador->estado_al == "V"){
                        echo "Vacaciones";
                    }  
                ?>
            </td>
            <td align="center"> 
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["detalles"]."/".$trabajador->cpk_cedula)?>')" ><?php echo img(array("src"=>'imagenes/admin/img_adm_buscar.gif', "title"=>"".$this->lang->line('ver').""))?></a>
            </td>
            <td align="center">
                        <?php if ($trabajador_seleccionado) {?>
                            <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["seleccionar"]."/".$trabajador->cpk_cedula)?>')"><?php echo img(array("src"=>'imagenes/admin/usuario_seleccionado.png', "title"=>"No Seleccionar"))?></a>
                        <?php } else { ?>
                            <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["seleccionar"]."/".$trabajador->cpk_cedula)?>')"><?php echo img(array("src"=>'imagenes/admin/usuario.png', "title"=>"Registrar Evento"))?></a>
                        <?php } ?>
            </td>
            <?php if (($this->usuario_gerente) or ($this->usuario_administrador)){ ?>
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
        <?php //if ($this->usuario_gerente || $this->usuario_coordinador || $this->usuario_administrador){ ?>
        <tr>
            <td colspan="8">
                <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["agregar"]);?>')"><?php echo img('imagenes/admin/add.png')." ".$this->lang->line('agregar');?></a>
            </td>
        </tr>    
        <?php //} ?>        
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