<?php echo anchor("usuario/", "<< ".$this->lang->line("volver")) ?>
<br><br>
<h3><?php echo $this->lang->line("seguridad_usr_etiqueta_titulo_desactivar"); ?></h3>
<h5><b>Los campos marcados con * son obligatorios</b></h5>
<?php
echo form_open("usuario/guardar_desactivar", array('class' => 'der'))?>
<table width="100%">
    <tr><td width="175px"><?php echo $this->lang->line("seguridad_usr_etiqueta_usr"); ?>: </td> <td><?php echo $usuario->c_usuario?></td>
    <tr><td><?php echo $this->lang->line("seguridad_usr_etiqueta_correo"); ?>: </td> <td><?php echo $usuario->c_correo?></td>
    <tr><td><?php echo $this->lang->line("seguridad_usr_etiqueta_activo"); ?>: </td> <td><?php echo ($usuario->c_activo == 1 ? "Si" : "No"); ?></td></tr
</table>
  &nbsp;  &nbsp;
<h4><?php echo $this->lang->line("seguridad_usr_etiqueta_titulo_grupos"); ?>:</h4>
<table width="100%">
        <?php foreach($usuario->grupos as $grupo){ ?>
            <tr><td><?php echo $grupo->c_grupo ?></td></tr>            
        <?php }?>
</table>
&nbsp;  &nbsp;

<table style="font-family: Arial;" align="center" width="100%">
    <tr>
      <td width="175px" style="font-weight: bold;"><?php echo $this->lang->line("usuario_etiqueta_motivo_inhabilitar_usuario")?>:</td>
      <!--td><textarea name="motivo" rows="10"><?php //echo set_value("motivo",$motivo)?></textarea></td-->
      <td>
          <select name="motivo">
              <option value="0" selected><?php echo $this->lang->line("usuario_etiqueta_seleccionar_causa_inhabilitacion")?></option>
             <?php $i=1; foreach($motivos as $motivo):?>
                 <option value="<?php echo $motivo->cpk_motivo_cancelacion;?>"><?php echo $this->lang->line("motivo_cancelacion_".$motivo->cpk_motivo_cancelacion);?></option>
             <?php $i++; endforeach;?>
          </select>*
      </td>
      <td><?php echo form_error('motivo'); ?></td>
    </tr>
    <tr><td>&nbsp;</td> </tr>
              <tr><td>
                    <input type="hidden" name="c_usuario" value="<?php echo $c_usuario;?>">
                    <input type="hidden" name="start" value="<?php echo $start;?>">
                    <input type="submit" id="ingresar" value="Desactivar" >
                </td></tr>
</table>
</form>
<br>
<?php echo anchor("usuario/", "<< ".$this->lang->line("volver")) ?>