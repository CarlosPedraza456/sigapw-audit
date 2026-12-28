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


class Reporteincidentefinal extends Controller {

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
    var $id_inc;    
    var $localidad_inc;
    
    public function __construct() {
        parent::__construct();
        
        $this->url_base = $_SERVER["DOCUMENT_ROOT"]."sivesst/";          
        $this->control = 2; // llamada a la plantilla nro 2, se visualiza el menu en el lado derecho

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
        
        //llamada a la plantilla del titulo de los formularios
        $titulo['titulo_form'] = "Reporte de Incidente Final";
	$this->contenido = $this->load->view("titulo_basic_form", $titulo, true);
        
	$this->load->library("CrystalReport");                    
        $this->load->library("auditoria");        

    }
    
    function index() {
                    
                $this->mostrar_form_incidente();
     
                
    }
    
    
    //mostrar formulario de busqueda para el reportes de incidentes
    function mostrar_form_incidente($html="",$nombre_reporte="", $fecha_reporte="", $localidad_inc = "") {
        
        
		$data["nivelSeveridad"] = array (
                    '' => '',
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5'
		); 
		$data["nombre_nivelSeveridad"] = array (
                    '' => '',
                    '1' => 'Insignificante',
                    '2' => 'Moderado',
                    '3' => 'Serio',
                    '4' => 'Mayor',
                    '5' => 'Catastrofico'
		); 
                
                //echo $data["nombre_nivelSeveridad"]['1'];
		$data["severidadHumana"]= array (
                    '1' => 'SIN DANOS O DANO MENOR',
                    '2' => utf8_decode('UN ACCIDENTE PERDIDA DE TIEMPO SIN INVALIDEZ'),
                    '3' => utf8_decode('INVALIDEZ O VARIOS ACCIDENTES CON PERDIDA DE TIEMPO'),
                    '4' => utf8_decode('MULTIPLE INVALIDEZ O FATALIDAD SIMPLE'),
                    '5' => utf8_decode('FATALIDAD MULTIPLE')
		); 
		$data["severidadAmbiente"] = array (
                    '1' => utf8_decode('SIN LIMPIEZA O LIMPIEZA INSIGNIFICANTE (DISPERSION)'),
                    '2' => utf8_decode('REQUIERE LIMPIEZA < 2DIAS (> 1 BBL)'),
                    '3' => utf8_decode('REQUIERE LIMPIEZA < 1 SEMANA (> 1000 BBL)'),
                    '4' => utf8_decode('REQUIERE LIMPIEZA < 1 MES (> 10.000 BBL)'),
                    '5' => utf8_decode('REQUIERE LIMPIEZA > 1 MES (> 100.000 BBL)')
		); 
		$data["severidadMaterial"]= array (
                    '1' => utf8_decode('SIN DANOS O PERDIDAS O DANOS O PERDIDAS MENORES'),
                    '2' => utf8_decode('DANO DE EQUIPO (< 600 Bs) PERDIDA PROD.  (< 1 DIA)'),
                    '3' => utf8_decode('1 AREA DETERIORADA (600-6.000 Bs) P. PROD.  (< 1 SEMANA)'),
                    '4' => utf8_decode('AREA DETERIORADA (6.000-32.000 Bs) P. PROD.  (< 1 MES)'),
                    '5' => utf8_decode('PERDIDA INSTALACIONES (>2,000,000 Bs) P. PROD.  (> 1 MES)')
		); 

                $data["esquema"] = "SI";                    
                $data["arbol"] = "SI";                    
                
                if ($html<>""){
                    $data["preview_web"] = $html;
                    $data["exportar"] = 0;                    
                    $data["url"] = "mostrar_form_incidente";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["urllistado"] = site_url("reporteincidentefinal/listar_reportes");                    
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["fecha_reporte"] = $fecha_reporte;
                    $data["localidad_inc"] = $localidad_inc;
                    $data["base_url"]= site_url("reporteincidentefinal/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("reporteincidentefinal/exportar_incidentes");                    
                    $data["urllistado"] = site_url("reporteincidentefinal/listar_reportes");                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes/reporte_incidente_final', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                
    }    
    
    
    //function exportar_incidentes($extension) {
    function exportar_incidentes() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("cedula", "Cedula", "required|numeric");
        $this->form_validation->set_rules("fechaIncini", "Fecha Incidente", "required|alfa_numerico_no_comillas");

        $this->form_validation->set_rules("antecedente", "Antecedente", "alfa_numerico_no_comillas");
        $this->form_validation->set_rules("diag_medico", "Diagnostico Medico", "alfa_numerico_no_comillas");
        $this->form_validation->set_rules("esquema", "Esquema");
        $this->form_validation->set_rules("accion_inmediata", "accion_inmediata", "alfa_numerico_no_comillas");
        $this->form_validation->set_rules("severidadHumanaR", "severidadHumanaR");
        $this->form_validation->set_rules("severidadHumanaP", "severidadHumanaP");
        $this->form_validation->set_rules("nivelSeveridadhr", "nivelSeveridadhr");
        $this->form_validation->set_rules("nivelSeveridadhp", "nivelSeveridadhp");
        $this->form_validation->set_rules("severidadAmbienteR", "severidadAmbienteR");
        $this->form_validation->set_rules("severidadAmbienteP", "severidadAmbienteP");
        $this->form_validation->set_rules("nivelSeveridadar", "nivelSeveridadar");
        $this->form_validation->set_rules("nivelSeveridadap", "nivelSeveridadap");
        $this->form_validation->set_rules("severidadMaterialR", "severidadMaterialR");
        $this->form_validation->set_rules("severidadMaterialP", "severidadMaterialP");
        $this->form_validation->set_rules("nivelSeveridadmr", "nivelSeveridadmr");
        $this->form_validation->set_rules("nivelSeveridadmp", "nivelSeveridadmp");
        $this->form_validation->set_rules("arbol", "arbol");
        $this->form_validation->set_rules("conclusion", "conclusion", "alfa_numerico_no_comillas");
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->mostrar_form_incidente();
            
        }else{ // si todos los datos estan correctos
            
            $filtro="1=1";
            $sql = "";
            $parametros = array();
            $num = 0;

            $fecha_ini = date('Y-m-d', strtotime($this->input->post("fechaIncini"))); 
            $cedula = $this->input->post("cedula");
            $antecedente = $this->input->post("antecedente");
            $diag_medico = $this->input->post("diag_medico");
            $esquema = $this->input->post("esquema");
            $accion = $this->input->post("accion_inmediata");
            $shR = $this->input->post("severidadHumanaR");
            $shP = $this->input->post("severidadHumanaP");
            $nshr= $this->input->post("nivelSeveridadhr");
            $nshp = $this->input->post("nivelSeveridadhp");
            $saR = $this->input->post("severidadAmbienteR");
            $saP = $this->input->post("severidadAmbienteP");
            $nsar = $this->input->post("nivelSeveridadar");
            $nsap = $this->input->post("nivelSeveridadap");
            $smR = $this->input->post("severidadMaterialR");
            $smP = $this->input->post("severidadMaterialP");
            $nsmr = $this->input->post("nivelSeveridadmr");
            $nsmp = $this->input->post("nivelSeveridadmp");
            $arbol = $this->input->post("arbol");
            $conclusion = $this->input->post("conclusion");

            $inc = new TAccidente();
            $this->id_inc = $inc->obtener_incidente_x_fecha_cedula($fecha_ini,$cedula)->cpk_accidente;
            $this->localidad_inc = $inc->obtener_incidente_x_fecha_cedula($fecha_ini,$cedula)->cfkn_localidad;
            
            $filtro.=" and {Command.cpk_tcacc} = 3";
            
            //hacer filtro solo bajo las localidades a las que esta asignado el usuario
            $filtro.=" and {Command.id_proyecto} in [";
            foreach ($this->localidades_usuario as $item) {
                $filtro.=$item.",";
            }
                
            $r = rtrim($filtro, ",");
            $filtro= $r."]";
 
            
            if(trim($cedula)!=""){
                $filtro.=" and {Command.cpk_cedula} = ".$cedula;
            }

            if(trim($fecha_ini)!="" && $fecha_ini!="00-00-0000"){
                $filtro.=" and {Command.c_fecha_accidente} >= DateTime('$fecha_ini')";
            }

            $num++;
            if(trim($antecedente)!=""){
                $parametros[$num] = strval($antecedente);
            }else{
                $parametros[$num] = strval(" ");
            }
            $num++;
            
            if(trim($diag_medico)!=""){
                $parametros[$num] = strval($diag_medico);
            }else{
                $parametros[$num] = strval(" ");
            }
            $num++;

            if(trim($esquema)== "SI"){
                $parametros[$num] = strval("X");
                $num++;
                $parametros[$num] = strval(" ");
            }else{
                $parametros[$num] = strval(" ");
                $num++;
                $parametros[$num] = strval("X");
            }
            $num++;
            
            if(trim($accion)!=""){
                $parametros[$num] = strval($accion);
            }else{
                $parametros[$num] = strval(" ");
            }
            $num++;
            
            
            
            For ($size=1;$size<=5;$size++)
            {
                if ($shR == $size){
                    $parametros[$num] = strval($nshr);
                }else{
                    $parametros[$num] = strval(" ");
                }
                $num++;
            }

            For ($size=1;$size<=5;$size++)
            {
                if ($shP == $size){
                    $parametros[$num] = strval($nshp);
                }else{
                    $parametros[$num] = strval(" ");
                }
                $num++;
            }
            
            For ($size=1;$size<=5;$size++)
            {
                if ($saR == $size){
                    $parametros[$num] = strval($nsar);
                }else{
                    $parametros[$num] = strval(" ");
                }
                $num++;
            }
            
            For ($size=1;$size<=5;$size++)
            {
                if ($saP == $size){
                    $parametros[$num] = strval($nsap);
                }else{
                    $parametros[$num] = strval(" ");
                }
                $num++;
            }
            
            For ($size=1;$size<=5;$size++)
            {
                if ($smR == $size){
                    $parametros[$num] = strval($nsmr);
                }else{
                    $parametros[$num] = strval(" ");
                }
                $num++;
            }
            
            For ($size=1;$size<=5;$size++)
            {
                if ($smP == $size){
                    $parametros[$num] = strval($nsmp);
                }else{
                    $parametros[$num] = strval(" ");
                }
                $num++;
            }            
            
            
            
            if(trim($arbol)== "SI"){
                $parametros[$num] = strval("X");
                $num++;
                $parametros[$num] = strval(" ");
            }else{
                $parametros[$num] = strval(" ");
                $num++;
                $parametros[$num] = strval("X");
            }
            $num++;
            
            if(trim($conclusion)!=""){
                $parametros[$num] = strval($conclusion);
            }else{
                $parametros[$num] = strval(" ");
            }
            $num++;
            
            $tipo_consulta = 1; //consulta con parametros y filtros
            $this->fecha_reporte = date("Y-m-d h:i:s");
            $fechar = date('dmY', strtotime($this->fecha_reporte));
            //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
            $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteIncidenteFinalCrystal");
            $nombreReporteIncidentes = $this->params->obtener_param($this->aplicacion,"NombreReporteIncidenteFinal").$this->id_inc."_".$fechar;

            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
            //$extensionArchivo = $extension;
           
            $myreport = new Crystalreport();
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteIncidentes, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);

            if ($reporte){
                    $html = $myreport->open_html($nombreReporteIncidentes, $carpetaReportesExportados, "html");
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "EXPORTAR", $nombreReporteCrystal, NULL, NULL, "Filtros:".$filtro." - Parametros: ".$parametros, NULL);                            
                    if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria EXPORTAR en $nombreReporteCrystal, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                    }                  
                    $this->mostrar_form_incidente($html,$nombreReporteIncidentes, $this->fecha_reporte, $this->localidad_inc);
            }else{
                //echo "ERRORRRRRRR:  ".$myreport->mensaje_error;
                
                $mensaje = array(
                        "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                        "mensaje_exito"=>$myreport->mensaje_error,
                        "ir_a"=>"reporteincidentefinal/index",
                        "mensaje_enlace"=>$this->lang->line('volver')
                );
            
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                return;                
             
            }            
        }
    }
    

    function exportar_pdf($nombreReporteIncidentes,$listado=0){
       if ($listado == 0){
        $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
       }else{
        $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionReportesExportados");   
       }
       
        $myreport = new Crystalreport();
        $descargo = $myreport->open_file_pdf($nombreReporteIncidentes, $carpetaReportesExportados, "pdf");        
        if (!$descargo){
            if ($listado == 0){
                $this->mostrar_form_incidente();
            }else{
                $this->listar_reportes();
            }
        }
    }
    
    function guardar_reporte_pdf(){
        
        $nombreReporteIncidentes = $this->input->post("nombre_reporte_incidente");
        $fechaReporteIncidentes = $this->input->post("fecha_reporte");
        $localidadReporteIncidentes = $this->input->post("loc_reporte");
        $nombre_tipo_reporte = $this->params->obtener_param($this->aplicacion,"NombreReporteIncidenteFinalCrystal");
        $carpetaReportesExportados1 = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $carpetaReportesExportados2 = $this->params->obtener_param($this->aplicacion,"DireccionReportesExportados");
        $export_type = "pdf";
        $archivo = $this->url_base.$carpetaReportesExportados1."/".$nombreReporteIncidentes.".".$export_type;
        $nuevo_archivo = $this->url_base.$carpetaReportesExportados2."/".$nombreReporteIncidentes.".".$export_type;
        
        if (!copy($archivo, $nuevo_archivo)) {
            echo false;
        }else{
            $reporte = new TReporte();
            $sqlanterior = NULL;
            $reporte->c_nombre_reporte=$nombreReporteIncidentes;
            $reporte->c_nombre_tipo_reporte=$nombre_tipo_reporte;
            $reporte->c_fecha_reporte=$fechaReporteIncidentes;
            $reporte->cfkn_aplicacion=$this->aplicacion;
            $reporte->cfkn_localidad=$localidadReporteIncidentes;
            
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
        
            $nombreReporteIncidentes = $this->params->obtener_param($this->aplicacion,"NombreReporteIncidenteFinalCrystal");
        
            $q = Doctrine_Query :: create();
            $q->from("TReporte r");
            $q->where("r.c_nombre_tipo_reporte=?",$nombreReporteIncidentes);
            $q->whereIn("r.cfkn_localidad", $this->localidades_usuario);
            $q->orderBy("r.c_fecha_reporte DESC");
            $reporte_inc_final_todos = $q->execute()->count();
            $q->limit($this->limit)->offset($start);
            $t_reporte_inc_finalDAO = $q->execute();
            
            $links=array(
                    "descargar"=>"reporteincidentefinal/exportar_pdf",
                    "eliminar"=>"reporteincidentefinal/eliminar_reporte_indicador",
                    "listado"=>"reporteincidentefinal/listar_reportes"
            );
            
            
        $this->load->library('pagination');
        $config['base_url'] = site_url("reporteincidentefinal/listar_reportes/");
        $config['total_rows'] = $reporte_inc_final_todos;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        
        $informacion=array(
            "links"=>$links,
            "start"=>$start,
            "t_reporte_inc_finalDAO"=>$t_reporte_inc_finalDAO
        );

                        
        $this->contenido = $this->contenido . $this->load->view("reportes/listar_reporte_incidente_final",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1); 
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);

        
    }
    
    
    function eliminar_reporte_indicador(){
        
        $id_reporte = $this->input->post("id_reporte");
        $t_reporte = Doctrine :: getTable("TReporte")->findOneByCpk_reporte($id_reporte);
            
        try{

            $t_reporte->delete();

            $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_reportes", $t_reporte->cpk_reporte, "cpk_reporte", $t_reporte->exportTo('yml'), NULL);                            
                        
            $nombreReporteIncidentes = $this->input->post("nombre_reporte_incidente");
            $carpetaReportesExportados2 = $this->params->obtener_param($this->aplicacion,"DireccionReportesExportados");
            $export_type = "pdf";
            $nuevo_archivo = $this->url_base.$carpetaReportesExportados2."/".$nombreReporteIncidentes.".".$export_type;
            unlink($nuevo_archivo); 
            
            echo true;
            
        } catch (Doctrine_Exception $e) {
                echo false;
        }
            
    }    
        
    
}


?>

