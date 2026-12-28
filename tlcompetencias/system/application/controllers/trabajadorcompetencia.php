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

class Trabajadorcompetencia extends Controller {

    var $contenido; // variable para guardar las vistas que se van a mostrar
    var $control; // nro del menu
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $trabajador; //variable para guardar el trabajador seleccionado a registrar accidente
    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $valor_brecha;
    var $aplicacion;
            
    function __construct() {
	parent :: Controller();
	$this->contenido = "";
        $this->control = 2;
        $this->load->library("plantilla");
        $this->load->library('form_validation');                
        $this->lang->load('es','es');           
        
        
        /* Para agarrar la cedula del trabjador al que se le van a mostrar y agregar accidentes  */       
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

        
        
         $data["titulo_evento"] = "Competencias";
         $data["cedula"] = $this->trabajador->TTrabajador->cpk_cedula;
         $data["nombre"] = $this->trabajador->TTrabajador->c_nombre." ".$this->trabajador->TTrabajador->c_apellido;         
         $data["evento"] = "Competencias";         
         $this->contenido = $this->load->view("busqueda",$data,true);            
         
         /* Para el id de la aplicacion */        
         $this->aplicacion = $this->session->userdata('aplicacion');  
         
        $this->params=new TParametroConfiguracion();
        $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
        $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");
        $this->valor_brecha = $this->params->obtener_param($this->aplicacion,"BrechaCompetencia");
                
        $this->load->library("auditoria");        
        
    }
    
    function index() {
        $this->listar();
    }
    
  
    //function listar($start=0,$cedula) {
    function listar($start=0) {
        
       $q = Doctrine_Query :: create();
       $q->from("TAntecedenteLaboraleCompetencium ac");
       $q->where("ac.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula);
       //$q->where("ac.cfkn_cedula=?",$cedula);
       $q->orderBy("ac.c_fecha_evaluacion DESC, ac.cfkn_competencia ASC");
       $tc_todos = $q->execute()->count();
       $q->limit($this->limit)->offset($start);
       $t_tcDAO = $q->execute();
        
        $links=array(
            "agregar"=>"trabajadorcompetencia/agregar/".$start,
            //"eliminar"=>"parametro/eliminar",
            "modificar"=>"trabajadorcompetencia/modificar_competencias/".$start,
//            "exportar"=>"reportecompetencias/exportar_competencias"
        );
        

        $this->load->library('pagination');
        $config['base_url'] = site_url("trabajadorcompetencia/listar/");
        $config['total_rows'] = $tc_todos;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        //$config['uri_segment'] = 9;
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
            "t_tcDAO"=>$t_tcDAO
        );

                        
        $this->contenido = $this->contenido . $this->load->view("competencias/listar_competencias",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(4); 
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
    }
    

    
    
    function agregar($start=0) {         
        
            try {
                
                $competencia_tecnica=Doctrine_Query::create()
                ->from("TCargoCompetencium co, co.TCompetencium a")
                //->where("cc.cfkn_coCargoCompetencium competencia=?","c.cpk_competencia")
                ->where("co.cfkn_cargo=?",$this->trabajador->cfkn_cargo_confurca)
                ->addWhere("a.cfkn_tipo_competencia=?",1)
                //->addWhere("al.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
                //->addWhere("al.c_trabajo_actual=?",1)
                //->addWhere("al.c_confurca=?",1)
                //->orderBy("c.c_nombre_clasificacion asc")
                ->execute();
                $data["competenciatecnicaselect"] = $competencia_tecnica;

                
                $competencia_conductual=Doctrine_Query::create()
                ->from("TCargoCompetencium co, co.TCompetencium a")
                //->where("cc.cfkn_coCargoCompetencium competencia=?","c.cpk_competencia")
                ->where("co.cfkn_cargo=?",$this->trabajador->cfkn_cargo_confurca)
                ->addWhere("a.cfkn_tipo_competencia=?",2)
                //->addWhere("al.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
                //->addWhere("al.c_trabajo_actual=?",1)
                //->addWhere("al.c_confurca=?",1)
                //->orderBy("c.c_nombre_clasificacion asc")
                ->execute();
                $data["competenciaconductualselect"] = $competencia_conductual;
                //$data["competenciasconductuales"] = $this->buscarTodasCompetenciasConductuales();
                
                
                $nivel_dominio = Doctrine::getTable("TNivelDominio")->findAll();
                $data["nivel_dominio"] = $nivel_dominio;

                $escala_evaluacion=Doctrine_Query::create()
                ->from("TEscalaCalificacion ec")
                ->where("ec.c_activo=?",1)
                ->execute();
                $data["escala_eval"] = $escala_evaluacion;
                //para no seleccionar alguna escala en especifico
                $data["select_escala_eval"] = "";
                
                $data["accion"] = "Agregar";
                $data["id_antecedente_trab"] = $this->trabajador->cpk_antecedentes;
                $data["id"] = "";
                $data["start"]=$start;
                
            } catch (Doctrine_Exception $e) {

                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); 
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido = $this->contenido.$this->load->view("mensajes/mensaje_errores",$mensaje,true);
                $menu = $this->plantilla->crearmenu(4);            
                $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
                exit;
            }     
  
            $this->contenido = $this->contenido.$this->load->view("competencias/form",$data,true);
            $menu = $this->plantilla->crearmenu(4);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        

        
    }    
    
   
    
    //funcion para el registro de los datos de accidentes del trabajador.
    function registro_competencias(){
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        

        $accion = $this->input->post("accion");
        
        if ($accion == "Agregar")
            $this->form_validation->set_rules('fechaEval', "Fecha Eval.", 'required|callback__verificarEvaluacionRegistrado');

        if ($accion == "Modificar")
            $this->form_validation->set_rules('fecha', "Fecha Eval.");

        $this->form_validation->set_rules('escala_eval', "Escala de Evaluacion", 'required');
        
/*        
        //$this->form_validation->set_rules('accion',"Accion", 'numeric');
        $accion = $this->input->post("accion");
        $this->form_validation->set_rules("localidad", "Proyecto", "required");
        $this->form_validation->set_rules('labor',"Tipo Labor", 'required');
        if ($accion == "Agregar")
            $this->form_validation->set_rules('fechaAcc', "Fecha Acc.", 'required|callback__verificarAccidenteRegistrado');
        $this->form_validation->set_rules('hora', "Hora Acc.", 'required');
        $this->form_validation->set_rules('clasificacion',"Clasificacion", 'required');
        $this->form_validation->set_rules('parte_lesionada',"Parte Lesionada", 'required');
        $this->form_validation->set_rules('tipo_evento',"Tipo Evento", 'required');
        $this->form_validation->set_rules('incapacidad',"Incapacidad", 'required');
        $this->form_validation->set_rules('causa',"Causa", 'required');
        $this->form_validation->set_rules('desviacion',"Desviacion", 'required');
        $this->form_validation->set_rules('condicion',"Condicion", 'required');
        $this->form_validation->set_rules("causa_basica", "Causa Basica", "required|alfa_numerico_no_comillas|max_length[250]");
        $this->form_validation->set_rules("causa_inmediata", "Causa Inmediata", "required|alfa_numerico_no_comillas|max_length[250]");
        $this->form_validation->set_rules("causa_raiz", "Causa Raiz", "required|alfa_numerico_no_comillas|max_length[250]");
        $this->form_validation->set_rules('descripcion',"Descripcion", 'required|alfa_numerico_no_comillas|max_length[500]');
        $this->form_validation->set_rules('observacion',"Observacion", 'required|alfa_numerico_no_comillas|max_length[500]');
        $this->form_validation->set_rules('testigo',"Testigo", 'required');
        $this->form_validation->set_rules('fecha_propuesta', "Fecha Propuesta", 'required');
        $this->form_validation->set_rules('fecha_ejecucion', "Fecha Ejecucion", 'validar_fechas[fecha_propuesta]');
        $this->form_validation->set_rules('accion_correctiva',"Accion Correctiva", 'required|alfa_numerico_no_comillas|max_length[500]');
        $this->form_validation->set_rules('responsable',"Responsable", 'required');
        $this->form_validation->set_rules('comite',"Comite", 'required');

        $this->form_validation->set_rules('dias_perdidos',"Dias Perdidos", 'numeric');
        $this->form_validation->set_rules('grado_incap',"Grado de Incapacidad", 'alfa_numerico_no_comillas');
        $this->form_validation->set_rules('dias_cargados',"Dias Cargados", 'numeric');
        
        $this->form_validation->set_rules('directos',"Costos Directos", 'numeric');
        $this->form_validation->set_rules('indirectos',"Costos Indirectos", 'numeric');
        $this->form_validation->set_rules('costos_dias_cargados',"Costos x Dias cargados", 'numeric');
        $this->form_validation->set_rules('ambiente',"Costos de Ambiente", 'numeric');
        $this->form_validation->set_rules('maquinaria',"Costos de Maquinaria", 'numeric');
        $this->form_validation->set_rules('total_costo',"Total Costo", 'numeric');
        
        */
        //validando accidente ya registrado
        $this->form_validation->set_message('_verificarEvaluacionRegistrado', "El trabajador ya tiene registrada una evaluacion en la misma fecha.");
        
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        //$validacion = true;
        
        if ($validacion == false){  //si hay error en los datos
            
            /*$tipoServicio=unserialize($this->session->userdata("tipoServicioOrdenado"));
            $this->index($tipoServicio,$this->input->post("correo"));*/
            $this->agregar();
            
        }else{ // si todos los datos estan correctos

            //Buscado Registro de Accidente a Modificar
            /*if ($accion == "Modificar")
                $accidente = $this->buscarCompetencias($this->input->post("id"));
            */
            
            //creando registro nuevo registro de accidentes
            //if ($accion == "Agregar"){
            
            
                $conn =  Doctrine_Manager::connection();
                $conn->beginTransaction();
                
                if ($accion == "Agregar"){
                    //echo "entro agregar <br> ";
                    
                    $fecha_evaluacion = date('Y-m-d', strtotime($this->input->post("fechaEval")));
                    
                    $competencia_tecnica=Doctrine_Query::create()
                    ->from("TCargoCompetencium co, co.TCompetencium c")
                    ->where("co.cfkn_cargo=?",$this->trabajador->cfkn_cargo_confurca)
                    ->addWhere("c.cfkn_tipo_competencia=?",1)
                    ->execute();
                    
                    $competencia_conductual=Doctrine_Query::create()
                    ->from("TCargoCompetencium co, co.TCompetencium c")
                    ->where("co.cfkn_cargo=?",$this->trabajador->cfkn_cargo_confurca)
                    ->addWhere("c.cfkn_tipo_competencia=?",2)
                    ->execute();   
                    
                }
                
                if ($accion == "Modificar"){
                    //echo "entro modificar <br>";
                    $fecha_evaluacion = date('Y-m-d', strtotime($this->input->post("fecha")));
                    
                    $competencia_tecnica=Doctrine_Query::create()
                    ->from("TAntecedenteLaboraleCompetencium alc, alc.TCompetencium c")
                    ->where("alc.cfkn_cedula=?",$this->trabajador->cfkn_cedula)
                    ->addWhere("alc.c_fecha_evaluacion=?",$fecha_evaluacion)
                    ->addWhere("c.cfkn_tipo_competencia=?",1)
                    ->execute();
                    
                    $competencia_conductual=Doctrine_Query::create()
                    ->from("TAntecedenteLaboraleCompetencium alc, alc.TCompetencium c")
                    ->where("alc.cfkn_cedula=?",$this->trabajador->cfkn_cedula) 
                    ->addWhere("alc.c_fecha_evaluacion=?",$fecha_evaluacion)
                    ->addWhere("c.cfkn_tipo_competencia=?",2)
                    ->execute();                    
                    
                    $this->eliminar_todas_competencias($fecha_evaluacion);
                }
                
                foreach($competencia_tecnica as $item){
                    //echo $this->input->post("id_antecedente_trab")." - ".$this->trabajador->TTrabajador->cpk_cedula." - ".$fecha_evaluacion."<br>";
                    //echo " COMP ".$item->cfkn_competencia." - ";
                        
                    $competencia = new TAntecedenteLaboraleCompetencium();
                    //$competencia->cfkn_antecedentes=$this->trabajador->cpk_antecedentes;                        
                    $competencia->cfkn_antecedentes=$this->input->post("id_antecedente_trab");
                    $competencia->cfkn_cedula=$this->trabajador->TTrabajador->cpk_cedula;                        
                    $competencia->c_fecha_evaluacion=$fecha_evaluacion;
                    $competencia->cfkn_competencia=$item->cfkn_competencia;                    
                    //echo "id competencia tecnica: ".$item->cfkn_competencia."<br>";
 
 
                    $dominio = $this->input->post("nivel_dominio_tecnico".$item->cfkn_competencia);
                    //echo $dominio." - ";
                    $competencia->cfkn_nivel_dominio=$dominio;
                    $newNivelDominio=new TNivelDominio;
                    $valor_dominio_trabajador = $newNivelDominio->obtener_valor($dominio);
                    
                    if ($accion == "Agregar"){
                        $valor_dominio_puesto = $item->TNivelDominio->c_valor_dominio;                    
                    }else{
                        $cargoDAO = new TAntecedenteLaborale;
                        $cargo_trab = $cargoDAO->obtener_antecedente_x_id($this->input->post("id_antecedente_trab"), $this->trabajador->cfkn_cedula);
                        $ndDAO = new TCargoCompetencium;
                        $dominioP = $ndDAO->obtener_valor_dominio($cargo_trab->cfkn_cargo_confurca,$item->cfkn_competencia);
                        //echo "<br>".$cargo_trab->cfkn_cargo_confurca."-".$item->cfkn_competencia." - ".$dominioP."<br>";
                        $newNivelDominioP=new TNivelDominio;
                        $valor_dominio_puesto = $newNivelDominioP->obtener_valor($dominioP);
                    }
                    
                    //echo " DT ".$valor_dominio_trabajador." - ";
                    //echo " DP ".$valor_dominio_puesto." - ";
                    
                    $brecha = 0;
                    $nivel_dominio = Doctrine::getTable("TNivelDominio")->findAll();
                    foreach($nivel_dominio as $d) {
                        if ($valor_dominio_trabajador < $valor_dominio_puesto){
                            if ($d->c_valor_dominio < $valor_dominio_puesto){
                                if($d->c_valor_dominio >= $valor_dominio_trabajador){
                                    $brecha++;
                                }
                            }
                        }
                        if ($valor_dominio_trabajador > $valor_dominio_puesto){
                            if ($d->c_valor_dominio > $valor_dominio_puesto){
                                if($d->c_valor_dominio <= $valor_dominio_trabajador){
                                    $brecha++;
                                }
                            }                    
                        }                                
                    }
                    $competencia->c_brecha=$brecha * $this->valor_brecha;                                        
                    //echo $brecha * $this->valor_brecha." - ";    
                    $competencia->cfkn_escala_calificacion=$this->input->post("escala_eval");  
                    //echo $this->input->post("escala_eval")."<br>"; 
                    
                    
                    try {
                        $competencia->save();
                        $auditoria = $this->auditoria->crearauditoria($this->control, 4, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_antecedentes_laborales_competencia", $competencia->cpk_antecedente_laboral_competencia, "cpk_antecedente_laboral_competencia", NULL, $competencia->exportTo('yml'));                            
                        if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_antecedentes_laborales_competencia Id_Nro = $competencia->cpk_antecedente_laboral_competencia, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                                return;
                        }                  
                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                        $conn->rollback();
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "No se registro la competencia tecnica al trabajador."."<br>".$e->getMessage();
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(4), true);
                        return;
                    }                
                   
                }                
                
                //echo "<br><br>";
                    
                foreach($competencia_conductual as $item) {
                    //echo $this->input->post("id_antecedente_trab")." - ".$this->trabajador->TTrabajador->cpk_cedula." - ".$fecha_evaluacion."<br>";
                    //echo " COMP ".$item->cfkn_competencia." - ";
                    
                    $competencia = new TAntecedenteLaboraleCompetencium();
                    //$competencia->cfkn_antecedentes=$this->trabajador->cpk_antecedentes;                        
                    $competencia->cfkn_antecedentes=$this->input->post("id_antecedente_trab");
                    $competencia->cfkn_cedula=$this->trabajador->TTrabajador->cpk_cedula;                        
                    $competencia->c_fecha_evaluacion=$fecha_evaluacion;                    
                    $competencia->cfkn_competencia=$item->cfkn_competencia;        
              
                    $dominio = $this->input->post("nivel_dominio_conductual".$item->cfkn_competencia);                   
                    //echo $dominio." - ";
                    $competencia->cfkn_nivel_dominio=$dominio;
                    $newNivelDominio=new TNivelDominio;
                    $valor_dominio_trabajador = $newNivelDominio->obtener_valor($dominio);
                    
                    if ($accion == "Agregar"){
                        $valor_dominio_puesto = $item->TNivelDominio->c_valor_dominio;                    
                    }else{
                        $cargoDAO = new TAntecedenteLaborale;
                        $cargo_trab = $cargoDAO->obtener_antecedente_x_id($this->input->post("id_antecedente_trab"), $this->trabajador->cfkn_cedula);
                        $ndDAO = new TCargoCompetencium;
                        $dominioP = $ndDAO->obtener_valor_dominio($cargo_trab->cfkn_cargo_confurca,$item->cfkn_competencia);
                        //echo "<br>".$cargo_trab->cfkn_cargo_confurca."-".$item->cfkn_competencia." - ".$dominioP."<br>";
                        $newNivelDominioP=new TNivelDominio;
                        $valor_dominio_puesto = $newNivelDominioP->obtener_valor($dominioP);
                    }
                    
                    //echo " DT ".$valor_dominio_trabajador." - ";
                    //echo " DP ".$valor_dominio_puesto." - ";
                    
                    $brecha = 0;
                    $nivel_dominio = Doctrine::getTable("TNivelDominio")->findAll();
                    foreach($nivel_dominio as $d) {
                        if ($valor_dominio_trabajador < $valor_dominio_puesto){
                            if ($d->c_valor_dominio < $valor_dominio_puesto){
                                if($d->c_valor_dominio >= $valor_dominio_trabajador){
                                    $brecha++;
                                }
                            }
                        }
                        if ($valor_dominio_trabajador > $valor_dominio_puesto){
                            if ($d->c_valor_dominio > $valor_dominio_puesto){
                                if($d->c_valor_dominio <= $valor_dominio_trabajador){
                                    $brecha++;
                                }
                            }                    
                        }                                
                    }
                    $competencia->c_brecha=$brecha * $this->valor_brecha;                                        
                    //echo $brecha * $this->valor_brecha." - ";    
                    $competencia->cfkn_escala_calificacion=$this->input->post("escala_eval");                                        
                    //echo $this->input->post("escala_eval")."<br>"; 
                    
                    try {
                        $competencia->save();
                        $auditoria = $this->auditoria->crearauditoria($this->control, 4, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_antecedentes_laborales_competencia", $competencia->cpk_antecedente_laboral_competencia, "cpk_antecedente_laboral_competencia", NULL, $competencia->exportTo('yml'));                            
                        if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_antecedentes_laborales_competencia Id_Nro = $competencia->cpk_antecedente_laboral_competencia, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                                return;
                        }                  
                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                        $conn->rollback();
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "No se registro la competencia conductual al trabajador."."<br>".$e->getMessage();
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(4), true);
                        return;
                    }    
                    
                }                
                
                $conn->commit();
            
                $mensaje = array(
                            "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                            "mensaje_exito"=>"El registro de las competencias se ha realizado satisfactoriamente.",
                            "ir_a"=>"trabajadorcompetencia/index",
                            "mensaje_enlace"=>$this->lang->line('aceptar')
                    );

                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
                $menu = $this->plantilla->crearmenu(4);            
                $this->plantilla->crearplantilla($this->control, $this->contenido,$menu, true);        

            }
        }

        
    // funcion que verifica si ya la evaluacion ha sido registrada en esa fecha
    function _verificarEvaluacionRegistrado($fecha)
    {
        //verificando en la tabla accidente
        //$accidenteDAO=Doctrine::getTable("TAccidente");
        $ac=Doctrine_Query::create()
        ->from("TAntecedenteLaboraleCompetencium a")
        ->where("a.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
        ->addWhere("a.c_fecha_evaluacion=?",date('Y-m-d', strtotime($fecha)))
        ->execute();
        //-----

        $tamaÃ±o = $ac->count();

        if ($tamaÃ±o > 0){
            return false;
        }else{
            return true;
        }

    }        

    
    /*  no se esta usando      
    function detalle_competencias($start=0,$id) {
        $this->mostrar_informacion($start,$id,"Ver");
    }        
    */
    
    function modificar_competencias($start=0,$fecha) {
        $this->mostrar_informacion($start,$fecha,"Modificar");
    }   
    
    function mostrar_informacion($start,$fecha, $accion) {
        
        try {        
/*
            MOSTRAR COMPETENCIAS CON EL VALOR DE LA TABLA ANTECEDENTE COMPETENCIA
                $competencia_tecnica=Doctrine_Query::create()
                ->from("TCargoCompetencium co, co.TCompetencium a")
                //->where("cc.cfkn_coCargoCompetencium competencia=?","c.cpk_competencia")
                ->where("co.cfkn_cargo=?",$this->trabajador->cfkn_cargo_confurca)
                ->addWhere("a.cfkn_tipo_competencia=?",1)
                //->addWhere("al.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
                //->addWhere("al.c_trabajo_actual=?",1)
                //->addWhere("al.c_confurca=?",1)
                //->orderBy("c.c_nombre_clasificacion asc")
                ->execute();
                $data["competenciatecnicaselect"] = $competencia_tecnica;

                
                $competencia_conductual=Doctrine_Query::create()
                ->from("TCargoCompetencium co, co.TCompetencium a")
                //->where("cc.cfkn_coCargoCompetencium competencia=?","c.cpk_competencia")
                ->where("co.cfkn_cargo=?",$this->trabajador->cfkn_cargo_confurca)
                ->addWhere("a.cfkn_tipo_competencia=?",2)
                //->addWhere("al.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
                //->addWhere("al.c_trabajo_actual=?",1)
                //->addWhere("al.c_confurca=?",1)
                //->orderBy("c.c_nombre_clasificacion asc")
                ->execute();
                $data["competenciaconductualselect"] = $competencia_conductual;
                //$data["competenciasconductuales"] = $this->buscarTodasCompetenciasConductuales();
                */
            
                //obtener el id del antecedente que tenia el trabajador al momento de la evaluacion a ver/modificar
                $ae=new TAntecedenteLaboraleCompetencium;
                $antecedente_evaluacion = $ae->obtener_antecedente_x_fechaevaluacion($this->trabajador->cfkn_cedula,$fecha);
                $data["id_antecedente_trab"] = $antecedente_evaluacion->cfkn_antecedentes;
                                
                $competencia_tecnica=Doctrine_Query::create()
                ->from("TAntecedenteLaboraleCompetencium alc, alc.TCompetencium c")
                ->where("alc.cfkn_cedula=?",$this->trabajador->cfkn_cedula)
                ->addWhere("alc.c_fecha_evaluacion=?",$fecha)
                ->addWhere("c.cfkn_tipo_competencia=?",1)
                ->execute();
                $data["competenciatecnicaselect"] = $competencia_tecnica;

                $competencia_conductual=Doctrine_Query::create()
                ->from("TAntecedenteLaboraleCompetencium alc, alc.TCompetencium c")
                ->where("alc.cfkn_cedula=?",$this->trabajador->cfkn_cedula)
                ->addWhere("alc.c_fecha_evaluacion=?",$fecha)
                ->addWhere("c.cfkn_tipo_competencia=?",2)
                ->execute();
                $data["competenciaconductualselect"] = $competencia_conductual;
                $data["competenciasconductuales"] = $this->buscarTodasCompetenciasConductuales();
 
                
                $nivel_dominio = Doctrine::getTable("TNivelDominio")->findAll();
                $data["nivel_dominio"] = $nivel_dominio;
                
                $escala_evaluacion=Doctrine_Query::create()
                ->from("TEscalaCalificacion ec")
                ->where("ec.c_activo=?",1)
                ->execute();
                $data["escala_eval"] = $escala_evaluacion;
                $eval=Doctrine_Query::create()
                ->from("TAntecedenteLaboraleCompetencium alc")
                ->where("alc.cfkn_cedula=?",$this->trabajador->cfkn_cedula)
                ->addWhere("alc.c_fecha_evaluacion=?",$fecha)
                ->execute()->getFirst();
                $data["select_escala_eval"] = $eval->cfkn_escala_calificacion;

                //if ($accion != "Modificar"){
                if ($accion != "Ver"){
                    $data["fechaEval"]=date('d-m-Y', strtotime($fecha));
                }else{
                    $data["fecha"]=date('d-m-Y', strtotime($fecha));                
                }
                
                

                $data["accion"] = $accion;
                $data["fecha"] = $fecha;
                $data["start"]=$start;            

                $this->contenido = $this->contenido . $this->load->view("competencias/form",$data,true);
                
            } catch (Doctrine_Exception $e) {

                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); // este mensaje ya esta configurado en los archivos de idiomas
                $mensaje['mensaje_error'] = "No se pueden mostrar la evaluacion.<br>".$e->errorMessage();
                $this->contenido .= $this->load->view("mensajes/mensaje_errores",$mensaje,true);
            }                   
                
            $menu = $this->plantilla->crearmenu(4);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);                
            
    }
    
    
    function eliminar_todas_competencias($fecha) {
        
                $antecedente_competencias=Doctrine_Query::create()
                ->from("TAntecedenteLaboraleCompetencium alc, alc.TCompetencium c")
                ->where("alc.cfkn_cedula=?",$this->trabajador->cfkn_cedula)
                ->addWhere("alc.c_fecha_evaluacion=?",$fecha)
                ->execute();        
        
                $acDAO=Doctrine::getTable("TAntecedenteLaboraleCompetencium");
                foreach($antecedente_competencias as $item) {
                
                    $ant_comp=$acDAO->find($item->cpk_antecedente_laboral_competencia);
                    
                    try {
                        $ant_comp->delete();
                        $auditoria = $this->auditoria->crearauditoria($this->control, 4, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_antecedentes_laborales_competencia", $ant_comp->cpk_antecedente_laboral_competencia, "cpk_antecedente_laboral_competencia", $ant_comp->exportTo('yml'), NULL);                            
                        if ($auditoria != ""){
                                $conn->rollback();
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_antecedentes_laborales_competencia Id_Nro = $ant_comp->cpk_antecedente_laboral_competencia, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                                return;
                        }                  
                    } catch (Doctrine_Exception $e ) {
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->errorMessage();
                        $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                        return;
                    }                    
                    
                }
      
    }
    
    
    
    function buscarTodasCompetenciasConductuales(){
                
                $competenciascond=Doctrine_Query::create()
                    ->from("TCompetencium c")
                    ->where("c.cfkn_tipo_competencia=?",2)
                    ->addWhere("c.c_activo=?",1)
                    ->orderBy("c.c_nombre_competencia asc")
                    ->execute();    
                return $competenciascond;                   
    }    
    

}

?>
