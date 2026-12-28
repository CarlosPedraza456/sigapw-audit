<script>
$(document).ready(function(){

    // Borders and padding etc for Internet Explorer 6/7.
    $('select#gerencias').ieSelectWidth
    ({
        containerClassName : 'select-container',
        overlayClassName : 'select-overlay'
    });


  /* para esconder todos las opciones de busqueda */
   $(".datos_busqueda").hide();
   $("#por_cedula").hide();
   $("#por_nombre").hide();
   $("#por_cargo").hide();
   $("#por_departamento").hide();
   $("#por_gerencia").hide();
   $("#por_localidad").hide();

   /* Cuando se seleccione una opcion del combo aparece al lado la opcion de busqueda*/
   $("#opciones_buqueda").change(function(){
     if($(this).val()=="opcion0"){
          $("#por_todos").show();
          $("#por_cedula").hide();
          $("#por_nombre").hide();
          $("#por_cargo").hide();
          $("#por_departamento").hide();
          $("#por_gerencia").hide();
          $("#por_localidad").hide();
      }        
     if($(this).val()=="opcion1"){
          $("#por_todos").hide();
          $("#por_cedula").show();
          $("#por_nombre").hide();
          $("#por_cargo").hide();
          $("#por_departamento").hide();
          $("#por_gerencia").hide();
          $("#por_localidad").hide();
      }        
     if($(this).val()=="opcion2"){
          $("#por_cedula").hide();
          $("#por_todos").hide();
          $("#por_nombre").show();
          $("#por_cargo").hide();
          $("#por_departamento").hide();
          $("#por_gerencia").hide();
          $("#por_localidad").hide();
      }        
      
     if($(this).val()=="opcion3"){
          $("#por_cedula").hide();
          $("#por_todos").hide();
          $("#por_nombre").hide();
          $("#por_cargo").show();
          $("#por_departamento").hide();
          $("#por_gerencia").hide();
          $("#por_localidad").hide();
          
        $.post("<?php echo site_url("trabajador/consulta_cargos")?>",
                {
                    "e": $(this).val()
                },
                function(data){
                    $("#por_cargo").html(data);
                },
                "html"
        );          
          
      }   
      
     if($(this).val()=="opcion4"){
          $("#por_cedula").hide();
          $("#por_todos").hide();
          $("#por_nombre").hide();
          $("#por_cargo").hide();
          $("#por_departamento").show();
          $("#por_gerencia").hide();
          $("#por_localidad").hide();
          
        $.post("<?php echo site_url("trabajador/consulta_departamentos")?>",
                {
                    "e": $(this).val()
                },
                function(data){
                    $("#por_departamento").html(data);
                },
                "html"
        );          
          
      }       
      
     if($(this).val()=="opcion5"){
          $("#por_cedula").hide();
          $("#por_todos").hide();
          $("#por_nombre").hide();
          $("#por_cargo").hide();          
          $("#por_departamento").hide();
          $("#por_gerencia").show();
          $("#por_localidad").hide();
          
        $.post("<?php echo site_url("trabajador/consulta_gerencias")?>",
                {
                    "e": $(this).val()
                },
                function(data){
                    $("#por_gerencia").html(data);
                },
                "html"
        );          
          
      }       
     if($(this).val()=="opcion6"){
          $("#por_cedula").hide();
          $("#por_todos").hide();
          $("#por_nombre").hide();
          $("#por_cargo").hide();
          $("#por_departamento").hide();
          $("#por_gerencia").hide();
          $("#por_localidad").show();
          
        $.post("<?php echo site_url("trabajador/consulta_localidades")?>",
                {
                    "l": $(this).val()
                },
                function(data){
                    $("#por_localidad").html(data);
                },
                "html"
        );     
            
      } 
      document.getElementById('buscame').value=$(this).val();                
   });
   

   
/*
    $("#paises").change(function(){

        $.post("<?php //echo site_url("suscripcion/consultaEstados/0")?>",
            {
                "e": $("#paises").val()
            },
            function(data){
                $("#td_estado").html(data);
            },
            "html"
        );
    });
*/

    $("#form_buscar").submit(function(){
        $("#buscar").click();
        return false;
    });
    
    
   $("#buscar").click(function(){

        //alert($("#departamentos option:selected").text());
        
           var url="<?php echo site_url("trabajador/buscar")?>";
           var ver=$("#ver").val();
            url+="/"+((ver=="")?"0":ver);
            var buscame=$("#buscame").val();
            url+="/"+((buscame=="")?"0":buscame);
            var cedula=$("#cedula").val();
            url+="/"+((cedula=="")?"0":cedula);
            var nombre=$("#nombre").val();
            url+="/"+((nombre=="")?"0":nombre);
            var cargo=$("#cargos").val();
            url+="/"+((cargo=="")?"0":cargo);
            var departamento=$("#departamentos").val();
            url+="/"+((departamento=="")?"0":departamento);
            var gerencia=$("#gerencias").val();
            url+="/"+((gerencia=="")?"0":gerencia);
            var localidad=$("#localidades").val();
            url+="/"+((localidad=="")?"0":localidad);
            var pagina=$("#pagina").val();
            url+="/"+((pagina=="")?"0":pagina);
            document.location=url;
        });



});

</script>

<?php
        /*if ($admin){
            echo anchor("gestor", "<< "."Volver");
        }else{
           echo anchor("", "<< "."Volver");
        }
         echo "<BR><BR>";
         
         */
        ?>
        
<h2><?php echo "Trabajadores"; ?></h2>        
<div class="hr"><hr /></div>
<br>

    <?php echo form_open("trabajador/buscar",array("id"=>"form_buscar", "class"=>"der", "style"=>"width:95%"))?>
    <table style="width:100%" border="0px">        
        <tr>            
            <td><label style="width:70px"><?php echo "Buscar Por";?>:</label></td>
            <td><?php echo form_dropdown('opciones_buqueda', $busqueda, '-1',"id='opciones_buqueda'");?></td>
            <td id="por_todos" style="width:200px">&nbsp;</td>
            <td id="por_cedula">
                <input type="text" id="cedula" name="cedula" value="<?php echo set_value("cedula",$cedula)?>">
            </td>
            <td id="por_nombre">
                <input type="text" id="nombre" name="nombre" value="<?php echo set_value("nombre",$nombre)?>">
            </td>
            <td id="por_cargo">
                <?php echo form_dropdown();?>  
            </td>
            <td id="por_departamento">
                <?php echo form_dropdown();?>  
            </td>
            <td id="por_gerencia">
                <?php echo form_dropdown();?>
            </td>
            <td id="por_localidad">
                <?php echo form_dropdown();?>
            </td>
            <!--
            <td>
                <select name="select-styleable" id="select-styleable">
                    <option value="a">Lorem ipsum dolor sit amet, consectetur adipiscing elit. In sit amet euismod metus?</option>
                    <option value="b">Etiam ultrices sollicitudin justo, egestas adipiscing magna laoreet ut.</option>
                    <option value="c">In sit amet euismod metus? In dignissim eros id nisi dignissim volutpat. </option>
                </select>
            </td>
            -->
            <td>
                <input type="button" id="buscar" value=" <?php echo "Buscar"; ?>" name="buscar">
            </td>                            
        </tr>
    </table>

<!--
<div id="por_fecha">
      <table  width="70%" border="0">
            <tr><td colspan="2"><div id="consulta"></div></td></tr>
            <tr>
                <td>
                   <?php //echo "Fecha Inicio";?>:
                </td>
                <td>
                    <input type="text" name="fecha_ini" id="fecha_ini" readonly value="">
                    <input type="hidden" name="fecha_inio" id="fecha_inio" value="">
                </td>
            </tr>
            <tr>
                <td>
                   <?php //echo "Fecha Fin";?>:
                </td>
                <td>
                    <input type="text" name="fecha_fin" id="fecha_fin" readonly value="">
                    <input type="hidden" name="fecha_fino" id="fecha_fino" value="">
                </td>
            </tr>
      </table>
</div>


<div id="busca">
    <table  width="100%" border="0" CELLPADDING="2" CELLSPACING="3">
        <tr>
            <td colspan="2">
                <input type="button" id="buscar" value=" <?php //echo "Buscar"; ?>" name="buscar">
            </td>
        </tr>
    </table>
   
</div>
 -->
     <input type="hidden" name="ver" id="ver" value="<?php echo $ver?>">
     <input type="hidden" name="pagina" id="pagina" value="<?php echo $pagina?>">
     <input type="hidden" id="buscame" name="buscame" value="<?php echo $buscame?>">

 </form> 