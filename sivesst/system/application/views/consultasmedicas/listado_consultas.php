<script type="text/javascript">
       
       $(document).ready(function () {
                     
            $('#splitter').jqxSplitter({ width: 600, height: 350, panels: [{ size: '27%', max: 1000, min: 250 }, { size: '73%', max: 2000}] });
            //$('#splitter').jqxSplitter({ width: 600, height: 500, panels: [{ size: 150 }, { size: 450}] });          
            //$('#mainSplitter').jqxSplitter({ width: 600, height: 300, panels: [{ size: 150}, {size: 450}] });
            //$('#splitter').jqxSplitter('disable');
            
//MENU ARBOL            
            // second example
            $("#navigation").treeview({
                    persist: "location",
                    collapsed: true,
                    unique: true
            });
//HASTA AQUI       


            /* Cuando se seleccione una opcion del combo de busqueda de fechas*/
            $("#filtro_consulta").change(function(){
                if($(this).val()=="1"){
                   var url="<?php echo site_url("consultamedica/listar_fechas_consultas/1/1/1")?>";
                }        
                if($(this).val()=="2"){
                   var url="<?php echo site_url("consultamedica/listar_fechas_consultas/3/1/2")?>";
                }        
                if($(this).val()=="3"){
                   var url="<?php echo site_url("consultamedica/listar_fechas_consultas/6/1/3")?>";
                }        
                if($(this).val()=="4"){
                   var url="<?php echo site_url("consultamedica/listar_fechas_consultas/0/1/4")?>";
                }        
                if($(this).val()=="5"){
                   var url="<?php echo site_url("consultamedica/listar_fechas_consultas/0/0/5")?>";
                }        
                document.location=url;
            });


        });
        
    function ir_consulta(id){
        //alert(id);
        var url="<?php echo site_url("consultamedica/detalleConsultaMedica")?>";
        var mes_consulta=$("#mes_consulta").val();
        url+="/"+mes_consulta;
        var ano_consulta=$("#ano_consulta").val();
        url+="/"+ano_consulta;
        var filtro_consulta=$("#select_filtro").val();
        url+="/"+filtro_consulta;
        url+="/"+id;
        document.location=url;
    }   
    
    function procesar_links(url){
        document.location=url.replace("@","_");
    }     
    
</script>
<style type="text/css">
    #splitter{
        #border: none; /* solo para Internet Explorer*/
    }
    
    #navigation{
        background-color:white;
    }
    
    #mySelectBox, #mySelectBox2{ 
        width: 99%; 
        height: 280px;
    }
    
    #ant_medicos_scroll, #ant_familiares_scroll, #examen_fisico_scroll, #signos_vitales_scroll, #mediciones_scroll, #tratamientos_scroll, #estudios_scroll{
        overflow-y: auto;
        height:300px;
        width: 99%;
    }    
</style>
<?php if ($trabajador_select != null){  ?>
<br><br>
<h3><?php echo "Listado de Consultas Medicas"?></h3>
<form style="width: 96%; padding: 2px" action="" method="post" id="formulario" name="formulario" class="der">             
    <table border="0">
                <tr>
                    <td style="text-align: left">
                        <select name="filtro_consulta" id="filtro_consulta" style="width: 155px" >
                        <?php foreach($filtro as $id => $valor):
                                if ($select_filtro == $id){
                        ?>
                            <option value="<?php echo $id?>" selected><?php echo $valor?></option>
                                <?php }else{ ?>
                            <option value="<?php echo $id?>" <?php echo set_select("filtro_consulta",$id,$id==$filtro)?>><?php echo $valor?></option>
                        <?php } endforeach;?>
                        </select>                            
                    </td>
                    <td style="text-align: right">
                        <a href="javascript: void(0)" title="Descargar" onClick="procesar_links('<?php echo site_url($links["descargarHM"]);?>')"><?php echo img(array("src"=>'imagenes/admin/generar_HM.png',"border"=>'0'))." Historia Medica"?></a>
                    </td>                    
                </tr>
    </table>
</form>
<?php }  ?>
<br>
    <div id='splitter'>
        <div id="main">
            <ul id="navigation">
                <?php 
                $ini = 0;
                $ano = "";
                $ano1 = "";
                $ano2 = "";
                $mes = "";
                $mes1 = "";
                $mes2 = "";
                
                foreach($fechas_cm as $item) {
                $ano = date('Y', strtotime($item->c_fecha_consulta));
                $ano2 = date('Y', strtotime($fechas_cm[$ini+1]->c_fecha_consulta));
                ?>
                <?php 
                    if ($ano != $ano1){
                ?>
                        <li>
                <?php
                        echo $ano;
                        //<ul> para iniciar el cierre de los <li> de los meses
                        echo "<ul>";
                    }
                ?>
                    <?php
                    for ($i = 1; $i <= 12; $i++) {
                        $mes = date('m', strtotime($item->c_fecha_consulta));
                        if ($i == intval($mes)){
                            if ($mes != $mes1){
                    ?>
                                <li>
                    <?php    
                                    echo $this->lang->line('mes_'.$i); 
                                    //<ul> para iniciar el cierre de los <li> de las fechas
                                    echo "<ul>";
                            }
                    ?>
                                        <li>
                                            <a href="javascript: void(0)" onClick="ir_consulta('<?php echo $item->cpk_consulta_medica; ?>')"><?php echo date('d-m-Y', strtotime($item->c_fecha_consulta))." ".date('H:i', strtotime($item->c_hora_consulta)); ?></a>                            
                                        </li>
                    <?php                    
                            $mes2 = date('m', strtotime($fechas_cm[$ini+1]->c_fecha_consulta));
                            if (($mes2 == "")||($mes2 != $mes)||($ano2 != $ano)){
                                //</ul> para terminar el cierre de los li de las fechas
                                    echo "</ul>";
                   ?>                                                                    
                                </li>  
                   <?php   
                            }
                        }
                    }
                    ?>
                                
                <?php 
                    $ano1 = $ano;
                    $ini++;
                    $mes1 = $mes;
                    if (($ano2 == "")||($ano2 != $ano)){
                        $mes1="";
                        //</ul> para terminar el cierre de los li de los meses
                        echo "</ul>";
                ?>                                
                        </li>
                <?php 
                    }
                }
                ?>
            </ul>  
        </div>
        <div>      
        </div>
    </div>

    <input type="hidden" name="mes_consulta" id="mes_consulta" value="<?php echo $mes_consulta?>">
    <input type="hidden" name="ano_consulta" id="ano_consulta" value="<?php echo $ano_consulta?>">         
    <input type="hidden" name="select_filtro" id="select_filtro" value="<?php echo $select_filtro?>">         

<?php if ($trabajador_select != null){  ?>
<br>    
<table id="rounded-corner" width="100%" border=0>
            <tr>
                <td style="text-align: left">
                    <a href="javascript: void(0)" onClick="procesar_links('<?php echo site_url($links["agregar"]);?>')"><?php echo img('imagenes/admin/add.png')." ".$this->lang->line('agregar');?></a>
                </td>
            </tr>    
</table>   
<?php }  ?>