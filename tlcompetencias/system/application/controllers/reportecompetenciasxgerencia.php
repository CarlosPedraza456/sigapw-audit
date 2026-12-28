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


class Reportecompetenciasxgerencia extends Controller {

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
        $titulo['titulo_form'] = "Reporte de Competencias";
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
                $this->mostrar_form_competencias_por_gerencias();
    }
    
    
    //mostrar formulario de busqueda para el reportes de accidentes
    function mostrar_form_competencias_por_gerencias($html="",$nombre_reporte="") {
        
                $l=Doctrine_Query::create()
                            ->from("TLocalidad l")
                            ->where("l.c_activo=?",1)
                            ->whereIn("l.cpk_localidad", $this->localidades_usuario)
                            ->orderBy("l.c_nombre asc")
                            ->execute();
                $data["localidad"] = $l;
                /* no selecciona ninguna localidad de la lista por defecto*/
                $data["select_localidad"] = "";

                  
                $c=Doctrine_Query::create()
                            ->from("TCompetencium c")
                            ->where("c.c_activo=?",1)
                            ->execute();
                $data["competencia"] = $c;
                /* no selecciona ninguna localidad de la lista por defecto*/
                $data["select_competencia"] = "";
                
                $nivel_dominio = Doctrine::getTable("TNivelDominio")->findAll();
                $i = 0;
                foreach($nivel_dominio as $d) {
                    $i++;
                }
                $rangos=array();
                $brecha = $this->params->obtener_param($this->aplicacion,"BrechaCompetencia");
                for ($j=1;$j<$i;$j++) {
                    $rangos[] = $j*$brecha;
                }                
                $data["rangos"] = $rangos;
                $data["signo"] = "";
                $data["busqueda"] = "1";
                
/*       
                $q = Doctrine_Query :: create();
                $q->from("TGerencium g, g.TLocalidadGerencium lg");
                $q->where("g.c_activo=?",1);
                $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
                $q->orderBy("g.c_nombre asc");
                //echo $q->getSql();
                
                $gerencias = $q->execute();                
                $data["gerencia"] = $gerencias;
                $data["select_gerencia"] = "";
*/        
        
                $escala_evaluacion=Doctrine_Query::create()
                ->from("TEscalaCalificacion ec")
                ->where("ec.c_activo=?",1)
                ->execute();
                $data["escala_eval"] = $escala_evaluacion;
                //para no seleccionar alguna escala en especifico
                $data["select_escala_eval"] = "";
                
                if ($html<>""){
                    $data["preview_web"] = $html;
                    $data["exportar"] = 0;                    
                    $data["url"] = "mostrar_form_competencias_por_gerencias";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["urlexcel"] = "exportar_excel";
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["base_url"]= site_url("reportecompetenciasxgerencia/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("reportecompetenciasxgerencia/exportar_competencias_por_gerencia");                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes/reporte_competencia_por_gerencia', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(4), true);
                
    }    
    
    
    //function exportar_competencias($fecha_evaluacion) {
    function exportar_competencias_por_gerencia() {
        
        //echo $this->trabajador->TTrabajador->cpk_cedula." - ".$fecha_evaluacion;
        //exit;

        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        /*$this->form_validation->set_rules("gerencias", "Gerencia", "required");*/
        $this->form_validation->set_rules("fechaini", "Fecha Inicial de Evaluacion", "required");
        $this->form_validation->set_rules("fechafin", "Fecha Final de Evaluacion", "required|validar_fechas[fechaini]");

        $busqueda = $this->input->post("busqueda");
        $localidad = $this->input->post("localidad");
        $gerencia = $this->input->post("gerencias");
        $departamento = $this->input->post("departamentos");
        $cargo = $this->input->post("cargos");
        $fecha_inieval = $this->input->post("fechaini");
        $fecha_fineval = $this->input->post("fechafin");
        $signo = $this->input->post("signo");
        $rango = $this->input->post("rangos");
        $escala_eval = $this->input->post("escala_eval");
        $competencia = $this->input->post("competencia");
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        //$validacion = true;
        if ($validacion == false){  //si hay error en los datos
            
            $this->mostrar_form_competencias_por_gerencias();
            
        }else{ // si todos los datos estan correctos
            
            $filtro="1=1";
            $sql = "";
            $parametros = array();
            $num_parametros = 0;
            $num = 0;
            $filtro1_parametros = "";
            $filtro2_parametros = "wrc.cpk_competencia IS NULL";
            
            //$filtro.=" and ({Command.fecha_ingreso} < DateTime('$fecha_inieval')";
            $filtro1_parametros = "wrc.fecha_ingreso < '".strval(date('Y-m-d', strtotime($fecha_inieval)))."'";

            
            //$filtro.=" or ({Command.c_fecha_evaluacion} >= DateTime('$fecha_inieval')";
            //$filtro.=" and {Command.c_fecha_evaluacion} <= DateTime('$fecha_fineval'))";
            $filtro1_parametros .= " and (wrc.c_fecha_evaluacion >= '".strval(date('Y-m-d', strtotime($fecha_inieval)))."' and wrc.c_fecha_evaluacion <= '".strval(date('Y-m-d', strtotime($fecha_fineval)))."')";

            
            //$filtro.=" or IsNull({Command.c_fecha_evaluacion}))";
            
            if(trim($localidad!=0)){ // usuario selecciona un proyecto
                
                //$filtro.=" and {Command.id_proyecto} = ".$localidad;            
                $filtro1_parametros .= " and wrc.id_proyecto = ".$localidad;
                $filtro2_parametros .= " and vwta.id_proyecto = ".$localidad;
    
            }else{ //selecciono todos los proyectos
                
                //hacer filtro solo bajo las localidades a las que esta asignado el usuario
                //$filtro.=" and {Command.id_proyecto} in [";
                $filtro1_parametros .= " and wrc.id_proyecto in (";
                $filtro2_parametros .= " and vwta.id_proyecto in (";
                
                //asignando todas las localidades del usuario para generar el reporte
                foreach ($this->localidades_usuario as $item) {
                    //$filtro.=$item.",";
                    $filtro1_parametros .= $item.",";
                    $filtro2_parametros .= $item.",";
                }
                
                //$r = rtrim($filtro, ",");
                $r1 = rtrim($filtro1_parametros, ",");
                $r2 = rtrim($filtro2_parametros, ",");
                //$filtro= $r."]";
                $filtro1_parametros= $r1.")";
                $filtro2_parametros= $r2.")";

            }   
            
            if(trim($gerencia)!=""){
                //$filtro.=" and {Command.id_gerencia} = ".$gerencia;
                $filtro1_parametros .= " and wrc.id_gerencia = ".$gerencia;
                $filtro2_parametros .= " and vwta.id_gerencia = ".$gerencia;
            }   
            if(trim($departamento)!=""){
                //$filtro.=" and {Command.id_depto} = ".$departamento;
                $filtro1_parametros .= " and wrc.id_depto = ".$departamento;
                $filtro2_parametros .= " and vwta.id_depto = ".$departamento;
            }   
            if(trim($cargo)!=""){
                //$filtro.=" and {Command.id_cargo} = ".$cargo;
                $filtro1_parametros .= " and wrc.id_cargo = ".$cargo;
                $filtro2_parametros .= " and vwta.id_cargo = ".$cargo;
            }   
            if(trim($escala_eval)!=""){
                //$filtro.=" and {Command.cpk_escala_calificacion} = ".$escala_eval;
                $filtro1_parametros .= " and wrc.cpk_escala_calificacion = ".$escala_eval;
            }   
            if(trim($competencia!=0)){
                //$filtro.=" and {Command.cpk_competencia} = ".$competencia;
                $filtro1_parametros .= " and wrc.cpk_competencia = ".$competencia;
            }   

            
            if ($busqueda == 1){
            /*  
                // para colocar los datos de las variables de parametros
                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_fin)));

                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_ini)));
            */                
                          
                if(trim($signo)!=""){

                        if (($rango != 0) && ($signo == "-")){
                            //$signo = "negativa";
                            //$filtro.=" and (({Command.nivel_dominio_trab} < {Command.nivel_dominio_competencia}) and {Command.c_brecha} = ".$rango.")";
                            $filtro1_parametros .= " and ((wrc.Command.nivel_dominio_trab < wrc.nivel_dominio_competencia) and wrc.c_brecha = ".$rango.")";
                        }

                        if (($rango != 0) && ($signo == "+")){
                            //$signo = "positiva";
                            //$filtro.=" and (({Command.nivel_dominio_trab} > {Command.nivel_dominio_competencia}) and {Command.c_brecha} = ".$rango.")";
                            $filtro1_parametros.=" and ((wrc.nivel_dominio_trab > wrc.nivel_dominio_competencia) and wrc.c_brecha = ".$rango.")";
                        }

                        if (($rango == 0) && ($signo == "-")){
                            //$signo = "negativa";
                            //$filtro.=" and ({Command.nivel_dominio_trab} < {Command.nivel_dominio_competencia})";
                            $filtro1_parametros.=" and (wrc.nivel_dominio_trab < wrc.nivel_dominio_competencia)";
                        }

                        if (($rango == 0) && ($signo == "+")){
                            //$signo = "positiva";
                            //$filtro.=" and ({Command.nivel_dominio_trab} > {Command.nivel_dominio_competencia})";
                            $filtro1_parametros.=" and (wrc.nivel_dominio_trab > wrc.nivel_dominio_competencia)";
                        }                    

                }               

               
/*                
                $num++;
                //$parametros[$num] = "wrc.fecha_ingreso < '2012-01-01' and (wrc.c_fecha_evaluacion >= '2012-01-01' and wrc.c_fecha_evaluacion <= '2012-12-31')";
                $parametros[$num] = $filtro1_parametros;

                $num++;
                //$parametros[$num] = "wrc.cpk_competencia IS NULL and vwta.fecha_ingreso < '2012-01-01'";
                $parametros[$num] = $filtro2_parametros;
                $tipo_consulta = 1;                
                
                //$tipo_consulta = 0; //consultas con parametros tanto para reportes individuales como cruces de variables
                $num_parametros = $num; //num de parametros a enviar a crystal report
*/                
                //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
                $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteCompetenciasxGerenciaCrystal");
                $nombreReporteCompetencias = $this->params->obtener_param($this->aplicacion,"NombreReporteCompetenciasxGerencia");

            }
            
            $num++;
            //$parametros[$num] = "wrc.fecha_ingreso < '2012-01-01' and (wrc.c_fecha_evaluacion >= '2012-01-01' and wrc.c_fecha_evaluacion <= '2012-12-31')";
            $parametros[$num] = $filtro1_parametros;

            $num++;
            //$parametros[$num] = "wrc.cpk_competencia IS NULL and vwta.fecha_ingreso < '2012-01-01'";
            $parametros[$num] = $filtro2_parametros;
/*            
            echo $filtro1_parametros;
            echo "<br>";
            echo $filtro2_parametros;
            exit();
*/            
            if ($busqueda == 2){
                
                //colocar los datos de las variables de parametros 
                //ordenados de acuerdo al numero en el reporte en crystal report.
                //if ($signo != ""){
                    if ($signo == "-"){
                        $signo = "negativa";
                    }
                    if ($signo == "+"){
                        $signo = "positiva";
                    }
                    if ($signo == ""){
                        $signo = "todos";
                    }
                    
                    $num++;
                    $parametros[$num] = strval($signo);
                    $num++;
                    $parametros[$num] = intval($rango);
                    
                /*}else{
                    
                    $tipo_consulta = 0; //consultas con parametros tanto para reportes individuales como cruces de variables
                    $num_parametros = $num; //num de parametros a enviar a crystal report                    
                    
                }   */                 
                
                //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
                $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteCompetenciasxBrecha");;
                //$reportecrystal = "EstadisticaAccidentabilidadxProyecto";
                $nombreReporteCompetencias = $this->params->obtener_param($this->aplicacion,"NombreReporteCompetenciasxBrecha").date("dmY-HisA");
                //$nombreReporteEstadistica = "EstadisticaAccidentabilidadxProyecto";
            }
                
/*
            echo $filtro1_parametros;
            echo "<br>";
            echo $filtro2_parametros;
            exit;
*/
            
            $tipo_consulta = 1; //consultas con parametros tanto para reportes individuales como cruces de variables
            $num_parametros = $num; //num de parametros a enviar a crystal report            
            
            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
            //$extensionArchivo = $extension;
           
            $myreport = new Crystalreport();
            //$reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteAccidentes, $carpetaReportesExportados, $extensionArchivo, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteCompetencias, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);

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
                
                $html = $myreport->open_html($nombreReporteCompetencias, $carpetaReportesExportados, "html");
                
                $auditoria = $this->auditoria->crearauditoria($this->control, 4, $this->aplicacion, $this->usuario->cpk_usuario, "EXPORTAR", $nombreReporteCrystal, NULL, NULL, $filtro, NULL);                            
                if ($auditoria != ""){
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria EXPORTAR en $nombreReporteCrystal, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(4), true);
                            return;
                }                  
                
                $this->mostrar_form_competencias_por_gerencias($html,$nombreReporteCompetencias);
                
                //031012$myreport->open_file_pdf($nombreReporteCompetencias, $carpetaReportesExportados, "pdf");
                
            }else{
                //echo "ERRORRRRRRR:  ".$myreport->mensaje_error;
                
                $mensaje = array(
                        "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                        "mensaje_exito"=>$myreport->mensaje_error,
                        "ir_a"=>"reportecompetenciasxgerencia/index",
                        "mensaje_enlace"=>$this->lang->line('volver')
                );
            
                //$mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                //$mensaje['mensaje_error'] = $myreport->mensaje_error;
                //$this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                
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
    

    function exportar_excel($nombreReporteCompetencias){
       $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $myreport = new Crystalreport();
        $myreport->open_file_excel($nombreReporteCompetencias, $carpetaReportesExportados, "xls");        
    }
    
    
    //para llenar combos de cargos
    function consulta_cargos($crgo=0){

        if ($crgo == 1){
            $id_departamento=$this->input->post("e");
        }
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TCargo c, c.TCargoDepartamento cd, cd.TDepartamento d, d.TGerenciumDepartamento gr, gr.TGerencium g, g.TLocalidadGerencium lg");
        $q->distinct(true);
	$q->where("c.c_activo=?",1);
        if ($crgo == 1){
            $q->where("cd.cfkn_departamento=?", $id_departamento);  
        }else{
            $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
        }
        $q->orderBy("c.c_nombre asc");
	$cargos = $q->execute();
        
        $crg=array();
        //if ($pais == ""){
            $crg[""]= "Seleccionar";
        //}
        foreach ($cargos as $resultado){
            $crg[$resultado->cpk_cargo]= $resultado->c_nombre;
        }
        
        $js = 'id="cargos"';

        echo form_dropdown("cargos", $crg,"",$js);
    }
    
    
    //para llenar combos de departamento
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


    //para llenar combos de gerencias
    function consulta_gerencias($ger=0){

        if ($ger == 1){
            $id_localidad=$this->input->post("e");
        }
        
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TGerencium g, g.TLocalidadGerencium lg");
        $q->distinct(true);
	$q->where("g.c_activo=?",1);
        if ($ger == 1){
            $q->where("lg.cfkn_localidad=?",$id_localidad);
        }else{
            $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
        }
        $q->orderBy("g.c_nombre asc");

        
        //echo $q->getSql();
        
	$gerencias = $q->execute();
        
        $ger=array();
        //if ($pais == ""){
            $ger[""]= "Seleccionar";
        //}
        foreach ($gerencias as $resultado){
            $ger[$resultado->cpk_gerencia]= $resultado->c_nombre;
        }
        
        $js = 'id="gerencias"';

        echo form_dropdown("gerencias", $ger,"",$js);
    }            
    
    
    
}


?>

