<?php
/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of funcion
 *
 * @author yesenia
 * ESTE MODULO ES DE DISCAPACIDAD -  * HAY QUE ACOMODAR Y QUITAR EL INCAPACIDAD
 */
class Incapacidad extends Controller {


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
        
         
        $titulo['titulo_form'] = "Discapacidades";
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
        
        $t_incapacidadDAO=Doctrine_Query::create()
            ->from("TIncapacidad i")
            ->orderBy("i.c_nombre_incapacidad")
            ->limit($this->limit)
            ->offset($start)
            ->execute();  
        
        $links=array(
                "agregar"=>"incapacidad/cargar_form",
                "eliminar"=>"incapacidad/eliminar",
                "modificar"=>"incapacidad/cargar_form",
                "publicar"=>"incapacidad/cambiar_estado"
        );
        
        $this->load->library('pagination');
        $config['base_url'] = site_url("incapacidad/listar/");
        $config['total_rows'] = sizeof(Doctrine::getTable("TIncapacidad")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        
        try {
            $this->contenido .=  $this->admingenerator->generaradmin($t_incapacidadDAO, "cpk_incapacidad", array("c_nombre_incapacidad","c_descripcion"),
                                                "Listado de Discapacidades", $links, "c_activo", array("Nombre", "Descripcion"), "h3", true);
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
                $t_incapacidadDAO = Doctrine::getTable("TIncapacidad");
                $t_incapacidad = $t_incapacidadDAO->find($id);
            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
                $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                exit();
            }
        } else {
            $t_incapacidad = new TIncapacidad();
            $t_incapacidad->c_nombre_incapacidad = "";
            $t_incapacidad->c_descripcion = "";
            $t_incapacidad->c_activo = "";
        }
        $datos['incapacidad'] = $t_incapacidad;
         if ($error != "") {
            $this->contenido .= $error;
        }
        $this->contenido .= $this->load->view('incapacidad/incapacidad_form', $datos, true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        
    }

    function agregar() {
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules('nombre', "Nombre", 'required|alfa_numerico_no_comillas|callback__verificarIncapacidadRegistrado');
        $this->form_validation->set_rules('descripcion', "Descripcion", 'required|alfa_numerico_no_comillas');

        //validando agente ya registrado
        $this->form_validation->set_message('_verificarIncapacidadRegistrado', "La Discapacidad ya fue registrada con el mismo nombre.");
        
        if ($this->form_validation->run() == FALSE) {
            $this->cargar_form();
        } else {
            $nombre = $this->input->post('nombre');
            $descripcion = $this->input->post('descripcion');
            $id = $this->input->post('id');
            $activar= $this->input->post('activo');

            if ($id == 0) {
                $new_incapacidad = new TIncapacidad();
                $sqlanterior = NULL;
            } else {
                $incapacidadDAO = Doctrine::getTable("TIncapacidad");
                $new_incapacidad= $incapacidadDAO->find($id);
                $sqlanterior = $new_incapacidad->exportTo('yml');
            }
            
            $new_incapacidad->c_nombre_incapacidad = $nombre;
            $new_incapacidad->c_descripcion = $descripcion;
            $new_incapacidad->c_activo = ($activar == "" ? false : true);
            
            try {
                $new_incapacidad->save();
                
                $sqlactual = $new_incapacidad->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_incapacidad", $new_incapacidad->cpk_incapacidad, "cpk_incapacidad", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_incapacidad Id_Nro = $new_incapacidad->cpk_incapacidad, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                    return;
                }                  
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "incapacidad";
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
                $this->contenido .= $this->load->view("mensajes/mensaje_errores", $mensaje, true).$e->getMessage();
                $this->cargar_form($id, $this->contenido);
            }
         
        }
    }

    
    // funcion que verifica si este usuario ya ha sido registrado
    function _verificarIncapacidadRegistrado($nombre)
    {
        $t_incapacidadDAO = Doctrine::getTable("TIncapacidad");
        $registrado = $t_incapacidadDAO->obtener_incapacidad_x_nombre($nombre);

        if ($registrado != ""){
            return false;
        }else{
            return true;
        }

    }   
  
    
    function eliminar($id) {
        
        $t_incapacidadDAO = Doctrine::getTable("TIncapacidad");
        $registrado1 = $t_incapacidadDAO->verificar_incapacidad_enuso_eventoaccidente($id);
        $registrado2 = $t_incapacidadDAO->verificar_incapacidad_enuso_eventoenfermedad($id);
            
        if (($registrado1 != "") or ($registrado2 != "")){
            //echo "verdad";
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "La discapacidad no se puede eliminar ya que esta relacionado a un accidente o enfermedad."."<br>";
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        }else{
            //echo "falso";
            try {
                $t_incapacidad = $t_incapacidadDAO->find($id);
                $t_incapacidad->delete();

                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_incapacidad", $t_incapacidad->cpk_incapacidad, "cpk_incapacidad", $t_incapacidad->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_incapacidad Id_Nro = $t_incapacidad->cpk_incapacidad no se registro."."<br>".$auditoria;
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
            $t_incapacidadDAO = Doctrine::getTable("TIncapacidad");
            $t_incapacidad = $t_incapacidadDAO->find($id);
            $sqlanterior = $t_incapacidad->exportTo('yml');
            $t_incapacidad->c_activo = "";
            $t_incapacidad->c_activo = $estado;
            $t_incapacidad->save();

            $sqlactual = $t_incapacidad->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_incapacidad", $t_incapacidad->cpk_incapacidad, "cpk_incapacidad", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_incapacidad Id_Nro = $t_incapacidad->cpk_incapacidad, no se registro."."<br>".$auditoria;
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
