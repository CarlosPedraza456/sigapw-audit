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


class Reporteausentismo extends Controller {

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
        $titulo['titulo_form'] = "Reporte de Ausentismo Laboral";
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
                    
                $this->mostrar_form_ausentismo();
     
                
    }
    
    
    //mostrar formulario de busqueda para el reportes de accidentes
    function mostrar_form_ausentismo($html="",$nombre_reporte="") {
        
                $clasificacion_accidentes=Doctrine_Query::create()
                ->from("TClasificacionAccidente ca")
                ->where("ca.c_activo=?",1)
                ->orderBy("ca.c_nombre_clasificacion asc")
                ->execute();
                $data["clasificacion_accidente"] = $clasificacion_accidentes;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_clasificacion_accidente"] = "";

                $clasificacion_enfermedades=Doctrine_Query::create()
                ->from("TClasificacionEnfermedad ce")
                ->where("ce.c_activo=?",1)
                ->orderBy("ce.c_nombre_clasificacion asc")
                ->execute();
                $data["clasificacion_enfermedad"] = $clasificacion_enfermedades;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_clasificacion_enfermedad"] = "";
                
                $motivos=Doctrine_Query::create()
                ->from("TMotivoPermiso m")
                ->where("m.c_activo=?",1)
                ->orderBy("m.c_nombre_permiso asc")
                ->execute();
                $data["motivo"] = $motivos;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_motivo"] = "";
                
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
                    $data["url"] = "mostrar_form_ausentismo";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["base_url"]= site_url("reporteausentismo/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("reporteausentismo/exportar_ausentismo");                    
                }
                
                $data["tipo"] = "0";                
                $data["clasificacion"] = "0";                
		$this->contenido =  $this->contenido . $this->load->view('reportes/reporte_ausentismo', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
    }    
    
    
    //function exportar_ausentismo($extension) {
    function exportar_ausentismo() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("cedula", "Cedula", "numeric");
        $this->form_validation->set_rules("fechaini", "fecha Inicial", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("fechafin", "Fecha Final", "required|alfa_numerico_no_comillas|validar_fechas[fechaini]");

        $fecha_ini = $this->input->post("fechaini");
        $fecha_fin = $this->input->post("fechafin");
        
        $cedula = $this->input->post("cedula");
        $localidad = $this->input->post("localidad");          

        $tipo_ausentismo = $this->input->post("tipo");
        $this->form_validation->set_rules("tipo", "Tipo");
        $clasificacion = $this->input->post("clasificacion");
        $this->form_validation->set_rules("clasificacion", "Clasificacion");
        
        if($tipo_ausentismo == "1"){
            if($clasificacion == "1"){
                $clasifacc = $this->input->post("clasificacion_accidente");
                $this->form_validation->set_rules("clasificacion_accidente", "Clasificacion Accidente", "required");
            }
            if($clasificacion == "2"){
                $clasifenf = $this->input->post("clasificacion_enfermedad");
                $this->form_validation->set_rules("clasificacion_enfermedad", "Clasificacion Enfermedad", "required");
            }
        }

        $motivo_permiso = $this->input->post("motivo");

        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->mostrar_form_ausentismo();
            
        }else{ // si todos los datos estan correctos

                $filtro="1=1";
                $sql = "";
                $parametros = array();
                $num = 0;
            
                //hacer filtro solo bajo las localidades a las que esta asignado el usuario
                $filtro.=" and {Command.id_proyecto} in [";
                foreach ($this->localidades_usuario as $item) {
                    $filtro.=$item.",";
                }
                
                $r = rtrim($filtro, ",");
                $filtro= $r."]";                
                
                if($tipo_ausentismo == "1"){
                    
                    $filtro.=" and {Command.tipo_ausentismo} = 'Reposo'";                    
                    
                    if ($clasificacion == "1"){
                        $filtro.=" and {Command.id_causa} = ".$clasifacc;                                            
                        $filtro.=" and {Command.c_evento} = "."'A'";                                            
                    }
                    if ($clasificacion == "2"){
                        $filtro.=" and {Command.id_causa} = ".$clasifenf;                                            
                        $filtro.=" and {Command.c_evento} = "."'E'";                                            
                    }
                    
                }
                
                if($tipo_ausentismo == "2"){
                    
                    $filtro.=" and {Command.tipo_ausentismo} = 'Permiso'";  
                    
                    if(trim($motivo_permiso)!=""){
                        $filtro.=" and {Command.id_causa} = ".$motivo_permiso;                                            
                    }
                }
                
                if(trim($cedula)!=""){
                    $filtro.=" and {Command.cpk_cedula } = ".$cedula;
                }

                if(trim($fecha_ini)!="" && $fecha_ini!="00-00-0000"){
                    $filtro.=" and {Command.fecha_salida} >= DateTime('$fecha_ini')";
                }

                if(trim($fecha_fin)!="" && $fecha_fin!="00-00-0000"){
                    $filtro.=" and {Command.fecha_salida} <= DateTime('$fecha_fin')";
                }

                
                
                if(trim($localidad)!=""){
                    $newlocalidad=new TLocalidad;
                    $nombre_localidad = $newlocalidad->obtener_nombre($localidad);
                    $filtro.=" and {Command.proyecto} = '$nombre_localidad'";
                }
                
                //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
                $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteAusentismoCrystal");
                $nombreReporteAusentismo = $this->params->obtener_param($this->aplicacion,"NombreReporteAusentismo").date("dmY-HisA");
                
                $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
                $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
                $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
                $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
                //$extensionArchivo = $extension;
                
                $tipo_consulta = 0; //consulta con sin parametros
                $num_parametros = $num; // no hay consulta con procedimiento
                
                $myreport = new Crystalreport();
                $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteAusentismo, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);
                
                if ($reporte){
                    $html = $myreport->open_html($nombreReporteAusentismo, $carpetaReportesExportados, "html");
                    
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "EXPORTAR", $nombreReporteCrystal, NULL, NULL, "Filtros:".$filtro." - Parametros: ".$parametros, NULL);                            
                    if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria EXPORTAR en $nombreReporteCrystal, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                    }                  
                    
                    $this->mostrar_form_ausentismo($html,$nombreReporteAusentismo);                
                }else{
                    //echo "ERRORRRRRRR:  ".$myreport->mensaje_error;

                    $mensaje = array(
                            "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                            "mensaje_exito"=>$myreport->mensaje_error,
                            "ir_a"=>"reporteausentismo/index",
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

