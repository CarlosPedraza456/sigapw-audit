<?php
/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * @author yfuentes
 */

class Tipopatologia extends Controller {

    var $usuario; // para saber el usuario logueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $control; // nro del menu
    var $contenido;
    var $aplicacion;
    
    var $padre;
    var $nivel;
    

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
        
        $titulo['titulo_form'] = "Tipos de Patologias";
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
        
        $q = Doctrine_Query::create();
        $q->from("TTipoPatologium tp");
        $q->orderBy("tp.c_tipo_patologia_padre asc, tp.c_orden asc");
        $total = $q->execute()->count();
        $q->limit($this->limit)->offset($start);
        $t_tipoDAO = $q->execute();      
                    
        $links=array(
                "agregar"=>"tipopatologia/cargar_form",
                "eliminar"=>"tipopatologia/eliminar",
                "modificar"=>"tipopatologia/cargar_form",
                "publicar"=>"tipopatologia/cambiar_estado"
            );
        
        $this->load->library('pagination');
        $config['base_url'] = site_url("tipopatologia/listar/");
        $config['total_rows'] = $total;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        
        try {
            $this->contenido .=  $this->admingenerator->generaradmin($t_tipoDAO, "cpk_tipo_patologia", array("c_nombre_tipo_patologia","c_descripcion","c_orden","c_tipo_patologia_padre"),
                                                "Listado de Tipos de Patologias", $links, "c_activo", array("Nombre", "Descripcion","Orden","Padre"), "h3", true);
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
                $t_tipoDAO = Doctrine::getTable("TTipoPatologium");
                $t_tipo = $t_tipoDAO->find($id);
            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
                $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                exit();
            }
        } else {
            $t_tipo = new TTipoPatologium();
            $t_tipo->c_nombre_tipo_patologia = "";
            $t_tipo->c_descripcion = "";
            $t_tipo->c_activo = "";
        }
        $datos['tipo'] = $t_tipo;
        
        $tipos1 = Doctrine::getTable("TTipoPatologium")->obtener_tipos_patologias();
        $datos["tipos_select"]=Doctrine_Query::create()
                        ->from("TTipoPatologium tp")
                        ->where("tp.c_activo=?",1)
                        ->whereIn("tp.cpk_tipo_patologia",$tipos1)
                        ->orderBy("tp.c_orden asc")
                        ->execute();
        
        
         if ($error != "") {
            $this->contenido .= $error;
        }
        $this->contenido .= $this->load->view('tipo_patologia/tipopatologia_form', $datos, true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        
    }

    function agregar() {
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules('nombre', "Nombre", 'required|alfa_numerico_no_comillas|callback__verificarTipoPatologiaRegistrado');
        $this->form_validation->set_rules('descripcion', "Descripcion", 'required|alfa_numerico_no_comillas');

        $this->padre=$this->input->post("c_tipo_padre");
        
        //validando tipo ya registrado
        $this->form_validation->set_message('_verificarTipoPatologiaRegistrado', "El Tipo de Patologia ya fue registrado con el mismo nombre.");
        
        if ($this->form_validation->run() == FALSE) {
            $this->cargar_form();
        } else {
            $nombre = $this->input->post('nombre');
            $descripcion = $this->input->post('descripcion');
            $id = $this->input->post('id');
            $activar = $this->input->post('activo');
            $c_orden = $this->input->post("c_orden");
            $c_tipo_padre = $this->padre;
            
            if ($id == 0) {
                $new_tipo = new TTipoPatologium();
                $sqlanterior = NULL;
            } else {
                $tipoDAO = Doctrine::getTable("TTipoPatologium");
                $new_tipo= $tipoDAO->find($id);
                $sqlanterior = $new_tipo->exportTo('yml');
            }
            $new_tipo->c_nombre_tipo_patologia = $nombre;
            $new_tipo->c_descripcion = $descripcion;
            $new_tipo->c_orden = $c_orden;
            $new_tipo->c_tipo_patologia_padre = $c_tipo_padre;
            $new_tipo->c_activo = ($activar == "" ? false : true);
            try {
                $new_tipo->save();
                
                $sqlactual = $new_tipo->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_tipo_patologia", $new_tipo->cpk_tipo_patologia, "cpk_tipo_patologia", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_tipo_patologia Id_Nro = $new_tipo->cpk_tipo_patologia, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                    return;
                }                  
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "tipopatologia/index";
                $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');
                $mensaje['mensaje_exito'] = "El Registro se ha realizado satisfactoriamente.";
                $this->contenido .= $this->load->view("mensajes/mensaje_exitos", $mensaje, true);

                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                
            } catch (Doctrine_Exception $e){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_insertado')."<br>".$e->getMessage();
                $this->contenido .= $this->load->view("mensajes/mensaje_errores", $mensaje, true).$e->getMessage();
                $this->cargar_form($id, $this->contenido);
            }
         
        }
    }

    
    // funcion que verifica si este tipo ya ha sido registrado
    function _verificarTipoPatologiaRegistrado($nombre)
    {
        
        $t_tipoDAO = Doctrine::getTable("TTipoPatologium");
        $registrado = $t_tipoDAO->obtener_tipo_x_nombre($nombre,$this->padre);

        if ($registrado != ""){
            return false;
        }else{
            return true;
        }

    }   
    
    
    function eliminar($id) {
        
        $t_tipoDAO = Doctrine::getTable("TTipoPatologium");
        $registrado = $t_tipoDAO->verificar_tipo_enuso($id);
        
        if ($registrado != ""){
            //echo "verdad";
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "El Tipo de Patologia no se puede eliminar ya que esta relacionado a un antecedente patologico registrado."."<br>";
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        }else{
            //echo "falso";
            try {
                $t_tipo = $t_tipoDAO->find($id);
                $t_tipo->delete();

                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_tipo_patologia", $t_tipo->cpk_tipo_patologia, "cpk_tipo_patologia", $t_tipo->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_tipo_patologia Id_Nro = $t_tipo->cpk_tipo_patologia no se registro."."<br>".$auditoria;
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
            $t_tipoDAO = Doctrine::getTable("TTipoPatologium");
            $t_tipo = $t_tipoDAO->find($id);
            $sqlanterior = $t_tipo->exportTo('yml');
            $t_tipo->c_activo = "";
            $t_tipo->c_activo = $estado;
            $t_tipo->save();

            $sqlactual = $t_tipo->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_tipo_patologia", $t_tipo->cpk_tipo_patologia, "cpk_tipo_patologia", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_tipo_patologia Id_Nro = $t_tipo->cpk_tipo_patologia, no se registro."."<br>".$auditoria;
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
