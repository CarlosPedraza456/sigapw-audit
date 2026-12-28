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

class Incidente extends Controller {

    var $contenido; // variable para guardar las vistas que se van a mostrar
    var $control; // nro del menu
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $trabajador; //variable para guardar el trabajador seleccionado a registrar incidente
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
           
        
        /* Para agarrar la cedula del trabjador al que se le van a mostrar y agregar incidentes */        
        $t = $this->session->userdata('trabajador');         
        if($t!= null){
            //echo "entro1";
            $this->trabajador = $t;
        }else{
            //echo "entro2";
            $this->trabajador = "";            
        }
        //echo $this->trabajador;
        
        
        /* tomar el usuario de la sesion */
	if ($this->session->userdata('usuario')) {
            $this->usuario = unserialize($this->session->userdata('usuario'));
        
            $dir_localidades= array();
            foreach ($this->usuario->localidades as $item) {
                $dir_localidades[]=$item->cpk_localidad;
            }
            $this->localidades_usuario = $dir_localidades;            
        }

                
        $data["titulo_evento"] = "Incidente";
        $data["cedula"] = $this->trabajador->TTrabajador->cpk_cedula;
        $data["nombre"] = $this->trabajador->TTrabajador->c_nombre." ".$this->trabajador->TTrabajador->c_apellido;         
        $data["evento"] = "Incidente";         
        $this->contenido = $this->load->view("busqueda",$data,true);            
         
        /* Para el id de la aplicacion */        
        $this->aplicacion = $this->session->userdata('aplicacion');  
         
        $this->params=new TParametroConfiguracion();
        $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
        $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");        
                
        //configuracion para el envio de correo
        //$this->config_mail['charset'] = 'utf-8';
        $this->config_mail['charset'] = 'iso-8859-1';
        $this->config_mail['wordwrap'] = FALSE;
        $this->config_mail['mailtype'] = "html";
        $this->config_mail['protocol'] = strtolower($this->params->obtener_param($this->aplicacion,"correo_protocolo"));
        $this->config_mail['smtp_host'] = $this->params->obtener_param($this->aplicacion,"correo_smtp_host");         
        $this->config_mail['smtp_port'] = $this->params->obtener_param($this->aplicacion,"correo_smtp_puerto");
        $this->config_mail['smtp_user'] = $this->params->obtener_param($this->aplicacion,"correo_smtp_usuario_remitente");
        $this->config_mail['smtp_pass'] = $this->params->obtener_param($this->aplicacion,"correo_smtp_password");

        $this->load->library("email",$this->config_mail);
        $this->email->initialize($this->config_mail);
        
        $this->load->library("auditoria");        
        
    }
    
    function index() {
        $this->listar();
    }
    
  
    function listar($start=0) {
                
        if ($this->trabajador != ""){
            //echo "hay seleccion";
            $q = Doctrine_Query :: create();
            $q->from("TAccidenteTrabajador ac, ac.TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla");
            $q->where("ac.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula);
            $q->addWhere("tcla.cpk_tcacc=?",3); //3 - nro del tipo de clasificacion de accidente "Incidentes"
            $q->whereIn("a.cfkn_localidad", $this->localidades_usuario);
            $q->orderBy("a.c_fecha_accidente DESC");
            $incidentes_todos = $q->execute()->count();
            $q->limit($this->limit)->offset($start);
            $t_incidentesDAO = $q->execute();
            
            
            $links=array(
                    "agregar"=>"incidente/agregar/".$start,
                    "modificar"=>"incidente/modificarIncidente/".$start,
                    "eliminar"=>"incidente/eliminarIncidenteTrabajador/".$start,
                    "detalles"=>"incidente/detalleIncidente/".$start
            );
            
        }else{
            //echo "no hay seleccion";
            $q = Doctrine_Query :: create();
            $q->from("TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla");
            $q->where("tcla.cpk_tcacc=?",3); //3 - nro del tipo de clasificacion de accidente "Incidentes"
            $q->whereIn("a.cfkn_localidad", $this->localidades_usuario);
            $q->orderBy("a.c_fecha_accidente DESC");
            $incidentes_todos = $q->execute()->count();
            $q->limit($this->limit)->offset($start);
            $t_incidentesDAO = $q->execute();

            $links=array(
                    "modificar"=>"incidente/modificarIncidente/".$start,
                    "eliminar"=>"incidente/eliminarIncidente/".$start,
                    "detalles"=>"incidente/detalleIncidente/".$start
            );
            
            
        }


        $this->load->library('pagination');
        $config['base_url'] = site_url("incidente/listar/");
        $config['total_rows'] = $incidentes_todos;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        
        $informacion=array(
            "usuario"=>$this->usuario,
            "links"=>$links,
            "trabajador_select"=>$this->trabajador,
            "t_incidentesDAO"=>$t_incidentesDAO
        );

                        
        $this->contenido = $this->contenido . $this->load->view("incidentes/listar_incidentes",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1); 
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
    }
    
    

    function agregar($start=0,$id_inc=""){

        
            try{
                
                //solo va a traer el listado de los trabajadores del proyecto al que pertenece el trabajador seleccionado
                if(($this->trabajador->cfkn_localidad == 1) or ($this->trabajador->cfkn_localidad == 23)){
                    $proyecto = array(1,23); //oficina y patio barcelona
                }else{
                    $proyecto = $this->trabajador->cfkn_localidad; //cualquier otro proyecto unico
                }
                
                
                $inc=Doctrine_Query::create()
                ->from("TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
                ->where("tcla.cpk_tcacc=?",3) //3 - nro del tipo de clasificacion de accidente "Incidentes"
                ->whereIn("a.cfkn_localidad", $proyecto)                        
                ->orderBy("a.cpk_accidente asc")
                ->execute();
                $data["codigo_inc"] = $inc;
                //para no seleccionar alguna incidente en especifico
                $data["select_inc"] = "";
                
                $causas=Doctrine_Query::create()
                ->from("TCausa c")
                ->where("c.c_activo=?",1)
                ->orderBy("c.c_nombre_causa asc")
                ->execute();
                $data["causa"] = $causas;
                //para no seleccionar alguna causa en especifico
                $data["select_causa"] = "";
                
                $tipo_evento=Doctrine_Query::create()
                ->from("TTipoEvento e")
                ->where("e.c_activo=?",1)
                ->orderBy("e.c_nombre_tipo_evento asc")
                ->execute();
                $data["tipo_evento"] = $tipo_evento;
                //para no seleccionar algun evento en especifico
                $data["select_tipo_evento"] = "";

                $incapacidad=Doctrine_Query::create()
                ->from("TIncapacidad i")
                ->where("i.c_activo=?",1)
                //->orderBy("i.c_nombre_incapacidad asc")
                ->execute();
                $data["incapacidad"] = $incapacidad;
                //para no seleccionar alguna incapacidad en especifico
                $data["select_incapacidad"] = "";

                $desviacion=Doctrine_Query::create()
                ->from("TDesviacionSeguridad d")
                ->where("d.c_activo=?",1)
                ->orderBy("d.c_nombre_desviacion asc")
                ->execute();
                $data["desviacion"] = $desviacion;
                //para no seleccionar alguna desviacion en especifico
                $data["select_desviacion"] = "";

                $condicion=Doctrine_Query::create()
                ->from("TCondicionInsegura c")
                ->where("c.c_activo=?",1)
                ->orderBy("c.c_nombre_condicion asc")
                ->execute();
                $data["condicion"] = $condicion;
                //para no seleccionar alguna condicion en especifico
                $data["select_condicion"] = "";

                $localidad=Doctrine_Query::create()
                ->from("TLocalidad l")
                ->where("l.c_activo=?",1)
                ->whereIn("l.cpk_localidad", $this->localidades_usuario)
                ->orderBy("l.c_nombre asc")
                ->execute();
                $data["localidad"] = $localidad;
                //para seleccionar de una vez el proyecto del trabajador seleccionado
                // el accidente debe haber ocurrio en ese mismo proyecto - localidad
                $data["select_localidad"] = $this->trabajador->cfkn_localidad;
                
                $agente=Doctrine_Query::create()
                ->from("TAgenteCausal a")
                ->where("a.c_activo=?",1)
                ->orderBy("a.c_nombre_agente asc")
                ->execute();
                $data["agente"] = $agente;
                //para no seleccionar algun agente en especifico
                $data["select_agente"] = "";
                
                //BUSCANDO LOS TRABAJADORES RESPONSABLES
                //$data["responsable"] = $this->buscarTrabajadores($proyecto);
                //$data["select_responsable"] = "";
                $array_responsables = $this->buscarTrabajadores($this->localidades_usuario);
                $data["nro_array_resp_accion"] = $array_responsables->count();
                $data["responsable"] = $array_responsables;
                
                $ced = array();
                $nom = array();
                $ap = array();
                foreach ($array_responsables as $item){
                    $ced[] = $item->cpk_cedula; 
                    $nom[] = $item->c_nombre; 
                    $ap[] = $item->c_apellido; 
                }

                $salida_ced = implode("-",$ced);
                $salida_nom = implode("-",$nom);
                $salida_ap = implode("-",$ap);
                $data["array_cedula_resp"] = $salida_ced; 
                $data["array_nombre_resp"] = $salida_nom; 
                $data["array_apellido_resp"] = $salida_ap;
                
                $data["responsable_seleccionado"] = "";

                
                $data["testigo"] = $this->buscarTrabajadores($this->localidades_usuario);
                $data["select_testigo"] = "";

                $data["comite"] = $this->buscarTrabajadores($this->localidades_usuario);
                $data["select_comite"] = "";

                $data["labor_inc"] = "H";
                $data["labor_trab"] = "H";
                
                $data["ambiente"] = 0;
                $data["maquinaria"] = 0;
                
                
                if ($id_inc != ""){
                
                    try {
                        //para traer los datos del incidente seleccionado
                        $incidente = $this->buscarIncidente($id_inc);                        
                    } catch (Exception $e) {
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
                        $this->contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $menu = $this->plantilla->crearmenu(1);            
                        $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);                
                        return;
                    }
                    
                    $data["testigo_seleccionado"] = $this->buscarTestigos($id_inc);
                    $data["comite_seleccionado"] = $this->buscarComite($id_inc);                    
                    
                    //ACCIONES       
                    $ta = new TAccione();
                    $acciones = $ta->obtener_todos_por_accidente($id_inc);
                    $data["total_acciones"]=$acciones->count();
                    $data["select_accion_seg"]=$acciones;         

                    $tsa = new TSeguimientoAccion();
                    $seguimientos = $tsa->obtener_todos_por_accidente($id_inc);
                    $data["total_seguimientos"]=$seguimientos->count();
                    $data["select_seguimiento"]=$seguimientos;                         

                    /* mostra datos del incidente */
                    $data["select_inc"] = $incidente->cpk_accidente;
                    $data["labor_inc"]=$incidente->c_labor_acc;
                    $data["fechaInc"]=date('d-m-Y', strtotime($incidente->c_fecha_accidente));
                    $data["hora"]=$incidente->c_hora_accidente;
                    $data["select_causa"]=$incidente->cfkn_causa;                
                    $data["select_tipo_evento"]=$incidente->cfkn_tipo_evento;                
                    $data["select_desviacion"]=$incidente->cfkn_desviacion;                
                    $data["select_condicion"]=$incidente->cfkn_condicion;                
                    $data["select_agente"]=$incidente->cfkn_agente;                
                    $data["causa_inmediata"]=$incidente->c_causa_inmediata;                
                    $data["causa_raiz"]=$incidente->c_causa_raiz;                
                    $data["descripcion"]=$incidente->c_descripcion_accidente;                
                    $data["observacion"]=$incidente->c_observacion;
                    //$data["accion_correctiva"]=$incidente->c_accion_correctiva;
                    //$data["fecha_ejecucion"]=date('d-m-Y', strtotime($incidente->c_fecha_ejecucion_accion));
                    //$data["fecha_propuesta"]=date('d-m-Y', strtotime($incidente->c_fecha_propuesta_accion));
                    /* mostrar datos de costos por accidente */
                    $data["ambiente"] = $incidente->c_costo_ambiente;
                    $data["maquinaria"] = $incidente->c_costos_infraestructura;
                                        
                    
                    $data["nuevo_inc"] = "";
                    $data["select_inc"] = $id_inc;
                    $data["id"] = $incidente->cpk_accidente;
                    
                    
                }else{
                    
                    $data["nuevo_inc"] = 1;
                    $data["select_inc"] = "";
                    $data["id"] = "";
                    $data["total_acciones"] = 0;
                    $data["select_accion_seg"]="";         
                    $data["total_seguimientos"] = 0;
                    $data["select_seguimiento"]="";         
                    
                }
                
                $data["accion"] = "Agregar";
                $data["start"]=$start;
                
                
            } catch (Doctrine_Exception $e) {

                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); 
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido = $this->contenido.$this->load->view("mensajes/mensaje_errores",$mensaje,true);
                $menu = $this->plantilla->crearmenu(1);            
                $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
                return;
            }     
            
            $this->contenido = $this->contenido.$this->load->view("incidentes/form_trabajador_incidente",$data,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        

    }    
   
    
    //funcion que verifica si este usuario ya ha sido registrado
    function _verificarIncidenteRegistrado($evento){
        
        //verificando en la tabla incidente
        $incidente=Doctrine_Query::create()
        ->from("TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
        ->where("a.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
        //->addWhere("a.c_fecha_accidente=?",date('Y-m-d', strtotime($fecha)))
        //3 - nro del tipo de clasificacion de accidente "Incidentes"
        ->addWhere("tcla.cpk_tcacc=?",3) 
        ->addWhere("a.cfkn_codigo_evento=?",$evento)
        ->execute();
        //-----

        $tamaÃ±o = $incidente->count();

        if ($tamaÃ±o > 0){
            return false;
        }else{
            return true;
        }

    }            
    
    //devuelve siempre falso, cuando no se ha agregado ninguna accion al registrar el accidente
    function _alMenosUnaAccion()
    {
        return false;
    }          
   
    
    //funcion para el registro de los datos de incidentes del trabajador.
    function registro_incidente(){        
    
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $nuevo_inc = $this->input->post("nuevo_inc");
        
        $this->form_validation->set_rules("nuevo_inc", "Nuevo Inc.");
        
        $this->form_validation->set_rules('codigo_inc', "Codigo Inc.");
        
        $this->form_validation->set_rules('accion',"Accion");
        
        $accion = $this->input->post("accion");

        //DATOS DEL INCIDENTE
        if ((($this->trabajador != "") && ($accion == "Agregar")) || (($this->trabajador == "") && ($accion == "Modificar"))){ 
        //if ($accion == "Agregar"){
            //if ($accion == "Agregar")
            $this->form_validation->set_rules('fechaInc', "Fecha Inc.", 'required');
            $this->form_validation->set_rules('hora', "Hora Inc.", 'required');
            //$this->form_validation->set_rules("localidad", "Proyecto", "required");
            $this->form_validation->set_rules('labor_inc',"Tipo Labor Inc.", 'required');
            $this->form_validation->set_rules('tipo_evento',"Tipo Evento", 'required');
            $this->form_validation->set_rules('causa',"Causa", 'required');
            $this->form_validation->set_rules('desviacion',"Desviacion", 'required');
            $this->form_validation->set_rules('condicion',"Condicion", 'required');
            $this->form_validation->set_rules('agente',"Agente Causal", 'required');
            $this->form_validation->set_rules("causa_inmediata", "Causa Inmediata", "alfa_numerico_no_comillas|max_length[250]");
            $this->form_validation->set_rules("causa_raiz", "Causa Raiz", "alfa_numerico_no_comillas|max_length[250]");
            $this->form_validation->set_rules('descripcion',"Descripcion", 'required|alfa_numerico_no_comillas|max_length[500]');
            $this->form_validation->set_rules('observacion',"Observacion", 'alfa_numerico_no_comillas|max_length[500]');
            //$this->form_validation->set_rules('fecha_propuesta', "Fecha Propuesta", 'required');
            //$this->form_validation->set_rules('fecha_ejecucion', "Fecha Ejecucion", 'validar_fechas[fecha_propuesta]');
            //$this->form_validation->set_rules('accion_correctiva',"Accion Correctiva", 'required|alfa_numerico_no_comillas|max_length[500]');
            $this->form_validation->set_rules('comite',"Comite", 'required');
            //$this->form_validation->set_rules('responsable',"Responsable", 'required');
            $this->form_validation->set_rules('testigo',"Testigo", 'required');

            $this->form_validation->set_rules('ambiente',"Costos de Ambiente (00.00)", 'numeric');
            $this->form_validation->set_rules('maquinaria',"Costos de Maquinaria (00.00)", 'numeric');
            
            //validando las acciones
            $total_acciones=$this->input->post("total_acciones"); 
            if ($total_acciones <> 0){
                for ($i = 1; $i <= $total_acciones; $i++) {
                    $this->form_validation->set_rules("actividad".$i,"Accion", 'required');
                    $this->form_validation->set_rules("fecha_cump_acc".$i,"Fecha de Cump.", 'required');
                    //$this->form_validation->set_rules("fecha_rep_acc".$i,"Fecha de Reprog.", 'required');
                    $this->form_validation->set_rules("estatus_acc".$i,"Estatus", 'required');
                    $this->form_validation->set_rules("responsable".$i,"Responsable", 'required');
                }
            }else{
                    $this->form_validation->set_rules("val_accion","Accion", 'callback__alMenosUnaAccion');
            }
                
            //validando los seguimientos
            $total_seguimientos=$this->input->post("total_seguimientos"); 
            for ($i = 1; $i <= $total_seguimientos; $i++) {
                $this->form_validation->set_rules("desc_seg".$i,"Seguimiento", 'required');
                $this->form_validation->set_rules("fecha_ejec_seg".$i,"Fecha de Ejecucion", 'required');
            }
            
        }    
        
        if ($this->trabajador != ""){ //si esta seleccionado el trabajador se validan sus datos

            //DATOS DEL TRABAJADOR
            $this->form_validation->set_rules('labor_trab',"Tipo Labor Trabajador", 'required');
        
        }
        //validando incidente ya registrado
        $this->form_validation->set_message('_verificarIncidenteRegistrado', "El Trabajador ya tiene registrado una incidente con el mismo codigo de evento.");
        $this->form_validation->set_message('_alMenosUnaAccion', "Debe registrar al menos una accion");
        
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        //si hay error en los datos
        if ($this->form_validation->run() == FALSE){
            if ($accion == "Agregar"){
                $this->agregar();
            }else{
                $this->modificarIncidente(0,$this->input->post("codigo_inc"));
            }
        }else{ // si todos los datos estan correctos
            //creando registro nuevo registro de incidentes
            if ($accion == "Agregar"){
                
                if ($nuevo_inc != ""){// si el incidente 
                    
                    $incidente = new TAccidente();
                    $sqlanterior = NULL;
                    $incidente->c_fecha_accidente=date('Y-m-d', strtotime($this->input->post("fechaInc")));
                    $incidente->c_codigo_accidente = "COD-";
                    
                }else{
                    
                    $incidente = $this->buscarIncidente($this->input->post("id"));
                    $incidente->c_codigo_accidente = $this->input->post("codigo_inc");
                }
            }

            //Buscado Registro de Incidente a Modificar
            if ($accion == "Modificar"){
                    $incidente = $this->buscarIncidente($this->input->post("id"));
                    $sqlanterior = $incidente->exportTo('yml');
            }
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            

            if ((($this->trabajador != "") && ($accion == "Agregar")) || (($this->trabajador == "") && ($accion == "Modificar"))){ 
            
            //if (($this->trabajador != "") && ($accion == "Agregar")){
                if ((($nuevo_inc != "")&&($accion == "Agregar"))||(($nuevo_inc == "")&&($accion == "Modificar"))){               
                
                    /* registrar datos basicos */
                    $incidente->c_hora_accidente=$this->input->post("hora");
                    $incidente->c_descripcion_accidente=$this->input->post("descripcion");
                    $incidente->c_labor_acc = $this->input->post("labor_inc");
                    $incidente->c_causa_inmediata=$this->input->post("causa_inmediata");
                    $incidente->c_causa_raiz=$this->input->post("causa_raiz");
                    $incidente->c_observacion=$this->input->post("observacion");
                    $incidente->cfkn_clasificacion=3; //3 Nro de la clasificacion del accidente "Incidente"
                    $incidente->cfkn_causa=$this->input->post("causa");
                    $incidente->cfkn_tipo_evento=$this->input->post("tipo_evento");
                    $incidente->cfkn_desviacion=$this->input->post("desviacion");
                    $incidente->cfkn_condicion=$this->input->post("condicion");
                    $incidente->cfkn_agente=$this->input->post("agente");          
                    if ($accion == "Agregar"){
                        $incidente->cfkn_localidad=$this->trabajador->cfkn_localidad; 
                    }
                    
                    /* registrar acciones */
                    //$incidente->c_accion_correctiva=$this->input->post("accion_correctiva");
                    //$incidente->c_fecha_ejecucion_accion =date('Y-m-d', strtotime($this->input->post("fecha_ejecucion")));
                    //$incidente->c_fecha_propuesta_accion=date('Y-m-d', strtotime($this->input->post("fecha_propuesta")));

                    /* registrar costos por incidente */
                    $incidente->c_costo_ambiente=$this->input->post("ambiente");
                    $incidente->c_costos_infraestructura=$this->input->post("maquinaria");

                    //$incidente->c_costo_total=$incidente->c_costos_directos+$incidente->c_costos_indirectos+$incidente->c_costos_gastos_medicos+$incidente->c_costo_ambiente+$incidente->c_costos_infraestructura;
                    $incidente->c_costo_total=$incidente->c_costo_ambiente+$incidente->c_costos_infraestructura;

                    if($incidente->TComiteInvestigacion != null && sizeOf($incidente->TComiteInvestigacion) > 0) {
                                foreach($incidente->TComiteInvestigacion as $item) {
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

/*                    
                    if($incidente->TResponsable != null && sizeOf($incidente->TResponsable) > 0) {
                                foreach($incidente->TResponsable as $item) {
                                    $item->delete();
                                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_responsable", $item->cpk_responsable, "cpk_responsable", $item->exportTo('yml'), NULL);                            
                                    if ($auditoria != ""){
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_responsable Id_Nro = $item->cpk_responsable, no se registro."."<br>".$auditoria;
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                  
                                }
                    }                
*/
                    
                    if($incidente->TTestigo != null && sizeOf($incidente->TTestigo) > 0) {
                                foreach($incidente->TTestigo as $item) {
                                    $item->delete();
                                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_testigo", $item->cpk_testigo, "cpk_testigo", $item->exportTo('yml'), NULL);                            
                                    if ($auditoria != ""){
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_testigo Id_Nro = $item->cpk_testigo, no se registro."."<br>".$auditoria;
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                  
                                }
                    }                

                    //eliminar datos de las acciones y sus responsables
                    if($incidente->TAccione != null && sizeOf($incidente->TAccione) > 0) {
                        foreach($incidente->TAccione as $item) {                            
                            foreach($item->TResponsableAccion as $item2) {
                                $item2->delete();
                                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_responsable_accion", $item2->cpk_responsable_accion, "cpk_responsable_accion", $item2->exportTo('yml'), NULL);                            
                                if ($auditoria != ""){
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_responsable_accion Id_Nro = $item2->cpk_responsable_accion, no se registro."."<br>".$auditoria;
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                }                                                                              
                            }
                            $item->delete();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_acciones", $item->cpk_accion, "cpk_accion", $item->exportTo('yml'), NULL);                            
                            if ($auditoria != ""){
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_acciones Id_Nro = $item->cpk_accion, no se registro."."<br>".$auditoria;
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                            }                  
                        }
                    }
                    

                    //eliminar datos de los seguimientos de las acciones del accidente
                    if($incidente->TSeguimientoAccion != null && sizeOf($incidente->TSeguimientoAccion) > 0) {
                        foreach($incidente->TSeguimientoAccion as $item) {                            
                            $item->delete();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "TSeguimientoAccion", $item->cpk_seg_accion, "cpk_seg_accion", $item->exportTo('yml'), NULL);                            
                            if ($auditoria != ""){
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en TSeguimientoAccion Id_Nro = $item->cpk_seg_accion, no se registro."."<br>".$auditoria;
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                            }                  
                        }
                    }
                    

                    try {
                        $incidente->save();
                        $sqlactual = $incidente->exportTo('yml');
                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", " t_accidente", $incidente->cpk_accidente, "cpk_accidente", $sqlanterior, $sqlactual);                            
                        if ($auditoria != ""){
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR INCIDENTES en  t_accidente Id_Nro = $incidente->cpk_accidente, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                            return;
                        }                  

                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "No se registro el incidente."."<br>".$e->getMessage();
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                         return;
                    }                


                    $comite = $this->input->post("comite");
                    foreach($comite as $var) {
                        $comiteDAO = new TComiteInvestigacion();                
                        if(!preg_match('/^[-A-Z0-9\., ]+$/iD', $var)) continue; 
                            $cedula_comite = htmlspecialchars($var);

                        $comiteDAO->cfkn_cedula = $cedula_comite;
                        $antecedenteLaboral = new TAntecedenteLaborale();
                        $comiteDAO->cfkn_antecedentes = $antecedenteLaboral->obtener_antecedente_actual($cedula_comite);
                        $comiteDAO->c_evento='A';
                        $comiteDAO->cfkn_accidente_laboral = $incidente;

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
                                $mensaje['mensaje_error'] = "No se registraron los trabajadores de comite asociados al incidente"."<br>".$e->getMessage();
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                        }                    
                    }


                    $testigo = $this->input->post("testigo");
                    foreach($testigo as $var) {                
                            $testigoDAO = new TTestigo();
                            if(!preg_match('/^[-A-Z0-9\., ]+$/iD', $var)) continue; 
                                $cedula_testigo = htmlspecialchars($var);

                            $testigoDAO->cfkn_cedula = $cedula_testigo;
                            $antecedenteLaboral = new TAntecedenteLaborale();
                            $testigoDAO->cfkn_antecedentes = $antecedenteLaboral->obtener_antecedente_actual($cedula_testigo);
                            $testigoDAO->cfkn_accidente = $incidente;

                        try {
                            $testigoDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_testigo", $testigoDAO->cpk_testigo, "cpk_testigo", NULL, $testigoDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_testigo Id_Nro = $testigoDAO->cpk_testigo, no se registro."."<br>".$auditoria;
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                            }                  
                        } catch (Doctrine_Exception $e) {
                                $conn->rollback();
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "No se registraron los testigos asociados al incidente"."<br>".$e->getMessage();
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                        }                    
                    }


                    
/*                    
                    $responsables = $this->input->post("responsable");
                    foreach($responsables as $var) {                
                            $responsableDAO = new TResponsable();
                            if(!preg_match('/^[-A-Z0-9\., ]+$/iD', $var)) continue; 
                                $cedula_responsable = htmlspecialchars($var);

                            $responsableDAO->cfkn_cedula = $cedula_responsable;
                            $antecedenteLaboral = new TAntecedenteLaborale();
                            $responsableDAO->cfkn_antecedentes = $antecedenteLaboral->obtener_antecedente_actual($cedula_responsable);
                            $responsableDAO->cfkn_accidente = $incidente;
                        try {
                            $responsableDAO->save();                       
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_responsable", $responsableDAO->cpk_responsable, "cpk_responsable", NULL, $responsableDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_responsable Id_Nro = $responsableDAO->cpk_responsable, no se registro."."<br>".$auditoria;
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                            }                  
                        } catch (Doctrine_Exception $e) {
                                $conn->rollback();
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "No se registraron los trabajadores responsables de las acciones correctivas asociados al incidente"."<br>".$e->getMessage();
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                        }                       
                    }
*/                    
                    
                    //resgitrando las acciones
                    $total_acciones=$this->input->post("total_acciones"); 
                    for ($i = 1; $i <= $total_acciones; $i++) {
                        $c_actividad = $this->input->post("actividad".$i);
                        if($c_actividad != "" && $c_actividad != null){
                            $accionesDAO = new TAccione();
                            $accionesDAO->cfkn_accidente = $incidente;
                            $accionesDAO->c_actividad = $c_actividad;
                            $accionesDAO->c_fecha_cumplimiento = date('Y-m-d', strtotime($this->input->post("fecha_cump_acc".$i)));
                            if ($this->input->post("fecha_rep_acc".$i) != "" or $this->input->post("fecha_rep_acc".$i) != null ){
                                $accionesDAO->c_fecha_reprog = date('Y-m-d', strtotime($this->input->post("fecha_rep_acc".$i)));
                            }
                            $accionesDAO->c_estatus = $this->input->post("estatus_acc".$i);
                            try {
                                    $accionesDAO->save();
                                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_acciones", $accionesDAO->cpk_accion, "cpk_accion", NULL, $accionesDAO->exportTo('yml'));                            
                                    if ($auditoria != ""){
                                                $conn->rollback();
                                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                                $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_acciones Id_Nro = $accionesDAO->cpk_accion, no se registro."."<br>".$auditoria."<br>";
                                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                                return;
                                    }                  
                            } catch (Doctrine_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "No se registraron las acciones asociadas al accidente"."<br>".$e->getMessage()."<br>";
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                            }      

                            $accion_actual=Doctrine_Query::create()
                            ->from("TAccione a")
                            ->execute()->getLast();
                            $responsables = $this->input->post("responsable".$i);
                            foreach($responsables as $var) {                
                                    $responsableDAO = new TResponsableAccion();
                                    if(!preg_match('/^[-A-Z0-9\., ]+$/iD', $var)) continue; 
                                        $cedula_responsable = htmlspecialchars($var);

                                    $responsableDAO->cfkn_cedula = $cedula_responsable;
                                    $antecedenteLaboral = new TAntecedenteLaborale();
                                    $responsableDAO->cfkn_antecedentes = $antecedenteLaboral->obtener_antecedente_actual($cedula_responsable);
                                    $responsableDAO->cfkn_accion = $accion_actual;
                                try {
                                    $responsableDAO->save();                       
                                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_responsable_accion", $responsableDAO->cpk_responsable_accion, "cpk_responsable_accion", NULL, $responsableDAO->exportTo('yml'));                            
                                    if ($auditoria != ""){
                                                $conn->rollback();
                                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                                $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_responsable_accion Id_Nro = $responsableDAO->cpk_responsable_accion, no se registro."."<br>".$auditoria;
                                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                                return;
                                    }                  
                                } catch (Doctrine_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "No se registraron los trabajadores responsables asociados a las acciones correctivas del accidente"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                }                       
                            }




                        }


                    }
            
                    //resgitrando los seguimientos
                    $total_seguimientos=$this->input->post("total_seguimientos"); 
                    for ($i = 1; $i <= $total_seguimientos; $i++) {
                            $seg_accDAO = new TSeguimientoAccion();
                            $seg_accDAO->cfkn_accidente = $incidente;
                            $seg_accDAO->c_descripcion_seg = $this->input->post("desc_seg".$i);
                            $seg_accDAO->c_fecha_ejecucion_seg = date('Y-m-d', strtotime($this->input->post("fecha_ejec_seg".$i)));
                            try {
                                    $seg_accDAO->save();
                                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_seguimiento_accion", $seg_accDAO->cpk_seg_accion, "cpk_seg_accion", NULL, $seg_accDAO->exportTo('yml'));                            
                                    if ($auditoria != ""){
                                                $conn->rollback();
                                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                                $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_seguimiento_accion Id_Nro = $seg_accDAO->cpk_seg_accion, no se registro."."<br>".$auditoria."<br>";
                                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                                return;
                                    }                  
                            } catch (Doctrine_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "No se registraron los seguimientos asociados a las acciones del accidente"."<br>".$e->getMessage()."<br>";
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                            }      

                    }
                    
                    
                }
            }
            
            
            //REGISTRANDO LOS DATOS CORRESPONDIENTES DEL INCIDENTE AL TRABAJADOR
            if ($this->trabajador != ""){

                if ($accion == "Agregar"){
                    $incidente_trabajador = new TAccidenteTrabajador();
                    $sqlanterior = NULL;
                    $incidente_trabajador->cfkn_accidente=$incidente->cpk_accidente;                        
                    $incidente_trabajador->cfkn_cedula=$this->trabajador->TTrabajador->cpk_cedula;                        
                    $incidente_trabajador->cfkn_antecedentes=$this->trabajador;                        
                }

                //Buscado Registro de Incidente a Modificar
                if ($accion == "Modificar"){
                    $incidente_trabajador = $this->buscarTrabajadorIncidente($incidente->cpk_accidente);
                    $sqlanterior = $incidente_trabajador->exportTo('yml');
                }

                //$incidente_trabajador->cfkn_incapacidad=$this->input->post("incapacidad");
                $incidente_trabajador->cfkn_incapacidad=0;
                $incidente_trabajador->cfkn_parte_lesionada=64; //Clasificacion no aplica "N/A" ninguna parte del cuerpo lesionada
                $incidente_trabajador->c_labor_trabajador = $this->input->post("labor_trab");

                /*if ($this->input->post("muerte") == 1){
                $incidente_trabajador->c_muerte=$this->input->post("muerte");
                $incidente_trabajador->c_fecha_muerte=date('Y-m-d', strtotime($this->input->post("fechaMuerte")));
                }*/


                    try {
                        $incidente_trabajador->save();
                        $sqlactual = $incidente_trabajador->exportTo('yml');
                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", " t_accidente_trabajador", $incidente_trabajador->cpk_accidente_trabajador, "cpk_accidente_trabajador", $sqlanterior, $sqlactual);                            
                        if ($auditoria != ""){
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR INCIDENTE en  t_accidente_trabajador Id_Nro = $incidente_trabajador->cpk_accidente_trabajador, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                            return;
                        }                  

                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                        $conn->rollback();
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "No se asocio el incidente al trabajador."."<br>".$e->getMessage();
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                        return;
                    }                
                    
            }   
            
            $conn->commit();
            
            $this->enviar_correo($incidente,$accion);  
            
            if ($accion == "Agregar"){
                 
                 if ($nuevo_inc == ""){
                     
                            $mensaje = array(
                                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                    "mensaje_exito"=>"El registro de los datos del trabajador involucrado se ha realizado satisfactoriamente.",
                                    "ir_a"=>"incidente/index",
                                    "mensaje_enlace"=>$this->lang->line('aceptar')
                            );

                }else{

                            $mensaje = array(
                                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                    "mensaje_exito"=>"El registro de los datos del incidente y el trabajador involucrado se ha realizado satisfactoriamente.",
                                    "ir_a"=>"incidente/index",
                                    "mensaje_enlace"=>$this->lang->line('aceptar')
                            );

                }
                
            }
            
            
            if ($accion == "Modificar"){
                
                 if ($this->trabajador == ""){
                     
                            $mensaje = array(
                                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                    "mensaje_exito"=>"La modificacion de los datos del incidente se ha realizado satisfactoriamente.",
                                    "ir_a"=>"incidente/index",
                                    "mensaje_enlace"=>$this->lang->line('aceptar')
                            );
                     
                 }else{
                     
                            $mensaje = array(
                                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                    "mensaje_exito"=>"La modificacion de los datos del trabajador involucrado se ha realizado satisfactoriamente.",
                                    "ir_a"=>"incidente/index",
                                    "mensaje_enlace"=>$this->lang->line('aceptar')
                            );
                     
                 }
            }
            
            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control, $this->contenido,$menu, true);                    

            }
        }


        //$this->email->from("ysabelafuentes@gmail.com");
        //$this->email->to("apedraza@confurca.com.ve");
        //$this->email->subject("ASUNTO");
        //$this->email->message("MENSAJE");
        //$this->email->to("apedraza@confurca.com.ve");

    function enviar_correo($inc,$accion){
        
        $this->email->from($this->params->obtener_param($this->aplicacion,"correo_smtp_usuario_remitente"),$this->params->obtener_param($this->aplicacion,"correo_smtp_titulo_remitente"));

        $infor = new TInformacion();
        if ($accion == "Agregar"){
            $this->email->subject($this->params->obtener_param($this->aplicacion,"AsuntoCorreoRegistroIncidente"));
            $links_correo = $infor->obtener_formato_de($this->aplicacion,"Correo Registro Incidente", "formato")->c_contenido_pub;
            $this->email->to($this->usuario->c_usuario."@confurca.com.ve, ".$this->params->obtener_param($this->aplicacion,"correo_smtp_usuario_destinatario"));
        }else{
            $this->email->subject($this->params->obtener_param($this->aplicacion,"AsuntoCorreoModificacionIncidente"));
            $links_correo = $infor->obtener_formato_de($this->aplicacion,"Correo Modificacion Incidente", "formato")->c_contenido_pub;
            $this->email->to($this->usuario->c_usuario."@confurca.com.ve, ".$this->params->obtener_param($this->aplicacion,"correo_smtp_usuario_destinatario_gerentessst"));
        }

        //echo $links_correo."<br><br>";
        $links_correo = str_replace("NOMBRE_USUARIO", $this->usuario->c_usuario, $links_correo);
        $nombre_grupo = "";
        foreach ($this->usuario->grupos as $value) {
            $nombre_grupo = $nombre_grupo + $value->c_descripcion;
        }
        $links_correo = str_replace("NOMBRE_GRUPO", $nombre_grupo, $links_correo);
        $links_correo = str_replace("CODIGO_INC", $inc->TLocalidad->c_nombre.$inc->cpk_accidente, $links_correo);
        $links_correo = str_replace("PROYECTO_INC", $inc->TLocalidad->c_nombre, $links_correo);
        $links_correo = str_replace("FECHA_INC", date('d-m-Y', strtotime($inc->c_fecha_accidente)), $links_correo);
        $links_correo = str_replace("HORA_INC", $inc->c_hora_accidente, $links_correo);
        $links_correo = str_replace("TIPO_INC", $inc->TTipoEvento->c_nombre_tipo_evento, $links_correo);
        $links_correo = str_replace("DESCRIPCION_INC", $inc->c_descripcion_accidente, $links_correo);
        
        $trab_inv = "";
        foreach ($inc->TAccidenteTrabajador as $trab) {
            $trab_inv = $trab_inv.$trab->TAntecedenteLaborale->TTrabajador->c_nombre." ".$trab->TAntecedenteLaborale->TTrabajador->c_apellido.",";
        }
        
        $links_correo = str_replace("TRABAJADORES_INC", $trab_inv, $links_correo);

        $contenido = $links_correo;
        
        $this->email->message($contenido);
        //echo utf8_decode($contenido)."<br><br>";

        if(!$this->email->send()){
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "No se pudo enviar el correo de notificacion.<br>".show_error($this->email->print_debugger());
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                        return;
        }
        
        
        /*
        
        if($this->email->send()){
            echo 'Email enviado.';
        }else{
            show_error($this->email->print_debugger());
        }
*/

    }    
                
    
    function buscarTrabajadores($proyecto) {    
        
    	$trabajadores=Doctrine_Query::create()
                ->from("VwTrabajadorAntecedente ta")
                ->where("ta.estado_trab<>?","R")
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
    
    //funciona que busca los datos del incidente
    function buscarIncidente($id) {
        
        return $incidente = Doctrine :: getTable("TAccidente")->findOneByCpk_accidente($id);

    }  
    
    //funciona que busca los datos del trabajador involucrado con los del incidente
    function buscarTrabajadorIncidente($id) {
        
    	$incidente_trabajador=Doctrine_Query::create()
                //->select("t.cpk_cedula, t.c_nombre, t.c_apellido")
                ->from("TAccidenteTrabajador ac, ac.TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
                ->where("ac.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
                ->addWhere("a.cpk_accidente=?",$id)
                //3 - nro del tipo de clasificacion de accidente "Incidentes"
                ->addWhere("tcla.cpk_tcacc=?",3) 
                ->execute()->getFirst();   
        
        return $incidente_trabajador; 
        
    }  
    
  
    function buscarTestigos($id) {
        
       $testigos=Doctrine_Query::create()
                ->from("TTestigo t")
                ->where("t.cfkn_accidente=?",$id)
                ->execute();
                               
        return $t = $testigos;        

    } 

    
    
    function buscarComite($id) {
        
       $comite=Doctrine_Query::create()
                ->from("TComiteInvestigacion c")
                ->where("c.cfkn_accidente_laboral=?",$id)
                ->execute();
                               
        return $t = $comite;        

    } 
    
    function buscarResponsables($id) {
        
       $responsables=Doctrine_Query::create()
                ->from("TResponsable r")
                ->where("r.cfkn_accidente=?",$id)
                ->execute();
       
        return $r = $responsables;        

    }   

    function buscarTrabajadoresInvolucrados($id) {
        
       $trab_inv=Doctrine_Query::create()
                ->from("TAccidenteTrabajador at")
                ->where("at.cfkn_accidente=?",$id)
                ->execute();

        return $t = $trab_inv;        
    }   
    
        
    function detalleIncidente($start=0,$id) {
        $this->mostrar_informacion($start,$id,"Ver");
    }        
    
    
    function modificarIncidente($start=0,$id) {
        $this->mostrar_informacion($start,$id,"Modificar");
    }
    
    
    
    function mostrar_informacion($start,$id, $accion) {
        
        
        try {
            
            if ($this->trabajador != ""){
                $incidente = $this->buscarTrabajadorIncidente($id);
                if (($this->trabajador->cfkn_localidad == 1) or ($this->trabajador->cfkn_localidad == 23)){
                    $proyecto = array(1,23); //oficina y patio barcelona
                }else{
                    $proyecto = $this->trabajador->cfkn_localidad; //cualquier otro proyecto unico
                }
            }else{
                $incidente = $this->buscarIncidente($id);
                if (($incidente->cfkn_localidad == 1) or ($incidente->cfkn_localidad == 23)){
                    $proyecto = array(1,23); //oficina y patio barcelona
                }else{
                    $proyecto = $incidente->cfkn_localidad; //cualquier otro proyecto unico
                }
            }    
            
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);                
            return;
        }
        
        try {        
            
                $inc=Doctrine_Query::create()
                ->from("TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
                ->where("tcla.cpk_tcacc=?",3) //3 - nro del tipo de clasificacion de accidente "Incidentes"
                ->whereIn("a.cfkn_localidad", $proyecto)
                ->orderBy("a.cpk_accidente asc")
                ->execute();
                $data["codigo_inc"] = $inc;
            
                $causas=Doctrine_Query::create()
                ->from("TCausa c")
                ->where("c.c_activo=?",1)
                ->orderBy("c.c_nombre_causa asc")
                ->execute();
                $data["causa"] = $causas;
                
                $tipo_evento=Doctrine_Query::create()
                ->from("TTipoEvento e")
                ->where("e.c_activo=?",1)
                ->orderBy("e.c_nombre_tipo_evento asc")
                ->execute();
                $data["tipo_evento"] = $tipo_evento;

                $incapacidad=Doctrine_Query::create()
                ->from("TIncapacidad i")
                ->where("i.c_activo=?",1)
                //->orderBy("i.c_nombre_incapacidad asc")
                ->execute();
                $data["incapacidad"] = $incapacidad;

                $desviacion=Doctrine_Query::create()
                ->from("TDesviacionSeguridad d")
                ->where("d.c_activo=?",1)
                ->orderBy("d.c_nombre_desviacion asc")
                ->execute();
                $data["desviacion"] = $desviacion;
                //para no seleccionar alguna desviacion en especifico
                $data["select_desviacion"] = "";

                $condicion=Doctrine_Query::create()
                ->from("TCondicionInsegura c")
                ->where("c.c_activo=?",1)
                ->orderBy("c.c_nombre_condicion asc")
                ->execute();
                $data["condicion"] = $condicion;

                $localidad=Doctrine_Query::create()
                ->from("TLocalidad l")
                //->where("c.c_activo=?",1)
                ->where("1=1")
                ->orderBy("l.c_nombre asc")
                ->execute();
                $data["localidad"] = $localidad;

                $agente=Doctrine_Query::create()
                ->from("TAgenteCausal a")
                ->where("a.c_activo=?",1)
                ->orderBy("a.c_nombre_agente asc")
                ->execute();
                $data["agente"] = $agente;
                
        } catch (Doctrine_Exception $e) {

                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); // este mensaje ya esta configurado en los archivos de idiomas
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido .= $this->load->view("mensajes/mensaje_errores",$mensaje,true);
        }                   

        
        $data["testigo"] = $this->buscarTrabajadores($this->localidades_usuario);
        $data["testigo_seleccionado"] = $this->buscarTestigos($id);
        
        
//        $data["responsable"] = $this->buscarTrabajadores($this->localidades_usuario);
//        $data["responsable_seleccionado"] = $this->buscarResponsables($id);
                
        $data["comite"] = $this->buscarTrabajadores($this->localidades_usuario);
        $data["comite_seleccionado"] = $this->buscarComite($id);
       
        //---PARA LLENAR COMBO DE RESPONSABLE DE LAS ACCIONES CON TODOS TRABAJADORES
        $array_responsables = $this->buscarTrabajadores($this->localidades_usuario);
        $data["nro_array_resp_accion"] = $array_responsables->count();
        $data["responsable"] = $array_responsables;
                        
        
        $ced = array();
        $nom = array();
        $ap = array();
        foreach ($array_responsables as $item){
            $ced[] = $item->cpk_cedula; 
            $nom[] = $item->c_nombre; 
            $ap[] = $item->c_apellido; 
        }

        $salida_ced = implode("-",$ced);
        $salida_nom = implode("-",$nom);
        $salida_ap = implode("-",$ap);
        $data["array_cedula_resp"] = $salida_ced; 
        $data["array_nombre_resp"] = $salida_nom; 
        $data["array_apellido_resp"] = $salida_ap; 
        //---HASTA AQUI

        //ACCIONES       
        $ta = new TAccione();
        $acciones = $ta->obtener_todos_por_accidente($id);
        $data["total_acciones"]=$acciones->count();
        $data["select_accion_seg"]=$acciones;         

        $tsa = new TSeguimientoAccion();
        $seguimientos = $tsa->obtener_todos_por_accidente($id);
        $data["total_seguimientos"]=$seguimientos->count();
        $data["select_seguimiento"]=$seguimientos;                         
        
        $data["nuevo_inc"] = "";
        $data["accion"] = $accion;
        $data["start"]=$start;
        $data["trabajador_select"] = $this->trabajador;
        
                
        if ($this->trabajador != ""){

                    $data["select_localidad"]=$incidente->TAccidente->cfkn_localidad;
                    $data["select_causa"]=$incidente->TAccidente->cfkn_causa;                
                    $data["select_tipo_evento"]=$incidente->TAccidente->cfkn_tipo_evento;                
                    $data["select_desviacion"]=$incidente->TAccidente->cfkn_desviacion;                
                    $data["select_condicion"]=$incidente->TAccidente->cfkn_condicion;                
                    $data["select_agente"]=$incidente->TAccidente->cfkn_agente;                
                    
                    //mostra datos del incidente
                    $data["select_inc"] = $id;
                    
                    
                    //if ($accion != "Modificar"){
                        $data["fechaInc"]=date('d-m-Y', strtotime($incidente->TAccidente->c_fecha_accidente));
                    /*}else{
                        $data["fecha"]=date('d-m-Y', strtotime($accidente->c_fecha_accidente));                
                    }*/
                    
                    $data["hora"]=$incidente->TAccidente->c_hora_accidente;
                    $data["labor_inc"]=$incidente->TAccidente->c_labor_acc;
                    $data["causa_inmediata"]=$incidente->TAccidente->c_causa_inmediata;                
                    $data["causa_raiz"]=$incidente->TAccidente->c_causa_raiz;                
                    $data["descripcion"]=$incidente->TAccidente->c_descripcion_accidente;                
                    $data["observacion"]=$incidente->TAccidente->c_observacion;
                    //$data["accion_correctiva"]=$incidente->TAccidente->c_accion_correctiva;
                    //$data["fecha_ejecucion"]=date('d-m-Y', strtotime($incidente->TAccidente->c_fecha_ejecucion_accion));
                    //$data["fecha_propuesta"]=date('d-m-Y', strtotime($incidente->TAccidente->c_fecha_propuesta_accion));

                    //mostrar datos de costos por incidente
                    $data["ambiente"] = $incidente->TAccidente->c_costo_ambiente;
                    $data["maquinaria"] = $incidente->TAccidente->c_costos_infraestructura;
                    
                    ///* mostrar los datos del incidente del trabajador
                    $data["labor_trab"]=$incidente->c_labor_trabajador;
                    
                    $data["id"] = $id;

                    $this->contenido = $this->contenido . $this->load->view("incidentes/form_trabajador_incidente",$data,true);
                    
        }else{

                    $data["trab_inv"] = $this->buscarTrabajadores();
                    $data["trab_inv_seleccionado"] = $this->buscarTrabajadoresInvolucrados($id);
                    
                    $data["select_localidad"]=$incidente->cfkn_localidad;
                    $data["select_causa"]=$incidente->cfkn_causa;                
                    $data["select_tipo_evento"]=$incidente->cfkn_tipo_evento;                
                    $data["select_desviacion"]=$incidente->cfkn_desviacion;                
                    $data["select_condicion"]=$incidente->cfkn_condicion;                
                    $data["select_agente"]=$incidente->cfkn_agente;                
                    
                    /* mostra datos del incidente */
                    $data["select_inc"] = $incidente->cpk_accidente;

                    $data["fechaInc"]=date('d-m-Y', strtotime($incidente->c_fecha_accidente));

                    $data["hora"]=$incidente->c_hora_accidente;
                    $data["labor_inc"]=$incidente->c_labor_acc;
                    $data["causa_inmediata"]=$incidente->c_causa_inmediata;                
                    $data["causa_raiz"]=$incidente->c_causa_raiz;                
                    $data["descripcion"]=$incidente->c_descripcion_accidente;                
                    $data["observacion"]=$incidente->c_observacion;
                    //$data["accion_correctiva"]=$incidente->c_accion_correctiva;
                    //$data["fecha_ejecucion"]=date('d-m-Y', strtotime($incidente->c_fecha_ejecucion_accion));
                    //$data["fecha_propuesta"]=date('d-m-Y', strtotime($incidente->c_fecha_propuesta_accion));

                    /* mostrar datos de costos por incidente */
                    $data["ambiente"] = $incidente->c_costo_ambiente;
                    $data["maquinaria"] = $incidente->c_costos_infraestructura;

                    $data["id"] = $incidente->cpk_accidente;

                    $this->contenido = $this->contenido . $this->load->view("incidentes/form_incidente",$data,true);

        }

            
        $menu = $this->plantilla->crearmenu(1);            
        $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);                
            
    }

    function buscar_codigosincidentes($id) {
        
        $inc=Doctrine_Query::create()
        ->from("TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
        ->where("a.cpk_accidente=?",$id)
        //3 - nro del tipo de clasificacion de accidente "Incidentes"
        ->addWhere("tcla.cpk_tcacc=?",3) 
        //->whereIn("a.cfkn_localidad", $this->localidades_usuario)
        ->execute()->getFirst();
        return $inc;
    }     
    


    //funcion para eliminar un incidente completo
    function eliminarIncidente($start=0,$id){        
    
            $incidente = $this->buscarIncidente($id);
                    
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            


            if($incidente->TComiteInvestigacion != null && sizeOf($incidente->TComiteInvestigacion) > 0) {
                                foreach($incidente->TComiteInvestigacion as $item) {
                                    try {
                                        $item->delete();
                                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_comite_investigacion", $item->cpk_comite_investigacion, "cpk_comite_investigacion", $item->exportTo('yml'), NULL);                            
                                        if ($auditoria != ""){
                                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_comite_investigacion Id_Nro = $item->cpk_comite_investigacion, no se registro."."<br>".$auditoria;
                                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                            return;
                                        }                  
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "No se eliminaron los trabajadores de comite asociados al incidente"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                                        
                                }
                                
            }                

/*            
            if($incidente->TResponsable != null && sizeOf($incidente->TResponsable) > 0) {
                                foreach($incidente->TResponsable as $item) {
                                    try {
                                        $item->delete();
                                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_responsable", $item->cpk_responsable, "cpk_responsable", $item->exportTo('yml'), NULL);                            
                                        if ($auditoria != ""){
                                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_responsable Id_Nro = $item->cpk_responsable, no se registro."."<br>".$auditoria;
                                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                            return;
                                        }  
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "No se eliminaron los trabajadores responsables de las acciones correctivas asociados al incidente"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                                        
                                }
            }                
*/
            
                    //eliminar datos de las acciones y sus responsables
                    if($incidente->TAccione != null && sizeOf($incidente->TAccione) > 0) {
                        foreach($incidente->TAccione as $item) {                            
                            foreach($item->TResponsableAccion as $item2) {
                                $item2->delete();
                                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_responsable_accion", $item2->cpk_responsable_accion, "cpk_responsable_accion", $item2->exportTo('yml'), NULL);                            
                                if ($auditoria != ""){
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_responsable_accion Id_Nro = $item2->cpk_responsable_accion, no se registro."."<br>".$auditoria;
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                }                                                                              
                            }
                            $item->delete();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_acciones", $item->cpk_accion, "cpk_accion", $item->exportTo('yml'), NULL);                            
                            if ($auditoria != ""){
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_acciones Id_Nro = $item->cpk_accion, no se registro."."<br>".$auditoria;
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                            }                  
                        }
                    }
                    

                    //eliminar datos de los seguimientos de las acciones del accidente
                    if($incidente->TSeguimientoAccion != null && sizeOf($incidente->TSeguimientoAccion) > 0) {
                        foreach($incidente->TSeguimientoAccion as $item) {                            
                            $item->delete();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "TSeguimientoAccion", $item->cpk_seg_accion, "cpk_seg_accion", $item->exportTo('yml'), NULL);                            
                            if ($auditoria != ""){
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en TSeguimientoAccion Id_Nro = $item->cpk_seg_accion, no se registro."."<br>".$auditoria;
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                            }                  
                        }
                    }
            
            
            if($incidente->TTestigo != null && sizeOf($incidente->TTestigo) > 0) {
                                foreach($incidente->TTestigo as $item) {
                                    try {
                                        $item->delete();
                                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_testigo", $item->cpk_testigo, "cpk_testigo", $item->exportTo('yml'), NULL);                            
                                        if ($auditoria != ""){
                                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_testigo Id_Nro = $item->cpk_testigo, no se registro."."<br>".$auditoria;
                                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                            return;
                                        }                  
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "No se eliminaron los testigos asociados al incidente"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                                        
                                }
            }                

            if($incidente->TAccidenteTrabajador != null && sizeOf($incidente->TAccidenteTrabajador) > 0) {
                                foreach($incidente->TAccidenteTrabajador as $item) {
                                    try {
                                        $item->delete();
                                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_accidente_trabajador", $item->cpk_accidente_trabajador, "cpk_accidente_trabajador", $item->exportTo('yml'), NULL);                            
                                        if ($auditoria != ""){
                                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_accidente_trabajador Id_Nro = $item->cpk_accidente_trabajador, no se registro."."<br>".$auditoria;
                                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                            return;
                                        }                  
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "No se eliminaron los trabajadores asociados al incidente"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                                        
                                }
            }                

            
            try {
                $incidente->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_accidente", $incidente->cpk_accidente, "cpk_accidente", $incidente->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_accidente Id_Nro = $incidente->cpk_accidente no se registro."."<br>".$auditoria;
                                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                            return;
                }                  
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                $conn->rollback();
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "No se elimino el incidente."."<br>".$e->getMessage();
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                return;
            }                


            $conn->commit();
            
            $mensaje = array(
                "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                "mensaje_exito"=>"La eliminacion de los datos del incidente y los trabajadores involucrados se ha realizado satisfactoriamente.",
                "ir_a"=>"incidente/listar/".$start,
                "mensaje_enlace"=>$this->lang->line('aceptar')
            );
            
            
            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control, $this->contenido,$menu, true);                    

    }


    //funcion para eliminar un trabajador asociado a un incidente completo
    function eliminarIncidenteTrabajador($start=0,$id){        
    
            $incidente = $this->buscarTrabajadorIncidente($id);
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            
            try {
               $incidente->delete();
               $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_accidente_trabajador", $incidente->cpk_accidente_trabajador, "cpk_accidente_trabajador", $incidente->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_accidente_trabajador Id_Nro = $incidente->cpk_accidente_trabajador, no se registro."."<br>".$auditoria;
                                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                            return;
                }                  
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "No se elimino el trabajador asociado al incidente".$incidente->TAccidente->cpk_accidente."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
            }                


            $conn->commit();
            
            $mensaje = array(
                "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                "mensaje_exito"=>"La eliminacion de los datos del trabajador involucrado en el incidente se ha realizado satisfactoriamente.",
                "ir_a"=>"incidente/listar/".$start,
                "mensaje_enlace"=>$this->lang->line('aceptar')
            );
            
            
            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control, $this->contenido,$menu, true);                    

    }
    
    
    
    
    

}

?>
