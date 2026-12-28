<?php
/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */


/*
 * Description of reportes
 *
 * @author yfuentes
 */

//Indicador de Accidentabilidad
class Indicadoraccidentabilidad extends Controller {

    var $contenido; // variable para guardar las vistas que se van a mostrar
    var $control; // nro del menu
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    //var $limit; // nro de registros para mostrar los listados
    // para saber el usuario lgueado y a que localidades tiene acceso 
    var $usuario; 
    var $localidades_usuario = array();        
    var $url_base;   
    var $aplicacion;
    var $fecha_reporte;
    var $id_localidad;
    var $localidad_reporte;   
    
    public function __construct() {
        parent::__construct();
        
        $this->url_base = $_SERVER["DOCUMENT_ROOT"]."sivesst/";          
        $this->control = 2; // llamada a la plantilla nro 2, se visualiza el menu en el lado derecho
        //llamada a la plantilla del titulo de los formularios
        $titulo['titulo_form'] = "Indicador de Accidentabilidad";
	$this->contenido = $this->load->view("titulo_basic_form", $titulo, true);

        /* Para el id de la aplicacion */        
        $this->aplicacion = $this->session->userdata('aplicacion');  
        
        //para tomar los parametros para el reporte
        $this->params=new TParametroConfiguracion();
        //$this->limit = $this->params->obtener_param("CantRegListados");        
        $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
        $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");        
        
        
        //activar la visualizacion de las plantillas
        $this->load->library("plantilla");
        //para validar formularios
	$this->load->library("form_validation");        
        $this->lang->load('es','es');  
        
       /* tomar el usuario de la sesion */
        if ($this->session->userdata('usuario')) {
			$this->usuario = unserialize($this->session->userdata('usuario'));
                        $dir_localidades= array();
                        foreach ($this->usuario->localidades as $item) {
                            $dir_localidades[]=$item->cpk_localidad;
                           // echo $item->cpk_localidad;
                        }
                        $this->localidades_usuario = $dir_localidades;
	}
        
	$this->load->library("CrystalReport");                    
        $this->load->library("auditoria");        

    }
    
    function index() {
                    
                $this->mostrar_form_indicador();
     
                
    }
    
    
    //mostrar formulario de busqueda para la busqueda de la estadistica
    function mostrar_form_indicador($html="0",$nombre_reporte="0", $fecha_reporte=0, $id_localidad="0", $localidad_reporte = "0", $cedula_elaborador=0, $id_reporte = 0, $accion="Agregar") {
        
                $q = Doctrine_Query :: create();
                $q->from("TLocalidad l");
                $q->where("l.c_activo=?",1);
                $q->whereIn("l.cpk_localidad", $this->localidades_usuario);  
                $q->orderBy("l.c_nombre asc");
                $localidades = $q->execute();                
                $data["localidad"] = $localidades;
                $data["select_localidad"] = "";
        
                if ($html!='0'){
                    $data["preview_web"] = $html;
                    $data["exportar"] = 0;                    
                    $data["url"] = "mostrar_form_indicador";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["fecha_reporte"] = $fecha_reporte;
                    $data["id_localidad"] = $id_localidad;
                    $data["localidad_reporte"] = $localidad_reporte;
                    $data["base_url"]= site_url("indicadoraccidentabilidad/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("indicadoraccidentabilidad/exportar_indicador");                    
                }
                
                $data["accion"] = $accion;
                $data["cedula_elaborador"] = $cedula_elaborador;
                $data["id_reporte"] = $id_reporte;
                $data["urllistado"] = site_url("indicadoraccidentabilidad/listar_reportes");                    
                
                if ($id_reporte != 0){
                
                    $reporte_indacc = Doctrine :: getTable("TReporteIndicador")->findOneByCpk_reporte_ind($id_reporte);                       
                     
                    $data["fechaAccini"] = date('d-m-Y', strtotime($reporte_indacc->c_fechadesde));                    
                    $data["fechaAccfin"] = date('d-m-Y', strtotime($reporte_indacc->c_fechahasta));                    
                     
                    $array_proyectos = explode(",", $reporte_indacc->c_localidad);
                    $proyectos=Doctrine_Query::create()
                    ->from("TLocalidad l")
                    ->whereIn("l.cpk_localidad", $array_proyectos)                        
                    ->orderBy("l.cpk_localidad asc")
                    ->execute();
                    $data["select_localidad"] = $proyectos;
                    
                    $data["analisis"] = $reporte_indacc->c_analisis;
                    $data["causas"] = $reporte_indacc->c_causa;  
                    $data["accion_correctiva"] = $reporte_indacc->c_accion;                    
                    $data["observacion"] = $reporte_indacc->c_obs;                    
                    $data["cedula_elaborador"] = $reporte_indacc->c_ced_elabpor;                    
                    $data["nombre_rev"] = $reporte_indacc->c_revisadopor;                    
                    $data["cargo"] = $reporte_indacc->c_cargorev;                    
                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes/reporte_indicador_accidentabilidad', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
    }    
    
    
    function verificar_reporte_registrado() {
        
        $fechaAccini=date('Y-m-d', strtotime($this->input->post("fechaAccini")));
        $fechaAccfin=date('Y-m-d', strtotime($this->input->post("fechaAccfin")));
        $localidad=$this->input->post("localidad");
        
        
        if($localidad<1){
                //asignando todas las localidades del usuario para ubicar el reporte
                $loc="";
                foreach ($this->localidades_usuario as $item) {
                    $loc.=$item.",";
                }                
            $array_proyectos = rtrim($loc, ",");              
        }else{
            $array_proyectos = $localidad;
        }
        
        $accion=$this->input->post("accion");
        $nombreReporteIndicador = $this->params->obtener_param($this->aplicacion,"NombreReporteIndicadordeAccidentabilidad");
        
        $reporte=Doctrine_Query::create()
        ->from("TReporteIndicador r")
        ->where("r.c_nombre_tipo_reporte=?",$nombreReporteIndicador)
        ->addWhere("r.c_fechadesde=?",$fechaAccini)
        ->addWhere("r.c_fechahasta=?",$fechaAccfin)
        ->addWhere("r.c_localidad=?",$array_proyectos)
        ->execute();        

        $tamano = $reporte->count();
        
        if ($tamano>0){
            if ($accion == "Modificar"){
                echo 0;
            }else{
                echo 1;
            }
        }else{
            echo 0;
        }
 
    }
    
    
//    function exportar_indicador($extension) {
    function exportar_indicador() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        

        $this->form_validation->set_rules("fechaAccini", "fecha Inicial", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("fechaAccfin", "Fecha Final", "required|alfa_numerico_no_comillas|validar_fechas[fechaAccini]|validar_12meses_entre_2fechas[fechaAccini]");

        $this->form_validation->set_rules('localidad',"Proyecto");
        
        $this->form_validation->set_rules("analisis", "analisis");
        $this->form_validation->set_rules("causas", "causas");
        $this->form_validation->set_rules("accion_correctiva", "accion_correctiva");
        $this->form_validation->set_rules("observacion", "observacion");
        $this->form_validation->set_rules("nombre_elab", "nombre_elab");
        $this->form_validation->set_rules("nombre_rev", "nombre_rev");
        $this->form_validation->set_rules("cargo", "cargo");
        
        $fecha_ini = $this->input->post("fechaAccini");
        $fecha_fin = $this->input->post("fechaAccfin");            
        $localidad = $this->input->post("localidad");          
        $analisis = $this->input->post("analisis");        
        $causas = $this->input->post("causas");        
        $accion_cor = $this->input->post("accion_correctiva");        
        $observacion = $this->input->post("observacion");        
        $cedula_nombre_elab = $this->input->post("nombre_elab");        
        $nombre_rev = $this->input->post("nombre_rev");        
        $cargo_rev = $this->input->post("cargo");        
        
        $accion = $this->input->post("accion"); //para saber si esta registrando un reporte nuevo o modificando uno de la lista
        $id_reporte = $this->input->post("id_reporte");
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        //$validacion = TRUE;
        if ($validacion == false){  //si hay error en los datos
            $this->mostrar_form_indicador("0","0",0,"0","0",$cedula_nombre_elab,0,$accion);
        }else{ // si todos los datos estan correctos
            
            $filtro="1=1"; // filtro de la consulta
            $sql = "";
            $parametros = array();
            $num = 0;           
           
           $proy="(";
           $loc="";
           $id_localidad="";
           if(trim($localidad)==array()){
                //asignando la localidad seleccionada por el usuario para generar el reporte 
                foreach($localidad as $item) {                
                    $proy.=$item.",";
                    $id_localidad.=$item.",";
                    $l = Doctrine :: getTable("TLocalidad")->findOneByCpk_localidad($item);
                    $loc.= $l->c_nombre.", ";
                }               
           }else{
                //asignando todas las localidades del usuario para generar el reporte
                foreach ($this->localidades_usuario as $item) {
                    $proy.=$item.",";
                    $id_localidad.=$item.",";
                    $l = Doctrine :: getTable("TLocalidad")->findOneByCpk_localidad($item);
                    $loc.= $l->c_nombre.", ";
                }                
           }     
           
           $r = rtrim($proy, ",");
           $proy= $r.")";     
           $this->id_localidad = rtrim($id_localidad, ","); //para guardar en la base de datos tabla t_reporte_indicador
           $this->localidad_reporte = rtrim($loc, ", "); // para generar reporte crystal y guardar en la base de datos tabla t_reporte_indicador
           
                //$filtro.=" and {Command.ano} in [2011, 2010, 2009, 2008, 2007]";
                $formulaFB = $this->params->obtener_param($this->aplicacion,"IndicadorFrecuenciaBruta");
                $num++;
                $parametros[$num] = strval($formulaFB);
                
                $formulaFN = $this->params->obtener_param($this->aplicacion,"IndicadorFrecuenciaNeta");
                $num++;
                $parametros[$num] = strval($formulaFN);
                
                $formulaSEV = $this->params->obtener_param($this->aplicacion,"IndicadorSeveridad");
                $num++;
                $parametros[$num] = strval($formulaSEV);
                
                $metaFN = $this->params->obtener_param($this->aplicacion,"MetaFrecuenciaNeta");
                $num++;
                $parametros[$num] = intval($metaFN, 10);
                
                $metaFB = $this->params->obtener_param($this->aplicacion,"MetaFrecuenciaBruta");
                $num++;
                $parametros[$num] = intval($metaFB, 10);
                
                $bandaFB = $this->params->obtener_param($this->aplicacion,"BandaLimitesFB");
                $num++;
                $parametros[$num] = intval($bandaFB, 10);
                
                $limiteSupFB= $this->params->obtener_param($this->aplicacion,"LimiteFBSUP");
                $num++;
                $parametros[$num] = intval($limiteSupFB, 10);
                
                $limiteInfFB = $this->params->obtener_param($this->aplicacion,"LimiteFBINF");
                $num++;
                $parametros[$num] = intval($limiteInfFB, 10);
                
                $antecedente=Doctrine_Query::create()
                //->select("t.cpk_cedula, t.c_nombre, t.c_apellido")
                ->from("TAntecedenteLaborale a")
                ->where("a.cfkn_cedula=?",$cedula_nombre_elab)
                ->addWhere("a.c_estado=?","A")
                ->addWhere("a.c_trabajo_actual=?",1)
                ->execute()->getFirst(); 
                
                $nombre = $antecedente->TTrabajador->c_nombre." ".$antecedente->TTrabajador->c_apellido;
                  
                $num++;
                $parametros[$num] = strval($nombre);
                
                $cargo = $antecedente->TCargo->c_nombre;
                
                $num++;
                $parametros[$num] = strval($cargo);
                
                $num++;
                $parametros[$num] = strval($nombre_rev);
                
                $num++;
                $parametros[$num] = strval($cargo_rev);
                
                $num++;
                $parametros[$num] = strval($analisis);
                
                $num++;
                $parametros[$num] = strval($causas);
                
                $num++;
                $parametros[$num] = strval($accion_cor);
                
                $num++;
                $parametros[$num] = strval($observacion);
                
                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_fin)));
                
                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_ini)));
                
                $num++;
                $parametros[$num] = strval($proy);
                
                $num++;
                $parametros[$num] = strval($this->localidad_reporte);
                
                $tipo_consulta = 1; //activar la consulta con parametros
                $num_parametros = $num; //num de parametros a enviar a crystal report
            
                
            //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
            $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteIndicadordeAccidentabilidadCrystal");
            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $this->fecha_reporte = date("Y-m-d h:i:s");
            $fechar = date('dmY-His', strtotime($this->fecha_reporte));
            $nombreReporteIndicador = $this->params->obtener_param($this->aplicacion,"NombreReporteIndicadordeAccidentabilidad").$fecha_ini."_".$fecha_fin."_".$fechar;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
            //$extensionArchivo = $extension;

            $myreport = new Crystalreport();
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteIndicador, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);
            
            if ($reporte){
                    $html = $myreport->open_html($nombreReporteIndicador, $carpetaReportesExportados, "html");
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "EXPORTAR", $nombreReporteCrystal, NULL, NULL, "Filtros:".$filtro." - Parametros: ".$parametros, NULL);                            
                    if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria EXPORTAR en $nombreReporteCrystal, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                    }                  
                    $this->mostrar_form_indicador($html,$nombreReporteIndicador,$this->fecha_reporte, $this->id_localidad, $this->localidad_reporte,$cedula_nombre_elab,$id_reporte,$accion);            
            }else{
                
                    $mensaje = array(
                            "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                            "mensaje_exito"=>$myreport->mensaje_error,
                            "ir_a"=>"indicadoraccidentabilidad/index",
                            "mensaje_enlace"=>$this->lang->line('volver')
                    );

                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;                    
            }            
        
 
        }
        
         
        
        
    }
    

    function exportar_pdf($nombreReporteIndicador,$listado=0){
        
        if ($listado == 0){
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        }else{
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionReportesExportados");   
        }
       
        $myreport = new Crystalreport();
        $descargo = $myreport->open_file_pdf($nombreReporteIndicador, $carpetaReportesExportados, "pdf");                
        if (!$descargo){
           //echo "<script language='JavaScript'> alert('El reporte no esta disponible.');</script>";
           if ($listado == 0){
               $this->mostrar_form_indicador();
           }else{
               $this->listar_reportes();
        }
       }        
        
    }        
    
    
    function guardar_reporte_pdf(){
        
        $nombreReporteIndicador= $this->input->post("nombre_reporte_indicador");
        $fechaReporte = $this->input->post("fecha_reporte");
        
        $accion = $this->input->post("accion");
        $id_reporte = $this->input->post("id_reporte");
        
        $fechaAccini = $this->input->post("fechaAccini");
        $fechaAccfin = $this->input->post("fechaAccfin");
        $id_localidad = $this->input->post("id_localidad");
        $localidad_reporte = $this->input->post("localidad_reporte");
        $analisis = $this->input->post("analisis");
        $causas = $this->input->post("causas");
        $accion_cor = $this->input->post("accion_cor");
        $observacion = $this->input->post("observacion");
        $cedula_elaborador = $this->input->post("cedula_elaborador");
        $revisadopor = $this->input->post("revisadopor");
        $cargo_rev = $this->input->post("cargo_rev");
        
        $nombre_tipo_reporte = $this->params->obtener_param($this->aplicacion,"NombreReporteIndicadordeAccidentabilidad");
        $carpetaReportesExportados1 = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $carpetaReportesExportados2 = $this->params->obtener_param($this->aplicacion,"DireccionReportesExportados");
        $export_type = "pdf";
        $archivo = $this->url_base.$carpetaReportesExportados1."/".$nombreReporteIndicador.".".$export_type;
        $nuevo_archivo = $this->url_base.$carpetaReportesExportados2."/".$nombreReporteIndicador.".".$export_type;
        
        if (!copy($archivo, $nuevo_archivo)) {
            echo false;
        }else{
            //echo true;
            $reporte_indacc = new TReporteIndicador();
            $sqlanterior = NULL;
            $reporte_indacc->c_nombre_reporte=$nombreReporteIndicador;
            $reporte_indacc->c_nombre_tipo_reporte=$nombre_tipo_reporte;
            $reporte_indacc->c_fecha_reporte=$fechaReporte;
            $reporte_indacc->cfkn_aplicacion=$this->aplicacion;
            $reporte_indacc->c_fechadesde=date('Y-m-d', strtotime($fechaAccini));
            $reporte_indacc->c_fechahasta=date('Y-m-d', strtotime($fechaAccfin));
            $reporte_indacc->c_localidad=$id_localidad;
            $reporte_indacc->c_descrip_localidad=$localidad_reporte;
            $reporte_indacc->c_analisis=$analisis;
            $reporte_indacc->c_causa=$causas;
            $reporte_indacc->c_accion=$accion_cor;
            $reporte_indacc->c_obs=$observacion;
            $reporte_indacc->c_ced_elabpor=$cedula_elaborador;
            $reporte_indacc->c_revisadopor=$revisadopor;
            $reporte_indacc->c_cargorev=$cargo_rev;
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            
                    try {
                        $reporte_indacc->save();
                        $sqlactual = $reporte_indacc->exportTo('yml');
                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR REPORTE INDICADOR ACC", " t_reporte_indicador", $reporte_indacc->cpk_reporte_ind, "cpk_reporte_ind", $sqlanterior, $sqlactual);                            
                        if ($accion == "Modificar"){
                             $eliminar_reporte = $this->eliminar_reporte_indicador($id_reporte,$nombreReporteIndicador,$accion);
                        }
                        echo true;
                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                        unlink($nuevo_archivo); 
                        echo false;
                        $conn->rollback();
                    }               
            $conn->commit();
        }
      
    }
    
    
    function listar_reportes($start=0) {
        
            $nombreReporteIndicador = $this->params->obtener_param($this->aplicacion,"NombreReporteIndicadordeAccidentabilidad");
        
            $q = Doctrine_Query :: create();
            $q->from("TReporteIndicador r");
            $q->where("r.c_nombre_tipo_reporte=?",$nombreReporteIndicador);
            $q->orderBy("r.c_fecha_reporte DESC, r.c_descrip_localidad ASC");
            $reporte_ind_acc_todos = $q->execute()->count();
            $q->limit($this->limit)->offset($start);
            $t_reporte_ind_accDAO = $q->execute();
            
            $links=array(
                    "descargar"=>"indicadoraccidentabilidad/exportar_pdf",
                    "modificar"=>"indicadoraccidentabilidad/mostrar_form_indicador",
                    "eliminar"=>"indicadoraccidentabilidad/eliminar_reporte_indicador",
                    "listado"=>"indicadoraccidentabilidad/listar_reportes"
            );
            
            
        $this->load->library('pagination');
        $config['base_url'] = site_url("indicadoraccidentabilidad/listar_reportes/");
        $config['total_rows'] = $reporte_ind_acc_todos;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        
        $informacion=array(
            "links"=>$links,
            "start"=>$start,
            "t_reporte_ind_accDAO"=>$t_reporte_ind_accDAO
        );

                        
        $this->contenido = $this->contenido . $this->load->view("reportes/listar_reporte_indicador_accidentabilidad",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1); 
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
        
    }

    
    function eliminar_reporte_indicador($id_reporte="",$accion=""){
        
        if ($id_reporte == ""){
            $id_reporte = $this->input->post("id_reporte");
            //$nombreReporteIndicador = $this->input->post("nombre_reporte_indicador");
        }
        $t_reporte = Doctrine :: getTable("TReporteIndicador")->findOneByCpk_reporte_ind($id_reporte);
        $nombreReporteIndicador = $t_reporte->c_nombre_reporte;
            
        try {

            $t_reporte->delete();
            $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_reporte_indicador", $t_reporte->cpk_reporte_ind, "cpk_reporte_ind", $t_reporte->exportTo('yml'), NULL);                            
            
            $carpetaReportesExportados2 = $this->params->obtener_param($this->aplicacion,"DireccionReportesExportados");
            $export_type = "pdf";
            $nuevo_archivo = $this->url_base.$carpetaReportesExportados2."/".$nombreReporteIndicador.".".$export_type;
            unlink($nuevo_archivo); 
                
            if ($accion == "Modificar"){
                return true;
            }else{
                echo true;
            }
            
        } catch (Doctrine_Exception $e) {
            if ($accion == "Modificar"){
                return false;
            }else{
                echo false;
            }
        }
            
    }
    
    
    //para llenar el combo de elaborado por (trabajadores) luego que se muestre la vista
    function consulta_trabajadores($cedula=0){

        $cedula_elaborador=$this->input->post("cedula_elaborador");
        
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
        $crg[""]= "Seleccionar";
        
        foreach ($trabajadores as $resultado){
            $crg[$resultado->cpk_cedula]= $resultado->c_apellido." ".$resultado->c_nombre;
        }
        
        $js = 'id="nombre_elab"';
        
        //echo $cedula_trab;
        //se envia para construir el combo, el bombre, el listado, el trabajador seleccionado, y demas atributos
        echo form_dropdown("nombre_elab", $crg,$cedula_elaborador,$js);
        
    }

    
    /* ya no se usa
    function buscarTrabajadores() {
        
    	$trabajadores=Doctrine_Query::create()
                ->from("VwTrabajadorAntecedente ta")
                ->where("ta.estado_trab<>?","R")
                ->whereIn("ta.id_proyecto", $this->localidades_usuario)
                ->addWhere("ta.confurca=?",1)
                ->addWhere("ta.trabajo_actual=?",1)
                ->addWhere("ta.estado_al<>?","R")
                ->orderBy("ta.c_nombre ASC")                
                ->execute();     
       
        return $trabajadores;
    } 
    
    */
    
    function agrupar_anos($tiempo,$ano) {
       $filtro = "";
        for ($i = 1; $i <= $tiempo; $i++){
            if ($i == 1){
                $filtro = $ano;
            }else{
                $filtro = $filtro.",".$ano;
            }
            $ano++;                
        }

        return $filtro;             
    }
}



?>

