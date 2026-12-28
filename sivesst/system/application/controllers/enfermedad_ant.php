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
class Enfermedad extends Controller {

    var $contenido; // variable para guardar las vistas que se van a mostrar
    var $control; // nro del menu
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $trabajador; //variable para guardar el trabajador seleccionado a registrar accidente
    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array(); 
    var $aplicacion;
    
            
    function __construct() {
	parent :: Controller();
        
	$this->contenido = "";
        $this->control = 2;
        $this->load->library("plantilla");
        $this->load->library('form_validation');                
        $this->lang->load('es','es');
        

        /* Para agarrar la cedula del trabjador al que se le van a mostrar y agregar enfermedades */        
        $t = $this->session->userdata('trabajador');         
        if($t!= null){
            $this->trabajador = $t;
        }else{
            $this->trabajador = "";            
        }
        
        /* tomar el usuario de la sesion */
	if ($this->session->userdata('usuario')) {
            $this->usuario = unserialize($this->session->userdata('usuario'));
        
            $dir_localidades= array();
            foreach ($this->usuario->localidades as $item) {
                $dir_localidades[]=$item->cpk_localidad;
            }
            $this->localidades_usuario = $dir_localidades;            
        }

        
        
        
         $data["titulo_evento"] = "Enfermedad";
         $data["cedula"] = $this->trabajador->TTrabajador->cpk_cedula;
         $data["nombre"] = $this->trabajador->TTrabajador->c_nombre." ".$this->trabajador->TTrabajador->c_apellido;
         $data["evento"] = "Enfermedad";           
         $this->contenido = $this->load->view("busqueda",$data,true);            
         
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
    
  
    function listar($start=0) {
        
       $q = Doctrine_Query :: create();
       $q->from("TEnfermedad e");
       $q->where("e.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula);
       $q->orderBy("e.c_fecha_diagnostico asc");
       $enfermedades_todos = $q->execute()->count();
       $q->limit($this->limit)->offset($start);
       $t_enfermedadesDAO = $q->execute();

        $links=array(
            "agregar"=>"enfermedad/agregar/".$start,
            //"eliminar"=>"parametro/eliminar",
            "modificar"=>"enfermedad/modificarEnfermedad/".$start,
            "detalles"=>"enfermedad/detalleEnfermedad/".$start,
            "agregar_reposo"=>"reposo/agregar/".$start."/E"
        );

        $this->load->library('pagination');
        $config['base_url'] = site_url("enfermedad/listar/");
        $config['total_rows'] = $enfermedades_todos;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 2;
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
            "t_enfermedadesDAO"=>$t_enfermedadesDAO
        );

        
        $this->contenido = $this->contenido . $this->load->view("enfermedades/listar_enfermedades",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
    }
    
    
    
    function agregar($start=0) {
    
            try {
                $clasificacion=Doctrine_Query::create()
                ->from("TClasificacionEnfermedad c")
                ->where("c.c_activo=?",1)
                ->orderBy("c.c_nombre_clasificacion asc")
                ->execute();
                $data["clasificacion"] = $clasificacion;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_clasificacion"] = "";
                
                
                /*$agente=Doctrine_Query::create()
                ->from("TAgenteCausal a")
                ->where("a.c_activo=?",1)
                ->orderBy("a.c_nombre_agente asc")
                ->execute();
                $data["agente"] = $agente;
                //para no seleccionar algun agente en especifico
                $data["select_agente"] = "";*/

                $incapacidad=Doctrine_Query::create()
                ->from("TIncapacidad i")
                ->where("i.c_activo=?",1)
                //->orderBy("i.c_nombre_incapacidad asc")
                ->execute();
                $data["incapacidad"] = $incapacidad;
                //para no seleccionar alguna incapacidad en especifico
                $data["select_incapacidad"] = "";
                
                $localidad=Doctrine_Query::create()
                ->from("TLocalidad l")
                //->where("c.c_activo=?",1)
                //->where("1=1")
                ->whereIn("l.cpk_localidad", $this->localidades_usuario)
                ->orderBy("l.c_nombre asc")
                ->execute();
                
                $data["localidad"] = $localidad;
                //para seleccionar de una vez la localidad del trabajador seleccionado
                // que el accidente ocurrio en esa misma localidad
                $data["select_localidad"] = $this->trabajador->cfkn_localidad;
                
                
                $data["comite"] = $this->buscarTrabajadores();
                $data["select_comite"] = "";
                $data["agente"] = "";

                $data["accion"] = "Agregar";
                $data["id"] = "";
                $data["start"]=$start;
                
            } catch (Doctrine_Exception $e) {

                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); // este mensaje ya esta configurado en los archivos de idiomas
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido = $this->contenido.$this->load->view("mensajes/mensaje_errores",$mensaje,true);
                $menu = $this->plantilla->crearmenu(1);            
                $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
                exit;
            }  
               
            $this->contenido = $this->contenido.$this->load->view("enfermedades/form",$data,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
            
    }    
    
    
    //funcion para el registro de los datos de accidentes del trabajador.
    function registro_enfermedad(){
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $accion = $this->input->post("accion");
        $this->form_validation->set_rules("localidad", "Proyecto", "required");
        if ($accion == "Agregar")
            $this->form_validation->set_rules('fechaEnf', "Fecha Enfermedad", 'required|callback__verificarEnfermedadRegistrada');     
        //$this->form_validation->set_rules('comun',"Accidente Comun",'required');
        $this->form_validation->set_rules('clasificacion',"Clasificacion", 'required');
        $this->form_validation->set_rules('agente',"Agente");
        $this->form_validation->set_rules("medico", "Medico Tratante", "required|alfa_numerico_no_comillas|max_length[50]");
        $this->form_validation->set_rules("diagnostico", "Diagnostico", "required|alfa_numerico_no_comillas|max_length[250]");
        $this->form_validation->set_rules('incapacidad',"Incapacidad");
        //$this->form_validation->set_rules("dias_ta", "Dias de Trabajo", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules('descripcion',"Descripcion", 'required|alfa_numerico_no_comillas|max_length[500]');
        $this->form_validation->set_rules('observacion',"Observacion", 'required|alfa_numerico_no_comillas|max_length[250]');
        if($this->input->post("retiro")==1)
            $this->form_validation->set_rules('fechaRetiro', "Fecha de Retiro", 'required');
        if($this->input->post("muerte")==1)
            $this->form_validation->set_rules('fechaMuerte', "Fecha de Muerte", 'required');        
        
        $this->form_validation->set_rules('accion_correctiva',"Accion Correctiva", 'alfa_numerico_no_comillas|max_length[500]');
        if($this->input->post("aplica")!=1){
            $this->form_validation->set_rules('aplica',"Aplica");
            $this->form_validation->set_rules('comite',"Comite", 'required');
        }else{
            $this->form_validation->set_rules('comite',"Comite");
        }
        
        //validando enfermedad ya registrado
        $this->form_validation->set_message('_verificarEnfermedadRegistrada', "La Enfermedad ya fue registrada en la misma fecha.");
        
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            if ($accion == "Agregar"){
                $this->agregar();
            }else{
                $this->modificarEnfermedad(0,$this->input->post("id"));
            }
            
        }else{ // si todos los datos estan correctos

            //creando registro nuevo registro de enfermedades
            if ($accion == "Agregar"){
                $enfermedad = new TEnfermedad();
                $sqlanterior = NULL;
                $enfermedad->cfkn_cedula=$this->trabajador->TTrabajador->cpk_cedula;                        
                $enfermedad->cfkn_antecedentes=$this->trabajador;                        
                $enfermedad->c_fecha_diagnostico=date('Y-m-d', strtotime($this->input->post("fechaEnf")));
            }
                //Buscado Registro de Enfermedad a Modificar
            if ($accion == "Modificar"){
                $enfermedad = $this->buscarEnfermedad($this->input->post("id")); 
                $sqlanterior = $enfermedad->exportTo('yml');
            }
            $enfermedad->c_diagnostico=$this->input->post("diagnostico");
            $enfermedad->c_descripcion_enfermedad=$this->input->post("descripcion");
            $enfermedad->c_medico_tratante=$this->input->post("medico");
            //$enfermedad->c_dias_trabajo_adecuado=$this->input->post("dias_ta");
            $enfermedad->c_observaciones=$this->input->post("observacion");            
            $enfermedad->c_accion_correctiva=$this->input->post("accion_correctiva");
            //$comun=$this->input->post("comun");          
            //$enfermedad->c_comun = ($comun == "" ? false : true);
            $enfermedad->cfkn_clasificacion=$this->input->post("clasificacion");
            $enfermedad->cfkn_incapacidad=$this->input->post("incapacidad");
            //$enfermedad->cfkn_agente=$this->input->post("agente");
            $enfermedad->c_agente_causal=$this->input->post("agente");
            $enfermedad->cfkn_localidad=$this->input->post("localidad");          
                      
            $retiro=$this->input->post("retiro");
            if ($retiro == 1){
                $enfermedad->c_retiro = ($retiro == "" ? false : true);
                $enfermedad->c_fecha_retiro=date('Y-m-d', strtotime($this->input->post("fechaRetiro")));
            }
            
            $muerte=$this->input->post("muerte");            
            if ($muerte == 1){
                $enfermedad->c_muerte = ($muerte == "" ? false : true);
                $enfermedad->c_fecha_muerte=date('Y-m-d', strtotime($this->input->post("fechaMuerte")));
            }
            
            //if($this->input->post("aplica")!=1){
                if($enfermedad->TComiteInvestigacion != null && sizeOf($enfermedad->TComiteInvestigacion) > 0) {
                            foreach($enfermedad->TComiteInvestigacion as $item) {
                                $item->delete();
                                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_comite_investigacion", $item->cpk_comite_investigacion, "cpk_comite_investigacion", $item->exportTo('yml'), NULL);                            
                                if ($auditoria != ""){
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_comite_investigacion Id_Nro = $item->cpk_comite_investigacion, no se registro."."<br>".$auditoria;
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
                                }                  
                            }
                }                
            //}

            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();                 

            try {
                $enfermedad->save();  
                $sqlactual = $enfermedad->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", " t_enfermedad", $enfermedad->cpk_enfermedad, "cpk_enfermedad", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_enfermedad Id_Nro = $enfermedad->cpk_enfermedad, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;
                }                  
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "No se registro la enfermedad."."<br>".$e->getMessage();
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                exit();
            }   
            

            if($this->input->post("aplica")!=1){
            
                $comite = $this->input->post("comite");
                foreach($comite as $var) {
                    $comiteDAO = new TComiteInvestigacion();                
                    if(!preg_match('/^[-A-Z0-9\., ]+$/iD', $var)) continue; 
                        $cedula_comite = htmlspecialchars($var);

                    $comiteDAO->cfkn_cedula = $cedula_comite;
                    $comiteDAO->cfkn_antecedentes = $this->buscarAntecedentes($cedula_comite);
                    $comiteDAO->c_evento='E';
                    $comiteDAO->cfkn_enfermedad_laboral = $enfermedad;                    
                    try {
                        $comiteDAO->save();  
                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_comite_investigacion", $comiteDAO->cpk_comite_investigacion, "cpk_comite_investigacion", NULL, $comiteDAO->exportTo('yml'));                            
                        if ($auditoria != ""){
                                $conn->rollback();
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_comite_investigacion Id_Nro = $comiteDAO->cpk_comite_investigacion, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                        }                  
                    } catch (Doctrine_Exception $e) {
                            $conn->rollback();
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "No se registraron los trabajadores de comite asociados a la enfermedad"."<br>".$e->getMessage();
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                            return;
                    }                    
                } 
                
            }            
            
            $conn->commit();
            
            $mensaje = array(
                "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                "mensaje_exito"=>"El registro de la enfermedad se ha realizado satisfactoriamente.",
                "ir_a"=>"enfermedad",
                "mensaje_enlace"=>$this->lang->line('aceptar')
            );

            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control, $this->contenido,$menu);        

            }
        }

    // funcion que verifica si este usuario ya ha sido registrado
    function _verificarEnfermedadRegistrada($fecha)
    {
        //verificando en la tabla enfermedad
        $enfermedad=Doctrine_Query::create()
        ->from("TEnfermedad e")
        ->where("e.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
        ->addWhere("e.c_fecha_diagnostico=?",date('Y-m-d', strtotime($fecha)))
        ->execute();
        //-----

        $tamaÃ±o = $enfermedad->count();
        if ($tamaÃ±o > 0){
            return false;
        }else{
            return true;
        }

    }              
        
        
     
    function buscarTrabajadores() {
        
        //si trabajador es de oficina o patio barcelona, entonces trae el listado de los dos proyectos juntos
        //esto porque los eventos de oficina y patio se manejan como un solo personal para sia de barcelona
        if (($this->trabajador->cfkn_localidad == 1) or ($this->trabajador->cfkn_localidad == 23)){
            $proyecto = array(1,23); //oficina y patio barcelona
        }else{
            $proyecto = $this->trabajador->cfkn_localidad; //cualquier otro proyecto unico
        }
        
    	$trabajadores=Doctrine_Query::create()
                ->from("VwTrabajadorAntecedente ta")
                ->where("ta.estado_trab<>?","R")
                //->whereIn("ta.id_proyecto", $this->localidades_usuario)
                ->whereIn("ta.id_proyecto", $proyecto)
                ->addWhere("ta.confurca=?",1)
                ->addWhere("ta.trabajo_actual=?",1)
                ->addWhere("ta.estado_al<>?","R")
                ->orderBy("ta.c_apellido ASC")                
                ->execute();           
      
        return $trabajadores;
        

    } 

     function buscartrabajador($cedula) {
        return 	$t = Doctrine :: getTable("TTrabajador")->find($cedula);

    }  
    
    function buscarAntecedentes($cedula){
        
    	$antecedente=Doctrine_Query::create()
                //->select("t.cpk_cedula, t.c_nombre, t.c_apellido")
                ->from("TAntecedenteLaborale a")
                ->where("a.cfkn_cedula=?",$cedula)
                ->addWhere("a.c_estado<>?","R")
                ->addWhere("a.c_trabajo_actual=?",1)
                ->execute()->getFirst();   
        
        return $a = $antecedente;           
    }    
    
    function buscarComite($id_enfermedad) {
        
       $comite=Doctrine_Query::create()
                ->from("TComiteInvestigacion c")
                ->where("c.cfkn_enfermedad_laboral=?",$id_enfermedad)
                ->execute();
                               
        return $t = $comite;        

    }     
    
    function buscarEnfermedad($id) {
        return $a = Doctrine :: getTable("TEnfermedad")->findOneByCpk_enfermedad($id);

    }      
    
 
    function detalleEnfermedad($start=0,$id) {
        $this->mostrar_informacion($start, $id,"Ver");
    }        
    
//    function modificar($start,$c_usuario) {
    function modificarEnfermedad($start=0,$id) {
        $this->mostrar_informacion($start,$id,"Modificar");
    }
    
    function mostrar_informacion($start,$id, $accion) {
        
        try {
            $enfermedad = $this->buscarEnfermedad($id);
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);                
            exit();
        }
        
        try {
                $clasificacion=Doctrine_Query::create()
                ->from("TClasificacionEnfermedad c")
                ->where("c.c_activo=?",1)
                ->orderBy("c.c_nombre_clasificacion asc")
                ->execute();
                $data["clasificacion"] = $clasificacion;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_clasificacion"] = "";
                
                /*$agente=Doctrine_Query::create()
                ->from("TAgenteCausal a")
                ->where("a.c_activo=?",1)
                ->orderBy("a.c_nombre_agente asc")
                ->execute();
                $data["agente"] = $agente;
                //para no seleccionar algun agente en especifico
                $data["select_agente"] = "";*/

                $incapacidad=Doctrine_Query::create()
                ->from("TIncapacidad i")
                ->where("i.c_activo=?",1)
                //->orderBy("i.c_nombre_incapacidad asc")
                ->execute();
                $data["incapacidad"] = $incapacidad;
                //para no seleccionar alguna incapacidad en especifico
                $data["select_incapacidad"] = "";
                
                $localidad=Doctrine_Query::create()
                ->from("TLocalidad l")
                //->where("c.c_activo=?",1)
                ->where("1=1")
                ->orderBy("l.c_nombre asc")
                ->execute();
                $data["localidad"] = $localidad;
                //para no seleccionar alguna condicion en especifico
                $data["select_localidad"] = "";

                //Poner esta variable en session 
                //$data["submenu"] = $submenu;
                
                /*$data["medico"] = $this->buscarmedicos();
                $data["select_medico"] = "";*/
                
                $data["comite"] = $this->buscarTrabajadores();
				$comite = $this->buscarComite($id);
                $data["comite_seleccionado"] = $comite;
                $data["select_comite"] = "";

		$tamaÃ±o = $comite->count();
		if ($tamaÃ±o > 0){
                    $data["aplica"] = "";
		}else{
                    $data["aplica"] = 1;
		}

                /* mostra datos de la enfermedad */
                $data["select_localidad"]=$enfermedad->cfkn_localidad;
                //$data["comun"]=$enfermedad->c_comun;  
                if ($accion != "Modificar"){
                    $data["fechaEnf"]=date('d-m-Y', strtotime($enfermedad->c_fecha_diagnostico));
                }else{
                    $data["fecha"]=date('d-m-Y', strtotime($enfermedad->c_fecha_diagnostico));                
                }
                $data["select_clasificacion"]=$enfermedad->cfkn_clasificacion;                
                $data["diagnostico"]=$enfermedad->c_diagnostico;                
                //$data["select_agente"]=$enfermedad->cfkn_agente;                
                $data["medico"]=$enfermedad->c_medico_tratante;                
               $data["agente"] = $enfermedad->c_agente_causal;
               $data["select_incapacidad"]= $enfermedad->cfkn_incapacidad;
                //$data["dias_ta"]=$enfermedad->c_dias_trabajo_adecuado;                
                $data["descripcion"]=$enfermedad->c_descripcion_enfermedad;                
                $data["observacion"]=$enfermedad->c_observaciones;
                $data["accion_correctiva"]=$enfermedad->c_accion_correctiva;

                if ($enfermedad->c_muerte == 1){
                    $data["muerte"] = $enfermedad->c_muerte;
                    $data["fechaMuerte"] = date('d-m-Y', strtotime($enfermedad->c_fecha_muerte));
                }

                if ($enfermedad->c_retiro == 1){
                    $data["retiro"] = $enfermedad->c_retiro;
                    $data["fechaRetiro"] = date('d-m-Y', strtotime($enfermedad->c_fecha_retiro));
                }


                $data["accion"] = $accion;
                $data["id"] = $enfermedad->cpk_enfermedad;
                $data["start"]=$start;

                $this->contenido = $this->contenido . $this->load->view("enfermedades/form",$data,true);
                
            } catch (Doctrine_Exception $e) {

                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); // este mensaje ya esta configurado en los archivos de idiomas
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido .= $this->load->view("mensajes/mensaje_errores",$mensaje,true);
            }   

                
        $menu = $this->plantilla->crearmenu(1);            
        $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
        
    }   
    
}

?>
