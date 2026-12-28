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

class Tipoevento extends Controller {


    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $control; // nro del menu
    var $contenido;
    var $aplicacion;

    public function __construct() {
        parent::__construct();

	$this->contenido = "";
        $this->control = 2;
        $this->load->library("plantilla");
        $this->load->library('form_validation');                
        $this->lang->load('es','es');
        
        /* tomar el usuario de la sesion */
	if ($this->session->userdata('usuario')) {
            $this->usuario = unserialize($this->session->userdata('usuario'));
        }
        
        $titulo['titulo_form'] = "Tipos de Evento en Accidentes";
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
    
    function listar($start=0){
        
        $t_eventoDAO=Doctrine_Query::create()
            ->from("TTipoEvento e")
            ->orderBy("e.c_nombre_tipo_evento")
            ->limit($this->limit)
            ->offset($start)
            ->execute();
        
        $links=array(
                "agregar"=>"tipoevento/cargar_form",
                "eliminar"=>"tipoevento/eliminar",
                "modificar"=>"tipoevento/cargar_form",
                "publicar"=>"tipoevento/cambiar_estado"
            );
        
        $this->load->library('pagination');
        $config['base_url'] = site_url("tipoevento/listar/");
        $config['total_rows'] = sizeof(Doctrine::getTable("TTipoEvento")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        try {
            $this->contenido .=  $this->admingenerator->generaradmin($t_eventoDAO, "cpk_tipo_evento", array("c_nombre_tipo_evento","c_descripcion"),
                                                "Listado de Tipos de Eventos", $links, "c_activo", array("Nombre", "Descripcion"), "h3", true);
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
        }

        $this->contenido.= $this->pagination->create_links();
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        
    }
    
    
    function cargar_form($id = "", $error=""){
        if ($id != "") {
            try {
                $t_eventoDAO = Doctrine::getTable("TTipoEvento");
                $t_evento = $t_eventoDAO->find($id);
            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
                $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                exit();
            }
        } else {
            $t_evento = new TTipoEvento();
            $t_evento->c_nombre_tipo_evento = "";
            $t_evento->c_descripcion = "";
            $t_evento->c_activo = "";
        }
        $datos['evento'] = $t_evento;
         if ($error != "") {
            $this->contenido .= $error;
        }
        $this->contenido .= $this->load->view('tipo_evento/tipoevento_form', $datos, true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        
    }

    function agregar() {
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules('nombre', "Nombre", 'required|alfa_numerico_no_comillas|callback__verificarTipoEventoRegistrado');
        $this->form_validation->set_rules('descripcion', "Descripcion", 'required|alfa_numerico_no_comillas');

        //validando tipo evento ya registrado
        $this->form_validation->set_message('_verificarTipoEventoRegistrado', "El Tipo Evento ya fue registrado con el mismo nombre.");
        
        if ($this->form_validation->run() == FALSE) {
            //echo "entro";
            $this->cargar_form();
        } else {
            $nombre = $this->input->post('nombre');
            $descripcion = $this->input->post('descripcion');
            $id = $this->input->post('id');
            $activar= $this->input->post('activo');

            if ($id == 0) {
                $new_evento = new TTipoEvento();
                $sqlanterior = NULL;
            } else {
                $eventoDAO = Doctrine::getTable("TTipoEvento");
                $new_evento= $eventoDAO->find($id);
                $sqlanterior = $new_evento->exportTo('yml');
            }
            $new_evento->c_nombre_tipo_evento = $nombre;
            $new_evento->c_descripcion = $descripcion;
            $new_evento->c_activo = ($activar == "" ? false : true);
            try {
                $new_evento->save();
                
                $sqlactual = $new_evento->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_tipo_evento", $new_evento->cpk_tipo_evento, "cpk_tipo_evento", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_tipo_evento Id_Nro = $new_evento->cpk_tipo_evento, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                    return;
                }                  
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "tipoevento";
                $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');
                $mensaje['mensaje_exito'] = "El Registro se ha realizado satisfactoriamente.";
                $this->contenido .= $this->load->view("mensajes/mensaje_exitos", $mensaje, true);

                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                
            } catch (Doctrine_Exception $e)
            {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_insertado')."<br>".$e->getMessage();
                $this->contenido .= $this->load->view("mensajes/mensaje_errores", $mensaje, true).$e->getMessage();
                $this->cargar_form($id, $this->contenido);
            }
         
        }
    }

    
    // funcion que verifica si este tipo evento ya ha sido registrado
    function _verificarTipoEventoRegistrado($nombre)
    {
        $t_eventoDAO = Doctrine::getTable("TTipoEvento");
        $registrado = $t_eventoDAO->obtener_evento_x_nombre($nombre);

        if ($registrado != ""){
            return false;
        }else{
            return true;
        }

    }  
    
    function eliminar($id) {
        
        $t_eventoDAO = Doctrine::getTable("TTipoEvento");
        $registrado = $t_eventoDAO->verificar_evento_enuso($id);
            
        if ($registrado != ""){
            //echo "verdad";
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "El Tipo de Evento no se puede eliminar ya que esta relacionado a un accidente."."<br>";
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        }else{
            //echo "falso";
            try {
                $t_evento = $t_eventoDAO->find($id);
                $t_evento->delete();

                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_tipo_evento", $t_evento->cpk_tipo_evento, "cpk_tipo_evento", $t_evento->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_tipo_evento Id_Nro = $t_evento->cpk_tipo_evento no se registro."."<br>".$auditoria;
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                                    return;
                }                  

            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->getMessage();
                $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
            }
            $this->index();
        }
    }

    function cambiar_estado($id, $estado) {
        try {
            $t_eventoDAO = Doctrine::getTable("TTipoEvento");
            $t_evento = $t_eventoDAO->find($id);
            $sqlanterior = $t_evento->exportTo('yml');
            $t_evento->c_activo = "";
            $t_evento->c_activo = $estado;
            $t_evento->save();

            $sqlactual = $t_evento->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_tipo_evento", $t_evento->cpk_tipo_evento, "cpk_tipo_evento", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_tipo_evento Id_Nro = $t_evento->cpk_tipo_evento, no se registro."."<br>".$auditoria;
               $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
               $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
               return;
            }                  
            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_activar')."<br>".$e->getMessage();
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        }

        $this->index();

    }
}

?>
