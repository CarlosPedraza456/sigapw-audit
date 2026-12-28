<script>

$(document).ready(function(){
    $("#antecedentes_trabajador").hide();
    $("#D").css('color', '#DA6506');     
    
   });

function datos(){
        $("#datos_trabajador").show();
        $("#antecedentes_trabajador").hide();
        $("#D").css('color', '#DA6506');     
        $("#A").css('color', '#4F6228');     
}   
function antecedentes(){
        $("#datos_trabajador").hide();
        $("#antecedentes_trabajador").show();
        $("#D").css('color', '#4F6228');     
        $("#A").css('color', '#DA6506');     
}          
</script>

<h2><?php echo "Trabajador"; ?></h2>        
<div class="hr"><hr /></div>
<br>
<div style="width: 100%; text-align: right">
<a id="D" href="javascript: void(0)" onClick="datos()">Datos</a>
&nbsp;/&nbsp;
<a id="A" href="javascript: void(0)" onClick="antecedentes()">Antecedentes</a>
</div>
<div id="datos_trabajador" style="width: 100%">
<table style="width: 100%;" border="0">
    <tr>
      <td colspan="2">&nbsp;</td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Cedula:</td>
      <td><?php echo $trabajador->cpk_cedula?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Nombre y Apellido:</td>
      <td><?php echo $trabajador->c_nombre." ".$trabajador->c_apellido?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Fecha de Nacimiento:</td>
      <td><?php echo date('d-m-Y', strtotime($trabajador->c_fecha_nacimiento));?></td>      
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Edad:</td>
      <td><?php echo $trabajador->c_edad?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Lugar de nacimiento:</td>
      <td><?php echo $trabajador->c_lugar_nacimiento?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Nacionalidad:</td>
      <td><?php 
                if ($trabajador->c_nacionalidad == "V"){
                    echo "Venezolano";
                }
                if ($trabajador->c_nacionalidad == "E"){
                    echo "Extranjero";
                }
           ?>
      </td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Estado Civil:</td>
      <td><?php 
                if ($trabajador->c_estado_civil == "S"){
                    echo "Soltero";
                }
                if ($trabajador->c_estado_civil == "C"){
                    echo "Casado";
                }
                if ($trabajador->c_estado_civil == "D"){
                    echo "Divorciado";
                }
                if ($trabajador->c_estado_civil == "V"){
                    echo "Viudo";
                }
           ?>
      </td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Nivel Educativo:</td>
      <td><?php echo $trabajador->TNivelEducativo->c_nombre_nivel_educativo?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Profesion:</td>
      <td><?php echo $trabajador->c_profesion?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Direccion:</td>
      <td><?php echo $trabajador->c_direccion?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Telefono:</td>
      <td><?php echo $trabajador->c_telefonos?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Nro. Hijos:</td>
      <td><?php echo $trabajador->c_num_hijos?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Correo Eelectronico:</td>
      <td><?php echo $trabajador->c_correo?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Dominio Mano:</td>
      <td><?php 
                if ($trabajador->c_diestro == "D"){
                    echo "Diestro";
                }
                if ($trabajador->c_diestro == "Z"){
                    echo "Zurdo";
                }
                if ($trabajador->c_diestro == "A"){
                    echo "Amvidiestro";
                }
           ?>
      </td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Grupo Sanguineo:</td>
      <td><?php echo $trabajador->c_grupo_sanguineo?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Sexo:</td>
      <td><?php 
                if ($trabajador->c_sexo == "F"){
                    echo "Femenino";
                }
                if ($trabajador->c_sexo == "M"){
                    echo "Masculino";
                }
           ?>
      </td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Profesion:</td>
      <td><?php echo $trabajador->c_profesion?></td>
    </tr>
    <tr valign="top">
      <td style="font-weight: bold;" width="150">Estado:</td>
      <td><?php 
                if ($trabajador->c_estado == "A"){
                    echo "Activo";
                }
                if ($trabajador->c_estado == "R"){
                    echo "Retirado";
                }
                if ($trabajador->c_estado == "V"){
                    echo "Vacaciones";
                }
           ?>
      </td>
    </tr>

    <tr style="font-weight: bold;" align="left">
      <td colspan="2">&nbsp;</td>
    </tr>    
    <tr style="font-weight: bold;" align="left">
      <td colspan="2">    
        <?php
                //if ($admin)
                if ($this->usuario_gerente || $this->usuario_coordinador || $this->usuario_administrador)
                    echo anchor($url_antecedente,"Ir -> Agregar Antecedente");
        ?>           
      </td>
    </tr>
    <tr style="font-weight: bold;" align="left">
      <td colspan="2">&nbsp;</td>
    </tr> 
    
</table>
</div>


<div id="antecedentes_trabajador" style="width: 100%">
<table style="width: 100%;" border="0">
    <tr>
      <td colspan="5">&nbsp;</td>
    </tr>
    <?php 
        $antecedentes=Doctrine_Query::create()
        ->from("TAntecedenteLaborale a")
        ->where("a.cfkn_cedula=?",$trabajador->cpk_cedula)
        ->orderBy("a.c_fecha_ingreso DESC, a.c_estado ASC") //imprimir los antecedentes por fecha en orden descendente
        ->execute();
        
    foreach($antecedentes as $resultado){ ?>
    <?php 
        $confurca = false;
        if ($resultado->c_confurca == 1){ $confurca = true; } 
    ?>
        <tr>
        <td style="font-weight: bold;" width="60">Empresa:</td>
        <td>
            <?php if ($confurca){  
                    echo $this->lang->line("nombre_empresa_confurca");
                  }else{ 
                    echo $resultado->c_empresa;                    
                  }
            ?>
        </td>
        <td colspan="3">&nbsp;</td>
        </tr>
    <tr>
      <td colspan="5">&nbsp;</td>
    </tr>
        <tr valign="top">
        <td>&nbsp;</td>
        <td style="font-weight: bold;" width="130">Proyecto:</td>
        <td><?php if ($confurca){ echo $resultado->TLocalidad->c_nombre; } else { echo $resultado->c_empresa; }?></td>
        <td style="font-weight: bold;" width="130">Cargo:</td>
        <td><?php if ($confurca){ echo $resultado->TCargo->c_nombre; } else { echo $resultado->c_cargo_externo; }?></td>        
        </tr>
        <tr valign="top">
        <td>&nbsp;</td>
        <td style="font-weight: bold;" width="130">Direccion:</td>
        <td><?php if ($confurca){ echo $resultado->TLocalidad->c_direccion; } else { echo $resultado->c_direccion; }?></td>
        <td style="font-weight: bold;" width="130">Supervisor:</td>
        <td><?php echo $resultado->c_supervisor?></td>        
        </tr>
        <tr valign="top">
        <td>&nbsp;</td>
        <td style="font-weight: bold;" width="130">telefonos:</td>
        <td><?php if ($confurca){ echo $resultado->TLocalidad->c_telefonos; } else { echo $resultado->c_telefonos; }?></td>
        <td style="font-weight: bold;" width="130">Departamento:</td>
        <td><?php if ($confurca){ 
                    $resultado->cfkn_departamento;		
                    $resultado->TDepartamento->c_nombre;
                    /*$q=Doctrine_Query::create()
                    ->from("TCargoDepartamento cd")
                    ->where("cd.cfkn_cargo=?",$resultado->cfkn_cargo_confurca)
                    //->addWhere("a.c_trabajo_actual=?",1)
                    //->addWhere("a.c_confurca=?",1)
                    ->execute()->getFirst();
                    $cargosdeptos = $q;
                    echo $cargosdeptos->TDepartamento->c_nombre; */
                    //echo $resultado->TCargo->TDepartamento->c_nombre; 
                }else{ 
                    echo $resultado->c_departamento;                   
                }?>
        </td>        
 <!--       <td><?php //echo $resultado->c_departamento?></td>        -->
        </tr>
        <tr valign="top">
        <td>&nbsp;</td>
        <td style="font-weight: bold;" width="130">Fecha Ingreso:</td>
        <td><?php if ($resultado->c_fecha_ingreso != NULL AND $resultado->c_fecha_ingreso !='') echo date('d/m/Y', strtotime($resultado->c_fecha_ingreso))?></td>
        <td style="font-weight: bold;" width="130">Jefe Depto:</td>
        <td><?php echo $resultado->c_jefe_depto?></td>        
        </tr>
        <tr valign="top">
        <td>&nbsp;</td>
        <td style="font-weight: bold;" width="130">Fecha Egreso:</td>
        <td><?php if ($resultado->c_fecha_egreso != NULL AND $resultado->c_fecha_egreso !='') echo date('d/m/Y', strtotime($resultado->c_fecha_egreso));?></td>
        <td style="font-weight: bold;" width="130">Anos de Experiencia:</td>
        <td><?php echo $resultado->c_anos_experiencia?></td>
        </tr>
        <tr valign="top">
        <td>&nbsp;</td>
        <td style="font-weight: bold;" width="130">Nomina:</td>
        <td>
            <?php 
                if ($resultado->c_nomina == 'D') echo "Diaria";    
                if ($resultado->c_nomina == 'M') echo "Mensual";    
                if ($resultado->c_nomina == 'G') echo "Gerencial";    
            ?>
        </td>        
<!--        
        <td style="font-weight: bold;" width="130">Salario Devengado:</td>
        <td><?php //echo $resultado->c_salario?></td>
-->
        <td style="font-weight: bold;" width="130">Trabajo Actual:</td>
        <td><?php 
            if ($resultado->c_trabajo_actual == '1') echo "Si";
            if ($resultado->c_trabajo_actual == '0') echo "No";
        ?></td>
        </tr>
        <tr valign="top">
        <td>&nbsp;</td>
        <td style="font-weight: bold;" width="130">Turno:</td>
        <td><?php 
            if ($resultado->c_turno_trabajo == 'D') echo "Diurno";
            if ($resultado->c_turno_trabajo == 'N') echo "Nocturno";
            if ($resultado->c_turno_trabajo == 'M') echo "Mixto";
        ?></td>
        <td style="font-weight: bold;" width="130">Situacion Laboral:</td>
        <td><?php 
            if ($resultado->c_situacion_laboral == 'EF') echo "Empleado Fijo";
            if ($resultado->c_situacion_laboral == 'EC') echo "Empleado Contratado";
            if ($resultado->c_situacion_laboral == 'OF') echo "Obrero Fijo";
            if ($resultado->c_situacion_laboral == 'OC') echo "Obrero Contratado";
            if ($resultado->c_situacion_laboral == 'I') echo "Independiente";
        ?></td>
        </tr>
        <tr valign="top">
        <td>&nbsp;</td>
        <td style="font-weight: bold;" width="130">Estatus:</td>
        <td><?php 
            if ($resultado->c_estado == 'A') echo "Activo";
            if ($resultado->c_estado == 'R') echo "Retirado";
            if ($resultado->c_estado == 'V') echo "Vacaciones";
        ?></td>
        <td style="font-weight: bold;" width="130">&nbsp;</td>
        <td>&nbsp;</td>
        </tr>

        <tr>
        <td colspan="5">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="5" style="text-align: right">
            <?php
                //if ($admin)
                if ($this->usuario_gerente || $this->usuario_coordinador || $this->usuario_administrador)
                    echo anchor($url_mod_antecedente."/".$resultado->cpk_antecedentes,"Ir -> Modificar Antecedente");
            ?>
        </td>
        </tr>
        <tr>
        <td colspan="5">&nbsp;</td>
        </tr>        
    <?php }?>
        

</table>
</div>
<br><br>
<?php
	$url=$base_url;
	echo anchor($url,"<< ".$this->lang->line("volver"))
?>