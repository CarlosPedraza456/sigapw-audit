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
<!--
<h4><?php //echo "Departamentos Asociados"; ?>:</h4>
       <table width="100%">
            <?php //foreach($cargo->departamentos as $resultado){ ?>
                    <tr><td><?php //echo $resultado->c_nombre."<br>";?></td></tr>              
            <?php //}?>
                    <tr><td>&nbsp;</td> </tr>
                     <tr>
                        <td>
                           <input type="hidden" name="id" value="">
                        </td>
                     </tr>
        </table>

-->
<br>
<h4><?php echo "Competencias Asociadas"; ?>:</h4>
       <table width="100%" border="0px">
            <td style="width:10%; font-weight: bold"><?php echo "TIPO:";?></td>
            <td style="width:80%; font-weight: bold"><?php echo "NOMBRE:";?></td>
            <td style="width:10%; font-weight: bold; text-align: center"><?php echo "DOMINIO:";?></td>
            <?php foreach($cargo->competencias as $resultado){ ?>
                    <tr>
                        <td><?php echo $resultado->TTipoCompetencium->c_nombre_tipo_competencia;?></td>
                        <td><?php echo $resultado->c_nombre_competencia;?></td>
                        <td style="text-align: center"><?php 
                                $cc = new TCargoCompetencium();
                                $ndcc = $cc->obtener_valor_dominio($cargo->cpk_cargo,$resultado->cpk_competencia);
                                $nd = new TNivelDominio();
                                echo $nd->obtener_valor($ndcc);
                            ?>
                        </td>
                    </tr>              
            <?php }?>
                    <tr>
                        <td colspan="3">&nbsp;</td>
                    </tr>
                     <tr>
                        <td colspan="3">
                           <input type="hidden" name="id" value="">
                        </td>
                     </tr>
        </table>

<br>
<?php echo anchor("cargo/listar/".$start, "<< ".$this->lang->line("volver"))?>
