<?php
/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * @author yfuentes
 */

class Partelesionada extends Controller {

    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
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
        
        $titulo['titulo_form'] = "Partes Lesionadas";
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
        $q->from("TParteCuerpoLesionada p");
        $q->orderBy("p.c_nivel_estadistica asc, p.c_parte_lesionada_padre asc, p.c_orden asc");
        $total = $q->execute()->count();
        $q->limit($this->limit)->offset($start);
        $t_parteDAO = $q->execute();      
                    
        /*$t_parteDAO=Doctrine_Query::create()
            ->from("TParteCuerpoLesionada p")
            ->orderBy("p.c_nivel_estadistica asc, p.c_parte_lesionada_padre asc, p.c_orden asc")
            ->limit($this->limit)
            ->offset($start)
            ->execute();
        */
       
        $links=array(
                "agregar"=>"partelesionada/cargar_form",
                "eliminar"=>"partelesionada/eliminar",
                "modificar"=>"partelesionada/cargar_form",
                "publicar"=>"partelesionada/cambiar_estado"
            );
        
        $this->load->library('pagination');
        $config['base_url'] = site_url("partelesionada/listar/");
        $config['total_rows'] = $total;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        
        try {
            $this->contenido .=  $this->admingenerator->generaradmin($t_parteDAO, "cpk_parte_lesionada", array("c_nombre_parte_lesionada","c_descripcion","c_orden","c_nivel_estadistica"),
                                                "Listado de Partes Lesionadas", $links, "c_activo", array("Nombre", "Descripcion","Orden","Nivel"), "h3", true);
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
                $t_parteDAO = Doctrine::getTable("TParteCuerpoLesionada");
                $t_parte = $t_parteDAO->find($id);
            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
                $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                exit();
            }
        } else {
            $t_parte = new TParteCuerpoLesionada();
            $t_parte->c_nombre_parte_lesionada = "";
            $t_parte->c_descripcion = "";
            $t_parte->c_activo = "";
        }
        $datos['parte'] = $t_parte;
        
        $partes1 = Doctrine::getTable("TParteCuerpoLesionada")->obtener_partes_lesionadas();
        $datos["partes_select"]=Doctrine_Query::create()
                        ->from("TParteCuerpoLesionada p")
                        ->where("p.c_activo=?",1)
                        ->whereIn("p.cpk_parte_lesionada",$partes1)
                        ->orderBy("p.c_nivel_estadistica asc, p.c_orden asc")
                        ->execute();
        
        
         if ($error != "") {
            $this->contenido .= $error;
        }
        $this->contenido .= $this->load->view('parte_lesionada/partelesionada_form', $datos, true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        
    }

    function agregar() {
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules('nombre', "Nombre", 'required|alfa_numerico_no_comillas|callback__verificarParteRegistrado');
        $this->form_validation->set_rules('descripcion', "Descripcion", 'required|alfa_numerico_no_comillas');

        $this->padre=$this->input->post("c_parte_padre");
        $this->nivel= $this->input->post('nivel');
        
        //validando parte ya registrado
        $this->form_validation->set_message('_verificarParteRegistrado', "La Parte Lesionada ya fue registrada con el mismo nombre.");
        
        if ($this->form_validation->run() == FALSE) {
            $this->cargar_form();
        } else {
            $nombre = $this->input->post('nombre');
            $descripcion = $this->input->post('descripcion');
            $id = $this->input->post('id');
            $activar = $this->input->post('activo');
            $c_orden = $this->input->post("c_orden");
            $c_parte_padre = $this->padre;
            $nivel = $this->nivel;
            
            if ($id == 0) {
                $new_parte = new TParteCuerpoLesionada();
                $sqlanterior = NULL;
            } else {
                $parteDAO = Doctrine::getTable("TParteCuerpoLesionada");
                $new_parte= $parteDAO->find($id);
                $sqlanterior = $new_parte->exportTo('yml');
            }
            $new_parte->c_nombre_parte_lesionada = $nombre;
            $new_parte->c_descripcion = $descripcion;
            $new_parte->c_orden = $c_orden;
            $new_parte->c_parte_lesionada_padre = $c_parte_padre;
            $new_parte->c_nivel_estadistica = $nivel;
            $new_parte->c_activo = ($activar == "" ? false : true);
            try {
                $new_parte->save();
                
                $sqlactual = $new_parte->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_parte_cuerpo_lesionada", $new_parte->cpk_parte_lesionada, "cpk_parte_lesionada", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_parte_cuerpo_lesionada Id_Nro = $new_parte->cpk_parte_lesionada, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                    return;
                }                  
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "partelesionada";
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

    
    // funcion que verifica si esta parte ya ha sido registrada
    function _verificarParteRegistrado($nombre)
    {
        $t_parteDAO = Doctrine::getTable("TParteCuerpoLesionada");
        $registrado = $t_parteDAO->obtener_parte_x_nombre($nombre,$this->nivel,$this->padre);

        if ($registrado != ""){
            return false;
        }else{
            return true;
        }

    }   
    
    
    function eliminar($id) {
        
        $t_parteDAO = Doctrine::getTable("TParteCuerpoLesionada");
        $registrado = $t_parteDAO->verificar_parte_enuso($id);
        
        if ($registrado != ""){
            //echo "verdad";
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "La parte lesionada no se puede eliminar ya que esta relacionado a un accidente."."<br>";
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        }else{
            //echo "falso";
            try {
                $t_parte = $t_parteDAO->find($id);
                $t_parte->delete();

                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_parte_cuerpo_lesionada", $t_parte->cpk_parte_lesionada, "cpk_parte_lesionada", $t_parte->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_parte_cuerpo_lesionada Id_Nro = $t_parte->cpk_parte_lesionada no se registro."."<br>".$auditoria;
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
            $t_parteDAO = Doctrine::getTable("TParteCuerpoLesionada");
            $t_parte = $t_parteDAO->find($id);
            $sqlanterior = $t_parte->exportTo('yml');
            $t_parte->c_activo = "";
            $t_parte->c_activo = $estado;
            $t_parte->save();

            $sqlactual = $t_parte->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_parte_cuerpo_lesionada", $t_parte->cpk_parte_lesionada, "cpk_parte_lesionada", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_parte_cuerpo_lesionada Id_Nro = $t_parte->cpk_parte_lesionada, no se registro."."<br>".$auditoria;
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
