<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<!--<meta http-equiv="Content-Type" content="text/html; charset=utf-8" >-->
<meta http-equiv="Content-type" content="text/html; charset=ISO-8859-16" />
<title>TALENTO HUMANO</title>
<link href="<?php echo $base_url;?>/css/estilo.css" type="text/css" rel="stylesheet">

<script src="<?php echo $base_url;?>/js/jquery.js" type="text/javascript"></script>
<script src="<?php echo $base_url;?>/js/jquery.alerts.js" type="text/javascript"></script>
<script src="<?php echo $base_url;?>/js/jquery-ui.js" type="text/javascript"></script>
<script src="<?php echo $base_url;?>/js/tiny_mce/jquery.tinymce.js" type="text/javascript"></script>
<script src="<?php echo $base_url;?>/js/jquery.cycle.js" type="text/javascript"></script>
<script src="<?php echo $base_url;?>/js/ui.timepickr.min.js" type="text/javascript"></script>
<!--js para menu principal -->
<script src="<?php echo $base_url;?>/js/menu.js" type="text/javascript"></script>
<script src="<?php echo $base_url;?>/js/jquery.autocomplete.js" type="text/javascript"></script>
<script src="<?php echo $base_url;?>/js/jquery.asmselect.js" type="text/javascript"></script>
   

</head>
<body>
<br>
<div id="nonFooter" class="container">
<!-- content -->
<div id="content">
    
<!-- Header 
<div id="encabezado"><?php //echo $header; ?></div> -->
<!-- Muestra Plantilla 1 Marco Central Completo para Login  -->
<?php if($plantilla == 1){ ?>
<div class="span-24 last fondo-24" id="contenedor_contenido">
<div id="contenido"><?php echo $contenido; ?></div>
<div id="pie_contenido" class="pie-24"></div>
</div>
<?php } ?></div>

<!-- Muestra Plantilla 2 Marco Central + Menu Izquierdo para Eventos  -->
<?php if($plantilla == 2){ ?>
<div id="seccion_media">
<!--<div class="lado_izq"></div>-->
<?php //echo $seccion_media; ?>
<?php echo $bienvenido ?>
<!--<div class="lado_der"></div>-->
</div>
<div class="span-5" id="contenedor_menu_lado">
<div id="top_menu_lado">&nbsp;</div>
<div id="menu_lado"><?php echo $menu; ?></div>
<div id="pie_menu_lado">&nbsp;</div>
</div>
<div class="span-19 last" id="contenedor_contenido">
<div id="contenido"><?php echo $contenido; ?></div>
<div id="pie_contenido"></div>
</div>
<?php }?>    
 
<!-- content --></div>
    
<!-- Footer -->
<div id="footer">
<div id="foot-content" class="span-24"><?php echo $footer; ?></div>
</div>   
</body>
</html>
