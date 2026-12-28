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

class Reportemorbilidadxarea extends Controller {

    var $contenido; // variable para guardar las vistas que se van a mostrar
    var $control; // nro del menu
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    //var $limit; // nro de registros para mostrar los listados
    // para saber el usuario lgueado y a que localidades tiene acceso 
    var $usuario; 
    var $localidades_usuario = array();        
    var $url_base;    
    var $aplicacion;
    var $localidad_reporte; 
    
    public function __construct() {
        parent::__construct();
        
        $this->url_base = $_SERVER["DOCUMENT_ROOT"]."sivesst/";          
        $this->control = 2; // llamada a la plantilla nro 2, se visualiza el menu en el lado derecho
        //llamada a la plantilla del titulo de los formularios
        $titulo['titulo_form'] = "Reporte de Morbilidad x Areas";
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
                $this->mostrar_form_morbilidadxareas();                
    }
    
    
    //mostrar formulario de busqueda para el reportes de referencias
    function mostrar_form_morbilidadxareas($html="",$nombre_reporte="") {
        
                $patologias=Doctrine_Query::create()
                ->from("TPatologium p")
                ->where("p.c_activo=?",1)
                ->addWhere("p.c_patologia_padre is NULL or p.c_patologia_padre=''")
                ->orderBy("p.c_orden asc")
                ->execute();
                $data["patologias"] = $patologias;
                //para no seleccionar alguna patologia
                $data["select_patologia"] = "";

                $q = Doctrine_Query :: create();
                $q->from("TLocalidad l");
                $q->where("l.c_activo=?",1);
                $q->whereIn("l.cpk_localidad", $this->localidades_usuario);  
                $q->orderBy("l.c_nombre asc");
                $localidades = $q->execute();                
                $data["localidad"] = $localidades;
                $data["select_localidad"] = "";
                
                $q = Doctrine_Query :: create();
                $q->from("TDepartamento d");
                $q->where("d.c_activo=?",1);
                $q->groupBy("d.c_nombre");
                $q->orderBy("d.c_nombre asc");
                $areas = $q->execute();                
                $data["area"] = $areas;
                $data["select_area"] = "";
                
                $data["orderby"] = "patologia";
                
                if ($html<>""){
                    $data["preview_web"] = $html;
                    $data["exportar"] = 0;                    
                    $data["url"] = "mostrar_form_morbilidadxareas";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["base_url"]= site_url("reportemorbilidadxarea/index");                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("reportemorbilidadxarea/exportar_morbilidadxarea");                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes_consultamedica/reporte_morbilidadxarea', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                
    }    
    
    
        
    function meses_entre_2fechas($fecha_ini, $fecha_fin)
    {
                $fecha_ini = new DateTime($fecha_ini);
                $fecha_fin = new DateTime($fecha_fin);            
                $diferencia = $fecha_ini->diff($fecha_fin);
                $meses = ( $diferencia->y * 12 ) + $diferencia->m;
                return $meses+1;
    } 
        
        
    
    function num_trab_activos_periodo($fechaini="",$fechafin="",$proyectos="",$dptos=""){
       
        $n = 1;
        $cantidad = 0;
        $c = 0;
        for($i=$fechaini;$i<=$fechafin;$i = date("Y-m-d", strtotime($i ."+ 1 months"))){
            //echo $i . "<br/>";
            $d_fin = date("d",(mktime(0,0,0,date("m", strtotime($i))+1,1,date("Y", strtotime($i)))-1));
            $m_fin = date("m", strtotime($i));
            $a_fin = date("Y", strtotime($i));
            if (($n == 1) and ($i != $fechafin)){
                $trabajadorDAO = new VwTrabajadorAntecedente();
                $cantidad = $trabajadorDAO->obtener_trabajadores_activos($fechaini, $a_fin."-".$m_fin."-".$d_fin, $proyectos, $dptos);
                //echo $fechaini." / ".$a_fin."-".$m_fin."-".$d_fin."<br/>";
            }else{
                if (($n == 1) and ($i == $fechafin)){
                    $trabajadorDAO = new VwTrabajadorAntecedente();
                    $cantidad = $trabajadorDAO->obtener_trabajadores_activos($fechaini, $fechafin, $proyectos, $dptos);                    
                    //echo $fechaini." / ".$fechafin."<br/>";
                }else{                         
                    if (($n != 1) and (($m_fin == date("m", strtotime($fechafin))) and ($a_fin == date("Y", strtotime($fechafin))))){
                        $trabajadorDAO = new VwTrabajadorAntecedente();
                        $cantidad = $trabajadorDAO->obtener_trabajadores_activos($a_fin."-".$m_fin."-01", $fechafin, $proyectos, $dptos);                    
                        //echo $a_fin."-".$m_fin."-01"." / ".$fechafin."<br/>";                    
                    }else{
                        $trabajadorDAO = new VwTrabajadorAntecedente();
                        $cantidad = $trabajadorDAO->obtener_trabajadores_activos($a_fin."-".$m_fin."-01", $a_fin."-".$m_fin."-".$d_fin, $proyectos, $dptos);                    
                        //echo $a_fin."-".$m_fin."-01"." / ".$a_fin."-".$m_fin."-".$d_fin."<br/>";                                            
                    }
                    
                }                
            }
            //echo $cantidad."<br>";
            $c+= $cantidad;
            $n++;   
        }
        return $c;
    }
        
    function exportar_morbilidadxarea() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("fechaini", "Fecha Inicial", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("fechafin", "Fecha Final", "required|alfa_numerico_no_comillas|validar_fechas[fechaini]");

        $fecha_ini = $this->input->post("fechaini");
        $fecha_fin = $this->input->post("fechafin");
        
        $localidad = $this->input->post("localidad");          
        $patologia = $this->input->post("patologia");
        $area = $this->input->post("area");
        
        $ordenarpor = $this->input->post("orderby");          

        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->mostrar_form_morbilidadxareas();
            
        }else{ // si todos los datos estan correctos
            
            $filtro="1=1";
            $sql = "1=1";
            $parametros = array();
            $num = 0;
            $tipo_consulta = 1; //consultas con parametros
            
                // para colocar los datos de las variables de parametros
                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_ini)));

                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_fin)));

                $proy="(";
                $loc="";
                /*foreach ($this->localidades_usuario as $item) {
                    $proy.=$item.",";
                }*/
                
                if(trim($localidad)==array()){
                        //asignando la localidad seleccionada por el usuario para generar el reporte 
                        foreach($localidad as $item) {                
                            $proy.=$item.",";
                            $l = Doctrine :: getTable("TLocalidad")->findOneByCpk_localidad($item);
                            $loc.= $l->c_nombre.", ";
                        }               
                }else{
                        //asignando todas las localidades del usuario para generar el reporte
                        foreach ($this->localidades_usuario as $item) {
                            $proy.=$item.",";
                        }
                        $loc.= "Todos";
                }     
                
                $r = rtrim($proy, ",");
                $proy= $r.")"; 
                $num++;
                $parametros[$num] = strval($proy);
                
                $r1 = rtrim($loc, ", ");
                $this->localidad_reporte = $r1;
                $num++;
                $parametros[$num] = strval($this->localidad_reporte);
                
                $dpto="(";
                $ubc="";
                /*foreach ($this->localidades_usuario as $item) {
                    $proy.=$item.",";
                }*/
                
                if(trim($area)==array()){
                        //asignando el area seleccionada por el usuario para generar el reporte 
                        foreach($area as $item) {                
                            $dpto.=$item.",";
                            $l = Doctrine :: getTable("TDepartamento")->findOneByCpk_departamento($item);
                            $ubc.= $l->c_nombre.", ";
                        }               
                }else{
                        //asignando todas las areas para generar el reporte
                        $q = Doctrine_Query :: create();
                        $q->from("TDepartamento d");
                        $q->where("d.c_activo=?",1);
                        $q->groupBy("d.c_nombre");
                        $q->orderBy("d.c_nombre asc");
                        $areas = $q->execute();                
                        foreach ($areas as $item) {
                            $dpto.=$item->cpk_departamento.",";
                        }
                        $ubc.= "Todas";
                }     
                
                $d = rtrim($dpto, ",");
                $dpto= $d.")"; 
                $num++;
                $parametros[$num] = strval($dpto);
                
                $d1 = rtrim($ubc, ", ");
                $ubc = $d1;
                $num++;
                $parametros[$num] = strval($ubc);
                
                //obtener numero de trabajadores activos x mes en un periodo dado
                $ntp = $this->num_trab_activos_periodo(strval(date('Y-m-d', strtotime($fecha_ini))), strval(date('Y-m-d', strtotime($fecha_fin))),$proy,$dpto);
                //obtener el numero de meses entre en el periodo
                $nmp = $this->meses_entre_2fechas($fecha_ini, $fecha_fin);
                $promedioTrabj =  round($ntp/$nmp);
                $num++;
                $parametros[$num] = strval($promedioTrabj);
                
                $num++;
                $TIE = $this->params->obtener_param($this->aplicacion,"TasaIncidenciaEspecifica");
                $parametros[$num] = strval($TIE);

                $num++;
                $TPE = $this->params->obtener_param($this->aplicacion,"TasaPrevalenciaEspecifica");
                $parametros[$num] = strval($TPE);

                $num++;
                $TIG = $this->params->obtener_param($this->aplicacion,"TasaIncidenciaGeneral");
                $parametros[$num] = strval($TIG);

                $num++;
                $TPG = $this->params->obtener_param($this->aplicacion,"TasaPrevalenciaGeneral");
                $parametros[$num] = strval($TPG);

                $num++;
                $nombretitulo = $this->params->obtener_param($this->aplicacion,"TituloReporteMorbilidadxArea");
                $parametros[$num] = strval($nombretitulo);
                
                $num++;
                $nombrecuadro = $this->params->obtener_param($this->aplicacion,"NombreCuadroReporteMorbilidadxArea");
                $parametros[$num] = strval($nombrecuadro);

            $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteMorbilidadxAreaCrystal");
            $nombreReporte = $this->params->obtener_param($this->aplicacion,"NombreReporteMorbilidadxArea").date("dmY-HisA");
                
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
                    
                    $this->mostrar_form_morbilidadxareas($html,$nombreReporte);
            }else{
                
                $mensaje = array(
                        "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                        "mensaje_exito"=>$myreport->mensaje_error,
                        "ir_a"=>"reportereferenciasconsulta/index",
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

