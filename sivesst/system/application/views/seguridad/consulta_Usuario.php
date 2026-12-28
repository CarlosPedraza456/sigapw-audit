    <script>
        $(document).ready(function(){
            $("#botonbuscar").click(function(){
                $("#busqueda").val("1");
                var url="<?php echo site_url("usuario/listar/0")?>";
                var b_c_correo=$("#b_c_correo").val().replace("@", "_");
                var b_c_usuario=$("#b_c_usuario").val();
                if(b_c_usuario.indexOf("@") >= 0){
                    b_c_usuario=b_c_usuario.replace("@", "_");
                }
                var b_c_grupo=$("#b_c_grupo").val();
                url+="/"+((b_c_correo=="")?"0":b_c_correo);
                url+="/"+((b_c_usuario=="")?"0":b_c_usuario);
                url+="/"+((b_c_grupo=="")?"0":b_c_grupo);
                url+="/1";
                //alert(url);
                document.location=url;
            });
        });
    </script>
    <?php echo anchor("gestor", "<< ".$this->lang->line("volver")) ?>
    <br><br>
    <h2><?php echo $this->lang->line('seguridad_usr_etiqueta_titulo_buscar'); ?></h2>
    <?php echo form_open("usuario/listar",array('class' => 'central'))?>
      <table style="width:100%" border="0px">
       <tr>
          <td><label><?php echo $this->lang->line('seguridad_usr_etiqueta_usr'); ?>:</label></td>
          <td><input name="b_c_usuario" type="text" value="<?php echo set_value("b_c_usuario",$b_c_usuario);?>" size="50" id="b_c_usuario"/></td>
          <td style="width:15%"><h3><?php echo form_error('b_c_usuario'); ?></h3></td>
          <td>
              <input type="button" value="<?php echo $this->lang->line('buscar'); ?>" id="botonbuscar">
          </td>
        </tr>
       <tr>
          <td><label><?php echo $this->lang->line('seguridad_usr_etiqueta_correo'); ?>:</label></td>
          <td><input name="b_c_correo" type="text" value="<?php echo set_value("b_c_correo",$b_c_correo);?>" size="50" id="b_c_correo"/></td>
          <td style="width:15%"><h3><?php echo form_error('b_c_correo'); ?></h3></td>
        </tr>
        <tr><td></td></tr>
       <tr>
          <td><label><?php echo $this->lang->line('seguridad_grupo_etiqueta_grupo'); ?>:</label></td>
          <td>
              <select name="b_c_grupo" id="b_c_grupo">
                  <option value="0" selected><?php echo $this->lang->line("seleccionar")?></option>
                 <?php $i=1; foreach($grupos as $grupo){?>
                     <option value="<?php echo $grupo->cpk_grupo;?>" <?php echo ($grupo->cpk_grupo == $b_c_grupo ? "selected" : "");?>><?php echo $grupo->c_nombre_grupo;?></option>
                 <?php $i++; }?>
              </select>
          </td>
          <td style="width:15%"><h3><?php echo form_error('b_c_grupo'); ?></h3></td>
        </tr>
      </table>
      <input type="hidden" name="busqueda" value="" id="busqueda">
    </form>
<br>