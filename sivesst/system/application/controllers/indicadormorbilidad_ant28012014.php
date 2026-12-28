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

//Indicador de Morbilidad
class Indicadormorbilidad extends Controller {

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
    var $localidad_reporte;    
    
    
    public function __construct() {
        parent::__construct();
        
        $this->url_base = $_SERVER["DOCUMENT_ROOT"]."sivesst/";          
        $this->control = 2; // llamada a la plantilla nro 2, se visualiza el menu en el lado derecho
        //llamada a la plantilla del titulo de los formularios
        $titulo['titulo_form'] = "Indicador de Morbilidad";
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
    //function mostrar_form_indicador() {
    function mostrar_form_indicador($html="",$nombre_reporte="", $fecha_reporte="", $localidad_reporte = "") {
        
                $q = Doctrine_Query :: create();
                $q->from("TLocalidad l");
                $q->where("l.c_activo=?",1);
                $q->whereIn("l.cpk_localidad", $this->localidades_usuario);  
                $q->orderBy("l.c_nombre asc");
                $localidades = $q->execute();                
                $data["localidad"] = $localidades;
                $data["select_localidad"] = "";
                
                if ($html<>""){
                    $data["preview_web"] = $html;
                    $data["exportar"] = 0;                    
                    $data["url"] = "mostrar_form_indicador";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["urllistado"] = site_url("indicadormorbilidad/listar_reportes");                    
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["fecha_reporte"] = $fecha_reporte;
                    $data["localidad_reporte"] = $localidad_reporte;
                    
                    $data["base_url"]= site_url("indicadormorbilidad/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("indicadormorbilidad/exportar_indicador");                    
                    $data["urllistado"] = site_url("indicadormorbilidad/listar_reportes");                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes/reporte_indicador_morbilidad', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
    }    
    
    
    //function exportar_estadistica($extension) {
    function exportar_indicador() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        

        $ano = $this->input->post("ano");
        $mes = $this->input->post("mes");
        $this->form_validation->set_rules('ano', "Ano", 'required');
        $this->form_validation->set_rules('mes', "Mes", 'required');

        $localidad = $this->input->post("localidad");          
        $analisis = $this->input->post("analisis");        
        $causas = $this->input->post("causas");        
        $accion = $this->input->post("accion_correctiva");        
        $observacion = $this->input->post("observacion");        
        $cedula_nombre_elab = $this->input->post("nombre_elab");        
        $nombre_rev = $this->input->post("nombre_rev");        
        $cargo_rev = $this->input->post("cargo");        
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        //$validacion = TRUE;
        if ($validacion == false){  //si hay error en los datos
            $this->mostrar_form_indicador();
        }else{ // si todos los datos estan correctos
            
            $filtro="1=1"; // filtro de la consulta
            $sql = "";
            $parametros = array();
            
            $proy="(";
            if(trim($localidad)==array()){
                    //asignando la localidad seleccionada por el usuario para generar el reporte 
                    foreach($localidad as $item) {                
                        $proy.=$item.",";
                        $l = Doctrine :: getTable("TLocalidad")->findOneByCpk_localidad($item);
                        $this->localidad_reporte.= $l->c_nombre.", ";
                    }               
            }else{
                    //asignando todas las localidades del usuario para generar el reporte
                    foreach ($this->localidades_usuario as $item) {
                        $proy.=$item.",";
                        $l = Doctrine :: getTable("TLocalidad")->findOneByCpk_localidad($item);
                        $this->localidad_reporte.= $l->c_nombre.", ";
                    }
            }     
            $r = rtrim($proy, ",");
            $proy= $r.")";                 
            
                //$filtro.=" and {Command.ano} in [2011, 2010, 2009, 2008, 2007]";
                $formulaFB = $this->params->obtener_param($this->aplicacion,"IndicadorMorbilidad");
                $parametros[1] = strval($formulaFB);
                
                $metaM = $this->params->obtener_param($this->aplicacion,"MetaMorbilidad");
                $parametros[2] = intval($metaM, 10);
                
                $antecedente=Doctrine_Query::create()
                //->select("t.cpk_cedula, t.c_nombre, t.c_apellido")
                ->from("TAntecedenteLaborale a")
                ->where("a.cfkn_cedula=?",$cedula_nombre_elab)
                ->addWhere("a.c_estado=?","A")
                ->addWhere("a.c_trabajo_actual=?",1)
                ->execute()->getFirst(); 
                
                $nombre = $antecedente->TTrabajador->c_nombre." ".$antecedente->TTrabajador->c_apellido;
                
                $parametros[3] = strval($nombre);
                
                $cargo = $antecedente->TCargo->c_nombre;
                
                $parametros[4] = strval($cargo);
                
                $parametros[5] = strval($nombre_rev);
                
                $parametros[6] = strval($cargo_rev);
                
                $parametros[7] = strval($analisis);
                
                $parametros[8] = strval($causas);
                
                $parametros[9] = strval($accion);
                
                $parametros[10] = strval($observacion);
                
                $parametros[11] = strval($ano);
                
                //$fecha = date("m");
                $parametros[12] = strval($mes);
                
                $parametros[13] = strval($proy);
                
                $tipo_consulta = 1; //activar la consulta con parametros
                $num_parametros = 13; //num de parametros a enviar a crystal report
            
            //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
            //$reporteCrystal = $this->params->obtener_param("NombreReporteEstadisticasCrystal");
            $reportecrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteIndicadordeMorbilidadCrystal");
            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reportecrystal.".".$extensionReporteCrystal;
            //$nombreReporteEstadistica = $this->params->obtener_param("NombreReporteEstadisticaAccidentabilidad");
            $this->fecha_reporte = date("Y-m-d h:i:s");
            $fechar = date('dmY-His', strtotime($this->fecha_reporte));
            $nombreReporteEstadistica = $this->params->obtener_param($this->aplicacion,"NombreReporteIndicadordeMorbilidadCrystal").$fechar;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
            $extensionArchivo = $extension;

            $myreport = new Crystalreport();
            //$reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteEstadistica, $carpetaReportesExportados, $extensionArchivo, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteEstadistica, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);
            
            if ($reporte){
                    $html = $myreport->open_html($nombreReporteEstadistica, $carpetaReportesExportados, "html");
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "EXPORTAR", $nombreReporteCrystal, NULL, NULL, "Filtros:".$filtro." - Parametros: ".$parametros, NULL);                            
                    if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria EXPORTAR en $nombreReporteCrystal, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                    }                  
                    $this->mostrar_form_indicador($html,$nombreReporteEstadistica, $this->fecha_reporte, $this->localidad_reporte);
            }else{
                //echo "ERRORRRRRRR:  ".$myreport->mensaje_error;
                
                $mensaje = array(
                        "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                        "mensaje_exito"=>$myreport->mensaje_error,
                        "ir_a"=>"indicadormorbilidad/index",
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
    
    function exportar_pdf($nombreReporteIndicador){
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
        
        $nombreReporteIndMorb = $this->input->post("nombre_reporte_ind_morb");
        $fechaReporte = $this->input->post("fecha_reporte");
        $localidadReporte = $this->input->post("loc_reporte");
        //echo $nombreReporteAccidentes;
        $nombre_tipo_reporte = $this->params->obtener_param($this->aplicacion,"NombreReporteIndicadordeMorbilidadCrystal");
        $carpetaReportesExportados1 = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $carpetaReportesExportados2 = $this->params->obtener_param($this->aplicacion,"DireccionReportesExportados");
        $export_type = "pdf";
        $archivo = $this->url_base.$carpetaReportesExportados1."/".$nombreReporteIndMorb.".".$export_type;
        $nuevo_archivo = $this->url_base.$carpetaReportesExportados2."/".$nombreReporteIndMorb.".".$export_type;
        
        if (!copy($archivo, $nuevo_archivo)) {
            echo false;
        }else{
            //echo true;
            $reporte = new TReporte();
            $sqlanterior = NULL;
            $reporte->c_nombre_reporte=$nombreReporteIndMorb;
            $reporte->c_nombre_tipo_reporte=$nombre_tipo_reporte;
            $reporte->c_fecha_reporte=$fechaReporte;
            $reporte->cfkn_aplicacion=$this->aplicacion;
            $reporte->c_descripcion=$localidadReporte;
            $reporte->cfkn_localidad=1;
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            
                    try {
                        $reporte->save();
                        $sqlactual = $reporte->exportTo('yml');
                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", " t_reportes", $reporte->cpk_reporte, "cpk_reporte", $sqlanterior, $sqlactual);                            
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
        
            $nombreReporteIndicador = $this->params->obtener_param($this->aplicacion,"NombreReporteIndicadordeMorbilidadCrystal");
        
            $q = Doctrine_Query :: create();
            $q->from("TReporte r");
            $q->where("r.c_nombre_tipo_reporte=?",$nombreReporteIndicador);
            //$q->whereIn("r.cfkn_localidad", $this->localidades_usuario);
            $q->orderBy("r.c_fecha_reporte DESC");
            $reporte_ind_morb_todos = $q->execute()->count();
            $q->limit($this->limit)->offset($start);
            $t_reporte_ind_morbDAO = $q->execute();
            
            $links=array(
                    "descargar"=>"indicadormorbilidad/exportar_pdf",
                    "eliminar"=>"indicadormorbilidad/eliminar_reporte_indicador",
                    "listado"=>"indicadormorbilidad/listar_reportes"
            );
            
            
        $this->load->library('pagination');
        $config['base_url'] = site_url("indicadormorbilidad/listar_reportes/");
        $config['total_rows'] = $reporte_ind_morb_todos;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        
        $informacion=array(
            "links"=>$links,
            "start"=>$start,
            "t_reporte_ind_morbDAO"=>$t_reporte_ind_morbDAO
        );

                        
        $this->contenido = $this->contenido . $this->load->view("reportes/listar_reporte_indicador_morbilidad",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1); 
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
        
    }
    
    
    function eliminar_reporte_indicador(){
        
        $id_reporte = $this->input->post("id_reporte");
        $t_reporte = Doctrine :: getTable("TReporte")->findOneByCpk_reporte($id_reporte);
            
        try {

            $t_reporte->delete();

            $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_reportes", $t_reporte->cpk_reporte, "cpk_reporte", $t_reporte->exportTo('yml'), NULL);                            
            
            $nombreReporteIndMorb = $this->input->post("nombre_reporte_ind_morb");
            $carpetaReportesExportados2 = $this->params->obtener_param($this->aplicacion,"DireccionReportesExportados");
            $export_type = "pdf";
            $nuevo_archivo = $this->url_base.$carpetaReportesExportados2."/".$nombreReporteIndMorb.".".$export_type;
            unlink($nuevo_archivo); 
            
            echo true;
            
        } catch (Doctrine_Exception $e) {
                echo false;
        }
            
    }
    
    
    
    //para llenar el combo de elaborado por (trabajadores) luego que se muestre la vista
    function consulta_trabajadores($crgo=0){

        if ($crgo == 1){
            $id_departamento=$this->input->post("e");
        }
        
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
        
        $js = 'id="nombre_elab"';

        echo form_dropdown("nombre_elab", $crg,"",$js);
    }
    
    /*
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
    
    
/*
    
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
 * 
 
 */
}



?>

