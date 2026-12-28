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


class Reportecompetenciasxtrabajador extends Controller {

    var $contenido; // variable para guardar las vistas que se van a mostrar
    var $control; // nro del menu
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    //var $limit; // nro de registros para mostrar los listados
    // para saber el usuario lgueado y a que localidades tiene acceso 
    var $usuario; 
    var $localidades_usuario = array();        
    var $url_base; 
    var $aplicacion;
    
    public function __construct() {
        parent::__construct();
        
        //$this->url_base = $_SERVER["DOCUMENT_ROOT"]."sivesst/";          
        $this->control = 2; // llamada a la plantilla nro 2, se visualiza el menu en el lado derecho
        //llamada a la plantilla del titulo de los formularios
        $titulo['titulo_form'] = "Reporte de Competencias x Trabajador";
	$this->contenido = $this->load->view("titulo_basic_form", $titulo, true);

        /* Para el id de la aplicacion */        
        $this->aplicacion = $this->session->userdata('aplicacion');  
        
        //para tomar los parametros para el reporte
        $this->params=new TParametroConfiguracion();
        //$this->limit = $this->params->obtener_param("CantRegListados");        
        
        
        //activar la visualizacion de las plantillas
        $this->load->library("plantilla");
        //para validar formularios
	$this->load->library("form_validation");        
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
                           // echo $item->cpk_localidad;
                        }
                        $this->localidades_usuario = $dir_localidades;
	}
        
	$this->load->library("CrystalReport");                    
        $this->load->library("auditoria");        

    }
    
    function index() {
                //031012  $this->exportar_competencias();
                $this->mostrar_form_competencias();
    }
    
    
    //mostrar formulario de busqueda para el reportes de accidentes
    function mostrar_form_competencias($html="",$nombre_reporte="") {
        
        
                if ($html<>""){
                    $data["preview_web"] = $html;
                    $data["exportar"] = 0;                    
                    $data["url"] = "mostrar_form_competencias";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["urlexcel"] = "exportar_excel";
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["base_url"]= site_url("reportecompetenciasxtrabajador/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("reportecompetenciasxtrabajador/exportar_competencias");                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes/reporte_competencia_por_trabajador', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(4), true);
                
    }    
    
    
    function exportar_competencias() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("cedula", "Cedula", "required|numeric");
        //$this->form_validation->set_rules("fechaini", "Fecha de Evaluacion", "required");
        $this->form_validation->set_rules("fechaini", "fecha Eval. Inicial", "required");
        $this->form_validation->set_rules("fechafin", "Fecha Eval. Final", "required|validar_fechas[fechaini]");

        $cedula = $this->input->post("cedula");
        //$fecha_evaluacion = $this->input->post("fechaini");
        $fecha_ini_eval = $this->input->post("fechaini");
        $fecha_fin_eval = $this->input->post("fechafin");
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        //$validacion = true;
        if ($validacion == false){  //si hay error en los datos
            
            $this->mostrar_form_competencias();
            
        }else{ // si todos los datos estan correctos
            
            $filtro="1=1";
            $sql = "";
            $parametros = array();
            $num_parametros = 0;

                //$filtro.=" and {Command.c_fecha_evaluacion} = DateTime('$fecha_evaluacion')";
                $filtro.=" and {Command.c_fecha_evaluacion} >= DateTime('$fecha_ini_eval')";
                $filtro.=" and {Command.c_fecha_evaluacion} <= DateTime('$fecha_fin_eval')";
                    
                $filtro.=" and {Command.cpk_cedula} = ".$cedula;
                    
                $tipo_consulta = 0; //consulta sin parametros - solo filtros
                //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
                $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteCompetenciasxTrabajadorCrystal");
                $nombreReporteCompetencias = $this->params->obtener_param($this->aplicacion,"NombreReporteCompetenciasxTrabajador");
                
            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
            //$extensionArchivo = $extension;
           
            $myreport = new Crystalreport();
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteCompetencias, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);

            if ($reporte){
                
                $html = $myreport->open_html($nombreReporteCompetencias, $carpetaReportesExportados, "html");
                
                $auditoria = $this->auditoria->crearauditoria($this->control, 4, $this->aplicacion, $this->usuario->cpk_usuario, "EXPORTAR", $nombreReporteCrystal, NULL, NULL, $filtro, NULL);                            
                if ($auditoria != ""){
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria EXPORTAR en $nombreReporteCrystal, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(4), true);
                            return;
                }                  
                
                $this->mostrar_form_competencias($html,$nombreReporteCompetencias);
                
            }else{
                $mensaje = array(
                        "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                        "mensaje_exito"=>$myreport->mensaje_error,
                        "ir_a"=>"reportecompetenciasxtrabajador/index",
                        "mensaje_enlace"=>$this->lang->line('volver')
                );
            
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(4), true);
                return;                
             
            }            
        }
    }
    

    function exportar_pdf($nombreReporteCompetencias){
       $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $myreport = new Crystalreport();
        $myreport->open_file_pdf($nombreReporteCompetencias, $carpetaReportesExportados, "pdf");        
    }
    
    function exportar_excel($nombreReporteCompetenciasGerencia){
       $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $myreport = new Crystalreport();
        $myreport->open_file_excel($nombreReporteCompetenciasGerencia, $carpetaReportesExportados, "xls");        
    }
    
    function consulta_departamentos($dpto=0){

        // si estan consultando por un id de gerencia especifico
        if ($dpto == 1){
            $id_gerencia=$this->input->post("e");
        }
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TDepartamento d, d.TGerenciumDepartamento gr, gr.TGerencium g, g.TLocalidadGerencium lg");
        $q->distinct(true);
	$q->where("d.c_activo=?",1);
        if ($dpto == 1){ // si estan consultando por un id de gerencia especifico
            $q->where("gr.cfkn_gerencia=?",$id_gerencia);
        }else{
            $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
        }
        $q->orderBy("d.c_nombre asc");
	$departamentos = $q->execute();
        
        $dep=array();
        //if ($pais == ""){
            $dep[""]= "Seleccionar";
        //}
        foreach ($departamentos as $resultado){
            $dep[$resultado->cpk_departamento]= $resultado->c_nombre;
        }
        
        $js = 'id="departamentos"';

        echo form_dropdown("departamentos", $dep,"",$js);
    }    
    
    
}


?>

