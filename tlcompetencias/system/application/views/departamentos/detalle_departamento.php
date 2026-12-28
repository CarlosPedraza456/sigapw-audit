<?php //echo anchor("grupo/listar/".$start, "<< ".$this->lang->line("volver"))?>
<br>
<h3><?php echo "Detalle del Departamento"; ?></h3> 
<table width="100%">
            <tr>
                 <td width="100px"><?php echo "Departamento"; ?>: </td> 
                 <td> <?php echo $departamento->c_nombre?></td>
            </tr>
            <tr>
                <td><?php echo "Descripcion"; ?>: </td> 
                <td>
                  <?php echo $departamento->c_descripcion?> </td>
            </tr>
            <tr>
              <td><?php echo "Activo"; ?>: </td> 
              <td><?php echo ($departamento->c_activo == 1 ? "Si" : "No"); ?></td>
            </tr>                    
            <tr>
                <td>&nbsp;</td> 
            </tr>          
        </table>

<h4><?php echo "Cargos Asociados"; ?>:</h4>
       <table width="100%">
            <?php foreach($departamento->cargos as $resultado){ ?>
                    <tr><td><?php echo $resultado->c_nombre."<br>";?></td></tr>              
            <?php }?>
                    <tr><td>&nbsp;</td> </tr>
                     <tr>
                        <td>
                           <input type="hidden" name="id" value="">
                        </td>
                     </tr>
        </table>

<h4><?php echo "Proyectos Asociados"; ?>:</h4>
       <table width="100%">
            <?php foreach($departamento->localidades as $localidad){ ?>
                    <tr>
                        <td><?php echo $localidad->c_nombre."<br>";?></td>
                    </tr>
            <?php }?>
                    <tr>
                        <td>&nbsp;</td> 
                    </tr>
                     <tr>
                         <td><input type="hidden" name="id" value=""></td>
                     </tr>
        </table>

<?php echo anchor("departamento/listar/".$start, "<< ".$this->lang->line("volver"))?>
