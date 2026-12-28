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
class Consultamedica extends Controller {

    var $contenido; // variable para guardar las vistas que se van a mostrar
    var $control; // nro del menu
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $trabajador; //variable para guardar el trabajador seleccionado a registrar accidente
    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array(); 
    var $aplicacion;
    var $nombre_estudio_adjunto;
    var $nombre_estudio_adjunto_temp;
    var $dir_resultados_adj;
    var $max_resultados_adjuntos;
    var $hora;
    var $config_up;
    var $mensaje;
            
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

        
         $data["titulo_evento"] = "Consulta Medica";
         $data["cedula"] = $this->trabajador->TTrabajador->cpk_cedula;
         $data["nombre"] = $this->trabajador->TTrabajador->c_nombre." ".$this->trabajador->TTrabajador->c_apellido;
         $data["evento"] = "ConsultaMedica";           
         $this->contenido = $this->load->view("busqueda",$data,true);            
         
        /* Para el id de la aplicacion */        
        $this->aplicacion = $this->session->userdata('aplicacion');  
         
        $this->params=new TParametroConfiguracion();
        $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
        $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");        
        $this->dir_resultados_adj = $this->params->obtener_param($this->aplicacion,"DireccionResultadosAdjuntos");        
        $this->max_resultados_adjuntos = $this->params->obtener_param($this->aplicacion,"MaxResultadosAdjuntos");        
         
        
        $this->config_up['upload_path'] = $this->dir_resultados_adj;
        $this->config_up['allowed_types'] = 'gif|jpg|jpeg|png';
        $this->config_up['remove_spaces'] = true;
        $this->config_up['max_size'] = $this->max_resultados_adjuntos; //KB
        //$this->config_up['max_size'] = '2048'; //KB = 2MB
        //$this->config_up['max_size'] = '15'; //KB 
        
        $this->load->library("upload");
        $this->upload->initialize($this->config_up);        
        
	$this->load->library("CrystalReport");                    
        $this->load->library("auditoria");        
    }

    
    
    function index() {
        $this->listar_fechas_consultas(0,0,5);
    }
    
    
    function listar_fechas_consultas($mes_consulta,$ano_consulta,$filtro) {

        $q=Doctrine_Query::create();        
        $q->from("TConsultumMedica cm");
        $q->where("cm.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula);
        if ($mes_consulta != 0){ //si mes es 0 - se busca por todos los meses; si es != 0 se busca por el mes especificado
            $q->addWhere("MONTH(cm.c_fecha_consulta)<=?",$mes_consulta);
        }
        if ($ano_consulta != 0){ //si ano es 1 - se busca por el año actual; si ano es 0 - se busca por todos los registros
            $ano_actual = date("Y");
            $q->addWhere("YEAR(cm.c_fecha_consulta)=?",$ano_actual);
        }
        $q->orderBy("cm.c_fecha_consulta DESC");
        //echo $q->getSql();
        //exit;
        $fechas_cm = $q->execute();
        
        $informacion["fechas_cm"] = $fechas_cm; 
        
        $filtro_consulta = array(
            '1' => 'Ultimo mes',
            '2' => 'Ultimo tres mes',
            '3' => 'Ultimo seis mes',
            '4' => 'Ultimo a&ntildeo',
            '5' => $this->lang->line('seleccionar_todos')
        ); 
        //$filtro_consulta[] = ""
        
        $links=array(
            "agregar"=>"consultamedica/agregar/".$mes_consulta."/".$ano_consulta."/".$filtro,
            "descargarHM"=>"consultamedica/descargar_historia_medica"
        );
        
        $informacion["links"] = $links; 
        $informacion["mes_consulta"] = $mes_consulta;
        $informacion["ano_consulta"] = $ano_consulta; 
        $informacion["select_filtro"] = $filtro; 
        $informacion["filtro"] = $filtro_consulta; 
        $informacion["trabajador_select"] = $this->trabajador;

        $this->contenido = $this->contenido . $this->load->view("consultasmedicas/listado_consultas",$informacion,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
        
    }  
    
    
    function agregar($mes_consulta,$ano_consulta,$filtro,$cedula_trabajador="") {
        
        //FICHA MOTIVO DE CONSULTA
        //listado de motivos de consulta
        $tipos_consulta=Doctrine_Query::create()
        ->from("TTipoConsultum tc")
        ->where("tc.c_activo=?",1)
        ->execute();
        $informacion["tipo_consulta_medica"] = $tipos_consulta;
        $informacion["select_tipo"] = "";
        
        //FICHA ANTECEDENTES
        
        //para obtener el sexo del trabajador y poder filtrar los ant medicos de acuerdo al sexo
        $sexo1 = $this->trabajador->TTrabajador->c_sexo;
        $sexo2 = array();
        if ($sexo1 == "M"){
                $sexo2[]="U";
                $sexo2[]="M";
        }else{
            if ($sexo1 == "F"){
                    $sexo2[]="U";
                    $sexo2[]="F";
            }else{
                $sexo2[]="U";
                $sexo2[]="M";
                $sexo2[]="F";
            }
        }
        
        //listado de tipos de antecedentes medicos en general
        $ant_medico=Doctrine_Query::create()
        ->from("TTipoAntecedenteMedico am")
        ->where("am.c_activo=?",1)
        ->whereIn("am.c_sexo", $sexo2)
        ->execute();
        $informacion["ant_medico"] = $ant_medico;
        
        //listado de tipos de parentesco para antecedentes familiares
        $array_parentesco=Doctrine_Query::create()
        ->from("TTipoParentesco p")
        ->where("p.c_activo=?",1)
        ->execute();
        $informacion["nro_array_parentesco"] = $array_parentesco->count();
        
        $ap = array();
        foreach ($array_parentesco as $item){
            $ap[] = $item->c_nombre_tipo_parentesco; 
        }
        
        $salida_ap = implode("-",$ap);
        $informacion["array_parentesco"] = $salida_ap; 
                
        //listado de items para registrar datos de antecedentes ocupacionales
        $ant_ocupacional=Doctrine_Query::create()
        ->from("TTipoAntecedenteOcupacional ao")
        ->where("ao.c_activo=?",1)
        ->orderBy("ao.c_orden asc")
        ->execute();
        //$informacion["ant_ocupacional"] = $ant_ocupacional;
        $informacion["nro_array_ant_ocupacional"] = $ant_ocupacional->count();

        $ao_1 = array();
        $ao_2 = array();
        foreach ($ant_ocupacional as $item){
            $ao_1[] = $item->cpk_tipo_antecedente_ocupacional; 
            $ao_2[] = $item->c_nombre_tipo_antecedente_ocupacional ; 
        }
        
        $salida_ao1 = implode("-",$ao_1);
        $salida_ao2 = implode("-",$ao_2);
        $informacion["array_id_ant_ocupacional"] = $salida_ao1; 
        $informacion["array_ant_ocupacional"] = $salida_ao2; 
        
        //listado de items para registrar datos de antecedentes patologicos
        $ant_patologico=Doctrine_Query::create()
        ->from("TTipoPatologium p")
        ->where("p.c_activo=?",1)
        ->addWhere("p.c_tipo_patologia_padre=?",0)
        ->orderBy("p.c_nombre_tipo_patologia asc")
        ->execute();
        $informacion["antecedente_patologico"] = $ant_patologico;
        $informacion["select_ant_patologico"] = "";
        
        //listado de motivos de consulta
        $ant_psicobiologico=Doctrine_Query::create()
        ->from("TTipoHabito h")
        ->where("h.c_activo=?",1)
        ->orderBy("h.c_nombre_tipo_habito asc")
        ->execute();
        $informacion["antecedente_psicobiologico"] = $ant_psicobiologico;
        $informacion["select_ant_psicobiologico"] = "";
        
        //listado de items para registrar los diferentes tipos de antecedentes de riesgos ocupacionales x sobrecarga
        $ant_riesgos_ocp_org=Doctrine_Query::create()
        ->from("TTipoRiesgo r, r.TClasificacionRiesgo cr")
        ->where("r.c_activo=?",1)
        ->addWhere("r.c_tipo_riesgo_padre=?",0)
        ->addWhere("cr.cpk_clasificacion_riesgo=?",1) //tabla de clasificacion riesgos es nro 1-ocupacionales organizacional
        ->orderBy("r.c_orden asc")
        ->execute();
        $informacion["antecedente_riesgo_ocp_org"] = $ant_riesgos_ocp_org;
        $informacion["select_ant_riesgo_ocp_org"] = "";

        //listado de items para registrar los diferentes tipos de antecedentes de riesgos ocupacionales x sobrecarga
        $ant_riesgos_ocp_sbr=Doctrine_Query::create()
        ->from("TTipoRiesgo r, r.TClasificacionRiesgo cr")
        ->where("r.c_activo=?",1)
        ->addWhere("r.c_tipo_riesgo_padre=?",0)
        ->addWhere("cr.cpk_clasificacion_riesgo=?",2) //tabla de clasificacion riesgos es nro 2-ocupacionales x sobrecarga
        ->orderBy("r.c_orden asc")
        ->execute();
        $informacion["antecedente_riesgo_ocp_sbr"] = $ant_riesgos_ocp_sbr;
        $informacion["select_ant_riesgo_ocp_sbr"] = "";
                        
        //listado de items para registrar los diferentes tipos de antecedentes de riesgos expuestos
        $ant_riesgos_exp=Doctrine_Query::create()
        ->from("TTipoRiesgo r, r.TClasificacionRiesgo cr")
        ->where("r.c_activo=?",1)
        ->addWhere("r.c_tipo_riesgo_padre=?",0)
        ->addWhere("cr.cpk_clasificacion_riesgo=?",3) //tabla de clasificacion riesgos es nro 3-expuestos
        ->orderBy("r.c_orden asc")
        ->execute();
        $informacion["antecedente_riesgo_exp"] = $ant_riesgos_exp;
        $informacion["select_ant_riesgo_exp"] = "";
        
        $array_especialidad=Doctrine_Query::create()
        ->from("TReferenciumEspecialidad e")
        ->where("e.c_activo=?",1)
        ->orderBy("e.c_nombre_ref_esp asc")
        ->execute();
        $informacion["nro_array_especialidad"] = $array_especialidad->count();
        
        $esp1 = array();
        $id_esp1 = array();
        foreach ($array_especialidad as $item){
            $id_esp1[] = $item->cpk_ref_esp;
            $esp1[] = $item->c_nombre_ref_esp; 
        }
        
        $id_esp2 = implode("-",$id_esp1);
        $esp2 = implode("-",$esp1);
        $informacion["array_id_especialidad"] = $id_esp2; 
        $informacion["array_especialidad"] = $esp2; 
        
        $array_estudio=Doctrine_Query::create()
        ->from("TEstudio te")
        ->where("te.c_activo=?",1)
        //->addWhere("te.c_estudio_padre IS NOT NULL")
        ->orderBy("te.cfkn_tipo_estudio asc, te.c_orden asc")
        ->execute();
        $informacion["nro_array_estudio"] = $array_estudio->count();
        
        $est1 = array();
        $id_est1 = array();
        foreach ($array_estudio as $item){
            $id_est1[] = $item->cpk_estudio;
            $est1[] = $item->c_nombre_estudio; 
        }
        
        $id_est2 = implode("-",$id_est1);
        $est2 = implode("-",$est1);
        $informacion["array_id_estudio"] = $id_est2; 
        $informacion["array_estudio"] = $est2; 
        
        $menu = 8; //nro de menu del modulo de consulta medica
        $menu_cm=Doctrine_Query::create()
        ->from("TFuncion f")
        ->where("f.cfkn_menu=?",$menu)
        ->addWhere("f.c_activo = 1")
        ->addWhere("f.c_funcion_padre is NULL or f.c_funcion_padre=''")
        ->addWhere("f.c_orden !=?",0)
        ->orderBy("f.c_orden asc")
        ->execute();
        $informacion["menu_cm"] = $menu_cm; 
        
        $signos_vitales=Doctrine_Query::create()
        ->from("TSignoVital sv")
        ->where("sv.c_activo=?",1)
        ->execute();
        $informacion["signos_vitales"] = $signos_vitales;

        $mediciones=Doctrine_Query::create()
        ->from("TMedicionFisica m")
        ->where("m.c_activo=?",1)
        ->execute();
        $informacion["mediciones"] = $mediciones;

        $partes_cuerpo=Doctrine_Query::create()
        ->from("TParteCuerpo pc")
        ->where("pc.c_activo=?",1)
        ->whereIn("pc.c_sexo", $sexo2)
        ->execute();
        $informacion["partes_cuerpo"] = $partes_cuerpo;

        $patologias=Doctrine_Query::create()
        ->from("TPatologium p")
        ->where("p.c_activo=?",1)
        ->addWhere("p.c_patologia_padre is NULL or p.c_patologia_padre=''")
        ->orderBy("p.c_orden asc")
        ->execute();
        $informacion["patologias"] = $patologias;
                                            
        $areas=Doctrine_Query::create()
        ->from("TArea a")
        ->where(".c_activo=?",1)
        ->orderBy("a.c_nombre_area asc")
        ->execute();
        $informacion["area"] = $areas;
        $informacion["select_area"] = "";
        
        $informacion["mes_consulta"] = $mes_consulta;
        $informacion["ano_consulta"] = $ano_consulta;
        $informacion["filtro_consulta"] = $filtro;
        $informacion["cedula_trabajador"] = $cedula_trabajador;
        $informacion["accion"] = "Agregar";
        
        $informacion["select_ant_familiar"]="";                            
        $informacion["total_parentescos"] = 0;
        $informacion["total_ant_ocupacionales"] = 0;
        $informacion["select_referencias"]="";                            
        $informacion["total_referencias"] = 0;
        $informacion["select_tratamientos"]="";                            
        $informacion["total_tratamientos"] = 0;
        $informacion["total_estudios"] = 0;
        $informacion["total_resultados"] = 0;
        $informacion["orden_consulta"] = "P";
        $informacion["fecha_consulta"] = "00-00-0000";
        $informacion["hora"] = "00:00";
        $informacion["vig_epid"] = 0;

        $links=array(
            "agregar"=>"consultamedica/registro_consulta_medica"
        );
        
        $informacion["links"] = $links; 
        $informacion["cedula_medico"] = 0;//para el select de medicos ficha diagnostico
        $informacion["disable"] = 0;//para el select de medicos ficha diagnostico
        
        $this->contenido = $this->contenido . $this->load->view("consultasmedicas/form",$informacion,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
           
        /*
        $this->contenido = $this->contenido . $this->load->view("enfermedades_ant1/prueba",$informacion,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);         
         */
    }
        
    
// -- FUNCIONES PARA VALIDACION JQUERY DEL FORMULARIO ----    
    function verificarDatos() {
        //$this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $accion = $this->input->post("accion");
        
        //DATOS REQUERIDOS
        //validando datos de ficha tipo de consulta
        $this->form_validation->set_rules('tipo_consulta_medica[]',"Tipos de Consulta", 'required');

        //validando datos de ficha diagnostico de la consulta
        if ($accion == "Agregar"){
            $this->hora = $this->input->post("hora");
            $this->form_validation->set_rules('fecha_consulta', "Fecha Consulta", 'required|callback__verificarConsultaRegistrada');
        }

        $this->form_validation->set_rules('medico_tratante_consulta',"Medico Tratante", 'required');
        $this->form_validation->set_rules('diagnostico',"Diagnostico", 'required');
        $this->form_validation->set_rules('area',"Area",'required');
        $this->form_validation->set_rules('patologia',"Patologia",'required');
        
        //validando consulta ya registrada
        $this->form_validation->set_message('_verificarConsultaRegistrada', "El Trabajador ya tiene registrado una consulta en la misma fecha y hora.");

        $total_resultados = $this->input->post("total_resultados");
        for ($i = 1; $i <= $total_resultados; $i++) {
            if ((trim( $this->input->post("adjunto_estudio" . $i)) != "") && (trim( $this->input->post("adjunto_estudio" . $i)) != null)) {
                $this->form_validation->set_rules("adjunto_estudio" . $i, $i, "callback__verificarArchivoImagen");
            }
        }
        
	$this->form_validation->set_message("_verificarArchivoImagen", $this->lang->line("mensaje_error_no_imagen"));
           
        $alert_vig_epid = $this->input->post("vig_epid");       
        $fechafin_vig = $this->input->post("fechafin_vig");
        //cuando hay fecha de finalizacion de la vigilancia el estado de vig_epid esta en 0 y no se valida la fecha de inicio
        if (($alert_vig_epid != "") && ($fechafin_vig == "")){
            $this->form_validation->set_rules('fechaini_vig', "Fecha Inicio de Vig. Epid.", 'required');
        }        
        
        if ($this->form_validation->run() == FALSE){
            // Retornar errores de validacion
            echo validation_errors();
            //echo $_FILES['adjunto_estudio'.$i]['name'];
        }   
 
    }
    
    
                
    //funcion que verifica si a este usuario ya le ha sido registrado una consulta en la misma fecha
    function _verificarConsultaRegistrada($fecha_consulta)
    {
        //verificando en la tabla accidente
        //$accidenteDAO=Doctrine::getTable("TAccidente");
        $consulta_medica=Doctrine_Query::create()
        ->from("TConsultumMedica c")
        ->where("c.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
        ->addWhere("c.c_fecha_consulta=?",date('Y-m-d', strtotime($fecha_consulta)))
        ->addWhere("c.c_hora_consulta=?",$this->hora)
        //->addWhere("a.cfkn_codigo_evento=?",$evento)
        ->execute();
        //-----

        $tamaÃ±o = $consulta_medica->count();

        if ($tamaÃ±o > 0){
            return false;
        }else{
            return true;
        }

    }     
    
    //function _verificarArchivoPdf($archivo) {
    function _verificarArchivoImagen($archivo) {
		$esimagen = false;
		if (trim($archivo) != "") {
                    $extension = get_mime_by_extension($archivo);
                    if ($extension == "image/png"||$extension == "image/jpeg"||$extension == "image/gif"){
			$esimagen = true;
                    }
		}
		return $esimagen;
    }
// -- HASTA AQUI ----    
    
    
    //funcion para el registro de los datos (cuando agrega/modifica) la consulta medica
    function registro_consulta_medica(){

        $accion = $this->input->post("accion");
            
        //creando registro nuevo registro de accidentes
        if ($accion == "Agregar"){                
            $consulta = new TConsultumMedica();
            $sqlanterior = NULL;
            //$consulta->c_fecha_consulta= date("Y-m-d H:i:s");
            $consulta->c_fecha_consulta=date('Y-m-d', strtotime($this->input->post("fecha_consulta")));
            $consulta->c_hora_consulta=$this->input->post("hora");
        }        
        
        if ($accion == "Modificar"){    
            $consulta = $this->buscarConsultaMedica($this->input->post("id"));
            $sqlanterior = $consulta->exportTo('yml'); 
        }         
        
            $consulta->cfkn_cedula=$this->trabajador->TTrabajador->cpk_cedula;                        
            $consulta->cfkn_antecedentes=$this->trabajador;
            
            $consulta->cfkn_cedula_medico_tratante=$this->input->post("medico_tratante_consulta");                        
            $antecedente = new TAntecedenteLaborale();
            $ant_medico = $antecedente->obtener_antecedente_actual($this->input->post("medico_tratante_consulta"));
            $consulta->cfkn_antecedentes_medico_tratante=$ant_medico->cpk_antecedentes;                        
            
            $tipo = $this->input->post("tipo_consulta_medica");
            $consulta->cfkn_tipo_consulta=$tipo[0];
            
            $consulta->c_orden_consulta=$this->input->post("orden_consulta"); 
            $consulta->cfkn_area=$this->input->post("area");
            $consulta->cfkn_patologia=$this->input->post("patologia");
            $consulta->c_diagnostico=$this->input->post("diagnostico");
            $consulta->c_indicacion_medica=$this->input->post("ind_medica");
            $consulta->c_observacion=$this->input->post("observacion_consulta");            
            
            $consulta->cfkn_localidad=$this->trabajador->cfkn_localidad; 

            $motivo_consulta = $this->input->post("motivo_consulta");
            if ($motivo_consulta != "" && $motivo_consulta != null){
                $consulta->c_motivo_consulta=$motivo_consulta;                
            }
            
            $condicion_general = $this->input->post("condicion_general");
            if ($condicion_general != "" && $condicion_general != null){
                $consulta->c_condicion_general=$condicion_general;                
            }
            
            //registro de a vigiancia epidemiologica
            $fechaini_vig = $this->input->post("fechaini_vig");
            $fechafin_vig = $this->input->post("fechafin_vig");

            //cuando hay fecha de finalizacion de la vigilancia el estado de vig_epid esta en 0 y no se valida la fecha de inicio
            if ($fechafin_vig != ""){
                $consulta->c_vig_epid=0;   
            }else{
                $consulta->c_vig_epid=1;   
            }
               
            if ($fechaini_vig != ""){
                $consulta->c_fechaini_vig=date('Y-m-d', strtotime($fechaini_vig));
            }
            
            if ($fechafin_vig != ""){
                $consulta->c_fechaini_vig=date('Y-m-d', strtotime($fechafin_vig));
            }
            
       
       //$conn =  Doctrine_Manager::connection();
       //$conn->beginTransaction();  
      
        //guardando los datos basicos requeridos de la consulta
        try {
                $consulta->save();
                $sqlactual = $consulta->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_consulta_medica", $consulta->cpk_consulta_medica, "cpk_consulta_medica", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    /*$mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_consulta_medica Id_Nro = $consulta->cpk_consulta_medica, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;*/
                    $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR/MODIFICAR en t_consulta_medica Id_Nro = $consulta->cpk_consulta_medica, no se registro."."<br>".$auditoria."<br>";                    
                }                  
        } catch (Doctrine_Connection_Mysql_Exception $e) {
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "No se registro la consulta."."<br>".$e->getMessage();
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                         return;
        }                

        
        //FICHA ANTECEDENTES MEDICOS
        //para obtener el sexo del trabajador y poder filtrar los ant medicos de acuerdo al sexo
        $sexo1 = $this->trabajador->TTrabajador->c_sexo;
        $sexo2 = array();
        if ($sexo1 == "M"){
                $sexo2[]="U";
                $sexo2[]="M";
        }else{
            if ($sexo1 == "F"){
                    $sexo2[]="U";
                    $sexo2[]="F";
            }else{
                $sexo2[]="U";
                $sexo2[]="M";
                $sexo2[]="F";
            }
        }
        
            //listado de tipos de antecedentes medicos en general
            foreach($consulta->TAntecedenteMedico as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_antecedente_medico", $item->cpk_antecedente_medico, "cpk_antecedente_medico", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en t_antecedente_medico Id_Nro = $item->cpk_antecedente_medico, no se registro."."<br>".$auditoria;
                }                  
            }
        
            $ant_medico=Doctrine_Query::create()
            ->from("TTipoAntecedenteMedico am")
            ->where("am.c_activo=?",1)
            ->whereIn("am.c_sexo", $sexo2)
            ->execute();
            
            foreach ($ant_medico as $value){
                
                $ant_medico = $this->input->post("antecedente_medico".$value->cpk_tipo_antecedente_medico);
                if($ant_medico != "" && $ant_medico != null){
                    $ant_medicoDAO = new TAntecedenteMedico();
                    $ant_medicoDAO->cfkn_tipo_antecedente_medico = $value->cpk_tipo_antecedente_medico;
                    $ant_medicoDAO->c_valor_antecedente_medico = $ant_medico;
                    $ant_medicoDAO->cfkn_consulta_medica = $consulta;
                    
                    try {
                            $ant_medicoDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_antecedente_medico", $ant_medicoDAO->cpk_antecedente_medico, "cpk_antecedente_medico", NULL, $ant_medicoDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_antecedente_medico Id_Nro = $ant_medicoDAO->cpk_antecedente_medico, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registraron los antecedentes medicos asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    
                    
                }
                
            }
            
            //FICHA ANTECEDENTES FAMILIARES
            foreach($consulta->TAntecedenteFamiliar as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_antecedente_familiar", $item->cpk_antecedente_familiar, "cpk_antecedente_familiar", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en t_antecedente_familiar Id_Nro = $item->cpk_antecedente_familiar, no se registro."."<br>".$auditoria;
                }                  
            }
            
            $total_ant_familiares=$this->input->post("total_parentescos"); 
            for ($i = 0; $i <= $total_ant_familiares; $i++) {
                $ant_familiar = $this->input->post("parentesco".$i);
                
                if($ant_familiar != "" && $ant_familiar != null){
                    
                    $ant_famDAO = new TAntecedenteFamiliar();
                    $ant_famDAO->cfkn_tipo_parentesco = $ant_familiar;
                    $ant_famDAO->c_nombre = $this->input->post("nombres_parentesco".$i);
                    $ant_famDAO->c_edad = $this->input->post("edad_parentesco".$i);
                    $ant_famDAO->c_patologia = $this->input->post("patologia_parentesco".$i);
                    $ant_famDAO->c_muerte = $this->input->post("vive_parentesco".$i);
                    $ant_famDAO->cfkn_consulta_medica = $consulta;
                    
                    try {
                            $ant_famDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_antecedente_familiar", $ant_famDAO->cpk_antecedente_familiar, "cpk_antecedente_familiar", NULL, $ant_famDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_antecedente_familiar Id_Nro = $ant_famDAO->cpk_antecedente_familiar, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registraron los antecedentes familiares asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    

                    
                }
                
                
            }
            
            //FICHA ANTECEDENTES OCUPACIONALES
            foreach($consulta->TAntecedenteOcupacional as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", " t_antecedente_ocupacional", $item->cpk_antecedente_ocupacional, "cpk_antecedente_ocupacional", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en t_antecedente_ocupacional Id_Nro = $item->cpk_antecedente_ocupacional, no se registro."."<br>".$auditoria;
                }                  
            }
            
            //listado de items para registrar datos de antecedentes ocupacionales
            $ant_ocupacional=Doctrine_Query::create()
            ->from("TTipoAntecedenteOcupacional ao")
            ->where("ao.c_activo=?",1)
            ->orderBy("ao.c_orden asc")
            ->execute();


            $total_ant_ocupacionales= $this->input->post("total_ant_ocupacionales");
            
            for ($i = 1; $i <= $total_ant_ocupacionales; $i++) {

                foreach ($ant_ocupacional as $value){

                    $ant_oc = $this->input->post("antecedente_ocupacional".$value->cpk_tipo_antecedente_ocupacional."_".$i);
                    
                    if($ant_oc != "" && $ant_oc != null){
                        $ant_ocupacionalDAO = new TAntecedenteOcupacional();
                        $ant_ocupacionalDAO->cfkn_tipo_antecedente_ocupacional = $value->cpk_tipo_antecedente_ocupacional;
                        $ant_ocupacionalDAO->c_valor_antecedente_ocupacional = $ant_oc;
                        $ant_ocupacionalDAO->cfkn_consulta_medica = $consulta;

                        try {
                                $ant_ocupacionalDAO->save();
                                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_antecedente_ocupacional", $ant_ocupacionalDAO->cpk_antecedente_ocupacional, "cpk_antecedente_ocupacional", NULL, $ant_ocupacionalDAO->exportTo('yml'));                            
                                if ($auditoria != ""){
                                            //$conn->rollback();
                                            $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_antecedente_ocupacional Id_Nro = $ant_ocupacionalDAO->cpk_antecedente_ocupacional, no se registro."."<br>".$auditoria."<br>";
                                }                  
                        } catch (Doctrine_Exception $e) {
                                    //$conn->rollback();
                                    $this->mensaje .= $this->mensaje . "No se registraron los antecedentes ocupacionales asociados a la consulta"."<br>".$e->getMessage()."<br>";
                        }                    

                    }

                }
                    
            }
            
            //exit();
        
            
            
/*            
            $total_ant_ocupacionales= $this->input->post("total_ant_ocupacionales");
            //echo $total_ant_ocupacionales;
            //exit;
            for ($i = 0; $i < $total_ant_ocupacionales; $i++) {

                foreach ($ant_ocupacional as $value){

                    $ant_ocupacional = $this->input->post("antecedente_ocupacional".$value->cpk_tipo_antecedente_ocupacional)."_".$i;
                    echo $ant_ocupacional;
                    exit;
                    /*
                    if($ant_ocupacional != "" && $ant_ocupacional != null){
                        $ant_ocupacionalDAO = new TAntecedenteOcupacional();
                        $ant_ocupacionalDAO->cfkn_tipo_antecedente_ocupacional = $value->cpk_tipo_antecedente_ocupacional;
                        $ant_ocupacionalDAO->c_valor_antecedente_ocupacional = $ant_ocupacional;
                        $ant_ocupacionalDAO->cfkn_consulta_medica = $consulta;

                        try {
                                $ant_ocupacionalDAO->save();
                                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_antecedente_ocupacional", $ant_ocupacionalDAO->cpk_antecedente_ocupacional, "cpk_antecedente_ocupacional", NULL, $ant_ocupacionalDAO->exportTo('yml'));                            
                                if ($auditoria != ""){
                                            //$conn->rollback();
                                            $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_antecedente_ocupacional Id_Nro = $ant_ocupacionalDAO->cpk_antecedente_ocupacional, no se registro."."<br>".$auditoria."<br>";
                                }                  
                        } catch (Doctrine_Exception $e) {
                                    //$conn->rollback();
                                    $this->mensaje .= $this->mensaje . "No se registraron los antecedentes ocupacionales asociados a la consulta"."<br>".$e->getMessage()."<br>";
                        }                    

                    }
                    */

//                }
                
                
//            }
            
            
            
            //FICHA ANTECEDENTES PATOLOGICOS
            foreach($consulta->TAntecedentePatologico as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", " t_antecedente_patologico", $item->cpk_antecedente_patologico, "cpk_antecedente_patologico", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en t_antecedente_patologico Id_Nro = $item->cpk_antecedente_patologico, no se registro."."<br>".$auditoria;
                }                  
            }
            
            $ant_patologicos = $this->input->post("antecedente_patologico");
            foreach ($ant_patologicos as $value){
                
                    $ant_patologicos_DAO = new TAntecedentePatologico();
                    $ant_patologicos_DAO->cfkn_tipo_patologia = $value;
                    //$ant_riesgos_expDAO->c_observacion = "";
                    $ant_patologicos_DAO->cfkn_consulta_medica = $consulta;
                    
                    try {
                            $ant_patologicos_DAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_antecedente_patologico", $ant_patologicos_DAO->cpk_antecedente_patologico, "cpk_antecedente_patologico", NULL, $ant_patologicos_DAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_antecedente_patologico Id_Nro = $ant_patologicos_DAO->cpk_antecedente_patologico, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registraron los antecedentes patologicos asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    
            }

            
            //FICHA ANTECEDENTES PSICOBIOLOGICOS
            foreach($consulta->TAntecedentePsicobiologico as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "  t_antecedente_psicobiologico", $item->cpk_antecedente_psicobiologico, "cpk_antecedente_psicobiologico", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en  t_antecedente_psicobiologico Id_Nro = $item->cpk_antecedente_psicobiologico, no se registro."."<br>".$auditoria;
                }                  
            }
            
            $ant_psicobiologicos = $this->input->post("antecedente_psicobiologico");
            foreach ($ant_psicobiologicos as $value){
                
                    $ant_psicobiologicoDAO = new TAntecedentePsicobiologico();
                    $ant_psicobiologicoDAO->cfkn_tipo_habito = $value;
                    //$ant_psicobiologicoDAO->c_observacion = "";
                    $ant_psicobiologicoDAO->cfkn_consulta_medica = $consulta;
                    
                    try {
                            $ant_psicobiologicoDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_antecedente_psicobiologico", $ant_psicobiologicoDAO->cpk_antecedente_psicobiologico, "cpk_antecedente_psicobiologico", NULL, $ant_psicobiologicoDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_antecedente_psicobiologico Id_Nro = $ant_psicobiologicoDAO->cpk_antecedente_psicobiologico, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registraron los antecedentes psicobiologicos asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    
                
            }

            
            //Elimina todos los antecedentes de riesgos ocupacionales y expuestos
            foreach($consulta->TAntecedenteRiesgo as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_antecedente_riesgo", $item->cpk_antecedente_riesgo, "cpk_antecedente_riesgo", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en  t_antecedente_riesgo Id_Nro = $item->cpk_antecedente_riesgo, no se registro."."<br>".$auditoria;
                }                  
            }
            
            //FICHA ANTECEDENTES RIESGOS OCUPACIONAL X SOBRECARGA
            //registra el nuevo antecedente o la modificacion
            $ant_riesgos_ocp_sbr = $this->input->post("antecedente_riesgo_ocp_sbr");
            foreach ($ant_riesgos_ocp_sbr as $value){
                
                    $ant_riesgos_ocp_sbrDAO = new TAntecedenteRiesgo();
                    $ant_riesgos_ocp_sbrDAO->cfkn_tipo_riesgo = $value;
                    //$ant_riesgos_ocp_sbrDAO->c_observacion = "";
                    $ant_riesgos_ocp_sbrDAO->cfkn_consulta_medica = $consulta;
                    
                    try {
                            $ant_riesgos_ocp_sbrDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_antecedente_riesgo", $ant_riesgos_ocp_sbrDAO->cpk_antecedente_riesgo, "cpk_antecedente_riesgo", NULL, $ant_riesgos_ocp_sbrDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_antecedente_riesgo Id_Nro = $ant_riesgos_ocp_sbrDAO->cpk_antecedente_riesgo, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registraron los antecedentes riesgos ocupacionales x sobrecarga asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    
            }
            
            
            //FICHA ANTECEDENTES RIESGOS OCUPACIONAL ORGANIZACIONAL PSICOLOGICO
            $ant_riesgos_ocp_org=Doctrine_Query::create()
            ->from("TTipoRiesgo r, r.TClasificacionRiesgo cr")
            ->where("r.c_activo=?",1)
            ->addWhere("r.c_tipo_riesgo_padre=?",0)
            ->addWhere("cr.cpk_clasificacion_riesgo=?",1) //tabla de clasificacion riesgos es nro 1-ocupacionales organizacional
            ->orderBy("r.c_orden asc")
            ->execute();

            foreach ($ant_riesgos_ocp_org as $value){
                $nombre = $this->input->post("antecedente_riesgo_ocp_org".$value->cpk_tipo_riesgo);
                foreach ($nombre as $valor) {
                    //echo $value->cpk_tipo_riesgo."-".$valor."<br>";
                    
                    $ant_riesgos_ocup_orgDAO = new TAntecedenteRiesgoOrg();
                    $ant_riesgos_ocup_orgDAO->cfkn_tipo_riesgo = $value->cpk_tipo_riesgo;
                    $ant_riesgos_ocup_orgDAO->cfkn_consulta_medica = $consulta;
                    $ant_riesgos_ocup_orgDAO->c_nivel = $valor;
                    //$ant_riesgos_ocup_orgDAO->c_observacion = "";
                    
                    try {
                            $ant_riesgos_ocup_orgDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_antecedente_riesgo_org", $ant_riesgos_ocup_orgDAO->cpk_antecedente_riesgo_org, "cpk_antecedente_riesgo_org", NULL, $ant_riesgos_ocup_orgDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_antecedente_riesgo_org Id_Nro = $ant_riesgos_ocup_orgDAO->cpk_antecedente_riesgo_org, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registraron los antecedentes riesgos ocup. organizal asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    
                    
                }
            }
            
                                
            //FICHA ANTECEDENTES RIESGOS EXPUESTOS
            $ant_riesgos_exp = $this->input->post("antecedente_riesgo_exp");
            foreach ($ant_riesgos_exp as $value){
                
                    $ant_riesgos_expDAO = new TAntecedenteRiesgo();
                    $ant_riesgos_expDAO->cfkn_tipo_riesgo = $value;
                    //$ant_riesgos_expDAO->c_observacion = "";
                    $ant_riesgos_expDAO->cfkn_consulta_medica = $consulta;
                    
                    try {
                            $ant_riesgos_expDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_antecedente_riesgo", $ant_riesgos_expDAO->cpk_antecedente_riesgo, "cpk_antecedente_riesgo", NULL, $ant_riesgos_expDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_antecedente_riesgo Id_Nro = $ant_riesgos_expDAO->cpk_antecedente_riesgo, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registraron los antecedentes riesgos expuestos asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    
            }
            
            
            //FICHA EXAMEN FISICO SIGNO VITAL
            foreach($consulta->TExamanFisicoSignoVital as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_examen_fisico_signo_vital", $item->cpk_examen_fisico_signo_vital, "cpk_examen_fisico_signo_vital", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en t_examen_fisico_signo_vital Id_Nro = $item->cpk_examen_fisico_signo_vital, no se registro."."<br>".$auditoria;
                }                  
            }
            
            //listado de items para registrar datos de los signos vitales
            $signos_vitales=Doctrine_Query::create()
            ->from("TSignoVital sv")
            ->where("sv.c_activo=?",1)
            ->execute();
            
            foreach ($signos_vitales as $value){
                
                $examen_fisico_signo = $this->input->post("examen_fisico_signo_vital".$value->cpk_signo_vital);
                if($examen_fisico_signo != "" && $examen_fisico_signo != null){
                    $examen_fisico_signoDAO = new TExamanFisicoSignoVital();
                    $examen_fisico_signoDAO->cfkn_signo_vital = $value->cpk_signo_vital;
                    $examen_fisico_signoDAO->c_valor_signo = $examen_fisico_signo;
                    $examen_fisico_signoDAO->cfkn_consulta_medica = $consulta;
                    
                    try {
                            $examen_fisico_signoDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_examen_fisico_signo_vital", $examen_fisico_signoDAO->cpk_examen_fisico_signo_vital, "cpk_examen_fisico_signo_vital", NULL, $examen_fisico_signoDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_examen_fisico_signo_vital Id_Nro = $examen_fisico_signoDAO->cpk_examen_fisico_signo_vital, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registro el examen fisico(signos vitales) asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    
                    
                }
                
            }
            
            //FICHA EXAMEN FISICO MEDICION
            foreach($consulta->TExamanFisicoMedicionFisica as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_examen_fisico_medicion_fisica", $item->cpk_examen_fisico_medicion_fisica, "cpk_examen_fisico_medicion_fisica", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en t_examen_fisico_medicion_fisica Id_Nro = $item->cpk_examen_fisico_medicion_fisica, no se registro."."<br>".$auditoria;
                }                  
            }
            
            //listado de items para registrar datos de las mediciones fisicas
            $mediciones=Doctrine_Query::create()
            ->from("TMedicionFisica m")
            ->where("m.c_activo=?",1)
            ->execute();
            
            foreach ($mediciones as $value){
                
                $examen_fisico_medicion = $this->input->post("examen_fisico_medicion".$value->cpk_medicion);
                if($examen_fisico_medicion != "" && $examen_fisico_medicion != null){
                    $examen_fisico_medicionDAO = new TExamanFisicoMedicionFisica();
                    $examen_fisico_medicionDAO->cfkn_medicion = $value->cpk_medicion;
                    $examen_fisico_medicionDAO->c_valor_signo = $examen_fisico_medicion;
                    $examen_fisico_medicionDAO->cfkn_consulta_medica = $consulta;
                    
                    try {
                            $examen_fisico_medicionDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_examen_fisico_medicion_fisica", $examen_fisico_medicionDAO->cpk_examen_fisico_medicion_fisica, "cpk_examen_fisico_medicion_fisica", NULL, $examen_fisico_medicionDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_examen_fisico_medicion_fisica Id_Nro = $examen_fisico_medicionDAO->cpk_examen_fisico_medicion_fisica, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registro el examen fisico(mediciones) asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    
                    
                }
                
            }
            
            //FICHA EXAMEN FISICO GENERAL
            foreach($consulta->TExamanFisicoParteCuerpo as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_examen_fisico_parte_cuerpo", $item->cpk_examen_fisico_parte_cuerpo, "cpk_examen_fisico_parte_cuerpo", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en t_examen_fisico_parte_cuerpo Id_Nro = $item->cpk_examen_fisico_parte_cuerpo, no se registro."."<br>".$auditoria;
                }                  
            }

            //listado de items para registrar datos del examen fisico en general
            $partes_cuerpo=Doctrine_Query::create()
            ->from("TParteCuerpo pc")
            ->where("pc.c_activo=?",1)
            ->execute();
            
            foreach ($partes_cuerpo as $value){
                
                $examen_fisico_general = $this->input->post("examen_fisico_parte_cuerpo".$value->cpk_parte_cuerpo);
                if($examen_fisico_general != "" && $examen_fisico_general != null){
                    $examen_fisico_generalDAO = new TExamanFisicoParteCuerpo();
                    $examen_fisico_generalDAO->cfkn_parte_cuerpo = $value->cpk_parte_cuerpo;
                    $examen_fisico_generalDAO->cfkn_consulta_medica = $consulta;
                    $examen_fisico_generalDAO->c_diagnostico = $examen_fisico_general;
                    
                    try {
                            $examen_fisico_generalDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_examen_fisico_parte_cuerpo", $examen_fisico_generalDAO->cpk_examen_fisico_parte_cuerpo, "cpk_examen_fisico_parte_cuerpo", NULL, $examen_fisico_generalDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_examen_fisico_parte_cuerpo Id_Nro = $examen_fisico_generalDAO->cpk_examen_fisico_parte_cuerpo, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registro el examen fisico(general) asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    
                    
                }
                
            }
            
            //FICHA REFERENCIAS
            foreach($consulta->TReferenciumConsultum as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", " t_referencia_consulta", $item->cpk_referencia_consulta, "cpk_referencia_consulta", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en t_referencia_consulta Id_Nro = $item->cpk_referencia_consulta, no se registro."."<br>".$auditoria;
                }                  
            }
            
            $total_referencias=$this->input->post("total_referencias"); 
            for ($i = 1; $i <= $total_referencias; $i++) {
                //$nombre_referencia = $this->input->post("nombre_referencia".$i);
                //if($nombre_referencia != "" && $nombre_referencia != null){
                    
                    $referenciaDAO = new TReferenciumConsultum();
                    //$referenciaDAO->c_nombre_referencia = $nombre_referencia;
                    $referenciaDAO->c_nombre_clinica = $this->input->post("nombre_clinica".$i);
                    $referenciaDAO->c_nombre_medico = $this->input->post("nombre_medico".$i);
                    $referenciaDAO->cfkn_ref_esp = $this->input->post("nombre_especialidad".$i);
                    $referenciaDAO->c_resumen_medico = $this->input->post("resumen_medico".$i);
                    $referenciaDAO->cfkn_consulta_medica = $consulta;
                    
                    try {
                            $referenciaDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_referencia_consulta", $referenciaDAO->cpk_referencia_consulta, "cpk_referencia_consulta", NULL, $referenciaDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_referencia_consulta Id_Nro = $referenciaDAO->cpk_referencia_consulta, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registraron las referencias asociadas a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    

                    
                //}
                
                
            }
            
            //FICHA TRATAMIENTOS
            foreach($consulta->TTratamientoConsultum as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_tratamiento_consulta", $item->cpk_tratamiento_consulta, "cpk_tratamiento_consulta", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en t_tratamiento_consulta Id_Nro = $item->cpk_tratamiento_consulta, no se registro."."<br>".$auditoria;
                }                  
            }
            
            $total_tratamientos=$this->input->post("total_tratamientos"); 
            for ($i = 0; $i <= $total_tratamientos; $i++) {
                $nombre_tratamiento = $this->input->post("nombre_medicamento".$i);
                
                if($nombre_tratamiento != "" && $nombre_tratamiento != null){
                    
                    $tratamientoDAO = new TTratamientoConsultum();
                    $tratamientoDAO->c_nombre_medicamento = $nombre_tratamiento;
                    $tratamientoDAO->c_prescripcion = $this->input->post("prescripcion_medicamento".$i);
                    $tratamientoDAO->c_duracion = $this->input->post("duracion_medicamento".$i);
                    $tratamientoDAO->c_observacion = $this->input->post("observacion_medicamento".$i);
                    $tratamientoDAO->cfkn_consulta_medica = $consulta;
                    
                    try {
                            $tratamientoDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_tratamiento_consulta", $tratamientoDAO->cpk_tratamiento_consulta, "cpk_tratamiento_consulta", NULL, $tratamientoDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_tratamiento_consulta Id_Nro = $tratamientoDAO->cpk_tratamiento_consulta, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registraron los tratamientos asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }                    

                    
                }
                
                
            }
            
            
            //FICHA ESTUDIOS
            foreach($consulta->TEstudioConsultum as $item) {
                $item->delete();
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_estudio_consulta", $item->cpk_estudio_consulta, "cpk_estudio_consulta", $item->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                    $this->mensaje .= $this->mensaje . "La Auditoria ELIMINAR en t_estudio_consulta Id_Nro = $item->cpk_estudio_consulta, no se registro."."<br>".$auditoria;
                }                  
            }
                        
            $total_estudios=$this->input->post("total_estudios"); 
            for ($i = 0; $i <= $total_estudios; $i++) {
                $nombre_estudio = $this->input->post("nombre_estudio".$i);
                
                if($nombre_estudio != "" && $nombre_estudio != null){
                    $estudioDAO = new TEstudioConsultum();
                    $estudioDAO->cfkn_estudio = $nombre_estudio;
                    $estudioDAO->c_observacion = $this->input->post("observacion_estudio".$i);
                    $estudioDAO->cfkn_consulta_medica = $consulta;
                    
                    try {
                            $estudioDAO->save();
                            $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_estudio_consulta", $estudioDAO->cpk_estudio_consulta, "cpk_estudio_consulta", NULL, $estudioDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                        //$conn->rollback();
                                        $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_estudio_consulta Id_Nro = $estudioDAO->cpk_estudio_consulta, no se registro."."<br>".$auditoria."<br>";
                            }                  
                    } catch (Doctrine_Exception $e) {
                                //$conn->rollback();
                                $this->mensaje .= $this->mensaje . "No se registraron los estudios asociados a la consulta"."<br>".$e->getMessage()."<br>";
                    }       
                     
                    
                }
                
                
            }

      
            
/* no se usa- se eliminan los resultados adjunto con jquery directo            
            $total_resultados=$this->input->post("total_resultados"); 
            for ($i = 1; $i <= $total_resultados; $i++) {        
                $nombre_fichero = trim( $this->input->post("adjunto_estudio" . $i)); 
                if (file_exists($this->dir_resultados_adj."/".$nombre_fichero)) {
                    echo $nombre_fichero;
                }
            }
 * 
 if(unlink('el_archivo.txt') echo 'se ha eliminado el archivo';    borrar
            
        $total_resultados=$this->input->post("total_resultados"); 
        for ($i = 1; $i <= $total_resultados; $i++) {        
                $nombre_fichero = trim( $this->input->post("adjunto" . $i)); 
                if ($nombre_fichero == "1") {
                    echo "cargado".$nombre_fichero."-";
                }else{
                    echo "no cargado".$nombre_fichero."-";
                }
        }
*/            
            
            //FICHA RESULTADOS ESTUDIOS
            $total_resultados=$this->input->post("total_resultados"); 
            for ($i = 1; $i <= $total_resultados; $i++) {
                $adjunto = trim( $this->input->post("adjunto" . $i)); 
                $observacion = trim( $this->input->post("observacion_resultado" . $i)); 
                if (($adjunto == "0") || ($observacion != "")){ //si el resultado adjunto es un input file cargalo
                        $resultadoDAO = new TResultadoEstudioAdjunto();
            		$this->upload->initialize($this->config_up);
            		if (!$this->upload->do_upload("adjunto_estudio" . $i)) {
            			//No se pudo subir el archivo
            			//$error_upload = true;
            			//break; no mando a parar 
                                $this->mensaje .= $this->mensaje . $this->upload->display_errors()."<br>".$_FILES['adjunto_estudio'.$i]['name']."<br>";
            		} else {
            			$data = $this->upload->data();
                                $resultadoDAO->c_nombre_adjunto = $data["file_name"];
                                $resultadoDAO->c_dir_estudio_adjunto = $data["file_path"];
                                $resultadoDAO->c_size = $data["file_size"] * 1024;
                        }
                                $resultadoDAO->c_observacion = $this->input->post("observacion_resultado" . $i);
                                $resultadoDAO->cfkn_consulta_medica = $consulta;

                                try {
                                        $resultadoDAO->save();
                                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_resultado_estudio_adjunto", $resultadoDAO->cpk_estudio_adjunto, "cpk_estudio_adjunto", NULL, $resultadoDAO->exportTo('yml'));                            
                                        if ($auditoria != ""){
                                                    //$conn->rollback();
                                                    $this->mensaje .= $this->mensaje . "La Auditoria REGISTRAR en t_resultado_estudio_adjunto Id_Nro = $resultadoDAO->cpk_estudio_adjunto, no se registro."."<br>".$auditoria."<br>";
                                        }                  
                                } catch (Doctrine_Exception $e) {
                                            //$conn->rollback();
                                            $this->mensaje .= $this->mensaje . "No se registraron los resultados de los estudios adjuntos asociados a la consulta"."<br>".$e->getMessage()."<br>";
                                }       
                                
                                
                                
                                
            		//}
                        
                }
            }
          
            
            //$conn->commit();
        
            if ($accion == "Agregar"){                 
                $mensaje = array(
                                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                    "mensaje_exito"=>"El registro de la consulta se ha realizado satisfactoriamente.<br>".$this->mensaje,
                                    "ir_a"=>"consultamedica/index",
                                    "mensaje_enlace"=>$this->lang->line('aceptar')
                );
            }
            
            if ($accion == "Modificar"){                
                $mensaje = array(
                                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                    "mensaje_exito"=>"La modificacion de la consulta se ha realizado satisfactoriamente.<br>".$this->mensaje,
                                    "ir_a"=>"consultamedica/index",
                                    "mensaje_enlace"=>$this->lang->line('aceptar')
                );                     
            }
            
            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control, $this->contenido,$menu, true);                    
            
        }

        
        
	function EliminarResultadosAdjuntos(){
            
            $id_adj=$this->input->post("id");
            $ra = Doctrine :: getTable("TResultadoEstudioAdjunto")->findOneByCpk_estudio_adjunto($id_adj);
            if(file_exists($this->dir_resultados_adj."/".$ra->c_nombre_adjunto)){
                if (unlink($this->dir_resultados_adj."/".$ra->c_nombre_adjunto)){
                    $ra->delete();
                    $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_resultado_estudio_adjunto", $ra->cpk_estudio_adjunto, "cpk_estudio_adjunto", $ra->exportTo('yml'), NULL);                            
                    echo "Resultado eliminado";
                }else{
                    echo "El Resultado no se pudo eliminar";
                }
            }else{
                echo "El Resultado no se pudo eliminar porque el archivo no existe";
            }
	}
        
        
    //funciona que busca los datos del accidente
    function buscarConsultaMedica($id) {
        
        return $cm = Doctrine :: getTable("TConsultumMedica")->findOneByCpk_consulta_medica($id);

    }  
        
    
        
    function detalleConsultaMedica($mes_consulta,$ano_consulta,$filtro,$id) {
        //echo $mes_consulta."-".$ano_consulta."-".$filtro."-".$id;
        $this->mostrar_informacion($mes_consulta,$ano_consulta,$filtro,$id,"Ver");
    }        
    
    /* no se usa - se modifica directo con jquery para o recargar la pagina 
    function modificarConsultaMedica($mes_consulta,$ano_consulta,$filtro,$id) {
        $this->mostrar_informacion($mes_consulta,$ano_consulta,$filtro,$id,"Modificar");
    }
    */
        
    function mostrar_informacion($mes_consulta,$ano_consulta,$filtro,$id, $accion) {
      
        try {
            $consultaMedica = $this->buscarConsultaMedica($id);
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);                
            exit();
        }        

        
        try {        
        
            //FICHA MOTIVO DE CONSULTA
            //listado de motivos de consulta
            $tipos_consulta=Doctrine_Query::create()
            ->from("TTipoConsultum tc")
            ->where("tc.c_activo=?",1)
            ->execute();
            $informacion["tipo_consulta_medica"] = $tipos_consulta;
            $informacion["select_tipo"] = "";

            //FICHA ANTECEDENTES

            //para obtener el sexo del trabajador y poder filtrar los ant medicos de acuerdo al sexo
            $sexo1 = $this->trabajador->TTrabajador->c_sexo;
            $sexo2 = array();
            if ($sexo1 == "M"){
                    $sexo2[]="U";
                    $sexo2[]="M";
            }else{
                if ($sexo1 == "F"){
                        $sexo2[]="U";
                        $sexo2[]="F";
                }else{
                    $sexo2[]="U";
                    $sexo2[]="M";
                    $sexo2[]="F";
                }
            }

            //listado de tipos de antecedentes medicos en general
            $ant_medico=Doctrine_Query::create()
            ->from("TTipoAntecedenteMedico am")
            ->where("am.c_activo=?",1)
            ->whereIn("am.c_sexo", $sexo2)
            ->execute();
            $informacion["ant_medico"] = $ant_medico;
            $informacion["nro_array_ant_medico"] = $ant_medico->count();

            $am = array();
            foreach ($ant_medico as $item){
                $am[] = $item->cpk_tipo_antecedente_medico; 
            }

            $salida_am = implode("-",$am);
            $informacion["array_id_ant_medico"] = $salida_am; 
            
            
            //listado de tipos de parentesco para antecedentes familiares
            $array_parentesco=Doctrine_Query::create()
            ->from("TTipoParentesco p")
            ->where("p.c_activo=?",1)
            ->execute();
            $informacion["parentescos"] = $array_parentesco;
            $informacion["nro_array_parentesco"] = $array_parentesco->count();

            $ap = array();
            foreach ($array_parentesco as $item){
                $ap[] = $item->c_nombre_tipo_parentesco; 
            }

            $salida = implode("-",$ap);
            $informacion["array_parentesco"] = $salida; 

            
            //listado de items para registrar datos de antecedentes ocupacionales
            $ant_ocupacional=Doctrine_Query::create()
            ->from("TTipoAntecedenteOcupacional ao")
            ->where("ao.c_activo=?",1)
            ->orderBy("ao.c_orden asc")
            ->execute();
            $informacion["ant_ocupacional"] = $ant_ocupacional;
            $informacion["nro_array_ant_ocupacional"] = $ant_ocupacional->count();

            $ao_1 = array();
            $ao_2 = array();
            foreach ($ant_ocupacional as $item){
                $ao_1[] = $item->cpk_tipo_antecedente_ocupacional; 
                $ao_2[] = $item->c_nombre_tipo_antecedente_ocupacional ; 
            }

            $salida_ao1 = implode("-",$ao_1);
            $salida_ao2 = implode("-",$ao_2);
            $informacion["array_id_ant_ocupacional"] = $salida_ao1; 
            $informacion["array_ant_ocupacional"] = $salida_ao2; 
                                 
            
/*            
            //listado de items para registrar datos de antecedentes ocupacionales
            $ant_ocupacional=Doctrine_Query::create()
            ->from("TTipoAntecedenteOcupacional ao")
            ->where("ao.c_activo=?",1)
            ->execute();
            $informacion["ant_ocupacional"] = $ant_ocupacional;
            $informacion["nro_array_ant_ocupacional"] = $ant_ocupacional->count();

            $ao = array();
            foreach ($ant_ocupacional as $item){
                $ao[] = $item->cpk_tipo_antecedente_ocupacional; 
            }

            $salida_ao = implode("-",$ao);
            $informacion["array_id_ant_ocupacional"] = $salida_ao; 
*/            
            
            
            //listado de items para registrar datos de antecedentes patologicos
            $ant_patologico=Doctrine_Query::create()
            ->from("TTipoPatologium p")
            ->where("p.c_activo=?",1)
            ->addWhere("p.c_tipo_patologia_padre=?",0)
            ->orderBy("p.c_nombre_tipo_patologia asc")
            ->execute();
            $informacion["antecedente_patologico"] = $ant_patologico;
            $informacion["select_ant_patologico"] = "";

            //listado de motivos de consulta
            $ant_psicobiologico=Doctrine_Query::create()
            ->from("TTipoHabito h")
            ->where("h.c_activo=?",1)
            ->orderBy("h.c_nombre_tipo_habito asc")
            ->execute();
            $informacion["antecedente_psicobiologico"] = $ant_psicobiologico;
            $informacion["select_ant_psicobiologico"] = "";

            //listado de items para registrar los diferentes tipos de antecedentes de riesgos ocupacionales x sobrecarga
            $ant_riesgos_ocp_org=Doctrine_Query::create()
            ->from("TTipoRiesgo r, r.TClasificacionRiesgo cr")
            ->where("r.c_activo=?",1)
            ->addWhere("r.c_tipo_riesgo_padre=?",0)
            ->addWhere("cr.cpk_clasificacion_riesgo=?",1) //tabla de clasificacion riesgos es nro 1-ocupacionales organizacional
            ->orderBy("r.c_orden asc")
            ->execute();
            $informacion["antecedente_riesgo_ocp_org"] = $ant_riesgos_ocp_org;
            $informacion["select_ant_riesgo_ocp_org"] = "";
            $informacion["total_ant_ocup_org"] = $ant_riesgos_ocp_org->count();
            
            $aocup_org = array();
            foreach ($ant_riesgos_ocp_org as $item){
                $aocup_org[] = $item->cpk_tipo_riesgo; 
            }
            $salida_aocup_org = implode("-",$aocup_org);
            $informacion["array_ant_ocup_org"] = $salida_aocup_org;

            
            //listado de items para registrar los diferentes tipos de antecedentes de riesgos ocupacionales x sobrecarga
            $ant_riesgos_ocp_sbr=Doctrine_Query::create()
            ->from("TTipoRiesgo r, r.TClasificacionRiesgo cr")
            ->where("r.c_activo=?",1)
            ->addWhere("r.c_tipo_riesgo_padre=?",0)
            ->addWhere("cr.cpk_clasificacion_riesgo=?",2) //tabla de clasificacion riesgos es nro 2-ocupacional x sobrecarga
            ->orderBy("r.c_orden asc")
            ->execute();
            $informacion["antecedente_riesgo_ocp_sbr"] = $ant_riesgos_ocp_sbr;
            $informacion["select_ant_riesgo_ocp_sbr"] = "";
            
            //listado de items para registrar los diferentes tipos de antecedentes de riesgos expuestos
            $ant_riesgos_exp=Doctrine_Query::create()
            ->from("TTipoRiesgo r, r.TClasificacionRiesgo cr")
            ->where("r.c_activo=?",1)
            ->addWhere("r.c_tipo_riesgo_padre=?",0)
            ->addWhere("cr.cpk_clasificacion_riesgo=?",3) //tabla de clasificacion riesgos es nro 3-expuestos
            ->orderBy("r.c_orden asc")
            ->execute();
            $informacion["antecedente_riesgo_exp"] = $ant_riesgos_exp;
            $informacion["select_ant_riesgo_exp"] = "";
                       
            $signos_vitales=Doctrine_Query::create()
            ->from("TSignoVital sv")
            ->where("sv.c_activo=?",1)
            ->execute();
            $informacion["signos_vitales"] = $signos_vitales;
            $informacion["nro_array_signo"] = $signos_vitales->count();

            $s = array();
            foreach ($signos_vitales as $item){
                $s[] = $item->cpk_signo_vital; 
            }

            $salida_s = implode("-",$s);
            $informacion["array_id_signo"] = $salida_s; 
            
            
            $mediciones=Doctrine_Query::create()
            ->from("TMedicionFisica m")
            ->where("m.c_activo=?",1)
            ->execute();
            $informacion["mediciones"] = $mediciones;
            $informacion["nro_array_medicion"] = $mediciones->count();

            $m = array();
            foreach ($mediciones as $item){
                $m[] = $item->cpk_medicion; 
            }

            $salida_m = implode("-",$m);
            $informacion["array_id_medicion"] = $salida_m; 

            $partes_cuerpo=Doctrine_Query::create()
            ->from("TParteCuerpo pc")
            ->where("pc.c_activo=?",1)
            ->whereIn("pc.c_sexo", $sexo2)
            ->execute();
            $informacion["partes_cuerpo"] = $partes_cuerpo;
            $informacion["nro_array_partes_cuerpo"] = $partes_cuerpo->count();

            $pc = array();
            foreach ($partes_cuerpo as $item){
                $pc[] = $item->cpk_parte_cuerpo; 
            }

            $salida_pc = implode("-",$pc);
            $informacion["array_id_partes_cuerpo"] = $salida_pc; 
            
            $array_especialidad=Doctrine_Query::create()
            ->from("TReferenciumEspecialidad e")
            ->where("e.c_activo=?",1)
            ->orderBy("e.c_nombre_ref_esp asc")
            ->execute();
            $informacion["especialidades"] = $array_especialidad;
            $informacion["nro_array_especialidad"] = $array_especialidad->count();

            $esp1 = array();
            $id_esp1 = array();
            foreach ($array_especialidad as $item){
                $id_esp1[] = $item->cpk_ref_esp;
                $esp1[] = $item->c_nombre_ref_esp; 
            }

            $id_esp2 = implode("-",$id_esp1);
            $esp2 = implode("-",$esp1);
            $informacion["array_id_especialidad"] = $id_esp2; 
            $informacion["array_especialidad"] = $esp2; 
        
            $array_estudio=Doctrine_Query::create()
            ->from("TEstudio te")
            ->where("te.c_activo=?",1)
            //->addWhere("te.c_estudio_padre IS NOT NULL")
            ->orderBy("te.cfkn_tipo_estudio asc, te.c_orden asc")
            ->execute();
            $informacion["estudios"] = $array_estudio;
            $informacion["nro_array_estudio"] = $array_estudio->count();

            $est1 = array();
            $id_est1 = array();
            foreach ($array_estudio as $item){
                $id_est1[] = $item->cpk_estudio;
                $est1[] = $item->c_nombre_estudio; 
            }

            $id_est2 = implode("-",$id_est1);
            $est2 = implode("-",$est1);
            $informacion["array_id_estudio"] = $id_est2; 
            $informacion["array_estudio"] = $est2; 

            $patologias=Doctrine_Query::create()
            ->from("TPatologium p")
            ->where("p.c_activo=?",1)
            ->addWhere("p.c_patologia_padre is NULL or p.c_patologia_padre=''")
            ->orderBy("p.c_orden asc")
            ->execute();
            $informacion["patologias"] = $patologias;
            
            $areas=Doctrine_Query::create()
            ->from("TArea a")
            ->where(".c_activo=?",1)
            ->orderBy("a.c_nombre_area asc")
            ->execute();
            $informacion["area"] = $areas;

            $menu = 8; //nro de menu del modulo de consulta medica
            $menu_cm=Doctrine_Query::create()
            ->from("TFuncion f")
            ->where("f.cfkn_menu=?",$menu)
            ->addWhere("f.c_activo = 1")
            ->addWhere("f.c_funcion_padre is NULL or f.c_funcion_padre=''")
            ->addWhere("f.c_orden !=?",0)
            ->orderBy("f.c_orden asc")
            ->execute();
            $informacion["menu_cm"] = $menu_cm; 

        
        } catch (Doctrine_Exception $e) {

                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); // este mensaje ya esta configurado en los archivos de idiomas
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                /*$mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
                $this->contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $menu = $this->plantilla->crearmenu(1);            
                $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);                
                exit();*/
                $this->contenido .= $this->load->view("mensajes/mensaje_errores",$mensaje,true);
        }                   
          
        //FICHA DE TIPOS DE CONSULTA
        $informacion["select_tipo"] = $consultaMedica->cfkn_tipo_consulta;
        
        //FICHA DE DIAGNOSTICO
        $informacion["orden_consulta"]=$consultaMedica->c_orden_consulta;
        $informacion["fecha_consulta"]=date('d-m-Y', strtotime($consultaMedica->c_fecha_consulta));
        $informacion["hora"]=date('H:i', strtotime($consultaMedica->c_hora_consulta));                
        $informacion["cedula_medico"]=$consultaMedica->cfkn_cedula_medico_tratante;
        $informacion["select_patologia"]=$consultaMedica->cfkn_patologia;                
        $informacion["select_area"] = $consultaMedica->cfkn_area;            
        $informacion["diagnostico"]=$consultaMedica->c_diagnostico;
        $informacion["ind_medica"]=$consultaMedica->c_indicacion_medica;                
        $informacion["observacion_consulta"]=$consultaMedica->c_observacion;                
        $informacion["condicion_general"] = $consultaMedica->c_condicion_general;
        $informacion["vig_epid"] = $consultaMedica->c_vig_epid;
        if ($consultaMedica->c_fechaini_vig != NULL){
            $informacion["fechaini_vig"] = date('d-m-Y', strtotime($consultaMedica->c_fechaini_vig));
        }
        if ($consultaMedica->c_fechafin_vig != NULL){
            $informacion["fechafin_vig"] = date('d-m-Y', strtotime($consultaMedica->c_fechafin_vig));
        }        
        
        //FICHA ANTECEDENTES MEDICOS        
        $am = new TAntecedenteMedico();
        $antecedentes_medicos = $am->obtener_todos_por_consulta($id);
        foreach ($antecedentes_medicos as $value) {
            $informacion["antecedente_medico".$value->cfkn_tipo_antecedente_medico]=$value->c_valor_antecedente_medico;                            
        }
        $informacion["total_ant_medico"] = $antecedentes_medicos->count();        

        //FICHA ANTECEDENTES MEDICOS        
        $af = new TAntecedenteFamiliar();
        $antecedentes_familiares = $af->obtener_todos_por_consulta($id);
        $informacion["select_ant_familiar"]=$antecedentes_familiares;                            
        $informacion["total_parentescos"]=$antecedentes_familiares->count();
        
        //FICHA ANTECEDENTES OCUPACIONALES        
        $ao = new TAntecedenteOcupacional();
        $antecedentes_ocupacionales = $ao->obtener_todos_por_consulta($id);
        $i= 0;
        $j=1;
        $total_ao = 0;
        foreach ($antecedentes_ocupacionales as $value) {
            if ($value->cfkn_tipo_antecedente_ocupacional == 1){
                $total_ao = $j;                                
                $j++;
                $i++;
            }
            $informacion["antecedente_ocupacional".$value->cfkn_tipo_antecedente_ocupacional."_".$i]=$value->c_valor_antecedente_ocupacional;                            
            //echo "antecedente_ocupacional".$value->cfkn_tipo_antecedente_ocupacional."_".$i." = >".$value->c_valor_antecedente_ocupacional;
        }
        $informacion["total_ant_ocupacionales"] = $total_ao;
        //$informacion["selec_ant_ocupacional"]= $antecedentes_ocupacionales;
        //$informacion["total_ant_ocupacionales"] = $antecedentes_ocupacionales->count();;

        //FICHA ANTECEDENTES PATOLOGICOS        
        $ap = new TAntecedentePatologico();
        $antecedentes_patologicos = $ap->obtener_todos_por_consulta($id);
        foreach ($antecedentes_patologicos as $value) {
            $informacion["antecedente_patologico".$value->cfkn_tipo_patologia]=$value->cfkn_tipo_patologia;                            
        }
        
        //FICHA ANTECEDENTES PSICOBIOLOGICO        
        $apb = new TAntecedentePsicobiologico();
        $antecedentes_psicobiologico = $apb->obtener_todos_por_consulta($id);
        foreach ($antecedentes_psicobiologico as $value) {
            $informacion["antecedente_psicobiologico".$value->cfkn_tipo_habito]=$value->cfkn_tipo_habito;                            
        }
        
         //FICHA ANTECEDENTES RIESGO OCUPACIONAL ORGANIZACIONAL PSICOLOGICO        
        $ar = new TAntecedenteRiesgoOrg();
        $antecedentes_riesgos_ocup_org = $ar->obtener_todos_por_consulta($id);//BUSCAR LOS RIESGOS EXPUESTO CLASIFICACION NRO 3
        foreach ($antecedentes_riesgos_ocup_org as $value) {
            $informacion["antecedente_riesgo_ocp_org".$value->cfkn_tipo_riesgo]=$value->c_nivel;                            
        }
        
         //FICHA ANTECEDENTES RIESGO OCUPACIONAL X SOBRECARGA        
        $ar = new TAntecedenteRiesgo();
        $antecedentes_riesgos_ocup_sbr = $ar->obtener_todos_por_consulta($id,2);//BUSCAR LOS RIESGOS EXPUESTO CLASIFICACION NRO 3
        foreach ($antecedentes_riesgos_ocup_sbr as $value) {
            $informacion["antecedente_riesgo_ocp_sbr".$value->cfkn_tipo_riesgo]=$value->cfkn_tipo_riesgo;                            
        }

        //FICHA ANTECEDENTES RIESGO EXPUESTO        
        $ar = new TAntecedenteRiesgo();
        $antecedentes_riesgos_exp = $ar->obtener_todos_por_consulta($id,3);//BUSCAR LOS RIESGOS EXPUESTO CLASIFICACION NRO 3
        foreach ($antecedentes_riesgos_exp as $value) {
            $informacion["antecedente_riesgo_exp".$value->cfkn_tipo_riesgo]=$value->cfkn_tipo_riesgo;                            
        }
        
        //FICHA MOTIVO CONSULTA          
        $informacion["motivo_consulta"] = $consultaMedica->c_motivo_consulta;

        //FICHA EXAMEN FISICO - SIGNOS
        $efs = new TExamanFisicoSignoVital();
        $examen_fisico_signo = $efs->obtener_todos_por_consulta($id);
        foreach ($examen_fisico_signo as $value) {
            $informacion["examen_fisico_signo_vital".$value->cfkn_signo_vital]=$value->c_valor_signo;                            
        }
        
        //FICHA EXAMEN FISICO - MEDICION
        $efm = new TExamanFisicoMedicionFisica();
        $examen_fisico_medicion = $efm->obtener_todos_por_consulta($id);
        foreach ($examen_fisico_medicion as $value) {
            $informacion["examen_fisico_medicion".$value->cfkn_medicion]=$value->c_valor_signo;                            
        }
        
        //FICHA EXAMEN FISICO - MEDICION
        $efpc = new TExamanFisicoParteCuerpo();
        $examen_fisico_pc = $efpc->obtener_todos_por_consulta($id);
        foreach ($examen_fisico_pc as $value) {
            $informacion["examen_fisico_parte_cuerpo".$value->cfkn_parte_cuerpo]=$value->c_diagnostico;                            
        }

        //FICHA REFERENCIAS        
        $referencias = new TReferenciumConsultum();
        $referencias_consulta = $referencias->obtener_todos_por_consulta($id);
        $informacion["select_referencias"]=$referencias_consulta;                            
        $informacion["total_referencias"]=$referencias_consulta->count();

        //FICHA TRATAMIENTOS        
        $tratamientos = new TTratamientoConsultum();
        $tratamientos_consulta = $tratamientos->obtener_todos_por_consulta($id);
        $informacion["select_tratamientos"]=$tratamientos_consulta;                            
        $informacion["total_tratamientos"]=$tratamientos_consulta->count();
        
         //FICHA ESTUDIOS        
        $ec = new TEstudioConsultum();
        $estudios_consulta = $ec->obtener_todos_por_consulta($id);
        $informacion["select_estudios"]=$estudios_consulta;                            
        $informacion["total_estudios"] = $estudios_consulta->count();
        
         //FICHA RESULTADOS        
        $informacion["resultados_adjuntos"] = $consultaMedica->TResultadoEstudioAdjunto;
        $informacion["total_resultados"] = $consultaMedica->TResultadoEstudioAdjunto->count();
        
        $informacion["disable"] = 1;//para el select de medicos ficha diagnostico
        $links=array(
            "agregar"=>"consultamedica/registro_consulta_medica"
        );
        
        $informacion["links"] = $links; 
        $informacion["accion"] = $accion;
        $informacion["id"] = $id;
        $informacion["mes_consulta"] = $mes_consulta;
        $informacion["ano_consulta"] = $ano_consulta;
        $informacion["filtro_consulta"] = $filtro;
        
        $this->contenido = $this->contenido . $this->load->view("consultasmedicas/form",$informacion,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
        
    }        
        
        
    function descargarResultadoAdjunto($id) {

        $adjunto = Doctrine :: getTable("TResultadoEstudioAdjunto")->find($id);

        $this->load->helper("download");

	$data = file_get_contents($adjunto->c_dir_estudio_adjunto . "/" . $adjunto->c_nombre_adjunto); // Read the file's contents
	$name = $adjunto->c_nombre_adjunto;

	force_download($name, $data);
    }

        
    
    //para llenar el combo de elaborado por (trabajadores) luego que se muestre la vista
    function consulta_trabajadores(){

        $cedula_trabajador=$this->input->post("cedula");
        $disable=$this->input->post("disable");
        
    	$trabajadores=Doctrine_Query::create()
                ->from("VwTrabajadorAntecedente ta")
                ->where("ta.estado_trab<>?","R")
                ->whereIn("ta.id_proyecto", $this->localidades_usuario)
                ->addWhere("ta.confurca=?",1)
                ->addWhere("ta.trabajo_actual=?",1)
                ->addWhere("ta.estado_al<>?","R")
                ->orderBy("ta.c_apellido ASC")                
                ->execute();      

        
        $crg=array();
        //if ($pais == ""){
            $crg[""]= "Seleccionar";
        //}
        foreach ($trabajadores as $resultado){
            $crg[$resultado->cpk_cedula]= $resultado->c_apellido." ".$resultado->c_nombre;
        }
        
        if($disable == "1"){
            $js = 'id="medico_tratante_consulta" disabled="disabled" style="width: 100%"';
        }else{
            $js = 'id="medico_tratante_consulta" style="width: 100%"';
        }

        echo form_dropdown("medico_tratante_consulta", $crg,$cedula_trabajador,$js);
    }
    
    
    function descargar_historia_medica(){
        
            $cedula_trabajador = $this->trabajador->TTrabajador->cpk_cedula;
        
            $filtro="1=1";
            $sql = "";
            $parametros = array();
            $num = 0;
            $tipo_consulta = 0; //consultas sin parametros
            
            $filtro.=" and {ConsultaMedica.cpk_cedula} = ".$cedula_trabajador;

            $num_parametros = $num; // no hay consulta con procedimiento
            $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteHistoriaMedicaCrystal");
            $nombreReporteHM = $this->params->obtener_param($this->aplicacion,"NombreReporteHistoriaMedica").$cedula_trabajador.'_'.date("dmY-HisA");
            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
           
            $myreport = new Crystalreport();
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteHM, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);
            
            if ($reporte){
                    //$html = $myreport->open_html($nombreReporteAccidentes, $carpetaReportesExportados, "html");
                   
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "EXPORTAR", $nombreReporteCrystal, NULL, NULL, "Filtros:".$filtro." - Parametros: ".$parametros, NULL);                            
                    if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria EXPORTAR en $nombreReporteCrystal, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                    }
                    
                    $myreport->open_file_pdf($nombreReporteHM, $carpetaReportesExportados, "pdf");        
                    
                    //$this->mostrar_form_accidente($html,$nombreReporteAccidentes);
            }else{
                //echo "ERRORRRRRRR:  ".$myreport->mensaje_error;
                
                $mensaje = array(
                        "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                        "mensaje_exito"=>$myreport->mensaje_error,
                        "ir_a"=>"consultamedica/index",
                        "mensaje_enlace"=>$this->lang->line('volver')
                );
            
                //$mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                //$mensaje['mensaje_error'] = $myreport->mensaje_error;
                //$this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                return;                
             
            }            
            
                
    }
    
    
}

?>
