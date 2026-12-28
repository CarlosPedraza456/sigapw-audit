<script type="text/javascript">
   $(document).ready(function(){
     
			$("select[multiple]").asmSelect({
				addItemTarget: 'bottom',
				animate: true,
				highlight: true,
				sortable: true
			});
     
   });

    function ir_agregar(){        
            var url=$("#url").val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();
    }
       
</script>

<br>
	<h1>Example 1: Typical Usage</h1>

	<form action="" id="formulario" name="formulario" method="post">

		<label for="causa">What are your favorite cities?</label>
		<select id="causa" multiple="multiple" name="causa[]" title="Click to Select a City">
                                <?php foreach($causa as $resultado):
                                    if ($select_causa == $resultado->cpk_causa){
                                ?>
                                    <option value="<?php echo $resultado->cpk_causa?>" selected><?php echo $resultado->c_nombre_causa?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_causa?>"><?php echo $resultado->c_nombre_causa?></option>
                                <?php } endforeach;?>
		</select>

             <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0')).$this->lang->line('aceptar');?></a>
            <input type="hidden" name="url" id="url" value="<?php echo site_url("pruebausuario/mostrar_datos");?>">

<!--		<p><input type="submit" name="submit" value="submit" /></p> -->
	</form>

	<ul id='footer'>
		<li><a href="http://code.google.com/p/jquery-asmselect/">asmSelect homepage at Google Code</a></li>
		<li><a href="http://www.ryancramer.com/journal/entries/select_multiple/">Article: Select multiple form fields - Finding a better solution</a></li>
	</ul>

	<p class="copyright">&copy; 2008 by <a href="http://www.ryancramer.com">Ryan Cramer</a></p>

<br>        