<?php //echo anchor("grupo/listar/".$start, "<< ".$this->lang->line("volver"))?>
<br>
<h3><?php echo "Detalle del Cargo"; ?></h3> 
<table width="100%">
            <tr>
                 <td width="100px"><?php echo "Cargo"; ?>: </td> 
                 <td> <?php echo $cargo->c_nombre?></td>
            </tr>
            <tr>
                <td><?php echo "Descripcion"; ?>: </td> 
                <td>
                  <?php echo $cargo->c_descripcion?> </td>
            </tr>
            <tr>
              <td><?php echo "Activo"; ?>: </td> 
              <td><?php echo ($cargo->c_activo == 1 ? "Si" : "No"); ?></td>
            </tr>                    
            <tr>
                <td>&nbsp;</td> 
            </tr>          
        </table>

<h4><?php echo "Departamentos Asociados"; ?>:</h4>
       <table width="100%">
            <?php foreach($cargo->departamentos as $resultado){ ?>
                    <tr><td><?php echo $resultado->c_nombre."<br>";?></td></tr>              
            <?php }?>
                    <tr><td>&nbsp;</td> </tr>
                     <tr>
                        <td>
                           <input type="hidden" name="id" value="">
                        </td>
                     </tr>
        </table>


<?php echo anchor("cargo/listar/".$start, "<< ".$this->lang->line("volver"))?>
