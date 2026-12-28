    <script>
        $(document).ready(function(){
            $("#botonbuscar").click(function(){
                $("#busqueda").val("1");
            });

        });
    </script>
    <?php //echo anchor("gestor", "<< ".$this->lang->line("volver")) ?>
    <br>
    <h3><?php echo "Busqueda de Funcion" ?></h3>
    <?php //echo form_open("funcion/listar",array('class' => 'central'))?>
    <?php echo form_open("funcion/listar",array("id"=>"form_buscar", "class"=>"der", "style"=>"width:95%"))?>
      <table style="width:100%" border="0px">
       <tr>
          <td><label style="width:90px"><?php echo "Buscar Funcion" ?>:</label></td>
          <td><input name="funcion" type="text" value="<?php echo set_value("funcion",$funcion);?>" size="50" /></td>
          <td style="width:15%"><h3><?php echo form_error('funcion'); ?></h3></td>
          <td>
              <input type="submit" value="<?php echo $this->lang->line('buscar'); ?>" id="botonbuscar"> 
            <!--  <input type="button" name="buscar" id="buscar" value=" <?php echo $this->lang->line('buscar'); ?>"> -->
          </td>
        </tr>
        <tr><td></td></tr>
      </table>
      <input type="hidden" name="busqueda" value="" id="busqueda">
    </form>
<br>