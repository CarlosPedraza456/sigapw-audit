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

class Horashombre_trabajadas extends Controller {

    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $control; // nro del menu
    var $contenido;
    var $aplicacion;
    var $localidadselec;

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
        
            $dir_localidades= array();
            foreach ($this->usuario->localidades as $item) {
                $dir_localidades[]=$item->cpk_localidad;
            }
            $this->localidades_usuario = $dir_localidades;            
        }
        
        $titulo['titulo_form'] = "Horas Hombre Trabajadas";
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
       $q->from("THhTrabajada h, h.TLocalidad l");
       $q->whereIn("h.cfkn_localidad",$this->localidades_usuario);
       $q->orderBy("l.c_nombre ASC, h.c_fechaini_mes ASC");
       $hht_todos = $q->execute()->count();
       $q->limit($this->limit)->offset($start);
       $hhtDAO = $q->execute();
        
        $links=array(
            "agregar"=>"horashombre_trabajadas/agregar/".$start,
            "eliminar"=>"horashombre_trabajadas/eliminar",
            "modificar"=>"horashombre_trabajadas/modificar/".$start,
            //"detalles"=>"accidente/detalleAccidente/".$start,
            //"agregar_reposo"=>"reposo/agregar/A/"
        );
        

        $this->load->library('pagination');
        $config['base_url'] = site_url("horashombre_trabajadas/listar/");
        $config['total_rows'] = $hht_todos;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        /*
        try {
            
            $this->contenido =  $this->contenido. $this->admingenerator->generaradmin($t_accidentesDAO, "cpk_accidente", array("c_fecha_accidente","c_hora_accidente","cfkn_clasificacion","c_accidente_comun","c_labor_habitual"),
                                                "Listado de Accidentes", $links, "c_activo", array("Fecha Acc.","Hora Acc.","Clasificacion","Acc. Comun","Labor Hab."), "h3", true, -1, false);
            
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion');
            $this->contenido = $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        */
        
        $informacion=array(
            "links"=>$links,
            "trabajador_select"=>$this->trabajador,
            "t_hhtDAO"=>$hhtDAO
        );

                        
        $this->contenido = $this->contenido . $this->load->view("hh_trabajadas/listar_hhtrabajadas",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1); 
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
   }
    


    function agregar($start=0) {

    
            try {
                
                $localidad=Doctrine_Query::create()
                ->from("TLocalidad l")
                ->where("l.c_activo=?",1)
                //->where("1=1")
                ->whereIn("l.cpk_localidad", $this->localidades_usuario)
                ->orderBy("l.c_nombre asc")
                ->execute();

                $data["localidad"] = $localidad;
                $data["select_localidad"] = "";

                $data["accion"] = "Agregar";
                $data["id_hht"] = "";
                $data["start"]=$start;
                
            } catch (Doctrine_Exception $e) {

                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); 
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido = $this->contenido.$this->load->view("mensajes/mensaje_errores",$mensaje,true);
                $menu = $this->plantilla->crearmenu(1);            
                $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
                exit;
            }     
               
            $this->contenido = $this->contenido.$this->load->view("hh_trabajadas/hhtrabajadas_form",$data,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        

        
    }  
    
    function registro_hhtrabajadas(){
        
    
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        //$this->form_validation->set_rules('accion',"Accion", 'numeric');
        $accion = $this->input->post("accion");
        $this->localidadselec = $this->input->post("localidad");
        
        $this->form_validation->set_rules('valor',"Valor (0000) Hora Hombre Trabajada", 'required|integer');
        if ($accion == "Agregar"){
            $this->form_validation->set_rules("localidad", "Proyecto", "required");
            $this->form_validation->set_rules('fechaini', "Fecha Inicial del Mes.", 'required|callback__verificarhht_registrada');
            $this->form_validation->set_rules('fechafin', "Fecha Final del Mes.", 'required|validar_fechas[fechaini]');
        }

        $this->form_validation->set_rules('id_hht', "id_hht");
        
        
        //validando accidente ya registrado
        $this->form_validation->set_message('_verificarhht_registrada', "Las horas hombres ya fueron registradas para ese mes y año en la localidad seleccionada.");
        
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            /*$tipoServicio=unserialize($this->session->userdata("tipoServicioOrdenado"));
            $this->index($tipoServicio,$this->input->post("correo"));*/
            $this->agregar();
            
        }else{ // si todos los datos estan correctos

        
            //$cedula=unserialize($this->session->userdata("cedula"));        
            //$submenu = $this->input->post("submenu");
            //$cedula="16825880";
            
            
            //creando registro nuevo registro de accidentes
            if ($accion == "Agregar"){
                $hht = new THhTrabajada();
                $hht->cfkn_localidad=$this->input->post("localidad");
                $hht->c_fechaini_mes=date('Y-m-d', strtotime($this->input->post("fechaini")));
                $hht->c_fechafin_mes=date('Y-m-d', strtotime($this->input->post("fechafin")));
                $sqlanterior = NULL;
            }
                //Buscado Registro de Accidente a Modificar
            //if (($accion == "Modificar") or ($accion == "Ver"))
            if ($accion == "Modificar"){
                $hhtDAO=Doctrine::getTable("THhTrabajada");
                $hht = $hhtDAO->findOneByCpk_hh_trabajadas($this->input->post("id_hht"));
                $sqlanterior = $hht->exportTo('yml');
            }
            
            $hht->c_valor = $this->input->post("valor");
            
            try {
                $hht->save();
                
                $sqlactual = $hht->exportTo('yml');              
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_hh_trabajadas", $hht->cpk_hh_trabajadas, "cpk_hh_trabajadas", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en  t_hh_trabajadas Id_Nro = $hht->cpk_hh_trabajadas, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;
                }                                  
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "No se registro las horas trabajadas."."<br>".$e->getMessage();
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                exit();
            }                
            
            $mensaje = array(
                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                    "mensaje_exito"=>"El registro de las horas hombres trabajadas se ha realizado satisfactoriamente.",
                    "ir_a"=>"horashombre_trabajadas/index",
                    "mensaje_enlace"=>$this->lang->line('aceptar')
            );

           $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
           $menu = $this->plantilla->crearmenu(1);            
           $this->plantilla->crearplantilla($this->control, $this->contenido,$menu, true);        

            }
        }
    
    
    function _verificarhht_registrada($fecha)
    {
        
        
        if ($this->localidadselec != ""){
            //verificando en la tabla reposo
            $q = Doctrine_Manager::getInstance()->connection();

            $query="SELECT * FROM t_hh_trabajadas WHERE cfkn_localidad = ".$this->localidadselec." AND  extract(month from c_fechaini_mes)= extract(month from '".date('Y-m-d', strtotime($fecha))."') AND  extract(year from c_fechaini_mes)= extract(year from '".date('Y-m-d', strtotime($fecha))."')";
            
            $hht = $q->execute($query);

            $count=$hht->rowCount();

            if ($count > 0){ // si la consulta trajo al menos un registro
                return false;

            }else{
                return true;
            }
        }else{
             return false;
        }

    }        
    
    
    function modificar($start=0,$id) {
        $this->mostrar_informacion($start,$id,"Modificar");
    }
    
    function mostrar_informacion($start,$id, $accion) {
        
        try {
                $hhtDAO=Doctrine::getTable("THhTrabajada");
                $hht = $hhtDAO->findOneByCpk_hh_trabajadas($id);
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);                
            exit();
        }
        
        try {        

                $localidad=Doctrine_Query::create()
                ->from("TLocalidad l")
                ->where("l.c_activo=?",1)
                //->where("1=1")
                ->whereIn("l.cpk_localidad", $this->localidades_usuario)
                ->orderBy("l.c_nombre asc")
                ->execute();
                $data["localidad"] = $localidad;
                $data["select_localidad"] = $hht->cfkn_localidad;

                $data["fecha_ini"] = date('d-m-Y', strtotime($hht->c_fechaini_mes));
                $data["fecha_fin"] = date('d-m-Y', strtotime($hht->c_fechafin_mes));
                $data["valor"] = $hht->c_valor;
                
                $data["accion"] = $accion;
                $data["id_hht"] = $id;
                $data["start"]=$start;


                $this->contenido = $this->contenido . $this->load->view("hh_trabajadas/hhtrabajadas_form",$data,true);
                
            } catch (Doctrine_Exception $e) {

                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); // este mensaje ya esta configurado en los archivos de idiomas
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido .= $this->load->view("mensajes/mensaje_errores",$mensaje,true);
            }                   
                
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);                
            
    }

    
    
    function eliminar($id) {
        try {
            
            $hhtDAO=Doctrine::getTable("THhTrabajada");
            $hht = $hhtDAO->findOneByCpk_hh_trabajadas($id);
            $hht->delete();
            
            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_hh_trabajadas", $hht->cpk_hh_trabajadas, "cpk_hh_trabajadas", $hht->exportTo('yml'), NULL);                            
            if ($auditoria != ""){
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_hh_trabajadas Id_Nro = $hht->cpk_hh_trabajadas no se registro."."<br>".$auditoria;
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
            }                  
            
            
            $this->index();
            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->getMessage();
            $this->contenido .=   $this->load->view("mensajes/mensaje_errores", $mensaje, true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
        }
    }    
    
    
    
 
    
    
}

?>