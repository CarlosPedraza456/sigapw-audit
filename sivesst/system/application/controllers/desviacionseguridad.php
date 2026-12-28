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
class Desviacionseguridad extends Controller {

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
    
         
        $titulo['titulo_form'] = "Desviaciones de Seguridad";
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
        
        $t_desviacionDAO=Doctrine_Query::create()
            ->from("TDesviacionSeguridad d")
            ->orderBy("d.c_nombre_desviacion")
            ->limit($this->limit)
            ->offset($start)
            ->execute();
        
        $links=array(
                "agregar"=>"desviacionseguridad/cargar_form",
                "eliminar"=>"desviacionseguridad/eliminar",
                "modificar"=>"desviacionseguridad/cargar_form",
                "publicar"=>"desviacionseguridad/cambiar_estado"
            );
        
        $this->load->library('pagination');
        $config['base_url'] = site_url("desviacionseguridad/listar/");
        $config['total_rows'] = sizeof(Doctrine::getTable("TDesviacionSeguridad")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        try {
            $this->contenido .=  $this->admingenerator->generaradmin($t_desviacionDAO, "cpk_desviacion", array("c_nombre_desviacion","c_descripcion"),
                                                "Listado de Desviaciones de Seguridad", $links, "c_activo", array("Nombre", "Descripcion"), "h3", true);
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
                $t_desviacionDAO = Doctrine::getTable("TDesviacionSeguridad");
                $t_desviacion = $t_desviacionDAO->find($id);
            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
                $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                exit();
            }
        } else {
            $t_desviacion = new TDesviacionSeguridad();
            $t_desviacion->c_nombre_desviacion = "";
            $t_desviacion->c_descripcion = "";
            $t_desviacion->c_activo = "";
        }
        $datos['desviacion'] = $t_desviacion;
         if ($error != "") {
            $this->contenido .= $error;
        }
        $this->contenido .= $this->load->view('desviacion_seguridad/desviacionseguridad_form', $datos, true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        
    }

    function agregar() {
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules('nombre', "Nombre", 'required|alfa_numerico_no_comillas|callback__verificarDesviacionRegistrada');
        $this->form_validation->set_rules('descripcion', "Descripcion", 'required|alfa_numerico_no_comillas');

        //validando agente ya registrado
        $this->form_validation->set_message('_verificarDesviacionRegistrada', "La Desviacion ya fue registrada con el mismo nombre.");
        
        if ($this->form_validation->run() == FALSE) {
            $this->cargar_form();
        } else {
            $nombre = $this->input->post('nombre');
            $descripcion = $this->input->post('descripcion');
            $id = $this->input->post('id');
            $activar= $this->input->post('activo');

            if ($id == 0) {
                $new_desviacion = new TDesviacionSeguridad();
                $sqlanterior = NULL;
            } else {
                $desviacionDAO = Doctrine::getTable("TDesviacionSeguridad");
                $new_desviacion= $desviacionDAO->find($id);
                $sqlanterior = $new_desviacion->exportTo('yml');
            }
            $new_desviacion->c_nombre_desviacion = $nombre;
            $new_desviacion->c_descripcion = $descripcion;
            $new_desviacion->c_activo = ($activar == "" ? false : true);
            
            try {
                $new_desviacion->save();
                
                $sqlactual = $new_desviacion->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_desviacion_seguridad", $new_desviacion->cpk_desviacion, "cpk_desviacion", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_desviacion_seguridad Id_Nro = $new_desviacion->cpk_desviacion, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                    return;
                }                  
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "desviacionseguridad";
                $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');
                $mensaje['mensaje_exito'] = "El Registro se ha realizado satisfactoriamente.";
                $this->contenido .= $this->load->view("mensajes/mensaje_exitos", $mensaje, true);

                //registrando auditoria
                //$this->load->library("auditoria");
                //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Registrar Tipos de Ordenes", "TTipoOrden", $new_tipo_orden->cpk_tipo_orden);

                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
            } catch (Doctrine_Exception $e)
            {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_insertado')."<br>".$e->getMessage();
                $this->contenido .= $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->cargar_form($id, $this->contenido);
            }
         
        }
    }

    
    // funcion que verifica si este usuario ya ha sido registrado
    function _verificarDesviacionRegistrada($nombre)
    {
        $t_desviacionDAO = Doctrine::getTable("TDesviacionSeguridad");
        $registrado = $t_desviacionDAO->obtener_desviacion_x_nombre($nombre);

        if ($registrado != ""){
            return false;
        }else{
            return true;
        }

    }   
    
    
    function eliminar($id) {
        
        $t_desviacionDAO = Doctrine::getTable("TDesviacionSeguridad");
        $registrado = $t_desviacionDAO->verificar_desviacion_enuso($id);
        
        if ($registrado != ""){
            //echo "verdad";
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "La Desviacion no se puede eliminar ya que esta relacionada a un accidente."."<br>";
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        }else{
            //echo "falso";        
            try {
                $t_desviacion = $t_desviacionDAO->find($id);
                $t_desviacion->delete();

                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_desviacion_seguridad", $t_desviacion->cpk_desviacion, "cpk_desviacion", $t_desviacion->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_desviacion_seguridad Id_Nro = $t_desviacion->cpk_desviacion no se registro."."<br>".$auditoria;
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
            $t_desviacionDAO = Doctrine::getTable("TDesviacionSeguridad");
            $t_desviacion = $t_desviacionDAO->find($id);
            $sqlanterior = $t_desviacion->exportTo('yml');
            $t_desviacion->c_activo = "";
            $t_desviacion->c_activo = $estado;
            $t_desviacion->save();

            $sqlactual = $t_desviacion->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_desviacion_seguridad", $t_desviacion->cpk_desviacion, "cpk_desviacion", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_desviacion_seguridad Id_Nro = $t_desviacion->cpk_desviacion, no se registro."."<br>".$auditoria;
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
