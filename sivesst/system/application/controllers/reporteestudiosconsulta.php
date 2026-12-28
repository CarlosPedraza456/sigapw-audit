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

class Reporteestudiosconsulta extends Controller {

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
        
        $this->url_base = $_SERVER["DOCUMENT_ROOT"]."sivesst/";          
        $this->control = 2; // llamada a la plantilla nro 2, se visualiza el menu en el lado derecho
        //llamada a la plantilla del titulo de los formularios
        $titulo['titulo_form'] = "Reporte de Estudios";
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
                    
                $this->mostrar_form_estudios();
     
                
    }
    
    
    //mostrar formulario de busqueda para el reportes de estudios
    function mostrar_form_estudios($html="",$nombre_reporte="") {
        
        
                $estudios_paraclinicos=Doctrine_Query::create()
                ->from("TEstudio e")
                ->where("e.c_activo=?",1)
                ->addWhere("e.cfkn_tipo_estudio=?",1) //1 - nro del tipo de estudio paraclinico
                ->execute();
                $data["estudios_paraclinicos"] = $estudios_paraclinicos;
                //para no seleccionar algun estudio
                $data["select_estudios_paraclinicos"] = "";

                
                $estudios_diagnostico=Doctrine_Query::create()
                ->from("TEstudio e")
                ->where("e.c_activo=?",1)
                ->addWhere("e.cfkn_tipo_estudio=?",2) //2 - nro del tipo de estudio diagnostico
                ->execute();
                $data["estudios_diagnostico"] = $estudios_diagnostico;
                //para no seleccionar algun estudio
                $data["select_estudios_paraclinicos"] = "";

                $q = Doctrine_Query :: create();
                $q->from("TLocalidad l");
                $q->where("l.c_activo=?",1);
                $q->whereIn("l.cpk_localidad", $this->localidades_usuario);  
                $q->orderBy("l.c_nombre asc");
                $localidades = $q->execute();                
                $data["localidad"] = $localidades;
                $data["select_localidad"] = "";
                
                $data["tipo_estudio"] = 1;
                $data["orderby"] = "estudio";
                
                if ($html<>""){
                    $data["preview_web"] = $html;
                    $data["exportar"] = 0;                    
                    $data["url"] = "mostrar_form_estudios";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["base_url"]= site_url("reporteestudiosconsulta/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("reporteestudiosconsulta/exportar_estudios");                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes_consultamedica/reporte_estudiosconsulta', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                
    }    
    
        
    function exportar_estudios() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("fechaini", "Fecha Inicial", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("fechafin", "Fecha Final", "required|alfa_numerico_no_comillas|validar_fechas[fechaini]");

        $fecha_ini = $this->input->post("fechaini");
        $fecha_fin = $this->input->post("fechafin");
        
        $tipo_estudio = $this->input->post("tipo_estudio");
        
        if ($tipo_estudio == 1){
            $estudio = $this->input->post("estudios_paraclinicos");
        }else{
            $estudio = $this->input->post("estudios_diagnostico");
        }
        
        $localidad = $this->input->post("localidad");          
        $ordenarpor = $this->input->post("orderby");          

        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->mostrar_form_estudios();
            
        }else{ // si todos los datos estan correctos
            
            $filtro="1=1";
            $sql = "1=1";
            $parametros = array();
            $num = 0;
            $tipo_consulta = 1; //consultas con parametros

                if(trim($tipo_estudio)!=""){
                    $filtro.=" and {Command.cpk_tipo_estudio} = $tipo_estudio";
                    //$sql.=" and cpk_tipo_estudio = $clasificacion";
                }

                if(trim($estudio)!=""){
                    $filtro.=" and {Command.cpk_estudio} = $estudio";
                    //$sql.=" and cpk_tipo_consulta = $tipo";
                }
                
                // para colocar los datos de las variables de parametros
                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_ini)));

                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_fin)));

                $proy="(";
                /*foreach ($this->localidades_usuario as $item) {
                    $proy.=$item.",";
                }*/
                
                if(trim($localidad)==array()){
                        //asignando la localidad seleccionada por el usuario para generar el reporte 
                        foreach($localidad as $item) {                
                            $proy.=$item.",";
                        }               
                }else{
                        //asignando todas las localidades del usuario para generar el reporte
                        foreach ($this->localidades_usuario as $item) {
                            $proy.=$item.",";
                        }
                }     
                
                $r = rtrim($proy, ",");
                $proy= $r.")"; 
                $num++;
                $parametros[$num] = strval($proy);
                
                $num++;
                $parametros[$num] = strval($tipo_estudio);
                    
                if ($tipo_estudio == 1){
                    $num++;
                    $nombretitulo = $this->params->obtener_param($this->aplicacion,"TituloReporteEstudiosParaclinicos");
                    $parametros[$num] = strval($nombretitulo);
                }else{
                    $num++;
                    $nombretitulo = $this->params->obtener_param($this->aplicacion,"TituloReporteEstudiosDiagnostico");
                    $parametros[$num] = strval($nombretitulo);
                }
                
                $num++;
                $newtest=new TTipoEstudio;
                $nombre_tipo_estudio = $newtest->obtener_nombre($tipo_estudio);
                $parametros[$num] = strval($nombre_tipo_estudio);



            $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteEstudiosConsultaCrystal");
            $nombreReporte = $this->params->obtener_param($this->aplicacion,"NombreReporteEstudiosConsulta").date("dmY-HisA");
                
            $num_parametros = $num; 
            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
           
            $myreport = new Crystalreport();
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporte, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);

            if ($reporte){
                    $html = $myreport->open_html($nombreReporte, $carpetaReportesExportados, "html");
                   
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "EXPORTAR", $nombreReporteCrystal, NULL, NULL, "Filtros:".$filtro." - Parametros: ".$parametros, NULL);                            
                    if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria EXPORTAR en $nombreReporteCrystal, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                    }                  
                    
                    $this->mostrar_form_estudios($html,$nombreReporte);
            }else{
                
                $mensaje = array(
                        "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                        "mensaje_exito"=>$myreport->mensaje_error,
                        "ir_a"=>"reportemorbilidadxclasificacion/index",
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
    

    function exportar_pdf($nombreReporte){
       $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $myreport = new Crystalreport();
        $myreport->open_file_pdf($nombreReporte, $carpetaReportesExportados, "pdf");        
    }
    
}


?>

