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

class Accidente extends Controller {

    var $contenido; // variable para guardar las vistas que se van a mostrar
    var $control; // nro del menu
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $trabajador; //variable para guardar el trabajador seleccionado a registrar accidente
    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $aplicacion;
    //variables para envio de correo (registro y modificacion de accidentes)
    var $config_mail;
    //var $CI;
            
    function __construct() {
	parent :: Controller();
        //$this->CI=& get_instance();
	$this->contenido = "";
        $this->control = 2;
        $this->load->library("plantilla");
        $this->load->library('form_validation');                
        $this->lang->load('es','es');
           
        
        /* Para agarrar la cedula del trabjador al que se le van a mostrar y agregar accidentes */        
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

        
        
         $data["titulo_evento"] = "Accidente";
         $data["cedula"] = $this->trabajador->TTrabajador->cpk_cedula;
         $data["nombre"] = $this->trabajador->TTrabajador->c_nombre." ".$this->trabajador->TTrabajador->c_apellido;         
         $data["evento"] = "Accidente";         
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

/* 
    //CON PROTOCOLO GMAIL        
        $this->config_mail['protocol'] = "smtp";
        $this->config_mail['smtp_host'] = "ssl://smtp.gmail.com";         
        $this->config_mail['smtp_port'] = "465";
        $this->config_mail['smtp_user'] = "ysabelafuentes@gmail.com";
        $this->config_mail['smtp_pass'] = "cosi132bella798";
*/ 
        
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
            $q->addWhere("tcla.cpk_tcacc<>?",3); //3 - nro del tipo de clasificacion de accidente "Incidentes"
            $q->whereIn("a.cfkn_localidad", $this->localidades_usuario);
            $q->orderBy("a.c_fecha_accidente DESC");
            $accidentes_todos = $q->execute()->count();
            $q->limit($this->limit)->offset($start);
            $t_accidentesDAO = $q->execute();
            
            
            $links=array(
                    "agregar"=>"accidente/agregar/".$start,
                    "modificar"=>"accidente/modificarAccidente/".$start,
                    "eliminar"=>"accidente/eliminarAccidenteTrabajador/".$start,
                    "detalles"=>"accidente/detalleAccidente/".$start,
                    "agregar_reposo"=>"reposo/agregar/0/A"
            );
            
        }else{
            //echo "no hay seleccion";
            $q = Doctrine_Query :: create();
            $q->from("TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla");
            //$q->where("a.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula);
            $q->where("tcla.cpk_tcacc<>?",3); //3 - nro del tipo de clasificacion de accidente "Incidentes"
            $q->whereIn("a.cfkn_localidad", $this->localidades_usuario);
            $q->orderBy("a.c_fecha_accidente DESC");
            $accidentes_todos = $q->execute()->count();
            $q->limit($this->limit)->offset($start);
            $t_accidentesDAO = $q->execute();

            $links=array(
                    "modificar"=>"accidente/modificarAccidente/".$start,
                    "eliminar"=>"accidente/eliminarAccidente/".$start,
                    "detalles"=>"accidente/detalleAccidente/".$start
            );
            
            
        }


        $this->load->library('pagination');
        $config['base_url'] = site_url("accidente/listar/");
        $config['total_rows'] = $accidentes_todos;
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
            "t_accidentesDAO"=>$t_accidentesDAO
        );

                        
        $this->contenido = $this->contenido . $this->load->view("accidentes/listar_accidentes",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1); 
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
        
    }
    
    

    function agregar($start=0,$id_acc="") {

        
            try {
                
                //solo va a traer el listado de los trabajadores del proyecto al que pertenece el trabajador seleccionado
                if (($this->trabajador->cfkn_localidad == 1) or ($this->trabajador->cfkn_localidad == 23)){
                    $proyecto = array(1,23); //oficina y patio barcelona
                }else{
                    $proyecto = $this->trabajador->cfkn_localidad; //cualquier otro proyecto unico
                }
                
                
                $acc=Doctrine_Query::create()
                ->from("TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
                //->where("a.cpk_accidente=?",$id_acc)
                //->whereIn("a.cfkn_localidad", $this->localidades_usuario)                
                ->where("tcla.cpk_tcacc<>?",3) //3 - nro del tipo de clasificacion de accidente "Incidentes"
                ->whereIn("a.cfkn_localidad", $proyecto)                        
                //->orderBy("a.c_codigo_accidente asc")
                ->orderBy("a.cpk_accidente asc")
                ->execute();
                $data["codigo_acc"] = $acc;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_acc"] = "";
                
                $clasificacion=Doctrine_Query::create()
                ->from("TClasificacionAccidente c, c.TTipoClasificacionAccidente tcla")
                ->where("c.c_activo=?",1)
                ->addWhere("tcla.cpk_tcacc<>?",3) //3 - nro del tipo de clasificacion de accidente "Incidentes"
                ->orderBy("c.c_nombre_clasificacion asc")
                ->execute();
                $data["clasificacion"] = $clasificacion;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_clasificacion"] = "";
                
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

                $parte_lesionada=Doctrine_Query::create()
                ->from("TParteCuerpoLesionada p")
                ->where("p.c_activo=?",1)
                ->orderBy("p.c_nombre_parte_lesionada asc")
                ->execute();
                $data["parte_lesionada"] = $parte_lesionada;
                //para no seleccionar alguna parte en especifico
                $data["select_parte_lesionada"] = "";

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
                //->where("1=1")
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
                
                //$data["responsable_seleccionado"] = "";
                
                $data["testigo"] = $this->buscarTrabajadores($this->localidades_usuario);
                $data["select_testigo"] = "";

                $data["comite"] = $this->buscarTrabajadores($this->localidades_usuario);
                $data["select_comite"] = "";
                    
                $data["labor_acc"] = "H";
                $data["labor_trab"] = "H";
                
                $data["directos"] = 0;
                $data["indirectos"] = 0;
                $data["costos_gastos_medicos"] = 0;
                $data["ambiente"] = 0;
                $data["maquinaria"] = 0;
                
                
                if ($id_acc != ""){
                
                    try {
                        //para traer los datos del accidente seleccionado
                        //$accidente = $this->buscarEvento($id_codigo_evento);
                        $accidente = $this->buscarAccidente($id_acc);                        
                    } catch (Exception $e) {
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
                        $this->contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $menu = $this->plantilla->crearmenu(1);            
                        $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);                
                        return;
                    }

                    $data["testigo_seleccionado"] = $this->buscarTestigos($id_acc);
                    $data["comite_seleccionado"] = $this->buscarComite($id_acc);                    
                    
                    //ACCIONES       
                    $ta = new TAccione();
                    $acciones = $ta->obtener_todos_por_accidente($id_acc);
                    $data["total_acciones"]=$acciones->count();                    
                    $data["select_accion_seg"]=$acciones;         

                    $tsa = new TSeguimientoAccion();
                    $seguimientos = $tsa->obtener_todos_por_accidente($id_acc);
                    $data["total_seguimientos"]=$seguimientos->count();
                    $data["select_seguimiento"]=$seguimientos;                             
                    
                    /* mostra datos del accidente */
                    $data["select_acc"] = $accidente->cpk_accidente;
                    $data["labor_acc"]=$accidente->c_labor_acc;
                    $data["fechaAcc"]=date('d-m-Y', strtotime($accidente->c_fecha_accidente));
                    $data["hora"]=$accidente->c_hora_accidente;
                    $data["select_clasificacion"]=$accidente->cfkn_clasificacion;                
                    $data["select_causa"]=$accidente->cfkn_causa;                
                    $data["select_tipo_evento"]=$accidente->cfkn_tipo_evento;                
                    $data["select_desviacion"]=$accidente->cfkn_desviacion;                
                    $data["select_condicion"]=$accidente->cfkn_condicion;                
                    $data["select_agente"]=$accidente->cfkn_agente;                
                    $data["causa_inmediata"]=$accidente->c_causa_inmediata;                
                    $data["causa_raiz"]=$accidente->c_causa_raiz;                
                    $data["descripcion"]=$accidente->c_descripcion_accidente;                
                    $data["observacion"]=$accidente->c_observacion;
                    //$data["accion_correctiva"]=$accidente->c_accion_correctiva;
                    //$data["fecha_ejecucion"]=date('d-m-Y', strtotime($accidente->c_fecha_ejecucion_accion));
                    //$data["fecha_propuesta"]=date('d-m-Y', strtotime($accidente->c_fecha_propuesta_accion));
                    /* mostrar datos de tiempo perdido */
                    $data["dias_perdidos"] = $accidente->c_dias_perdidos;
                    $data["dias_cargados"] = $accidente->c_dias_cargados;
                    /* mostrar datos de costos por accidente */
                    $data["directos"] = $accidente->c_costos_directos;
                    $data["indirectos"] = $accidente->c_costos_indirectos;
                    $data["costos_gastos_medicos"] = $accidente->c_costos_gastos_medicos;
                    $data["ambiente"] = $accidente->c_costo_ambiente;
                    $data["maquinaria"] = $accidente->c_costos_infraestructura;

                                        
                    /*$data["select_parte_lesionada"]=$accidente->cfkn_parte_lesionada;                
                    $data["select_incapacidad"]=$accidente->cfkn_incapacidad;                
                    if ($accidente->c_muerte == 1){
                        $data["muerte"] = $accidente->c_muerte;
                        $data["fechaMuerte"] = date('d-m-Y', strtotime($accidente->c_fecha_muerte));
                    }*/
                    
                    
                    $data["nuevo_evento"] = "";
                    $data["select_codigo_evento"] = $id_codigo_evento;
                    $data["id"] = $accidente->cpk_accidente;
                    
                    
                }else{
                    
                    $data["nuevo_acc"] = 1;
                    $data["select_acc"] = "";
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
            
            $this->contenido = $this->contenido.$this->load->view("accidentes/form_trabajador_accidente",$data,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        

    }    
    
   
    //funcion que verifica si este usuario ya ha sido registrado
    //function _verificarAccidenteRegistrado($fecha)
    function _verificarAccidenteRegistrado($evento)
    {
        //verificando en la tabla accidente
        //$accidenteDAO=Doctrine::getTable("TAccidente");
        $accidente=Doctrine_Query::create()
        ->from("TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
        ->where("a.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)        
        ->addWhere("tcla.cpk_tcacc<>?",3) //3 - nro del tipo de clasificacion de accidente "Incidentes" 
        //->addWhere("a.c_fecha_accidente=?",date('Y-m-d', strtotime($fecha)))
        ->addWhere("a.cfkn_codigo_evento=?",$evento)
        ->execute();
        //-----

        $tamaÃ±o = $accidente->count();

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
    
    
    //funcion para el registro de los datos de accidentes del trabajador.
    function registro_accidente(){        

        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $nuevo_acc = $this->input->post("nuevo_acc");
        $this->form_validation->set_rules("nuevo_acc", "Nuevo Acc");
        
        /*if (($nuevo_acc == "") && ($accion == "Agregar")){ //si se selecciona un codigo de accidente
            $this->form_validation->set_rules('codigo_acc', "Codigo Acc.", 'required|callback__verificarAccidenteRegistrado');
        }else{
            $this->form_validation->set_rules('codigo_acc', "Codigo Acc.");
        }*/

        $this->form_validation->set_rules('codigo_acc', "Codigo Acc.");

        $this->form_validation->set_rules('accion',"Accion");
        $accion = $this->input->post("accion");

        //DATOS DEL ACCIDENTE
        if ((($this->trabajador != "") && ($accion == "Agregar")) || (($this->trabajador == "") && ($accion == "Modificar"))){ 
        //if ($accion == "Agregar"){
            //if ($accion == "Agregar")
                $this->form_validation->set_rules('fechaAcc', "Fecha Acc.", 'required');
            $this->form_validation->set_rules('hora', "Hora Acc.", 'required');
            //$this->form_validation->set_rules("localidad", "Proyecto", "required");
            $this->form_validation->set_rules('labor_acc',"Tipo Labor Acc.", 'required');
            $this->form_validation->set_rules('clasificacion',"Clasificacion", 'required');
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

            $this->form_validation->set_rules('dias_perdidos',"Dias Perdidos", 'numeric');
            $this->form_validation->set_rules('dias_cargados',"Dias Cargados", 'numeric');

            $this->form_validation->set_rules('directos',"Costos Directos (00.00)", 'numeric');
            $this->form_validation->set_rules('indirectos',"Costos Indirectos (00.00)", 'numeric');
            $this->form_validation->set_rules('costos_gastos_medicos',"Costos x Gastos Medicos (00.00)", 'numeric');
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
            $this->form_validation->set_rules('parte_lesionada',"Parte Lesionada", 'required');
            $this->form_validation->set_rules('incapacidad',"Incapacidad", 'required');
            $this->form_validation->set_rules('labor_trab',"Tipo Labor Trabajador", 'required');
        
        }
        //validando accidente ya registrado
        $this->form_validation->set_message('_verificarAccidenteRegistrado', "El Trabajador ya tiene registrado una accidente con el mismo codigo de evento.");
        $this->form_validation->set_message('_alMenosUnaAccion', "Debe registrar al menos una accion");
        
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        //si hay error en los datos
        if ($this->form_validation->run() == FALSE){
            
            if ($accion == "Agregar"){
                $this->agregar();
            }else{
                $this->modificarAccidente(0,$this->input->post("codigo_acc"));
            }
        
        }else{ // si todos los datos estan correctos

            //creando registro nuevo registro de accidentes
            if ($accion == "Agregar"){
                
                if ($nuevo_acc != ""){// si el accidente                
                    $accidente = new TAccidente();
                    $sqlanterior = NULL;
                    $accidente->c_fecha_accidente=date('Y-m-d', strtotime($this->input->post("fechaAcc")));
                    $accidente->c_codigo_accidente = "COD-";
                }else{
                    $accidente = $this->buscarAccidente($this->input->post("id"));
                    $accidente->c_codigo_accidente = $this->input->post("codigo_acc");
                }
            }

            //Buscado Registro de Accidente a Modificar
            if ($accion == "Modificar"){
                    $accidente = $this->buscarAccidente($this->input->post("id"));
                    $sqlanterior = $accidente->exportTo('yml');
            }
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            
            if ((($this->trabajador != "") && ($accion == "Agregar")) || (($this->trabajador == "") && ($accion == "Modificar"))){ 
            
            //if (($this->trabajador != "") && ($accion == "Agregar")){
                if ((($nuevo_acc != "")&&($accion == "Agregar"))||(($nuevo_acc == "")&&($accion == "Modificar"))){               
                
                    // registrar datos basicos 
                    $accidente->c_hora_accidente=$this->input->post("hora");
                    $accidente->c_descripcion_accidente=$this->input->post("descripcion");
                    $accidente->c_labor_acc = $this->input->post("labor_acc");
                    $accidente->c_causa_inmediata=$this->input->post("causa_inmediata");
                    $accidente->c_causa_raiz=$this->input->post("causa_raiz");
                    $accidente->c_observacion=$this->input->post("observacion");
                    $accidente->cfkn_clasificacion=$this->input->post("clasificacion");
                    $accidente->cfkn_causa=$this->input->post("causa");
                    $accidente->cfkn_tipo_evento=$this->input->post("tipo_evento");
                    $accidente->cfkn_desviacion=$this->input->post("desviacion");
                    $accidente->cfkn_condicion=$this->input->post("condicion");
                    $accidente->cfkn_agente=$this->input->post("agente");          
                    if ($accion == "Agregar"){
                        $accidente->cfkn_localidad=$this->trabajador->cfkn_localidad; 
                    }
                    
                    // registrar acciones 
                    //$accidente->c_accion_correctiva=$this->input->post("accion_correctiva");
                    //$accidente->c_fecha_ejecucion_accion =date('Y-m-d', strtotime($this->input->post("fecha_ejecucion")));
                    //$accidente->c_fecha_propuesta_accion=date('Y-m-d', strtotime($this->input->post("fecha_propuesta")));

                    // registrar tiempo perdido 
                    $accidente->c_dias_perdidos=$this->input->post("dias_perdidos");
                    $accidente->c_dias_cargados=$this->input->post("dias_cargados");

                    // registrar costos por accidente 
                    $accidente->c_costos_directos=$this->input->post("directos");
                    $accidente->c_costos_indirectos=$this->input->post("indirectos");
                    $accidente->c_costos_gastos_medicos=$this->input->post("costos_gastos_medicos");
                    $accidente->c_costo_ambiente=$this->input->post("ambiente");
                    $accidente->c_costos_infraestructura=$this->input->post("maquinaria");

                    //no se puede tomar directamente del input text porque esta "disable" y no permite tomar los datos.
                    //$accidente->c_costo_total=$this->input->post("costo_total");
                    $accidente->c_costo_total=$accidente->c_costos_directos+$accidente->c_costos_indirectos+$accidente->c_costos_gastos_medicos+$accidente->c_costo_ambiente+$accidente->c_costos_infraestructura;

                    //eliminar datos del comite de investigacion del accidente
                    if($accidente->TComiteInvestigacion != null && sizeOf($accidente->TComiteInvestigacion) > 0) {
                                foreach($accidente->TComiteInvestigacion as $item) {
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

                    //eliminar datos de los testigos del accidente
                    if($accidente->TTestigo != null && sizeOf($accidente->TTestigo) > 0) {
                        foreach($accidente->TTestigo as $item) {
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
                    if($accidente->TAccione != null && sizeOf($accidente->TAccione) > 0) {
                        foreach($accidente->TAccione as $item) {                            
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
                    if($accidente->TSeguimientoAccion != null && sizeOf($accidente->TSeguimientoAccion) > 0) {
                        foreach($accidente->TSeguimientoAccion as $item) {                            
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
                        $accidente->save();
                        $sqlactual = $accidente->exportTo('yml');
                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", " t_accidente", $accidente->cpk_accidente, "cpk_accidente", $sqlanterior, $sqlactual);                            
                        if ($auditoria != ""){
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en  t_accidente Id_Nro = $accidente->cpk_accidente, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                            return;
                        }                  

                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "No se registro el accidente."."<br>".$e->getMessage();
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                         return;
                    }                

                        //registrando auditoria
                        //$this->load->library("auditoria");
                        //$this->auditoria->crearauditoria($idUsuario, "Registrar Suscripcion)", "TSuscripcion", $suscripcion->cpk_suscripcion);


                    $comite = $this->input->post("comite");
                    foreach($comite as $var) {
                        $comiteDAO = new TComiteInvestigacion();                
                        if(!preg_match('/^[-A-Z0-9\., ]+$/iD', $var)) continue; 
                            $cedula_comite = htmlspecialchars($var);

                        $comiteDAO->cfkn_cedula = $cedula_comite;
                        $antecedenteLaboral = new TAntecedenteLaborale();
                        $comiteDAO->cfkn_antecedentes = $antecedenteLaboral->obtener_antecedente_actual($cedula_comite);
                        $comiteDAO->c_evento='A';
                        //$comite->	cfkn_accidente_laboral
                        $comiteDAO->cfkn_accidente_laboral = $accidente;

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
                                $mensaje['mensaje_error'] = "No se registraron los trabajadores de comite asociados al accidente"."<br>".$e->getMessage();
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
                            $testigoDAO->cfkn_accidente = $accidente;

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
                                $mensaje['mensaje_error'] = "No se registraron los testigos asociados al accidente"."<br>".$e->getMessage();
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                        }                    
                    }

                    //resgitrando las acciones
                    $total_acciones=$this->input->post("total_acciones"); 
                    for ($i = 1; $i <= $total_acciones; $i++) {
                        $c_actividad = $this->input->post("actividad".$i);
                        if($c_actividad != "" && $c_actividad != null){
                            $accionesDAO = new TAccione();
                            $accionesDAO->cfkn_accidente = $accidente;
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
                            $seg_accDAO->cfkn_accidente = $accidente;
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
            
            
            //REGISTRANDO LOS DATOS CORRESPONDIENTES DEL ACCIDENTE AL TRABAJADOR
            if ($this->trabajador != ""){

                if ($accion == "Agregar"){
                    $accidente_trabajador = new TAccidenteTrabajador();
                    $sqlanterior = NULL;
                    $accidente_trabajador->cfkn_accidente=$accidente->cpk_accidente;                        
                    $accidente_trabajador->cfkn_cedula=$this->trabajador->TTrabajador->cpk_cedula;                        
                    $accidente_trabajador->cfkn_antecedentes=$this->trabajador;                        
                }

                //Buscado Registro de Accidente a Modificar
                if ($accion == "Modificar"){
                    $accidente_trabajador = $this->buscarTrabajadorAccidente($accidente->cpk_accidente);
                    $sqlanterior = $accidente_trabajador->exportTo('yml');
                }

                $accidente_trabajador->cfkn_incapacidad=$this->input->post("incapacidad");
                $accidente_trabajador->cfkn_parte_lesionada=$this->input->post("parte_lesionada");
                $accidente_trabajador->c_labor_trabajador = $this->input->post("labor_trab");

                if ($this->input->post("muerte") == 1){
                $accidente_trabajador->c_muerte=$this->input->post("muerte");
                $accidente_trabajador->c_fecha_muerte=date('Y-m-d', strtotime($this->input->post("fechaMuerte")));
                }


                    try {
                        $accidente_trabajador->save();
                        $sqlactual = $accidente_trabajador->exportTo('yml');
                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", " t_accidente_trabajador", $accidente_trabajador->cpk_accidente_trabajador, "cpk_accidente_trabajador", $sqlanterior, $sqlactual);                            
                        if ($auditoria != ""){
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en  t_accidente_trabajador Id_Nro = $accidente_trabajador->cpk_accidente_trabajador, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                            return;
                        }                  

                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                        $conn->rollback();
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "No se asocio el accidente al trabajador."."<br>".$e->getMessage();
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                        return;
                    }                
            }   

            $conn->commit();
            
            $this->enviar_correo($accidente,$accion);  
            
            if ($accion == "Agregar"){
                 
                 if ($nuevo_acc == ""){
                     
                            $mensaje = array(
                                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                    "mensaje_exito"=>"El registro de los datos del trabajador involucrado se ha realizado satisfactoriamente.",
                                    "ir_a"=>"accidente/index",
                                    "mensaje_enlace"=>$this->lang->line('aceptar')
                            );

                }else{

                            $mensaje = array(
                                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                    "mensaje_exito"=>"El registro de los datos del accidente y el trabajador involucrado se ha realizado satisfactoriamente.",
                                    "ir_a"=>"accidente/index",
                                    "mensaje_enlace"=>$this->lang->line('aceptar')
                            );

                }
                
                
            }
            
            
            if ($accion == "Modificar"){
                
                 if ($this->trabajador == ""){
                     
                            $mensaje = array(
                                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                    "mensaje_exito"=>"La modificacion de los datos del accidente se ha realizado satisfactoriamente.",
                                    "ir_a"=>"accidente/index",
                                    "mensaje_enlace"=>$this->lang->line('aceptar')
                            );
                     
                 }else{
                     
                            $mensaje = array(
                                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                    "mensaje_exito"=>"La modificacion de los datos del trabajador involucrado se ha realizado satisfactoriamente.",
                                    "ir_a"=>"accidente/index",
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

    function enviar_correo($acc,$accion){
        
        $this->email->from($this->params->obtener_param($this->aplicacion,"correo_smtp_usuario_remitente"),$this->params->obtener_param($this->aplicacion,"correo_smtp_titulo_remitente"));

        $infor = new TInformacion();
        if ($accion == "Agregar"){
            $this->email->subject($this->params->obtener_param($this->aplicacion,"AsuntoCorreoRegistroAccidente"));
            $links_correo = $infor->obtener_formato_de($this->aplicacion,"Correo Registro Accidente", "formato")->c_contenido_pub;
            $this->email->to($this->usuario->c_usuario."@confurca.com.ve, ".$this->params->obtener_param($this->aplicacion,"correo_smtp_usuario_destinatario"));
        }else{
            $this->email->subject($this->params->obtener_param($this->aplicacion,"AsuntoCorreoModificacionAccidente"));
            $links_correo = $infor->obtener_formato_de($this->aplicacion,"Correo Modificacion Accidente", "formato")->c_contenido_pub;
            $this->email->to($this->usuario->c_usuario."@confurca.com.ve, ".$this->params->obtener_param($this->aplicacion,"correo_smtp_usuario_destinatario_gerentessst"));
        }

        //echo $links_correo."<br><br>";
        $links_correo = str_replace("NOMBRE_USUARIO", $this->usuario->c_usuario, $links_correo);
        $nombre_grupo = "";
        foreach ($this->usuario->grupos as $value) {
            $nombre_grupo = $nombre_grupo + $value->c_descripcion;
        }
        $links_correo = str_replace("NOMBRE_GRUPO", $nombre_grupo, $links_correo);
        $links_correo = str_replace("CODIGO_ACC", $acc->TLocalidad->c_nombre.$acc->cpk_accidente, $links_correo);
        $links_correo = str_replace("PROYECTO_ACC", $acc->TLocalidad->c_nombre, $links_correo);
        $links_correo = str_replace("FECHA_ACC", date('d-m-Y', strtotime($acc->c_fecha_accidente)), $links_correo);
        $links_correo = str_replace("HORA_ACC", $acc->c_hora_accidente, $links_correo);
        $links_correo = str_replace("CLASIFICACION_ACC", $acc->TClasificacionAccidente->c_nombre_clasificacion, $links_correo);
        $links_correo = str_replace("TIPO_ACC", $acc->TTipoEvento->c_nombre_tipo_evento, $links_correo);
        $links_correo = str_replace("DESCRIPCION_ACC", $acc->c_descripcion_accidente, $links_correo);
        
        $trab_inv = "";
        foreach ($acc->TAccidenteTrabajador as $trab) {
            $trab_inv = $trab_inv.$trab->TAntecedenteLaborale->TTrabajador->c_nombre." ".$trab->TAntecedenteLaborale->TTrabajador->c_apellido.",";
        }
        
        $links_correo = str_replace("TRABAJADORES_ACC", $trab_inv, $links_correo);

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
    
    //funciona que busca los datos del accidente
    function buscarAccidente($id) {
        
        return $accidente = Doctrine :: getTable("TAccidente")->findOneByCpk_accidente($id);

    }  
    
    //funciona que busca los datos del trabajador involucrado con los del accidente
    function buscarTrabajadorAccidente($id) {
        
    	$accidente_trabajador=Doctrine_Query::create()
                //->from("TAccidenteTrabajador ac, ac.TAccidente a")
                ->from("TAccidenteTrabajador ac, ac.TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
                ->where("ac.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
                ->addWhere("a.cpk_accidente=?",$id)
                //3 - nro del tipo de clasificacion de accidente "Incidentes"
                ->addWhere("tcla.cpk_tcacc<>?",3) 
                ->execute()->getFirst();   
        
        return $accidente_trabajador; 
        
    }  
    
  
    function buscarTestigos($id) {
        
       $testigos=Doctrine_Query::create()
                ->from("TTestigo t")
                ->where("t.cfkn_accidente=?",$id)
                ->execute();
                               
        return $t = $testigos;        

    } 

/* ESTO ES PARA TRATAR DE LLENAR LOS SELECT MULTIPLES CON JQUERY SOLOS
 * PERO NO FUNCIONA, LUEGO YA NO AGARRA EL AMSELECT COMO FUNCIONALIDAD PARA
 * SELECCIONAR LOS NOMBRES
 
    //para llenar el combo de testigos y luego que se muestre la vista
    function consulta_testigos(){
    //function consulta_testigos($id_accidente=0){

        //if ($id_accidente == 1){
            $id_accidente=$this->input->post("e");
        //}
            $accion=$this->input->post("a");
        
        $trabajadores = $this->buscarTrabajadores();    
        /*        
        $trab=array();
        //if ($pais == ""){
            $trab[""]= "Seleccionar";
        //}
        foreach ($trabajadores as $resultado){
            $trab[$resultado->cpk_cedula]= $resultado->c_apellido." ".$resultado->c_nombre;
        }
        */        
/*        
        $testigos=Doctrine_Query::create()
                ->from("TTestigo t")
                ->where("t.cfkn_accidente=?",$id_accidente)
                ->execute();
        /*                        
        $test=array();
        foreach ($testigos as $resultado){
            $test[]= $resultado->cfkn_cedula;
        }
                
        $js = 'id="testigo" class="asmSelect" title="Seleccione Testigos:"';
        */
        //echo form_multiselect("testigo[]", $trab,$test);
        //echo form_dropdown("testigo[]", $trab,$test,'id="testigo" multiple="multiple" class="asmSelect" title="Seleccione Testigos:"');
/*
        $i=0;
        foreach ($trabajadores as $resultado){
            $i++;
            foreach ($testigos as $resultado1){
                if ($resultado1->cfkn_cedula == $resultado->cpk_cedula){
                    //echo "<option id='asm2option$i' rel='asm2option$i' value='$resultado->cpk_cedula' selected>".$resultado->c_apellido." ".$resultado->c_nombre."</option>";        
                    echo "<option value='$resultado->cpk_cedula' selected>".$resultado->c_apellido." ".$resultado->c_nombre."</option>";        
                }else{
                    if ($accion != "Ver"){
                        //echo "<option id='asm2option$i' rel='asm2option$i' value='$resultado->cpk_cedula'>".$resultado->c_apellido." ".$resultado->c_nombre."</option>";        
                        echo "<option value='$resultado->cpk_cedula'>".$resultado->c_apellido." ".$resultado->c_nombre."</option>";        
                    }
                }
            }
        }
        
        
    }

    
    
    //para llenar el combo de responsables y luego que se muestre la vista
    function consulta_responsables(){

        //if ($id_accidente == 1){
            $id_accidente=$this->input->post("e");
        //}
        
        $trabajadores = $this->buscarTrabajadores();    
        
        $trab=array();
        //if ($pais == ""){
            $trab[""]= "Seleccionar";
        //}
        foreach ($trabajadores as $resultado){
            $trab[$resultado->cpk_cedula]= $resultado->c_apellido." ".$resultado->c_nombre;
        }
        
        
       $responsables=Doctrine_Query::create()
                ->from("TResponsable r")
                ->where("r.cfkn_accidente=?",$id_accidente)
                ->execute();
                        
        $resp=array();
        foreach ($responsables as $resultado){
            $resp[]= $resultado->cfkn_cedula;
        }
                
        $js = 'id="responsable" class="asmSelect" title="Seleccione Responsables:"';

        echo form_multiselect("responsable[]", $trab,$resp,$js);
    }
    
    //para llenar el combo del comite de investigacion y luego que se muestre la vista
    function consulta_comite_investigacion(){

        //if ($id_accidente == 1){
            $id_accidente=$this->input->post("e");
        //}
        
        $trabajadores = $this->buscarTrabajadores();    
        
        $trab=array();
        //if ($pais == ""){
            $trab[""]= "Seleccionar";
        //}
        foreach ($trabajadores as $resultado){
            $trab[$resultado->cpk_cedula]= $resultado->c_apellido." ".$resultado->c_nombre;
        }
        
        
        $comite=Doctrine_Query::create()
                ->from("TComiteInvestigacion c")
                ->where("c.cfkn_accidente_laboral=?",$id_accidente)
                ->execute();
                        
        $cinv=array();
        foreach ($comite as $resultado){
            $cinv[]= $resultado->cfkn_cedula;
        }
                
        $js = 'id="comite" class="asmSelect" title="Seleccione Comite:"';

        echo form_multiselect("comite[]", $trab,$cinv,$js);
    }
    
     ---- hasta aqui --- */
    
    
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
    
        
    function detalleAccidente($start=0,$id) {
        $this->mostrar_informacion($start,$id,"Ver");
    }        
    
    
    function modificarAccidente($start=0,$id) {
        $this->mostrar_informacion($start,$id,"Modificar");
    }
    
    
    
    function mostrar_informacion($start,$id, $accion) {
                
        try {
            
            if ($this->trabajador != ""){
                $accidente = $this->buscarTrabajadorAccidente($id);
                if (($this->trabajador->cfkn_localidad == 1) or ($this->trabajador->cfkn_localidad == 23)){
                    $proyecto = array(1,23); //oficina y patio barcelona
                }else{
                    $proyecto = $this->trabajador->cfkn_localidad; //cualquier otro proyecto unico
                }
            }else{
                $accidente = $this->buscarAccidente($id);
                if (($accidente->cfkn_localidad == 1) or ($accidente->cfkn_localidad == 23)){
                    $proyecto = array(1,23); //oficina y patio barcelona
                }else{
                    $proyecto = $accidente->cfkn_localidad; //cualquier otro proyecto unico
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
                $acc=Doctrine_Query::create()
                ->from("TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
                ->where("tcla.cpk_tcacc<>?",3) //3 - nro del tipo de clasificacion de accidente "Incidentes"
                ->whereIn("a.cfkn_localidad", $proyecto)
                ->orderBy("a.cpk_accidente asc")
                ->execute();
                $data["codigo_acc"] = $acc;
            
                $clasificacion=Doctrine_Query::create()
                ->from("TClasificacionAccidente c, c.TTipoClasificacionAccidente tcla")
                ->where("c.c_activo=?",1)
                ->addWhere("tcla.cpk_tcacc<>?",3) //3 - nro del tipo de clasificacion de accidente "Incidentes"
                ->orderBy("c.c_nombre_clasificacion asc")
                ->execute();
                $data["clasificacion"] = $clasificacion;
                                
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

                $parte_lesionada=Doctrine_Query::create()
                ->from("TParteCuerpoLesionada p")
                ->where("p.c_activo=?",1)
                ->orderBy("p.c_nombre_parte_lesionada asc")
                ->execute();
                $data["parte_lesionada"] = $parte_lesionada;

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
        
        $data["comite"] = $this->buscarTrabajadores($this->localidades_usuario);
        $data["comite_seleccionado"] = $this->buscarComite($id);
       
        //PARA LLENAR COMBO DE RESPONSABLE DE LAS ACCIONES CON TODOS TRABAJADORES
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
        
/*        
        //PARA SELECCIONAR DEL COMBO DE RESPONSABLES LOS TRABAJADORES SELECCIONADOS         
        $array_responsables_sel = $this->buscarResponsables($id);
        $data["nro_array_resp_accion_sel"] = $array_responsables_sel->count();
        $data["responsable_seleccionado"] = $this->buscarResponsables($id);

        $ced_sel = array();
        $nom_sel = array();
        $ap_sel = array();
        $est_sel = array(); 
        foreach ($array_responsables_sel as $item){
            $ced_sel[] = $item->cfkn_cedula; 
            $nom_sel[] = $item->TAntecedenteLaborale->TTrabajador->c_nombre; 
            $ap_sel[]  = $item->TAntecedenteLaborale->TTrabajador->c_apellido; 
            $est_sel[]  = $item->TAntecedenteLaborale->TTrabajador->c_estado; 
        }

        $salida_ced_sel = implode("-",$ced_sel);
        $salida_nom_sel = implode("-",$nom_sel);
        $salida_ap_sel = implode("-",$ap_sel);
        $salida_est_sel = implode("-",$est_sel);
        $data["array_cedula_resp_sel"] = $salida_ced_sel; 
        $data["array_nombre_resp_sel"] = $salida_nom_sel; 
        $data["array_apellido_resp_sel"] = $salida_ap_sel; 
        $data["array_estado_resp_sel"] = $salida_est_sel; 
                
        //HASTA AQUI
*/        
        
        //ACCIONES       
        $ta = new TAccione();
        $acciones = $ta->obtener_todos_por_accidente($id);
        $data["total_acciones"]=$acciones->count();
        $data["select_accion_seg"]=$acciones;         

        $tsa = new TSeguimientoAccion();
        $seguimientos = $tsa->obtener_todos_por_accidente($id);
        $data["total_seguimientos"]=$seguimientos->count();
        $data["select_seguimiento"]=$seguimientos;         
        
        $data["nuevo_acc"] = "";
        $data["accion"] = $accion;
        $data["start"]=$start;
        $data["trabajador_select"] = $this->trabajador;
        
                
        if ($this->trabajador != ""){

                    $data["select_localidad"]=$accidente->TAccidente->cfkn_localidad;
                    $data["select_clasificacion"]=$accidente->TAccidente->cfkn_clasificacion;                
                    $data["select_causa"]=$accidente->TAccidente->cfkn_causa;                
                    $data["select_tipo_evento"]=$accidente->TAccidente->cfkn_tipo_evento;                
                    $data["select_desviacion"]=$accidente->TAccidente->cfkn_desviacion;                
                    $data["select_condicion"]=$accidente->TAccidente->cfkn_condicion;                
                    $data["select_agente"]=$accidente->TAccidente->cfkn_agente;                
                    
                    //mostra datos del accidente
                    $data["select_acc"] = $id;
                    
                    
                    //if ($accion != "Modificar"){
                        $data["fechaAcc"]=date('d-m-Y', strtotime($accidente->TAccidente->c_fecha_accidente));
                    /*}else{
                        $data["fecha"]=date('d-m-Y', strtotime($accidente->c_fecha_accidente));                
                    }*/
                    
                    $data["hora"]=$accidente->TAccidente->c_hora_accidente;
                    $data["labor_acc"]=$accidente->TAccidente->c_labor_acc;
                    $data["causa_inmediata"]=$accidente->TAccidente->c_causa_inmediata;                
                    $data["causa_raiz"]=$accidente->TAccidente->c_causa_raiz;                
                    $data["descripcion"]=$accidente->TAccidente->c_descripcion_accidente;                
                    $data["observacion"]=$accidente->TAccidente->c_observacion;
                    //$data["accion_correctiva"]=$accidente->TAccidente->c_accion_correctiva;
                    //$data["fecha_ejecucion"]=date('d-m-Y', strtotime($accidente->TAccidente->c_fecha_ejecucion_accion));
                    //$data["fecha_propuesta"]=date('d-m-Y', strtotime($accidente->TAccidente->c_fecha_propuesta_accion));

                    //mostrar datos de tiempo perdido
                    $data["dias_perdidos"] = $accidente->TAccidente->c_dias_perdidos;
                    $data["dias_cargados"] = $accidente->TAccidente->c_dias_cargados;

                    //mostrar datos de costos por accidente
                    $data["directos"] = $accidente->TAccidente->c_costos_directos;
                    $data["indirectos"] = $accidente->TAccidente->c_costos_indirectos;
                    $data["costos_gastos_medicos"] = $accidente->TAccidente->c_costos_gastos_medicos;
                    $data["ambiente"] = $accidente->TAccidente->c_costo_ambiente;
                    $data["maquinaria"] = $accidente->TAccidente->c_costos_infraestructura;
                    
                    ///* mostrar los datos del accidente del trabajador
                    $data["select_parte_lesionada"]=$accidente->cfkn_parte_lesionada;                
                    $data["select_incapacidad"]=$accidente->cfkn_incapacidad;                
                    $data["labor_trab"]=$accidente->c_labor_trabajador;
                    
                    if ($accidente->c_muerte == 1){
                        $data["muerte"] = $accidente->c_muerte;
                        $data["fechaMuerte"] = date('d-m-Y', strtotime($accidente->c_fecha_muerte));
                    }
                    // hasta aqui //

                    $data["id"] = $id;

                    $this->contenido = $this->contenido . $this->load->view("accidentes/form_trabajador_accidente",$data,true);
                    
        }else{

                    $data["trab_inv"] = $this->buscarTrabajadores();
                    $data["trab_inv_seleccionado"] = $this->buscarTrabajadoresInvolucrados($id);
                    
                    $data["select_localidad"]=$accidente->cfkn_localidad;
                    $data["select_clasificacion"]=$accidente->cfkn_clasificacion;                
                    $data["select_causa"]=$accidente->cfkn_causa;                
                    $data["select_tipo_evento"]=$accidente->cfkn_tipo_evento;                
                    $data["select_desviacion"]=$accidente->cfkn_desviacion;                
                    $data["select_condicion"]=$accidente->cfkn_condicion;                
                    $data["select_agente"]=$accidente->cfkn_agente;                
                    
                    /* mostra datos del accidente */
                    $data["select_acc"] = $accidente->cpk_accidente;

                    //if ($accion != "Modificar"){
                        $data["fechaAcc"]=date('d-m-Y', strtotime($accidente->c_fecha_accidente));
                    /*}else{
                        $data["fecha"]=date('d-m-Y', strtotime($accidente->c_fecha_accidente));                
                    }*/

                    $data["hora"]=$accidente->c_hora_accidente;
                    $data["labor_acc"]=$accidente->c_labor_acc;
                    $data["causa_inmediata"]=$accidente->c_causa_inmediata;                
                    $data["causa_raiz"]=$accidente->c_causa_raiz;                
                    $data["descripcion"]=$accidente->c_descripcion_accidente;                
                    $data["observacion"]=$accidente->c_observacion;
                    //$data["accion_correctiva"]=$accidente->c_accion_correctiva;
                    //$data["fecha_ejecucion"]=date('d-m-Y', strtotime($accidente->c_fecha_ejecucion_accion));
                    //$data["fecha_propuesta"]=date('d-m-Y', strtotime($accidente->c_fecha_propuesta_accion));

                    /* mostrar datos de tiempo perdido */
                    $data["dias_perdidos"] = $accidente->c_dias_perdidos;
                    $data["dias_cargados"] = $accidente->c_dias_cargados;

                    /* mostrar datos de costos por accidente */
                    $data["directos"] = $accidente->c_costos_directos;
                    $data["indirectos"] = $accidente->c_costos_indirectos;
                    $data["costos_gastos_medicos"] = $accidente->c_costos_gastos_medicos;
                    $data["ambiente"] = $accidente->c_costo_ambiente;
                    $data["maquinaria"] = $accidente->c_costos_infraestructura;

                    $data["id"] = $accidente->cpk_accidente;

                    $this->contenido = $this->contenido . $this->load->view("accidentes/form_accidente",$data,true);

        }

            
        $menu = $this->plantilla->crearmenu(1);            
        $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);                
            
    }

    
    
    function buscar_codigosaccidentes($id_acc) {
        
                $acc=Doctrine_Query::create()
                ->from("TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
                ->where("a.cpk_accidente=?",$id_acc)
                //->whereIn("a.cfkn_localidad", $this->localidades_usuario)        
                ->addWhere("tcla.cpk_tcacc<>?",3) //3 - nro del tipo de clasificacion de accidente "Incidentes"
                ->execute()->getFirst();
                
                return $acc;
    }     
    
    

    //funcion para eliminar un incidente completo
    function eliminarAccidente($start=0,$id){        
    
            $accidente = $this->buscarAccidente($id);
                    
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            


            if($accidente->TComiteInvestigacion != null && sizeOf($accidente->TComiteInvestigacion) > 0) {
                                foreach($accidente->TComiteInvestigacion as $item) {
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
            if($accidente->TResponsable != null && sizeOf($accidente->TResponsable) > 0) {
                                foreach($accidente->TResponsable as $item) {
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
            
            
            //eliminar datos de las acciones y sus responsables
            if($accidente->TAccione != null && sizeOf($accidente->TAccione) > 0) {
                        foreach($accidente->TAccione as $item) {                            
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
            if($accidente->TSeguimientoAccion != null && sizeOf($accidente->TSeguimientoAccion) > 0) {
                        foreach($accidente->TSeguimientoAccion as $item) {                            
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
            
            
            if($accidente->TTestigo != null && sizeOf($accidente->TTestigo) > 0) {
                                foreach($accidente->TTestigo as $item) {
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

            if($accidente->TAccidenteTrabajador != null && sizeOf($accidente->TAccidenteTrabajador) > 0) {
                                foreach($accidente->TAccidenteTrabajador as $item) {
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
                $accidente->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_accidente", $accidente->cpk_accidente, "cpk_accidente", $accidente->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_accidente Id_Nro = $accidente->cpk_accidente no se registro."."<br>".$auditoria;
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
                "mensaje_exito"=>"La eliminacion de los datos del accidente y los trabajadores involucrados se ha realizado satisfactoriamente.",
                "ir_a"=>"accidente/listar/".$start,
                "mensaje_enlace"=>$this->lang->line('aceptar')
            );
            
            
            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control, $this->contenido,$menu, true);                    

    }


    //funcion para eliminar un trabajador asociado a un incidente completo
    function eliminarAccidenteTrabajador($start=0,$id){        
    
            $accidente = $this->buscarTrabajadorAccidente($id);
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            
            try {
               $accidente->delete();
               $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_accidente_trabajador", $accidente->cpk_accidente_trabajador, "cpk_accidente_trabajador", $accidente->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_accidente_trabajador Id_Nro = $accidente->cpk_accidente_trabajador, no se registro."."<br>".$auditoria;
                                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                            return;
                }                  
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "No se elimino el trabajador asociado al accidente".$accidente->cpk_accidente."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
            }                


            $conn->commit();
            
            $mensaje = array(
                "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                "mensaje_exito"=>"La eliminacion de los datos del trabajador involucrado en el accidente se ha realizado satisfactoriamente.",
                "ir_a"=>"accidente/listar/".$start,
                "mensaje_enlace"=>$this->lang->line('aceptar')
            );
            
            
            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control, $this->contenido,$menu, true);                    

    }
    
    
        

}

?>
