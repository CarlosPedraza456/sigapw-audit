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

class Condicioninsegura extends Controller {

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

        
         
        $titulo['titulo_form'] = "Condiciones Inseguras";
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
        
        $t_condicionDAO=Doctrine_Query::create()
            ->from("TCondicionInsegura c")
            ->orderBy("c.c_nombre_condicion")
            ->limit($this->limit)
            ->offset($start)
            ->execute();
        
        $links=array(
                "agregar"=>"condicioninsegura/cargar_form",
                "eliminar"=>"condicioninsegura/eliminar",
                "modificar"=>"condicioninsegura/cargar_form",
                "publicar"=>"condicioninsegura/cambiar_estado"
            );
        
        $this->load->library('pagination');
        $config['base_url'] = site_url("condicioninsegura/listar/");
        $config['total_rows'] = sizeof(Doctrine::getTable("TCondicionInsegura")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        try {
            $this->contenido .=  $this->admingenerator->generaradmin($t_condicionDAO, "cpk_condicion", array("c_nombre_condicion","c_descripcion"),
                                                "Listado de Condiciones Inseguras", $links, "c_activo", array("Nombre", "Descripcion"), "h3", true);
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
                $t_condicionDAO = Doctrine::getTable("TCondicionInsegura");
                $t_condicion = $t_condicionDAO->find($id);
            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
                $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                exit();
            }
        } else {
            $t_condicion = new TCondicionInsegura();
            $t_condicion->c_nombre_condicion = "";
            $t_condicion->c_descripcion = "";
            $t_condicion->c_activo = "";
        }
        $datos['condicion'] = $t_condicion;
         if ($error != "") {
            $this->contenido .= $error;
        }
        $this->contenido .= $this->load->view('condicion_insegura/condicioninsegura_form', $datos, true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        
    }

    function agregar() {
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules('nombre', "Nombre", 'required|alfa_numerico_no_comillas|callback__verificarCondicionRegistrado');
        $this->form_validation->set_rules('descripcion', "Descripcion", 'required|alfa_numerico_no_comillas');

        //validando condicion ya registrado
        $this->form_validation->set_message('_verificarCondicionRegistrado', "La condicion ya fue registrado con el mismo nombre.");
        
        if ($this->form_validation->run() == FALSE) {
            $this->cargar_form();
        } else {
            $nombre = $this->input->post('nombre');
            $descripcion = $this->input->post('descripcion');
            $id = $this->input->post('id');
            $activar= $this->input->post('activo');

            if ($id == 0) {
                $new_condicion = new TCondicionInsegura();
                $sqlanterior = NULL;
            } else {
                $condicionDAO = Doctrine::getTable("TCondicionInsegura");
                $new_condicion= $condicionDAO->find($id);
                $sqlanterior = $new_condicion->exportTo('yml');
            }
            $new_condicion->c_nombre_condicion = $nombre;
            $new_condicion->c_descripcion = $descripcion;
            $new_condicion->c_activo = ($activar == "" ? false : true);
            try {
                $new_condicion->save();
                
                $sqlactual = $new_condicion->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_condicion_insegura", $new_condicion->cpk_condicion, "cpk_condicion", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_condicion_insegura Id_Nro = $new_condicion->cpk_condicion, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                    return;
                }                  
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "condicioninsegura";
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

    // funcion que verifica si esta condicion ya ha sido registrado
    function _verificarCondicionRegistrado($nombre)
    {
        $t_condicionDAO = Doctrine::getTable("TCondicionInsegura");
        $registrado = $t_condicionDAO->obtener_condicion_x_nombre($nombre);

        if ($registrado != ""){
            return false;
        }else{
            return true;
        }

    }   
    
    
    
    function eliminar($id) {
        
        $t_condicionDAO = Doctrine::getTable("TCondicionInsegura");
        $registrado = $t_condicionDAO->verificar_condicion_enuso($id);
            
        if ($registrado != ""){
            //echo "verdad";
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "La condicion no se puede eliminar ya que esta relacionado a un accidente."."<br>";
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        }else{
            //echo "falso";
            try {
                
                $t_condicion = $t_condicionDAO->find($id);
                $t_condicion->delete();

                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_condicion_insegura", $t_condicion->cpk_condicion, "cpk_condicion", $t_condicion->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_condicion_insegura Id_Nro = $t_condicion->cpk_condicion no se registro."."<br>".$auditoria;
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
            $t_condicionDAO = Doctrine::getTable("TCondicionInsegura");
            $t_condicion = $t_condicionDAO->find($id);
            $sqlanterior = $t_condicion->exportTo('yml');
            $t_condicion->c_activo = "";
            $t_condicion->c_activo = $estado;
            $t_condicion->save();

            $sqlactual = $t_condicion->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_condicion_insegura", $t_condicion->cpk_condicion, "cpk_condicion", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_condicion_insegura Id_Nro = $t_condicion->cpk_condicion, no se registro."."<br>".$auditoria;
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
