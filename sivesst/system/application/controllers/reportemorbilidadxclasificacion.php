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

class Reportemorbilidadxclasificacion extends Controller {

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
        $titulo['titulo_form'] = "Reporte de Morbilidad x Clasificacion";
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
                    
                $this->mostrar_form_morbilidadxclasificacion();
     
                
    }
    
    
    //mostrar formulario de busqueda para el reportes de accidentes
    function mostrar_form_morbilidadxclasificacion($html="",$nombre_reporte="") {
        
        
                $tipoclasif_prev=Doctrine_Query::create()
                ->from("TTipoConsultum tc")
                ->where("tc.c_activo=?",1)
                ->addWhere("tc.cfkn_clasificacion_consulta=?",1) //1 - nro del tipo de clasificacion preventiva
                ->execute();
                $data["tipoclasif_preventiva"] = $tipoclasif_prev;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_tipoclasif_preventiva"] = "";

                
                $tipoclasif_org=Doctrine_Query::create()
                ->from("TTipoConsultum tc")
                ->where("tc.c_activo=?",1)
                ->addWhere("tc.cfkn_clasificacion_consulta=?",2) //1 - nro del tipo de clasificacion segun origen
                ->execute();
                $data["tipoclasif_org"] = $tipoclasif_org;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_tipoclasif_origen"] = "";

                $q = Doctrine_Query :: create();
                $q->from("TLocalidad l");
                $q->where("l.c_activo=?",1);
                $q->whereIn("l.cpk_localidad", $this->localidades_usuario);  
                $q->orderBy("l.c_nombre asc");
                $localidades = $q->execute();                
                $data["localidad"] = $localidades;
                $data["select_localidad"] = "";
                
                $data["clasificacion"] = 1;
                $data["orderby"] = "tipo";
                
                if ($html<>""){
                    $data["preview_web"] = $html;
                    $data["exportar"] = 0;                    
                    $data["url"] = "mostrar_form_morbilidadxclasificacion";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["base_url"]= site_url("reportemorbilidadxclasificacion/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("reportemorbilidadxclasificacion/exportar_morbilidadxclasificacion");                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes_consultamedica/reporte_morbilidadxclasificacion', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                
    }    
    
        
    function exportar_morbilidadxclasificacion() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("fechaini", "Fecha Inicial", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("fechafin", "Fecha Final", "required|alfa_numerico_no_comillas|validar_fechas[fechaini]");

        $fecha_ini = $this->input->post("fechaini");
        $fecha_fin = $this->input->post("fechafin");
        
        $clasificacion = $this->input->post("clasificacion");
        
        if ($clasificacion == 1){
            $tipo = $this->input->post("tipoclasif_preventiva");
        }else{
            $tipo = $this->input->post("tipoclasif_org");
        }
        
        $localidad = $this->input->post("localidad");          
        $ordenarpor = $this->input->post("orderby");          

        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->mostrar_form_morbilidadxclasificacion();
            
        }else{ // si todos los datos estan correctos
            
            $filtro="1=1";
            $sql = "1=1";
            $parametros = array();
            $num = 0;
            $tipo_consulta = 1; //consultas con parametros

                if(trim($clasificacion)!=""){
                    //$filtro.=" and {Command.clasificacion_consulta} = $clasificacion";
                    $sql.=" and clasificacion_consulta = $clasificacion";
                }

                if(trim($tipo)!=""){
                    //$filtro.=" and {Command.cpk_tipo_consulta} = $tipo";
                    $sql.=" and cpk_tipo_consulta = $tipo";
                }

                //hacer filtro solo bajo las localidades a las que esta asignado el usuario
                //$filtro.=" and ({Command.id_proyecto} in [";
                $sql.=" and (id_proyecto in (";
                
                if(trim($localidad)==array()){
                        //asignando la localidad seleccionada por el usuario para generar el reporte 
                        foreach($localidad as $item) {                
                            $sql.=$item.",";
                        }               
                }else{
                        //asignando todas las localidades del usuario para generar el reporte
                        foreach ($this->localidades_usuario as $item) {
                            $sql.=$item.",";
                        }
                }                 
                
                $r = rtrim($sql, ",");
                //$filtro= $r."]";
                $sql= $r.")";

                $sql.=" or IsNull(id_proyecto))";                          
                
                if(trim($fecha_ini)!="" && $fecha_ini!="00-00-0000"){
                    //$filtro.=" and (({Command.c_fecha_consulta} >= DateTime('$fecha_ini')";
                    $sql.=" and ((c_fecha_consulta >= '".date('Y-m-d', strtotime($fecha_ini))."'";
                }
                
                if(trim($fecha_fin)!="" && $fecha_fin!="00-00-0000"){
                    //$filtro.=" and {Command.c_fecha_consulta} <= DateTime('$fecha_fin'))";
                    $sql.=" and c_fecha_consulta <= '".date('Y-m-d', strtotime($fecha_fin))."')";
                }
                
                    $sql.=" or IsNull(c_fecha_consulta))";                          
                
                    

                $num++;
                $parametros[$num] = strval($sql);

                // para colocar los datos de las variables de parametros
                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_ini)));

                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_fin)));

                $num++;
                $newclasif=new TClasificacionConsultum;
                $nombre_clasificacion = $newclasif->obtener_nombre($clasificacion);
                $parametros[$num] = strval($nombre_clasificacion);
                    
                if ($clasificacion == 1){
                    $num++;
                    $nombrecuadro = $this->params->obtener_param($this->aplicacion,"NombreCuadroReporteMorbilidadPreventiva");
                    $parametros[$num] = strval($nombrecuadro);
                    $num++;
                    $nombrecolumna = $this->params->obtener_param($this->aplicacion,"NombreColumnaReporteMorbilidadPreventiva");
                    $parametros[$num] = strval($nombrecolumna);
                }else{
                    $num++;
                    $nombrecuadro = $this->params->obtener_param($this->aplicacion,"NombreCuadroReporteMorbilidadOrigen");
                    $parametros[$num] = strval($nombrecuadro);                                    
                    $num++;
                    $nombrecolumna = $this->params->obtener_param($this->aplicacion,"NombreColumnaReporteMorbilidadOrigen");
                    $parametros[$num] = strval($nombrecolumna);
                }

                
                /*
                switch ($ordenarpor){
                    case 'proyecto':
                        {
                            $num++;
                            $parametros[$num] = strval("proyecto");                        
                        }
                    break;
                    case 'clasificacion':
                        {
                            $num++;
                            $parametros[$num] = strval("c_nombre_clasificacion");                        
                        }
                    break;
                    case '':
                        {
                            $num++;
                            $parametros[$num] = strval("");                        
                        }
                    break;
                }
                */

            $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteMorbilidadxClasificacionCrystal");
            if ($clasificacion == 1){
                $nombreReporte = $this->params->obtener_param($this->aplicacion,"NombreMorbilidadxClasificacionPreventivas").date("dmY-HisA");
            }else{
                $nombreReporte = $this->params->obtener_param($this->aplicacion,"NombreMorbilidadxClasificacionPreventivas").date("dmY-HisA");                
            }
                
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
                    
                    $this->mostrar_form_morbilidadxclasificacion($html,$nombreReporte);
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

