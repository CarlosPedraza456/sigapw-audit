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
class Agentecausal extends Controller {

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
        
        $titulo['titulo_form'] = "Agentes Causales";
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
        
        $t_agenteDAO=Doctrine_Query::create()
            ->from("TAgenteCausal ac")
            ->orderBy("ac.c_nombre_agente")
            ->limit($this->limit)
            ->offset($start)
            ->execute();
        
        $links=array(
                "agregar"=>"agentecausal/cargar_form",
                "eliminar"=>"agentecausal/eliminar",
                "modificar"=>"agentecausal/cargar_form",
                "publicar"=>"agentecausal/cambiar_estado"
            );
        
        $this->load->library('pagination');
        $config['base_url'] = site_url("agentecausal/listar/");
        $config['total_rows'] = sizeof(Doctrine::getTable("TAgenteCausal")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        
        try {
            $this->contenido .= $this->admingenerator->generaradmin($t_agenteDAO, "cpk_agente", array("c_nombre_agente","c_descripcion"),
                                                "Listado de Agentes Causales", $links, "c_activo", array("Nombre", "Descripcion"), "h3", true);
           
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
            $this->contenido .= $this->load->view("mensajes/mensaje_errores", $mensaje, true);
        }        
        
        $this->contenido.= $this->pagination->create_links();
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
    }
    
    
    function cargar_form($id = "", $error=""){
        if ($id != "") {
            try {
                $t_agenteDAO = Doctrine::getTable("TAgenteCausal");
                $t_agente = $t_agenteDAO->find($id);
            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado');
                $this->contenido .= $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                exit();
            }
        } else {
            $t_agente = new TAgenteCausal();
            $t_agente->c_nombre_agente = "";
            $t_agente->c_descripcion = "";
            $t_agente->c_activo = "";
        }
        $datos['agente'] = $t_agente;
         if ($error != "") {
            $this->contenido .= $error;
        }
        $this->contenido .= $this->load->view('agente_causal/agentecausal_form', $datos, true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        
    }

    function agregar() {
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules('nombre', "Nombre", 'required|alfa_numerico_no_comillas|callback__verificarAgenteRegistrado');
        $this->form_validation->set_rules('descripcion', "Descripcion", 'required|alfa_numerico_no_comillas');

        //validando agente ya registrado
        $this->form_validation->set_message('_verificarAgenteRegistrado', "El Agente Causal ya fue registrado con el mismo nombre.");
        
        if ($this->form_validation->run() == FALSE) {
            $this->cargar_form();
        } else {
            $nombre = $this->input->post('nombre');
            $descripcion = $this->input->post('descripcion');
            $id = $this->input->post('id');
            $activar= $this->input->post('activo');

            if ($id == 0) {
                $new_agente = new TAgenteCausal();
                $sqlanterior = NULL;
            } else {
                $agenteDAO = Doctrine::getTable("TAgenteCausal");
                $new_agente = $agenteDAO->find($id);
                $sqlanterior = $new_agente->exportTo('yml');
            }
            $new_agente->c_nombre_agente = $nombre;
            $new_agente->c_descripcion = $descripcion;
            $new_agente->c_activo = ($activar == "" ? false : true);
            try {
                $new_agente->save();
                
                $sqlactual = $new_agente->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_agente_causal", $new_agente->cpk_agente, "cpk_agente", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_agente_causal Id_Nro = $new_agente->cpk_agente, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                    return;
                }                  

                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "agentecausal";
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

    // funcion que verifica si este agente ya ha sido registrado
    function _verificarAgenteRegistrado($nombre)
    {
        $t_agenteDAO = Doctrine::getTable("TAgenteCausal");
        $registrado = $t_agenteDAO->obtener_agente_x_nombre($nombre);

        if ($registrado != ""){
            return false;
        }else{
            return true;
        }

    }   
    

            
    
    
    function eliminar($id) {
        
        $t_agenteDAO = Doctrine::getTable("TAgenteCausal");
        $registrado = $t_agenteDAO->verificar_agente_enuso($id);
            
        if ($registrado != ""){
            //echo "verdad";
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "El Agente Causal no se puede eliminar ya que esta relacionado a un accidente."."<br>";
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        }else{
            //echo "falso";
            try {
                $t_agente = $t_agenteDAO->find($id);
                $t_agente->delete();

                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_agente_causal", $t_agente->cpk_agente, "cpk_agente", $t_agente->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_agente_causal Id_Nro = $t_agente->cpk_agente no se registro."."<br>".$auditoria;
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
            $t_agenteDAO = Doctrine::getTable("TAgenteCausal");
            $t_agente = $t_agenteDAO->find($id);
            $sqlanterior = $t_agente->exportTo('yml');
            $t_agente->c_activo = "";
            $t_agente->c_activo = $estado;
            $t_agente->save();

            $sqlactual = $t_agente->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_agente_causal", $t_agente->cpk_agente, "cpk_agente", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_agente_causal Id_Nro = $t_agente->cpk_agente, no se registro."."<br>".$auditoria;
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
