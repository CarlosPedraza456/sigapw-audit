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


class Reporteenfermedad extends Controller {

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
        $titulo['titulo_form'] = "Reporte de Enfermedades";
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
                    
                $this->mostrar_form_enfermedad();
     
                
    }
    
    
    //mostrar formulario de busqueda para el reportes de accidentes
    function mostrar_form_enfermedad($html="",$nombre_reporte="") {
        
        
                $clasificacion=Doctrine_Query::create()
                ->from("TClasificacionEnfermedad c")
                ->where("c.c_activo=?",1)
                ->orderBy("c.c_nombre_clasificacion asc")
                ->execute();
                $data["clasificacion"] = $clasificacion;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_clasificacion"] = "";
                
                $incapacidad=Doctrine_Query::create()
                ->from("TIncapacidad i")
                ->where("i.c_activo=?",1)
                //->orderBy("i.c_nombre_incapacidad asc")
                ->execute();
                $data["incapacidad"] = $incapacidad;
                //para no seleccionar alguna incapacidad en especifico
                $data["select_incapacidad"] = "";
                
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
                    $data["url"] = "mostrar_form_enfermedad";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["base_url"]= site_url("reporteenfermedad/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("reporteenfermedad/exportar_enfermedades");                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes/reporte_enfermedad', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);                
    }    
    
    
    function exportar_enfermedades($extension) {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("cedula", "Cedula", "numeric");
        $this->form_validation->set_rules("fechaEnfini", "fecha Enf. Inicial", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("fechaEnffin", "Fecha Enf. Final", "required|alfa_numerico_no_comillas|validar_fechas[fechaEnfini]");

        $fecha_ini = $this->input->post("fechaEnfini");
        $fecha_fin = $this->input->post("fechaEnffin");
        
        $cedula = $this->input->post("cedula");
        $clasificacion = $this->input->post("clasificacion");
        $incapacidad = $this->input->post("incapacidad");
        $localidad = $this->input->post("localidad");          
        $comun = $this->input->post("comun");
        
        $varcedula = $this->input->post("varcedula");
        $varclasificacion = $this->input->post("varclasificacion");
        $varincapacidad = $this->input->post("varincapacidad");
        $varlocalidad = $this->input->post("varlocalidad");          
        //$varcomun = $this->input->post("varcomun");
        
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->mostrar_form_enfermedad();
            
        }else{ // si todos los datos estan correctos

            $filtro="1=1";
            $sql = "";
            $parametros = array();
            $num = 0;
            $tipo_consulta = 1; //consultas con parametros tanto para reportes individuales como cruces de variables
            
                if(trim($cedula)!=""){
                    $filtro.=" and {Command.cfkn_cedula} = ".$cedula;
                }

                //cambiar seleccionar nombre de clasificacion por el identificador
                if(trim($clasificacion)!=""){
                    $newclasif=new TClasificacionEnfermedad;
                    $nombre_clasificacion = $newclasif->obtener_nombre($clasificacion);
                    $filtro.=" and {Command.c_nombre_clasificacion} = '$nombre_clasificacion'";

                }
                if(trim($incapacidad)!=""){
                    $newincap=new TIncapacidad;
                    $nombre_incapacidad = $newincap->obtener_nombre($incapacidad);
                    //$sql_where.=" and lower(r.c_notaria_p) like ('%".strtolower(str_replace(" ","%",$poder_notaria))."%')";
                    $filtro.=" and {Command.c_nombre_incapacidad} = '$nombre_incapacidad'";
                }
                
                if(trim($comun)!=""){
                    $filtro.=" and {Command.c_comun} = 1";
                }
                
                // para colocar los datos de las variables de parametros
                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_fin)));

                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_ini)));

                
            if ($varcedula <> "" or $varclasificacion <> "" or $varlocalidad <> "" or $varincapacidad <> ""){
                
                $numvar = 0;
                
                if ($varcedula <> ""){
                    $num++; 
                    $parametros[$num] = strval("cfkn_cedula");
                    $numvar++;
                }
                if ($varlocalidad <> ""){
                    $num++;
                    $parametros[$num] = strval("proyecto");
                    $numvar++;                    
                }
                if ($varclasificacion <> ""){
                    $num++;   
                    $parametros[$num] = strval("c_nombre_clasificacion");
                    $numvar++;                    
                }
                if ($varincapacidad <> ""){
                    $num++;  
                    $parametros[$num] = strval("c_nombre_incapacidad");
                    $numvar++;                    
                }

                // para colocar los nombres de los parametros
                if ($varcedula <> ""){
                    $num++;                   
                    $parametros[$num] = strval("CEDULA");
                }
                if ($varlocalidad <> ""){
                    $num++;                   
                    $parametros[$num] = strval("PROYECTO");
                }
                if ($varclasificacion <> ""){
                    $num++;                   
                    $parametros[$num] = strval("CLASIFICACION");
                }
                if ($varincapacidad <> ""){
                    $num++;                   
                    $parametros[$num] = strval("INCAPACIDAD");
                }
                
                
                $proy="(";
                foreach ($this->localidades_usuario as $item) {
                    $proy.=$item.",";
                }
                
                $r = rtrim($proy, ",");
                $proy= $r.")"; 
                $num++;
                $parametros[$num] = strval($proy);
                
                
                if ($numvar > 5){
                    $mensaje = array(
                            "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                            "mensaje_exito"=>"Seleccionar hasta un maximo de 5 variables.",
                            "ir_a"=>"reporteenfermedad/index",
                            "mensaje_enlace"=>$this->lang->line('volver')
                    );

                    //$mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    //$mensaje['mensaje_error'] = $myreport->mensaje_error;
                    //$this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);

                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;                             

                }else{
                    
                    //tomo los datos estandarizapruebacrucevariablesdos para el reporte de la tabla parametros de configuracion
                    $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteEnfermedadesCrystalVar".$numvar);
                    $nombreReporteEnfermedades = $this->params->obtener_param($this->aplicacion,"NombreReporteEnfermedades").date("dmY-HisA");  
                }                
            }else{
            
                //hacer filtro solo bajo las localidades a las que esta asignado el usuario
                $filtro.=" and {Command.id_proyecto} in [";
                /*foreach ($this->localidades_usuario as $item) {
                    $filtro.=$item.",";
                }*/
                
                if(trim($localidad)==array()){
                        //asignando la localidad seleccionada por el usuario para generar el reporte 
                        foreach($localidad as $item) {                
                            $filtro.=$item.",";
                        }               
                }else{
                        //asignando todas las localidades del usuario para generar el reporte
                        foreach ($this->localidades_usuario as $item) {
                            $filtro.=$item.",";
                        }
                }                 
                
                $r = rtrim($filtro, ",");
                $filtro= $r."]";
                
                if(trim($fecha_ini)!="" && $fecha_ini!="00-00-0000"){
                    $filtro.=" and {Command.c_fecha_diagnostico} >= DateTime('$fecha_ini')";
                }

                if(trim($fecha_fin)!="" && $fecha_fin!="00-00-0000"){
                    $filtro.=" and {Command.c_fecha_diagnostico} <= DateTime('$fecha_fin')";
                }

                //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
                $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteEnfermedadesCrystal");
                $nombreReporteEnfermedades = $this->params->obtener_param($this->aplicacion,"NombreReporteEnfermedades").date("dmY-HisA");
                
            }
            
            $num_parametros = $num; // no hay consulta con procedimiento
            //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
            //$extensionArchivo = $extension;
            
            $myreport = new Crystalreport();
            //$reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteEnfermedades, $carpetaReportesExportados, $extensionArchivo, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteEnfermedades, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);
          /*  
            if ($reporte){
                if ($extensionArchivo == "html"){
                    $myreport->open_html($nombreReporteEnfermedades, $carpetaReportesExportados, $extensionArchivo);
                    exit;
                }
                if ($extensionArchivo == "pdf"){
                    $myreport->open_file_pdf($nombreReporteEnfermedades, $carpetaReportesExportados, $extensionArchivo);
                }
                if($extensionArchivo == "xls"){
                    $myreport->open_file_excel($nombreReporteEnfermedades, $carpetaReportesExportados, $extensionArchivo);                    
                }
            */
            if ($reporte){
                    $html = $myreport->open_html($nombreReporteEnfermedades, $carpetaReportesExportados, "html");
                    
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "EXPORTAR", $nombreReporteCrystal, NULL, NULL, "Filtros:".$filtro." - Parametros: ".$parametros, NULL);                            
                    if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria EXPORTAR en $nombreReporteCrystal, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                    }                  
                    
                    $this->mostrar_form_enfermedad($html,$nombreReporteEnfermedades);            
            }else{
                //echo "ERRORRRRRRR:  ".$myreport->mensaje_error;
                
                $mensaje = array(
                        "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                        "mensaje_exito"=>$myreport->mensaje_error,
                        "ir_a"=>"reporteenfermedad/index",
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
    
    function exportar_pdf($nombreReporteAccidentes){
       $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $myreport = new Crystalreport();
        $myreport->open_file_pdf($nombreReporteAccidentes, $carpetaReportesExportados, "pdf");        
    }
    
    

}


?>

