

<!-- Fecha -->    
<!--
<div id="bienvenido">
    xxxxxx
</div>        
<div id="fecha_encabezado" class="span-24 last" style="">
        <div style="padding-right: 20px;">
            <?php //echo "Miercoles 09 de Mayo de 2012";
        //echo $this->lang->line("nombredia_".date("N"))." ".date("d")." de ".$this->lang->line("mes_".(int) date("m"))." de ".date("Y");
            ?>
        </div>
</div>
        -->

        <!--
<div style="position: static; top: 0px; left: 100px; border: 3px; width: 830px;"">
<div style="position: absolute; top: 0px; margin-left: 0px; background-color: #ff9966; width: 200px;">
Seccion Bienvenido
</div>
<div style="position: absolute; top: 0px; margin-left: 300px; background-color: #ff9966; width: 200px;">
Seccion Fecha
</div>
</div> 
      
        --> 

<!-- logo 
<div id="bienvenido" class="span-24">
-->

<div id="bienvenido" class="span-15">
    <b id="bienvenidoPalabra"><?php echo "Bienvenido";?>:</b>
    <b id="bienvenidoUsuario"><?php echo $usuario;?></b>
    &nbsp;|&nbsp;<b><?php echo anchor("../ayuda/sivesst.html", $this->lang->line("usuario_ayuda"), array("target"=>"_blank"));?></b>
    &nbsp;|&nbsp;<b><?php echo anchor("login/logout","Cerrar Sesion")?></b>
</div>
<!-- logo -->


<!-- Fecha Encabezado -->
<div id="fecha_encabezado" class="span-23">
        <?php
            //echo " Miercoles, 14 de Septiembre de 2012";
            echo $this->lang->line("dia_".date("N"))." ".date("d")." de ".$this->lang->line("mes_".(int) date("m"))." de ".date("Y");        
            //echo date("N")." ".date("d")." de ".date("m")." de ".date("Y");
        ?>
</div>