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
class Aplicacion extends Controller {

    var $usuario; // para saber el usuario logueado y a que tiene acceso
    var $contenido;
    var $control;   
    var $aplicacion;    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion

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
         
        $titulo['titulo_form'] = "Aplicaciones Web del SIGAPW";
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
     
        $q = Doctrine_Query :: create();
        $q->from("TAplicacion a");
        $q->orderBy("a.c_activo desc, a.c_nombre_aplicacion asc");
        $aplicaciones_todos = $q->execute()->count();
        $q->limit($this->limit)->offset($start);
        $t_aplicacionDAO = $q->execute();                
        
        $this->load->library('pagination');
        $config['base_url'] = site_url("aplicacion/listar/");
        $config['total_rows'] = $aplicaciones_todos;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        $links=array(
                "agregar"=>"aplicacion/cargar_form/".$start,
                /*"eliminar"=>"aplicacion/eliminar/".$start,*/
                "modificar"=>"aplicacion/cargar_form/".$start,
                "publicar"=>"aplicacion/cambiar_estado/".$start
            );
        try {
            
            $this->contenido .=  $this->admingenerator->generaradmin($t_aplicacionDAO, "cpk_aplicacion", array("c_nombre_aplicacion","c_descripcion_aplicacion"),
                                                "Listado de Aplicaciones", $links, "c_activo", array("Nombre", "Descripcion"), "h3", true);
           
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
        }
        
        $this->contenido .= $this->pagination->create_links();           
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
    }
    
    function cargar_form($start=0,$id = "", $error=""){
        
        if ($id != "") {
            try {
                $t_aplicacionDAO = Doctrine::getTable("TAplicacion");
                $t_aplicacion = $t_aplicacionDAO->find($id);
            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
                $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
                exit();
            }
        } else {
            $t_aplicacion = new TAplicacion();
            $t_aplicacion->c_nombre_aplicacion = "";
            $t_aplicacion->c_descripcion_aplicacion = "";
            $t_aplicacion->c_activo = "";
        }
        $datos['nombre'] = $t_aplicacion->c_nombre_aplicacion;
        $datos['descripcion'] = $t_aplicacion->c_descripcion_aplicacion;
        $datos['activo'] = 1;
        $datos['id'] = $t_aplicacion->cpk_aplicacion;
        $datos["start"]=$start;
        
        if ($error != "") {
            $this->contenido .= $error;
        }
        $this->contenido .= $this->load->view('seguridad/aplicacion_formulario', $datos, true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
        
    }

    function agregar() {
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules('nombre', "Nombre", 'required');
        $this->form_validation->set_rules('descripcion', "Descripcion", 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->cargar_form();
        } else {
            $nombre = $this->input->post('nombre');
            $descripcion = $this->input->post('descripcion');
            $id = $this->input->post('id');
            $activar= $this->input->post('activo');
            $start=$this->input->post("start");

            if ($id == 0) {
                $new_aplicacion = new TAplicacion();
                $sqlanterior = NULL;
            } else {
                $aplicacionDAO = Doctrine::getTable("TAplicacion");
                $new_aplicacion= $aplicacionDAO->find($id);
                $sqlanterior = $new_aplicacion->exportTo('yml');
            }
            $new_aplicacion->c_nombre_aplicacion = $nombre;
            $new_aplicacion->c_descripcion_aplicacion = $descripcion;
            $new_aplicacion->c_activo = $activar?1:0;
            
            try {
                $new_aplicacion->save();                
                $sqlactual = $new_aplicacion->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 7, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_aplicacion", $new_aplicacion->cpk_aplicacion, "cpk_aplicacion", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_aplicacion Id_Nro = $new_aplicacion->cpk_aplicacion, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
                    return;
                }                  

                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "aplicacion/listar/".$start;
                $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');
                $mensaje['mensaje_exito'] = "El Registro se ha realizado satisfactoriamente.";
                $this->contenido .= $this->load->view("mensajes/mensaje_exitos", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
                
            } catch (Doctrine_Exception $e){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_insertado')."<br>".$e->getMessage();
                $this->contenido .= $this->load->view("mensajes/mensaje_errores", $mensaje, true).$e->getMessage();
                //$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
                $this->cargar_form($start, $id, $this->contenido);
            }
         
        }
    }

    /* los tipos de ordenes no se pueden eliminar - funcionalidad desactivada por ahora
    function eliminar($id) {
        try {
            $tipo_ordenDAO = Doctrine::getTable("TTipoOrden");
            $t_oden = $tipo_ordenDAO->find($id);
            $t_oden->delete();
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar');
            $contenido =   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla(3, $contenido, $this->plantilla->crearmenu(10), true);
        }
        $this->index();
    }*/

    function cambiar_estado($start, $id, $estado) {
        
        try {
            $t_aplicacionDAO = Doctrine::getTable("TAplicacion");
            $t_aplicacion = $t_aplicacionDAO->find($id);
            $sqlanterior = $t_aplicacion->exportTo('yml');
            $t_aplicacion->c_activo = "";
            $t_aplicacion->c_activo = $estado;
            $t_aplicacion->save();

            $sqlactual = $t_aplicacion->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 7, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_aplicacion", $new_aplicacion->cpk_aplicacion, "cpk_aplicacion", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_aplicacion Id_Nro = $new_aplicacion->cpk_aplicacion, no se registro."."<br>".$auditoria;
               $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
               $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
               return;
            }                  

        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_activar')."<br>".$e->getMessage();
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
        }
        
        $this->listar($start);

    }
    
}

?>
