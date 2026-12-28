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

//estadisticas de Accidentabilidad x proyecto
class Estadistica_accidentabilidad extends Controller {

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
        $titulo['titulo_form'] = "Estadistica Accidentabilidad";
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
                    
                $this->mostrar_form_estadistica();
     
                
    }
    
    
    //mostrar formulario de busqueda para la busqueda de la estadistica
    function mostrar_form_estadistica($html="",$nombre_reporte="") {
        
        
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
                    $data["url"] = "mostrar_form_estadistica";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["base_url"]= site_url("estadistica_accidentabilidad/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("estadistica_accidentabilidad/exportar_estadistica");                    
                }
                
                $data["tipoestadistica"] = "1";
		$this->contenido =  $this->contenido . $this->load->view('reportes/reporte_estadistica_accidentabilidad', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
    }    
    
    
    function exportar_estadistica($extension) {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        

        $tipo_std = $this->input->post("tipoestadistica");
        $this->form_validation->set_rules('tipoestadistica', "Tipo de Estadistica", 'required');

        $localidad = $this->input->post("localidad");          
        
        $this->form_validation->set_rules('fechaAccini', "Fecha Inicial", 'required');
        $this->form_validation->set_rules('fechaAccfin', "Fecha Final", 'required');
        $fecha_ini = $this->input->post("fechaAccini");
        $fecha_fin = $this->input->post("fechaAccfin");            
        
        /*if ($tipo_std == "1"){
        }
        if ($tipo_std == "2"){
            $this->form_validation->set_rules('tiempo', "Periodo", 'required');
            $this->form_validation->set_rules('ano', "Ano Inicial", 'required');
            $tiempo = $this->input->post("tiempo");
            $anoinicial = $this->input->post("ano");
        }*/

        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        //$validacion = TRUE;
        if ($validacion == false){  //si hay error en los datos
            $this->mostrar_form_estadistica();
        }else{ // si todos los datos estan correctos
            
           $filtro="1=1"; // filtro de la consulta
            $sql = "";
           $parametros = array();
            
           $proy="(";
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

            //colocar los datos de las variables de parametros 
            //ordenados de acuerdo al numero en el reporte en crystal report.
            $parametros[1] = strval(date('Y-m-d', strtotime($fecha_fin)));
            $parametros[2] = strval(date('Y-m-d', strtotime($fecha_ini)));
           
            if ($tipo_std == 1){
                
                $formulaFB = $this->params->obtener_param($this->aplicacion,"IndicadorFrecuenciaBruta");
                $parametros[3] = strval($formulaFB);
                $formulaFN = $this->params->obtener_param($this->aplicacion,"IndicadorFrecuenciaNeta");
                $parametros[4] = strval($formulaFN);
                $formulaSEV = $this->params->obtener_param($this->aplicacion,"IndicadorSeveridad");
                $parametros[5] = strval($formulaSEV);
                $parametros[6] = strval($proy);
                
                $tipo_consulta = 1; //activar la consulta con parametros
                $num_parametros = 6; //num de parametros a enviar a crystal report
                //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
                $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteEstadisticasxProyectosCrystal");
                //$reportecrystal = "EstadisticaAccidentabilidadxProyecto";
                $nombreReporteEstadistica = $this->params->obtener_param($this->aplicacion,"NombreReporteEstadisticaAccidentabilidadxProyecto").date("dmY-HisA");
                //$nombreReporteEstadistica = "EstadisticaAccidentabilidadxProyecto";
                
            }else{
                
                $formulaFB = $this->params->obtener_param($this->aplicacion,"IndicadorFrecuenciaBruta");
                $parametros[3] = strval($formulaFB);
                $formulaFN = $this->params->obtener_param($this->aplicacion,"IndicadorFrecuenciaNeta");
                $parametros[4] = strval($formulaFN);
                $formulaSEV = $this->params->obtener_param($this->aplicacion,"IndicadorSeveridad");
                $parametros[5] = strval($formulaSEV);
                $parametros[6] = strval($this->agrupar_anos($fecha_ini, $fecha_fin));
                $parametros[7] = strval($proy);
                
                $tipo_consulta = 1; //activar la consulta con parametros
                $num_parametros = 7; //num de parametros a enviar a crystal report
                //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
                $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteEstadisticasxAnoCrystal");
                //$reportecrystal = "EstadisticaAccidentabilidadxAno".date("dmY-HisA");;
                $nombreReporteEstadistica = $this->params->obtener_param($this->aplicacion,"NombreReporteEstadisticaAccidentabilidadxAno").date("dmY-HisA");
                //$nombreReporteEstadistica = "EstadisticaAccidentabilidadxAno";
            }
            
            //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
            //$extensionArchivo = $extension;

            $myreport = new Crystalreport();
            //$reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteEstadistica, $carpetaReportesExportados, $extensionArchivo, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteEstadistica, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);
            
            /*if ($reporte){
                //echo $this->config->item('base_url')."/".$carpetaReportesExportados."/".$nombreReporteAccidentes.".".$extensionArchivo;
                //$base = $this->config->item('base_url');
                //header("Location: $base/".$carpetaReportesExportados."/Report11.".$extensionArchivo);
                if ($extensionArchivo == "html"){
                    $myreport->open_html($nombreReporteEstadistica, $carpetaReportesExportados, $extensionArchivo);
                    exit;
                }
                if ($extensionArchivo == "pdf"){
                    $myreport->open_file_pdf($nombreReporteEstadistica, $carpetaReportesExportados, $extensionArchivo);
                }
                if($extensionArchivo == "xls"){
                    $myreport->open_file_excel($nombreReporteEstadistica, $carpetaReportesExportados, $extensionArchivo);                    
                }
             
             */
            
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
                    
                    $this->mostrar_form_estadistica($html,$nombreReporteEstadistica);            
            
            }else{
                //echo "ERROR:  ".$myreport->mensaje_error;
                
                    $mensaje = array(
                            "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                            "mensaje_exito"=>$myreport->mensaje_error,
                            "ir_a"=>"estadistica_accidentabilidad/index",
                            "mensaje_enlace"=>$this->lang->line('volver')
                    );

                    //$mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    //$mensaje['mensaje_error'] = $myreport->mensaje_error;
                    //$this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);

                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;                   
            }            
        
        
     
    
  /*      
require_once(BASEPATH.'application/libraries/adodb/adodb.inc.php'); 
$db =& ADONewConnection('mysql');

$db->PConnect('localhost', 'sivesst_user', 'confurca.sivesst', 'sivesst') or die("can't do it: " . $db->ErrorMsg());

*/
        
//$id = 1;
//$sql = "SELECT * FROM t_accidente where t_accidente.cpk_accidente = ".$id;

//$rs = $db->Execute($sql);

/*
 while (!$rs->EOF) {           
     echo "loop: " . $rs->fields[0] . "<br>";
     $rs->MoveNext();       
 }
*/
//$rs->Close();

//exit;
/*
            $param = date('Y-m-d', strtotime('01-01-2012'));
            $filtro = "call procconparam($param)";
        
            $connection = odbc_connect("MysqlODBC","sivesst_user", "confurca.sivesst");        
            if (!$connection){
                echo "no hizo conexion";
            }
            
            //$filtro = odbc_exec($connection,"SELECT cpk_accidente, cfkn_cedula, c_fecha_accidente, c_descripcion_accidente FROM t_accidente where t_accidente.cpk_accidente = 1");                      
            $filtro = odbc_exec($connection,$filtro);                      
            
            
            echo "<table border=1>";
		echo "<tr><td>ID</td><td>FECHA</td></tr>";
		while (odbc_fetch_row($query))
		 {
                    //$result = odbc_result($query,"cpk_accidente");
                    echo "<tr>";
                    echo"<td>".odbc_result($query,'id_proyecto')."</td>";
                    echo"<td>xxxxxx</td>";
                    echo"</tr>";
		}
		odbc_close($conn);
            echo "</table>";
            exit;
           */


           /*
           $bol =  ("02-01-2012" >= "01-01-2012");
           if ($bol){
               echo "true";
           }else{
            echo "false";               
           }
           exit;
           */
//sql
//CONVERT(VARCHAR(10),GETDATE(),110)
//CONVERT(datetime,'07-10-2012',110)
            
/*
            //$filtro="1=1";
            
            //PRUEBA PARAMETRO ENTERO
            //$id = 1;
            //$param = intval($id, 10); 
            //$filtro = "call procconparam($param)";
            
            //PRUEBA PARAMETRO FECHA
            //$param = new DateTime('01-01-2012');
            //$param = "DateTime('2012-01-01')";
            //$param = "'2012-03-08'";
            //$param = '01-01-2012';
            //$param = "Date(Format('01-01-2012', 'YYYY-MM-DD'))";
            //$param = date('2012-01-01');
            //$param = cdate('01-01-2012';
            //Crystal.StoredProcParam(0) = Format(dtpFechaDesde.Value, "YYYY-MM-DD 00:00:00.000")
            //Crystal.StoredProcParam(1) = Format(dtpFechaHasta.Value, "YYYY-MM-DD 23:59:59.999")             
            //$param = "Format('08-08-2012', 'YYYY-MM-DD')";
            //$param1 = date('Y-m-d', strtotime('08-08-2012'));
            //$param1 = strval("01-07-2012");
            //$param2 = strval("31-07-2012");
            //$filtro = "call procconparam($param1,$param2)";
        
            $parametros = array();
            // para colocar los datos de las variables de parametros
            $parametros[1] = date('Y-m-d', strtotime($fecha_ini));            
            $parametros[2] = date('Y-m-d', strtotime($fecha_fin));            
            
            //PRUEBA PARAMETRO STRING
            //$id = 1;
            //$param = intval($id, 10); 
            $sql = "SELECT 
                    cfkn_cedula, 
                    proyecto, 
                    c_nombre_clasificacion, 
                    c_nombre_causa, 
                    c_nombre_tipo_evento, 
                    c_nombre_incapacidad, 
                    c_nombre_condicion, 
                    c_nombre_desviacion, 
                    c_nombre_parte_lesionada, 
                    c_labor, 
                    count( * ) AS cantidad, 
                    ROUND(count(*) *100 / (SELECT count(*) FROM vw_reporte_accidente WHERE cpk_accidente IS NOT NULL ),2) AS porcentaje
                    FROM vw_reporte_accidente
                    WHERE cpk_accidente IS NOT NULL 
                    GROUP BY c_nombre_desviacion, c_nombre_parte_lesionada";
            $sql = "";
            
            //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
            $reporteCrystal = "pruebaparametro";
            $extensionReporteCrystal = $this->params->obtener_param("ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $carpetaReportesCrystal = $this->params->obtener_param("DireccionArchivosCrystal");
            $nombreReporte = "pruebaparametro";
            $carpetaReportesExportados = $this->params->obtener_param("DireccionArchivosExportados");
            $extensionArchivo = $extension;
            //$filtro = "SELECT * FROM vw_reporte_accidente";
            $filtro = "1=1"; 
            $tipo_consulta = 1;
            $num_parametros = 2;

            $myreport = new Crystalreport();
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporte, $carpetaReportesExportados, $extensionArchivo, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);
            //$reporte = $myreport->make_crystal_report($nombreReporteCrystal,$carpetaReportesCrystal,$nombreReporte,$carpetaReportesExportados,$extensionArchivo,$sql);
            if ($reporte){
                //echo $this->config->item('base_url')."/".$carpetaReportesExportados."/".$nombreReporteAccidentes.".".$extensionArchivo;
                //$base = $this->config->item('base_url');
                //header("Location: $base/".$carpetaReportesExportados."/Report11.".$extensionArchivo);
                if ($extensionArchivo == "html"){
                    $myreport->open_html($nombreReporte, $carpetaReportesExportados, $extensionArchivo);                    
                }
                if ($extensionArchivo == "pdf"){
                    $myreport->open_file_pdf($nombreReporte, $carpetaReportesExportados, $extensionArchivo);
                }
                if($extensionArchivo == "xls"){
                    $myreport->open_file_excel($nombreReporte, $carpetaReportesExportados, $extensionArchivo);                    
                }
            
            }else{
                echo "ERRORRRRRRR:  ".$myreport->mensaje_error;
            }            
        */
 
 
        }
        
         
        
        
    }
    

    function exportar_pdf($nombreReporteEstadistica){
       $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $myreport = new Crystalreport();
        $myreport->open_file_pdf($nombreReporteEstadistica, $carpetaReportesExportados, "pdf");        
    }    
    
    
    
    /*function agrupar_anos($tiempo,$ano) {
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
    }*/
    
    
    function agrupar_anos($fecha_ini,$fecha_fin) {
           
        $ano_ini = date('Y', strtotime($fecha_ini));
        $ano_fin = date('Y', strtotime($fecha_fin));
        
        $filtro = $ano_ini;
        For ($ano=$ano_ini+1;$ano<=$ano_fin;$ano++){
            //echo $ano;
            $filtro = $filtro.",".$ano;
        }

        return $filtro;   
            
    }
    
}



?>

