<center>
            <b><U>PRUEBA REPORTE 1</U></b>
            <br>
            <b><U>TITULO DEL REPORTE A CONSTRUIR</U></b>
</center>
<br>
<br>
<table style="font-family: Arial;" align="center" border="0" width="80%">
    <tr>
      <td align="left">
          <b>
		<p>The page you are looking at is being generated dynamically by CodeIgniter.</p>

		<p>If you would like to edit this page you'll find it located at: If you would like to edit this page you'll find it located at: If you would like to edit this page you'll find it located at:</p>
		<code>VARIABLE1</code>

		<p>The corresponding controller for this page is found at:</p>
		<code>VARIABLE2</code>

		<p>The corresponding controller for this page is found at:</p>
		<code>VARIABLE3</code>

		<p>If you are exploring CodeIgniter for the very first time, you should start by reading the <a href="user_guide/">User Guide</a>.</p>                
          </b>
      </td>
      <td align="right">
          <b>
            <U><?php echo anchor("",img(array("src"=>"$nombre_imagen","border"=>"0")));?></U>          
          </b>
      </td>
    </tr>
</table>
<br>
<br>
<center style="font-family: Arial;">
<b>
<p>CONSTRUIR UNA TABLA PARA MOSTRAR DATOS</p>
</b>
</center>
<br>
<table style="font-family: Arial;" align="center" border="1" width="600px">
    <tr>
      <td colspan="2" align="left"><b>REPORTE 1</b></td>
    </tr>
    <tr valign="top">
      <td width="200"><b>Nro Reporte:</b></td>
      <td><?php echo $numeroreporte; ?></td>
    </tr>
    <tr valign="top">
      <td width="200"><b>Fecha del reporte:</b></td>
      <td><?php echo $fechareporte; ?></td>
    </tr>
    <tr valign="top">
      <td width="200"><b>Descripción:</b></td>
      <td><?php echo $motivoreporte; ?></td>
    </tr>
    <tr valign="top">
      <td width="200"><b>Trabajador:</b></td>
      <td><?php echo $nombre; ?></td>
    </tr>
    <tr valign="top">
      <td width="200"><b>Cedula:</b></td>
      <td><?php echo $cedula; ?></td>
    </tr>
</table>
