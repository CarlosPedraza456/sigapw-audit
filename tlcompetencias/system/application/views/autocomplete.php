<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" >
<title>Sivesst</title>

<link href="<?php echo $base_url;?>/css/dark-hive/jquery-ui-1.8.10.custom.css" type="text/css" rel="stylesheet">
<script src="<?php echo $base_url;?>/js/jquery-1.4.4.min.js" type="text/javascript"></script>
<script src="<?php echo $base_url;?>/js/jquery-ui-1.8.10.custom.min.js" type="text/javascript"></script>
   
		<script type="text/javascript">
		$(document).ready(function(){
			$('#autocomplete').autocomplete({
				source:'<?php echo site_url('autocomplete/ajax'); ?>',
				select: function(event, ui) {
					alert(ui.item ? "Selected: " + ui.item.id : "Nothing selected, input was " + this.value );
				}
			});
                    alert('prueba');
		});
                
		</script>
	</head>
	<body>
	<p><label for='autocomplete'>Nombre de Usuario: </label><input type='text' id='autocomplete'></p>
        <br>
        <?php echo form_dropdown('departamentos', $opciones, '-1',"id='departamentos'");?>
        </body>
</html>