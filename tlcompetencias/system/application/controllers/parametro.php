<?php
/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of funcion
 *
 * @author yesenia
 */
class Parametro extends Controller{
    //put your code here

    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $control; // nro del menu
    var $contenido;
    var $aplicacion;
    

    function Parametro() {
        parent::Controller();

	$this->contenido = "";
        $this->control = 2;
        $this->load->library("plantilla");
        $this->load->library('form_validation');                
        $this->lang->load('es','es');
        
        /* tomar el usuario de la sesion */
	if ($this->session->userdata('usuario')) {
            $this->usuario = unserialize($this->session->userdata('usuario'));
        }        
        
        $titulo['titulo_form'] = "Parametros de Configuracion";
	$this->contenido = $this->load->view("titulo_basic_form", $titulo, true);
        
        /* Para el id de la aplicacion */        
        $this->aplicacion = $this->session->userdata('aplicacion');  
        
        $this->params=new TParametroConfiguracion();
        $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
        $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");        
    
        $this->load->library("auditoria");        
        
    }

    function index() {
        $this->listar();
    }

    function listar($start=0) {
        
        $q = Doctrine_Query::create();
        $q->from("TParametroConfiguracion p");
        $q->where("p.cfkn_aplicacion=?", $this->aplicacion);
        $q->orderBy("p.c_nombre asc");
        $total = $q->execute()->count();
        $q->limit($this->limit)->offset($start);
        $parametros = $q->execute();
        
        $links=array(
            "agregar"=>"parametro/agregar/".$start,
            "eliminar"=>"parametro/eliminar/".$start,
            "modificar"=>"parametro/modificar/".$start,
            "detalles"=>"parametro/detalles/".$start,
            "publicar"=>"parametro/cambiar_estado/".$start
        );

        $this->load->library('pagination');
        $config['base_url'] = site_url("parametro/listar/");
        $config['total_rows'] = $total;
        //$config['total_rows'] = sizeof(Doctrine::getTable("TParametroConfiguracion")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        //$config['uri_segment'] = 9;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        try {
            $this->contenido.= $this->admingenerator->generaradmin($parametros, "cpk_parametro_configuracion",
				array("c_nombre","c_descripcion","c_tipo_valor"), "Listado de Parametros de Configuracion", $links, "c_activo", array("Parametro","Descripcion","Tipo Valor"), "h3", true);
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        
        $this->contenido.=$this->pagination->create_links();
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);
    }


    function agregar($start=0) {

        $informacion=array(
            "c_nombre"=>"",
            "c_descripcion" => "",
            "c_tipo_valor" => "",
            "c_valor_numerico" => 0,
            "c_valor_alfa" => "",
            "c_valor_min" => 0,
            "c_valor_max" => 0,
            "c_activo" => 1,
            "cpk_parametro_config" => 0,
            "start" => 0
        );

        $this->contenido.= $this->load->view("seguridad/parametro_formulario",$informacion,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);
    }

    function guardar() {

        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("c_descripcion", "lang:seguridad_parametro_etiqueta_descripcion", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("c_nombre", "Nombre", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("c_tipo_valor", "lang:seguridad_parametro_etiqueta_tipovalor", "required");
        $this->form_validation->set_rules("c_valor_numerico", "lang:seguridad_parametro_etiqueta_valornumerico", "numeric");
        $this->form_validation->set_rules("c_valor_alfa", "lang:seguridad_parametro_etiqueta_valoralfabetico", "alfa_numerico_no_comillas");
        $this->form_validation->set_rules("c_valor_min", "lang:seguridad_parametro_etiqueta_valormin", "numeric");
        $this->form_validation->set_rules("c_valor_numerico", "lang:seguridad_parametro_etiqueta_valormax", "numeric");
        //$this->form_validation->set_rules("c_activo", "Activo", "required");

        $id=$this->input->post("id");
        if($this->form_validation->run()) {

            $c_nombre=$this->input->post("c_nombre");
            $c_descripcion=$this->input->post("c_descripcion");
            $c_tipo_valor=$this->input->post("c_tipo_valor");
            $c_valor_numerico=$this->input->post("c_valor_numerico");
            $c_valor_alfa=$this->input->post("c_valor_alfa");
            $c_valor_min=$this->input->post("c_valor_min");
            $c_valor_max=$this->input->post("c_valor_max");
            $c_activo=$this->input->post("c_activo")?1:0;
            $start=$this->input->post("start");
            

            if($id==0) {
                $parametro=new TParametroConfiguracion();
                $sqlanterior = NULL;
            }else {
                try {
                    $parametroDAO=Doctrine::getTable("TParametroConfiguracion");
                    $parametro=$parametroDAO->find($id);
                    $sqlanterior = $parametro->exportTo('yml');
                } catch (Doctrine_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);
                    exit();
                }

            }
            
            $parametro->c_descripcion=$c_descripcion;
            $parametro->c_nombre=$c_nombre;
            $parametro->c_fecha_registro = date("Y-m-d H:i:s");
            $parametro->c_tipo_valor=$c_tipo_valor;
            $parametro->c_valor_numerico=$c_valor_numerico;
            $parametro->c_valor_alfa=$c_valor_alfa;
            $parametro->c_valor_minimo=$c_valor_min;
            $parametro->c_valor_maximo=$c_valor_max;
            //$parametro->cfkn_pais=$c_cfkn_pais;
            $parametro->cfkn_aplicacion = $this->aplicacion;
            $parametro->c_activo=$c_activo;
            
            try {
               $parametro->save();
               
                $sqlactual = $parametro->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_parametro_configuracion", $parametro->cpk_parametro_configuracion, "cpk_parametro_configuracion", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_parametro_configuracion Id_Nro = $parametro->cpk_parametro_configuracion, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);
                    return;
                }                  

               
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);
                exit();
            }

            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
            $mensaje['ir_a'] = "parametro/listar";
            $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');
            
            //$this->load->library("auditoria");

            if($id==0) {
                $mensaje['mensaje_exito'] = "Registro insertado satisfactoriamente";
                //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Insertar Parametro de Configuracion", "TParametroConfig", $parametro->cpk_parametro_config);
            }else {
                $mensaje['mensaje_exito'] = "Registro modificado satisfactoriamente";
                //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Modificar Parametro de Configuracion", "TParametroConfig", $parametro->cpk_parametro_config);
            }
                        
            $this->contenido.= $this->load->view("mensajes/mensaje_exitos", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);

        }else {
            if($id==0) {
                $this->agregar($start);
            }else{
                $this->modificar($start,$id);
            }
        }
    }
    
    
    function eliminar($start=0,$id) {
        
            $parametroDAO=Doctrine::getTable("TParametroConfiguracion");
            $parametro=$parametroDAO->find($id);
                
            try {
                $parametro->delete();
                
                $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_parametro_configuracion", $parametro->cpk_parametro_configuracion, "cpk_parametro_configuracion", $parametro->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_parametro_configuracion Id_Nro = $parametro->cpk_parametro_configuracion, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);
                    return;
                }                  
                
            } catch (Doctrine_Exception $e ) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->errorMessage();
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);
                return;
            }
            
        $this->listar();            
    }
    
    
    function modificar($start=0,$id) {
      try {
        $parametroDAO=Doctrine::getTable("TParametroConfiguracion");
        $parametro=$parametroDAO->find($id);

      } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);
            exit();
      }

        $informacion=array(
            "c_descripcion" => $parametro->c_descripcion,
            "c_tipo_valor" => $parametro->c_tipo_valor,
            "c_valor_numerico" => $parametro->c_valor_numerico,
            "c_valor_alfa" => $parametro->c_valor_alfa,
            "c_valor_min" => $parametro->c_valor_minimo,
            "c_valor_max" => $parametro->c_valor_maximo,
            "c_activo" => $parametro->c_activo,
            "c_nombre"=> $parametro->c_nombre,
            "id" => $parametro->cpk_parametro_configuracion
        );

        $this->contenido.= $this->load->view("seguridad/parametro_formulario", $informacion,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);

    }

    function detalles($start=0,$id) {
        try {
            $parametroDAO=Doctrine::getTable("TParametroConfiguracion");
            $parametro=$parametroDAO->find($id);
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->errorMessage();
            $contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        $informacion["parametro"]=$parametro;
        $this->contenido.= $this->load->view("seguridad/detalle_parametro", $informacion,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);
    }

    function cambiar_estado($id, $estado) {
        
        try {
            $parametroDAO = Doctrine::getTable("TParametroConfig");
            $parametro = $parametroDAO->find($id);
            $sqlanterior = $t_menu->exportTo('yml');
            $parametro->c_activo = "";
            $parametro->c_activo = $estado;
            $parametro->save();

            $sqlactual = $parametro->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_parametro_configuracion", $parametro->cpk_parametro_configuracion, "cpk_parametro_configuracion", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_parametro_configuracion Id_Nro = $parametro->cpk_parametro_configuracion, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);
                    return;
            }                  
            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(5), true);
        }

        $this->index();

    }

}
?>
