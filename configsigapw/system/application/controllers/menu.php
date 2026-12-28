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
class Menu extends Controller {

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
         
        $titulo['titulo_form'] = "Menus del Portal";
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
        $q->from("TMenu m");
        $q->innerJoin("m.TAplicacion a");
        $q->orderBy("a.cpk_aplicacion asc, m.c_nombre_menu asc");
        $menus_todos = $q->execute()->count();
        $q->limit($this->limit)->offset($start);
        $t_menuDAO = $q->execute();        
        
        $this->load->library('pagination');
        $config['base_url'] = site_url("menu/listar/");
        $config['total_rows'] = $menus_todos;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        $links=array(
                "agregar"=>"menu/cargar_form",
                /*"eliminar"=>"tipoorden/eliminar",*/
                "modificar"=>"menu/cargar_form",
                "publicar"=>"menu/cambiar_estado"
            );
        try {
            
            $this->contenido .=  $this->admingenerator->generaradmin($t_menuDAO, "cpk_menu", array("c_nombre_menu","c_descripcion_menu","cfkn_aplicacion"),
                                                "Listado de Menus", $links, "c_activo", array("Nombre", "Descripcion","Aplicacion"), "h3", true);
            //$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
           
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
        }      
        
        $this->contenido .= $this->pagination->create_links();           
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
    }
    
    function cargar_form($id = "", $error=""){
        if ($id != "") {
            try {
                $t_menuDAO = Doctrine::getTable("TMenu");
                $t_menu = $t_menuDAO->find($id);
            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
                $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                exit();
            }
        } else {
            $t_menu = new TMenu();
            $t_menu->cfkn_aplicacion = $this->aplicacion;
            $t_menu->c_nombre_menu = "";
            $t_menu->c_descripcion_menu = "";
            $t_menu->c_activo = "";
        }
        $datos['nombre'] = $t_menu->c_nombre_menu;
        $datos['descripcion'] = $t_menu->c_descripcion_menu;
        $datos['activo'] = 1;
        $datos['id'] = $t_menu->cpk_menu;
        //$this->contenido = "";
         if ($error != "") {
            $this->contenido .= $error;
        }
        $this->contenido .= $this->load->view('seguridad/menu_formulario', $datos, true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
        
    }

    function agregar() {
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules('nombre', "Nombre", 'required');
        $this->form_validation->set_rules('descripcion', "Descripcion", 'required');

        //$this->form_validation->set_message('required', 'Su mensaje personalizado aquí');
        
        if ($this->form_validation->run() == FALSE) {
            //echo "entro";
            $this->cargar_form();
        } else {
            $nombre = $this->input->post('nombre');
            $descripcion = $this->input->post('descripcion');
            $id = $this->input->post('id');
            $activar= $this->input->post('activo');

            if ($id == 0) {
                $new_menu = new TMenu();
                $sqlanterior = NULL;
            } else {
                $menuDAO = Doctrine::getTable("TMenu");
                $new_menu= $menuDAO->find($id);
                $sqlanterior = $new_menu->exportTo('yml');
            }
            $new_menu->cfkn_aplicacion = $this->aplicacion;
            $new_menu->c_nombre_menu = $nombre;
            $new_menu->c_descripcion_menu = $descripcion;
            $new_menu->c_activo = $activar?1:0;
            try {
                $new_menu->save();
                
                $sqlactual = $new_menu->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_menu", $new_menu->cpk_menu, "cpk_menu", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_menu Id_Nro = $new_menu->cpk_menu, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                    return;
                }                  

                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "menu";
                $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');
                $mensaje['mensaje_exito'] = "El Registro se ha realizado satisfactoriamente.";
                $this->contenido .= $this->load->view("mensajes/mensaje_exitos", $mensaje, true);

                //registrando auditoria
                //$this->load->library("auditoria");
                //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Registrar Tipos de Ordenes", "TTipoOrden", $new_tipo_orden->cpk_tipo_orden);

                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
            } catch (Doctrine_Exception $e)
            {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_insertado')."<br>".$e->getMessage();
                $this->contenido .= $this->load->view("mensajes/mensaje_errores", $mensaje, true).$e->getMessage();
                 //$this->plantilla->crearplantilla(3, $contenido, $this->plantilla->crearmenu(10), true);
                $this->cargar_form($id, $this->contenido);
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

    function cambiar_estado($id, $estado) {
        try {
            $t_menuDAO = Doctrine::getTable("TMenu");
            $t_menu = $t_menuDAO->find($id);
            $sqlanterior = $t_menu->exportTo('yml');
            $t_menu->c_activo = "";
            $t_menu->c_activo = $estado;
            $t_menu->save();

            $sqlactual = $t_menu->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_menu", $t_menu->cpk_menu, "cpk_menu", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_menu Id_Nro = $t_menu->cpk_menu, no se registro."."<br>".$auditoria;
               $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
               $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
               return;
            }                  

            $this->index();

        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_activar')."<br>".$e->getMessage();
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
        }
    }
    
    
    
    /*valida el login y password del usuario en la bd*/
    public function selecciona_menu($submenu,$direccion){
        //$usuarioDAO=Doctrine::getTable("TUsuario");
        //$usuario1=$usuarioDAO->find($c_usuario);
    	$this->session->unset_userdata('menu');    	     
        //if ($submenu != 0)
       $this->session->set_userdata('menu',serialize($submenu));
        redirect($direccion);
        //echo form_input(array('name' => 'submenu','id' => 'submenu','value' => $menu,'type' => 'hidden'));        

    }
    
    
    
}

?>
