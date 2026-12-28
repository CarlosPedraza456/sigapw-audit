<?php //echo anchor("grupo/listar/".$start, "<< ".$this->lang->line("volver"))?>
<br>
<h3><?php echo "Detalle del Proyecto"; ?></h3> 
<table width="100%">
            <tr>
                 <td width="100px"><?php echo "Proyecto"; ?>: </td> 
                 <td> <?php echo $localidad->c_nombre?></td>
            </tr>
            <tr>
                <td><?php echo "Descripcion"; ?>: </td> 
                <td>
                  <?php echo $localidad->c_descripcion?> </td>
            </tr>
            <tr>
                <td><?php echo "Fecha Inicio"; ?>: </td> 
                <td>
                  <?php echo date('d-m-Y', strtotime($localidad->c_fecha_inicio));?> </td>
            </tr>
            <tr>
                <td><?php echo "Direccion"; ?>: </td> 
                <td>
                  <?php echo $localidad->c_direccion?> </td>
            </tr>
            <tr>
                <td><?php echo "Telefonos"; ?>: </td> 
                <td>
                  <?php echo $localidad->c_telefonos?> </td>
            </tr>
            <tr>
                <td><?php echo "Nombre Cliente"; ?>: </td> 
                <td>
                  <?php echo $localidad->c_nombre_cliente?> </td>
            </tr>            
            <tr>
                <td><?php echo "Num_trabajadores"; ?>: </td> 
                <td>
                  <?php echo $localidad->c_num_trabajadores?> </td>
            </tr>
            <tr>
                <td><?php echo "Gerente de Proyecto"; ?>: </td> 
                <td>
                  <?php echo $localidad->gerente->c_nombre?> </td>
            </tr>
            <tr>
                <td><?php echo "Coordinador SST"; ?>: </td> 
                <td>
                  <?php echo $localidad->coordinador->c_nombre?> </td>
            </tr>
            <tr>
                <td><?php echo "Medico Ocupacional"; ?>: </td> 
                <td>
                  <?php echo $localidad->medico->c_nombre?> </td>
            </tr>
            <tr>
                <td><?php echo "Tenico SST"; ?>: </td> 
                <td>
                  <?php echo $localidad->tenico->c_nombre?> </td>
            </tr>
            <tr>
              <td><?php echo "Activo"; ?>: </td> 
              <td><?php echo ($localidad->c_activo == 1 ? "Si" : "No"); ?></td>
            </tr>   
            
            <?php if ($localidad->c_activo <> 1){ ?>
            <tr>
                <td><?php echo "Fecha Fin"; ?>: </td> 
                <td>
                  <?php echo date('d-m-Y', strtotime($localidad->c_fecha_cierre));?> </td>
            </tr>
            <?php } ?>
            <tr>
                <td>&nbsp;</td> 
            </tr>          
        </table>

<h4><?php echo "Departamentos Asociados"; ?>:</h4>
       <table width="100%">
            <?php foreach($localidad->departamentos as $resultado){ ?>
                    <tr><td><?php echo $resultado->c_nombre."<br>";?></td></tr>              
            <?php }?>
                    <tr><td>&nbsp;</td> </tr>
                     <tr>
                        <td>
                           <input type="hidden" name="id" value="">
                        </td>
                     </tr>
        </table>

<!--<?php //echo anchor("localidad/listar/".$start, "<< ".$this->lang->line("volver"))?>-->
