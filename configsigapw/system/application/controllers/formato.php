<?php
/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of formato
 *
 * @author yamil lanz
 */
class Formato extends Controller {

    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $control; // nro del menu
    var $contenido;
    var $aplicacion;    
    var $id_tipo_informacion;
    //var $dir_imagen;
    var $total_informacion;
    
    function  __construct(){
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
        
        $t_info = new TTipoInformacion();
        $this->id_tipo_informacion = $t_info->obtenerIdFormato()->cpk_tipo_informacion;
        if ($this->id_tipo_informacion == NULL) {
            $this->id_tipo_informacion = "";
        }
            
        $titulo['titulo_form'] = "Formatos";
	$this->contenido = $this->load->view("titulo_basic_form", $titulo, true);
        
        /* Para el id de la aplicacion */        
        $this->aplicacion = $this->session->userdata('aplicacion');  
        
        $this->params=new TParametroConfiguracion();
        $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
        $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");        
        //$this->dir_imagen = $this->params->obtener_param("DireccionImagenes")."/";
        //$this->dir_imagen = "docs/";
        
        $this->load->helper('fecha_helper');
        $this->load->library("plantilla");
        
        $this->load->library("auditoria");                
        
    }

    function index() {
        $this->listar();                
    }
    
    function listar(){
    $formatos=Doctrine_Query::create()
        	->from("TInformacion i")
        	->where("i.cfkn_tipo_informacion=?", $this->id_tipo_informacion)
                ->orderBy("i.c_titulo_informacion ASC")
        	->execute();

        $links=array(
            "agregar"=>"formato/cargar_form",
            "eliminar"=>"formato/eliminar", 
            "modificar"=>"formato/cargar_form",
            "detalles"=>"formato/detalle",
            "publicar"=>"formato/cambiar_estado"
        );
        
        try {
            $this->contenido = $this->contenido . $this->admingenerator->generaradmin($formatos, "cpk_informacion", "c_titulo_informacion",
            "Listado de Formatos", $links, "c_publicado", array("Nombre"), "h2", true);           
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion');
            $this->contenido = $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje, true);
        }
        
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7),true);
  
    }

    function cargar_form($id ="", $error="") {
        
          if ($id != "") {
              
            try {
                
                $infoDAO = Doctrine::getTable("TInformacion");
                $t_infoDao = $infoDAO->find($id);
                
            } catch (Doctrine_Exception $e) {
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado');
                $this->contenido =   $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje, true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7),true);
               exit();
               
            }
            
        }else{
            
            $t_infoDao = new TInformacion();          
        }
        
        $datos['formato_inf'] = $t_infoDao;
        
        
	$q = Doctrine_Query :: create();
	$q->from("TAplicacion a");
	$q->where("a.c_activo=?",1);
        $q->orderBy("a.c_nombre_aplicacion asc");
	$aplicaciones = $q->execute();
        
        $apl=array();
        //if ($pais == ""){
            $apl[""]= "Seleccionar";
        //}
        foreach ($aplicaciones as $resultado){
            $apl[$resultado->cpk_aplicacion]= $resultado->c_nombre_aplicacion;
        }
        
        $datos['select_aplic'] = $t_infoDao->cfkn_aplicacion;
        $datos['aplicaciones'] = $apl;
        
        //$js = 'id="localidades"';
        //echo form_dropdown("localidades", $loc,"",$js);
        
        
        
        $this->contenido = "";
        if ($error != "") {
            $this->contenido = $this->contenido . $error;
        }
        
        $this->contenido =   $this->contenido . $this->load->view('formatos/form_formato', $datos, true);
        
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7),true);
        
    }

    function agregar() {
        
        $titulo = $this->input->post('titulo');
        $f_ini = $this->input->post('f_ini_o');
        $f_fin = $this->input->post('f_fin_o');
        $desc = $this->input->post('descripcion');
        $id_aplic = $this->input->post('aplicacion');
        $publicar = true;
        $id = $this->input->post('id');

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<h3>', '</h3>');
        $this->form_validation->set_rules('titulo', $this->lang->line("formato_etiqueta_titulo"), 'required');
        $this->form_validation->set_rules('f_ini', $this->lang->line("formato_etiqueta_fecha_ini"), 'required');
        $this->form_validation->set_rules('f_fin', '', 'min_length[0]');
        $this->form_validation->set_rules('f_ini_o', '', 'min_length[0]');
        $this->form_validation->set_rules('f_fin_o', '', 'min_length[0]');
        $this->form_validation->set_rules('descripcion', $this->lang->line("formato_etiqueta_descripcion"), 'required');
        $this->form_validation->set_rules('aplicacion', 'Aplicacion', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            
            $this->cargar_form();
            
        } else {

            if ($id =="" || $id == 0) {
                
                $formato = new TInformacion();
                $sqlanterior = NULL;
                
            } else {
                
                $infoDAO = Doctrine::getTable("TInformacion");
                $formato = $infoDAO->find($id);
                $sqlanterior = $formato->exportTo('yml');
                
            }

            $formato->c_titulo_informacion = $titulo;
            $formato->c_contenido_pub = $desc;
            $formato->c_fecha_registro = date("Y-m-d");
            $formato->c_ini_publicacion = $f_ini;
            $formato->c_fin_publicacion = $f_fin;
            $formato->c_publicado = $publicar;
            $formato->cfkn_tipo_informacion = $this->id_tipo_informacion;
            $formato->cfkn_aplicacion = $id_aplic;
            
            try {
                $formato->save();
                $sqlactual = $formato->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_informacion", $formato->cpk_informacion, "cpk_informacion", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                   $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                   $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_informacion Id_Nro = $formato->cpk_informacion, no se registro."."<br>".$auditoria;
                   $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                   $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                   return;
                }                  
            } catch (Doctrine_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                exit();
            }
            
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
            $mensaje['ir_a'] = "formato/listar";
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

    function detalle($id) {
        try {
            $infoDAO = Doctrine::getTable("TInformacion");
            $formato = $infoDAO->find($id);
            $informacion['formato'] = $formato;
            $this->contenido =   $this->contenido . $this->load->view("formatos/detalle_formato", $informacion, true);
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado');
            $this->contenido =   $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje, true);
        }
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7),true);
    }

    function eliminar($id) {
        
            $infoDAO = Doctrine::getTable("TInformacion");
            $formato = $infoDAO->find($id);
            /*if ($formato->c_url_imagen != "") {
                unlink($formato->c_url_imagen);
            }*/
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            
        try {
            $formato->delete();
            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_informacion", $tinfo->cpk_informacion, "cpk_informacion", $formato->exportTo('yml'), NULL);                            
            if ($auditoria != ""){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_informacion Id_Nro = $tinfo->cpk_informacion, no se registro."."<br>".$auditoria;
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                return;
            }                  
        } catch (Doctrine_Exception $e) {
            $conn->rollback();
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "No se elimino el formato id=".$formato->cpk_informacion."<br>".$e->getMessage();
            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
            return;
        }
            $conn->commit();
            $this->index();        
    }


    function cambiar_estado($id, $estado) {
        try {
            $infoDAO = Doctrine::getTable("TInformacion");
            $formato = $infoDAO->find($id);
            $formato->c_publicado = "";
            $formato->c_publicado = $estado;
            $formato->save();

            //registrando auditoria
            $this->load->library("auditoria");
            $this->auditoria->crearauditoria($this->usuarioRegistrado, "Activar/Desactivar Formatos", "TInformacion", $id);

            $this->index();
            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar');
            $this->contenido =   $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7),true);
        }      
    }

    
}
?>