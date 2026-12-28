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

class Reportecostoxaccidente extends Controller {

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
        $titulo['titulo_form'] = "Reporte de Costos x Accidentes";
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
                    
                $this->mostrar_form_costoxaccidente();
     
                
    }
    
    
    //mostrar formulario de busqueda para el reportes de accidentes
    function mostrar_form_costoxaccidente($html="",$nombre_reporte="") {
        
        
                $clasificacion=Doctrine_Query::create()
                ->from("TClasificacionAccidente c, c.TTipoClasificacionAccidente tcla")
                ->where("c.c_activo=?",1)
                ->addWhere("tcla.cpk_tcacc<>?",3) //3 - nro del tipo de clasificacion de accidente "Incidentes"                ->orderBy("c.c_nombre_clasificacion asc")
                ->execute();
                $data["clasificacion"] = $clasificacion;
                //$data["paises"] = array($this->paisSession);
                //para no seleccionar alguna clasificacion en especifico
                $data["select_clasificacion"] = "";
                               
                $q = Doctrine_Query :: create();
                $q->from("TLocalidad l");
                $q->where("l.c_activo=?",1);
                $q->whereIn("l.cpk_localidad", $this->localidades_usuario);  
                $q->orderBy("l.c_nombre asc");
                $localidades = $q->execute();                
                $data["localidad"] = $localidades;
                $data["select_localidad"] = "";
                
                $acc=Doctrine_Query::create()
                ->from("TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
                //->where("a.cpk_accidente=?",$id_acc)
                ->where("tcla.cpk_tcacc<>?",3) //3 - nro del tipo de clasificacion de accidente "Incidentes"                        
                ->whereIn("a.cfkn_localidad", $this->localidades_usuario)
                ->orderBy("a.cpk_accidente asc")
                //->orderBy("a.c_codigo_accidente asc")
                ->execute();
                $data["codigo_acc"] = $acc;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_acc"] = "";
                
                $data["orderby"] = "fecha";
                
                if ($html<>""){
                    $data["preview_web"] = $html;
                    $data["exportar"] = 0;                    
                    $data["url"] = "mostrar_form_costoxaccidente";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["base_url"]= site_url("reportecostoxaccidente/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("reportecostoxaccidente/exportar_costoxaccidentes");                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes/reporte_costoxaccidente', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                
    }    
    
    
    //function exportar_accidentes($extension) {
    function exportar_costoxaccidentes() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("fechaAccini", "fecha Acc. Inicial", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("fechaAccfin", "Fecha Acc. Final", "required|alfa_numerico_no_comillas|validar_fechas[fechaAccini]");

        $fecha_ini = $this->input->post("fechaAccini");
        $fecha_fin = $this->input->post("fechaAccfin");
        
        $codigo_acc = $this->input->post("codigo_acc");          
        $clasificacion = $this->input->post("clasificacion");
        $localidad = $this->input->post("localidad");          
        $ordenarpor = $this->input->post("orderby");          

        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->mostrar_form_costoxaccidente();
            
        }else{ // si todos los datos estan correctos
            
            $filtro="1=1";
            $sql = "";
            $parametros = array();
            $num = 0;
            $tipo_consulta = 1; //consultas con parametros tanto para reportes individuales como cruces de variables

            
               $filtro.=" and {Command.cpk_tcacc} <> 3"; //solo trae los accidentes 3 Nro clasificacion accidentes "incidentes"

               if(trim($codigo_acc)!=""){
                    $filtro.=" and {Command.cpk_accidente} = ".$codigo_acc;

                }
                
                if(trim($clasificacion)!=""){
                    $newclasif=new TClasificacionAccidente;
                    $nombre_clasificacion = $newclasif->obtener_nombre($clasificacion);
                    //$sql_where.=" and lower(r.c_notaria_p) like ('%".strtolower(str_replace(" ","%",$poder_notaria))."%')";
                    $filtro.=" and {Command.c_nombre_clasificacion} = '$nombre_clasificacion'";

                }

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
                    //$sql_where.=" and date(r.c_fecha_p)>='$fecha_poder_desde'";
                    //$filtro.=" and {vw.reporte_accidente.c_fecha_accidente} >= '$fecha_ini'";
                    //$filtro.=" and {vw_reporte_accidente.c_fecha_accidente} >= ".date('Y-m-d', strtotime($fecha_ini));
                    $filtro.=" and {Command.c_fecha_accidente} >= DateTime('$fecha_ini')";
                }
                
                if(trim($fecha_fin)!="" && $fecha_fin!="00-00-0000"){
                    //$sql_where.=" and date(r.c_fecha_p)<='$fecha_poder_hasta'";
                    //$filtro.=" and {vw.reporte_accidente.c_fecha_accidente} <= '$fecha_fin'";
                    //$filtro.=" and {vw_reporte_accidente.c_fecha_accidente} >= ".date('Y-m-d', strtotime($fecha_fin));
                    $filtro.=" and {Command.c_fecha_accidente} <= DateTime('$fecha_fin')";
                }
                
                
                // para colocar los datos de las variables de parametros
                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_ini)));

                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_fin)));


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

            $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteCostosxAccidentesCrystal");
            $nombreReporteCostosxAccidentes = $this->params->obtener_param($this->aplicacion,"NombreCostosxReporteAccidentes").date("dmY-HisA");

                
                
            $num_parametros = $num; 
            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
           
            $myreport = new Crystalreport();
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteCostosxAccidentes, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);

/*
            if ($reporte){
                //echo $this->config->item('base_url')."/".$carpetaReportesExportados."/".$nombreReporteAccidentes.".".$extensionArchivo;
                //$base = $this->config->item('base_url');
                //header("Location: $base/".$carpetaReportesExportados."/Report11.".$extensionArchivo);
                if ($extensionArchivo == "html"){

                    $atts = array(
                        'width'      => '1060',
                        'height'     => '780',
                        'scrollbars' => 'yes', 
                        'status' => 'yes', 
                        'resizable' => 'yes',     
                        'screenx'    => '\'+((parseInt(screen.width) - 1060)/2)+\'',
                        'screeny'    => '\'+((parseInt(screen.height) - 780)/2)+\'',
                    );
                
                    $html = anchor_popup($this->config->item('base_url')."/".$carpetaReportesExportados."/".$nombreReporteAccidentes."1.".$extensionArchivo, 'Preview Web!',$atts);
                    $this->mostrar_form_accidente($html);
                    //$myreport->open_html($nombreReporteAccidentes, $carpetaReportesExportados, $extensionArchivo);
                    //exit;
                }
 
                if ($extensionArchivo == "pdf"){
                    $myreport->open_file_pdf($nombreReporteAccidentes, $carpetaReportesExportados, $extensionArchivo);
                }
 
                if($extensionArchivo == "xls"){
                    $myreport->open_file_excel($nombreReporteAccidentes, $carpetaReportesExportados, $extensionArchivo);                    
                }
*/         
            if ($reporte){
                    $html = $myreport->open_html($nombreReporteCostosxAccidentes, $carpetaReportesExportados, "html");
                   
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "EXPORTAR", $nombreReporteCrystal, NULL, NULL, "Filtros:".$filtro." - Parametros: ".$parametros, NULL);                            
                    if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria EXPORTAR en $nombreReporteCrystal, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                    }                  
                    
                    $this->mostrar_form_costoxaccidente($html,$nombreReporteCostosxAccidentes);
            }else{
                //echo "ERRORRRRRRR:  ".$myreport->mensaje_error;
                
                $mensaje = array(
                        "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                        "mensaje_exito"=>$myreport->mensaje_error,
                        "ir_a"=>"reporteaccidente/index",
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
    

    function exportar_pdf($nombreReporteCostosxAccidentes){
       $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $myreport = new Crystalreport();
        $myreport->open_file_pdf($nombreReporteCostosxAccidentes, $carpetaReportesExportados, "pdf");        
    }
    
}


?>

