<?php
/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of tipo_informacion
 *
 * @author yamil lanz
 */
class Tipoinformacion extends Controller {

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
        
        $titulo['titulo_form'] = "Tipo de Informacion";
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
    
    
    function listar() {
        
        $tinfoDAO = Doctrine::getTable("TTipoInformacion");
        $links=array(
                "agregar"=>"tipoinformacion/cargar_form",
                "eliminar"=>"tipoinformacion/eliminar",
                "modificar"=>"tipoinformacion/cargar_form",
                "publicar"=>"tipoinformacion/cambiar_estado"
        );
        try {
            $this->contenido = $this->contenido . $this->admingenerator->generaradmin($tinfoDAO->findAll(), "cpk_tipo_informacion", "c_nombre_tipo_informacion",
            "Listado de Tipos de Informacion", $links, "c_activo", array("Nombre"), "h2", true);
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion');
            $this->contenido = $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje, true);
        }
        
        //$this->contenido = $this->contenido . $this->pagination->create_links();           
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7),true);
        
    
    }
    
    function cargar_form($id = "", $error=""){
        if ($id != "") {
            try {
                $t_infosDAO = Doctrine::getTable("TTipoInformacion");
                $t_info = $t_infosDAO->find($id);
            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado');
                $this->contenido =   $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7),true);
               exit();
            }
        } else {
            $t_info = new TTipoInformacion();            
        }
        $datos['tinfo'] = $t_info;
        $this->contenido = "";
        if ($error != "") {
            $this->contenido = $error;
        }
        $this->contenido =   $this->contenido . $this->load->view('tipoinfo/form_tipo_info', $datos, true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7),true);
        
    }

    function agregar() {
        
        $start=$this->input->post("start");
        $id=$this->input->post("id");
        $accion=$this->input->post("accion");
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $this->form_validation->set_rules('nombre', "Nombre", 'required');

        if ($this->form_validation->run() == FALSE) {
            
            $this->cargar_form();
            
        } else {
            
            $nombre = $this->input->post('nombre');
            $id = $this->input->post('id');

            if ($id == 0) {
                
                $new_tinfo = new TTipoInformacion();
                $sqlanterior = NULL;
                
            } else {
                
                $t_infosDAO = Doctrine::getTable("TTipoInformacion");
                $new_tinfo = $t_infosDAO->find($id);
                $sqlanterior = $new_tinfo->exportTo('yml');
            }
            
            $new_tinfo->c_nombre_tipo_informacion = $nombre;
            
            try {
                $new_tinfo->save();
                $sqlactual = $new_tinfo->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_tipo_informacion", $new_tinfo->cpk_tipo_informacion, "cpk_tipo_informacion", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                   $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                   $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_tipo_informacion Id_Nro = $new_tinfo->cpk_tipo_informacion, no se registro."."<br>".$auditoria;
                   $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                   $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                   return;
                }                  
            } catch (Doctrine_Exception $e){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                exit();
            }
            
            
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
            $mensaje['ir_a'] = "tipoinformacion/listar/".$start;
            $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');
            
            if($id==0) {
                $mensaje['mensaje_exito'] = "Registro insertado satisfactoriamente";
            }else {
                $mensaje['mensaje_exito'] = "Registro modificado satisfactoriamente";
            }
            
            $this->contenido.= $this->load->view("mensajes/mensaje_exitos", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
            
        }
    }
    
    
    function eliminar($id) {
            $t_infosDAO = Doctrine::getTable("TTipoInformacion");
            $tinfo = $t_infosDAO->find($id);
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            
        try {
            $tinfo->delete();
            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_tipo_informacion", $tinfo->cpk_tipo_informacion, "cpk_tipo_informacion", $tinfo->exportTo('yml'), NULL);                            
            if ($auditoria != ""){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_tipo_informacion Id_Nro = $tinfo->cpk_tipo_informacion, no se registro."."<br>".$auditoria;
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                return;
            }                  
        } catch (Doctrine_Exception $e) {
            $conn->rollback();
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "No se elimino el tipo de informacion id=".$tinfo->cpk_tipo_informacion."<br>".$e->getMessage();
            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
            return;
        }
            $conn->commit();
            $this->index();        
    }

    function cambiar_estado($id, $estado) {
        try {
            $infoDAO = Doctrine::getTable("TTipoInformacion");
            $tinfo = $infoDAO->find($id);
            $tinfo->c_activo = "";
            $tinfo->c_activo = $estado;
            $tinfo->save();

                //registrando auditoria
                $this->load->library("auditoria");
                //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Activar/Desactivar Tipos de Informacion", "TTipoInformacion", $id);
                $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_tipo_informacion", $tinfo->cpk_tipo_informacion, "cpk_tipo_informacion", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                   $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                   $mensaje['mensaje_error'] = "La Auditoria Activar/Desactivar en t_tipo_informacion Id_Nro = $new_tinfo->cpk_tipo_informacion, no se registro."."<br>".$auditoria;
                   $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                   $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                   return;
                }
                
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar');
            $contenido = $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla(3, $contenido, $this->plantilla->crearmenu(10), true);
            return;
        }
        $this->index();                    

    }
}
?>
