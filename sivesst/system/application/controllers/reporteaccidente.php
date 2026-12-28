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

class Reporteaccidente extends Controller {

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
        $titulo['titulo_form'] = "Reporte de Accidentes";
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
                    
                $this->mostrar_form_accidente();
     
                
    }
    
    
    //mostrar formulario de busqueda para el reportes de accidentes
    function mostrar_form_accidente($html="",$nombre_reporte="") {
        
        
                $clasificacion=Doctrine_Query::create()
                ->from("TClasificacionAccidente c, c.TTipoClasificacionAccidente tcla")
                ->where("c.c_activo=?",1)
                ->addWhere("tcla.cpk_tcacc<>?",3) //3 - nro del tipo de clasificacion de accidente "Incidentes"                ->orderBy("c.c_nombre_clasificacion asc")
                ->execute();
                $data["clasificacion"] = $clasificacion;
                //$data["paises"] = array($this->paisSession);
                //para no seleccionar alguna clasificacion en especifico
                $data["select_clasificacion"] = "";
                
                $causas=Doctrine_Query::create()
                ->from("TCausa c")
                ->where("c.c_activo=?",1)
                ->orderBy("c.c_nombre_causa asc")
                ->execute();
                $data["causa"] = $causas;
                //para no seleccionar algun evento en especifico
                $data["select_causa"] = "";
                
                $tipo_evento=Doctrine_Query::create()
                ->from("TTipoEvento e")
                ->where("e.c_activo=?",1)
                ->orderBy("e.c_nombre_tipo_evento asc")
                ->execute();
                $data["tipo_evento"] = $tipo_evento;
                //para no seleccionar algun evento en especifico
                $data["select_tipo_evento"] = "";

                $parte_lesionada=Doctrine_Query::create()
                ->from("TParteCuerpoLesionada p")
                ->where("p.c_activo=?",1)
                ->orderBy("p.c_nombre_parte_lesionada asc")
                ->execute();
                $data["parte_lesionada"] = $parte_lesionada;
                //para no seleccionar alguna parte en especifico
                $data["select_parte_lesionada"] = "";

                $incapacidad=Doctrine_Query::create()
                ->from("TIncapacidad i")
                ->where("i.c_activo=?",1)
                //->orderBy("i.c_nombre_incapacidad asc")
                ->execute();
                $data["incapacidad"] = $incapacidad;
                //para no seleccionar alguna incapacidad en especifico
                $data["select_incapacidad"] = "";

                $desviacion=Doctrine_Query::create()
                ->from("TDesviacionSeguridad d")
                ->where("d.c_activo=?",1)
                ->orderBy("d.c_nombre_desviacion asc")
                ->execute();
                $data["desviacion"] = $desviacion;
                //para no seleccionar alguna desviacion en especifico
                $data["select_desviacion"] = "";

                $condicion=Doctrine_Query::create()
                ->from("TCondicionInsegura c")
                ->where("c.c_activo=?",1)
                ->orderBy("c.c_nombre_condicion asc")
                ->execute();
                $data["condicion"] = $condicion;
                //para no seleccionar alguna condicion en especifico
                $data["select_condicion"] = "";
                
                $agente=Doctrine_Query::create()
                ->from("TAgenteCausal a")
                ->where("a.c_activo=?",1)
                ->orderBy("a.c_nombre_agente asc")
                ->execute();
                $data["agente"] = $agente;
                //para no seleccionar algun agente en especifico
                $data["select_agente"] = "";
                
                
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
                
                $data["tiporeporte"] = "1";   
                
                if ($html<>""){
                    $data["preview_web"] = $html;
                    $data["exportar"] = 0;                    
                    $data["url"] = "mostrar_form_accidente";
                    $data["urlpdf"] = "exportar_pdf";
                    $data["nombre_reporte"] = $nombre_reporte;
                    $data["base_url"]= site_url("reporteaccidente/index");
                    
                }else{
                    $data["exportar"] = 1;                    
                    $data["url"] = site_url("reporteaccidente/exportar_accidentes");                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes/reporte_accidente', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                
    }    
    
    
    //function exportar_accidentes($extension) {
    function exportar_accidentes() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("cedula", "Cedula", "numeric");
        $this->form_validation->set_rules("fechaAccini", "fecha Acc. Inicial", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("fechaAccfin", "Fecha Acc. Final", "required|alfa_numerico_no_comillas|validar_fechas[fechaAccini]");

        $tiporeporte = $this->input->post("tiporeporte");
        
        $fecha_ini = $this->input->post("fechaAccini");
        $fecha_fin = $this->input->post("fechaAccfin");
        
        $codigo_acc = $this->input->post("codigo_acc");          
        $cedula = $this->input->post("cedula");
        $clasificacion = $this->input->post("clasificacion");
        $causa = $this->input->post("causa");
        $incapacidad = $this->input->post("incapacidad");
        $tipo_evento = $this->input->post("tipo_evento");
        $parte_lesionada = $this->input->post("parte_lesionada");
        $desviacion = $this->input->post("desviacion");
        $condicion = $this->input->post("condicion");
        $localidad = $this->input->post("localidad");          
        $labor = $this->input->post("labor");
        $agente = $this->input->post("agente");

        $varcodigo_acc = $this->input->post("varcodigoacc");
        $varcedula = $this->input->post("varcedula");
        $varclasificacion = $this->input->post("varclasificacion");
        $varcausa = $this->input->post("varcausa");
        $varincapacidad = $this->input->post("varincapacidad");
        $vartipo_evento = $this->input->post("vartipoevento");
        $varparte_lesionada = $this->input->post("varpartelesionada");
        $vardesviacion = $this->input->post("vardesviacion");
        $varcondicion = $this->input->post("varcondicion");
        $varlocalidad = $this->input->post("varlocalidad");          
        $varlabor = $this->input->post("varlabor");
        $varagente = $this->input->post("varagente");


        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->mostrar_form_accidente();
            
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
                
                if(trim($cedula)!=""){
                    $filtro.=" and {Command.cpk_cedula} = ".$cedula;
                }

                
                if(trim($clasificacion)!=""){
                    $newclasif=new TClasificacionAccidente;
                    $nombre_clasificacion = $newclasif->obtener_nombre($clasificacion);
                    //$sql_where.=" and lower(r.c_notaria_p) like ('%".strtolower(str_replace(" ","%",$poder_notaria))."%')";
                    $filtro.=" and {Command.c_nombre_clasificacion} = '$nombre_clasificacion'";

                }

                if(trim($causa)!=""){
                    $newcausa=new TCausa;
                    $nombre_causa = $newcausa->obtener_nombre($causa);
                    //$sql_where.=" and lower(r.c_notaria_p) like ('%".strtolower(str_replace(" ","%",$poder_notaria))."%')";
                    $filtro.=" and {Command.c_nombre_causa} = '$nombre_causa'";

                }

                if(trim($incapacidad)!=""){
                    $newincap=new TIncapacidad;
                    $nombre_incapacidad = $newincap->obtener_nombre($incapacidad);
                    //$sql_where.=" and lower(r.c_notaria_p) like ('%".strtolower(str_replace(" ","%",$poder_notaria))."%')";
                    $filtro.=" and {Command.c_nombre_incapacidad} = '$nombre_incapacidad'";
                }

                if(trim($tipo_evento)!=""){
                    $newtipoevento=new TTipoEvento;
                    $nombre_evento = $newtipoevento->obtener_nombre($tipo_evento);
                    //$sql_where.=" and lower(r.c_notaria_p) like ('%".strtolower(str_replace(" ","%",$poder_notaria))."%')";
                    $filtro.=" and {Command.c_nombre_tipo_evento} = '$nombre_evento'";
                }

                if(trim($parte_lesionada)!=""){
                    $newpartel=new TParteCuerpoLesionada;
                    $nombre_parte = $newpartel->obtener_nombre($parte_lesionada);
                    //$sql_where.=" and lower(r.c_notaria_p) like ('%".strtolower(str_replace(" ","%",$poder_notaria))."%')";
                    $filtro.=" and {Command.c_nombre_parte_lesionada} = '$nombre_parte'";
                }

                if(trim($desviacion)!=""){
                    $newdesviacion=new TDesviacionSeguridad;
                    $nombre_desviacion= $newdesviacion->obtener_nombre($desviacion);
                    $filtro.=" and {Command.c_nombre_desviacion} = '$nombre_desviacion'";
                }

                if(trim($condicion)!=""){
                    $newcond=new TCondicionInsegura;
                    $nombre_cond = $newcond->obtener_nombre($condicion);
                    $filtro.=" and {Command.c_nombre_condicion} = '$nombre_cond'";
                }

                if(trim($labor)!=""){
                    if ($tiporeporte == "1")
                        $filtro.=" and {Command.c_labor_acc} = '$labor'";
                    if ($tiporeporte == "2")
                        $filtro.=" and {Command.c_labor_trabajador} = '$labor'";
                }

                if(trim($agente)!=""){
                    $newagente=new TAgenteCausal;
                    $nombre_agente = $newagente->obtener_nombre($agente);
                    $filtro.=" and {Command.c_nombre_agente} = '$nombre_agente'";
                }
                

                // para colocar los datos de las variables de parametros
                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_fin)));

                $num++;
                $parametros[$num] = strval(date('Y-m-d', strtotime($fecha_ini)));
                
            if ($varcodigo_acc <> "" or $varcedula <> "" or $varclasificacion <> "" or $varcausa <> "" or $varincapacidad <> "" or $vartipo_evento <> "" or $varparte_lesionada <> "" or $vardesviacion <> "" or $varcondicion <> "" or $varlocalidad <> "" or $varlabor <> "" or $varagente <> ""){
                
                $numvar = 0;
                
                if ($varcodigo_acc <> ""){
                    $num++; 
                    $parametros[$num] = strval("cpk_accidente");
                    $numvar++;
                }
                if ($varcedula <> ""){
                    $num++; 
                    $parametros[$num] = strval("cpk_cedula");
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
                if ($varcausa <> ""){
                    $num++;   
                    $parametros[$num] = strval("c_nombre_causa");
                    $numvar++;                    
                }
                if ($varincapacidad <> ""){
                    $num++;  
                    $parametros[$num] = strval("c_nombre_incapacidad");
                    $numvar++;                    
                }
                if ($vartipo_evento <> ""){
                    $num++;                   
                    $parametros[$num] = strval("c_nombre_tipo_evento");
                    $numvar++;                    
                }
                if ($vardesviacion <> ""){
                    $num++;                   
                    $parametros[$num] = strval("c_nombre_desviacion");
                    $numvar++;                    
                }
                if ($varparte_lesionada <> ""){
                    $num++;                   
                    $parametros[$num] = strval("c_nombre_parte_lesionada");
                    $numvar++;                    
                }
                if ($varcondicion <> ""){
                    $num++;                   
                    $parametros[$num] = strval("c_nombre_condicion");
                    $numvar++;                    
                }
                if ($varagente <> ""){
                    $num++;                   
                    $parametros[$num] = strval("c_nombre_agente");
                    $numvar++;                    
                }
                if ($varlabor <> ""){
                    $num++;                   
                    if ($tiporeporte == "1")
                        $parametros[$num] = strval("c_labor_acc");
                    if ($tiporeporte == "2")
                        $parametros[$num] = strval("c_labor_trabajador");
                    $numvar++;                    
                }
                
                // para colocar los nombres de los parametros
                if ($varcodigo_acc <> ""){
                    $num++;                   
                    $parametros[$num] = strval("CODIGO ACC.");
                }
                if ($varcedula <> ""){
                    $num++;                   
                    $parametros[$num] = strval("CEDULA - NOMBRE TRAB.");
                }
                if ($varlocalidad <> ""){
                    $num++;                   
                    $parametros[$num] = strval("PROYECTO");
                }
                if ($varclasificacion <> ""){
                    $num++;                   
                    $parametros[$num] = strval("CLASIFICACION");
                }
                if ($varcausa <> ""){
                    $num++;                   
                    $parametros[$num] = strval("CAUSA ACC.");
                }
                if ($varincapacidad <> ""){
                    $num++;                   
                    $parametros[$num] = strval("DISCAPACIDAD");
                }
                if ($vartipo_evento <> ""){
                    $num++;                   
                    $parametros[$num] = strval("TIPO DE EVENTO");
                }
                if ($vardesviacion <> ""){
                    $num++;                   
                    $parametros[$num] = strval("DESVIACION DE SEG.");
                }
                if ($varparte_lesionada <> ""){
                    $num++;                   
                    $parametros[$num] = strval("PARTE LESIONADA");
                }
                if ($varcondicion <> ""){
                    $num++;                   
                    $parametros[$num] = strval("CONDICION INSEGURA");
                }
                if ($varagente <> ""){
                    $num++;                   
                    $parametros[$num] = strval("AGENTE CAUSAL");
                }
                if ($varlabor <> ""){
                    $num++;                   
                    $parametros[$num] = strval("TIPO DE LABOR");
                }
                
                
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
                
                if ($numvar > 5){
                    $mensaje = array(
                            "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                            "mensaje_exito"=>"Seleccionar hasta un maximo de 5 variables.",
                            "ir_a"=>"reporteaccidente/index",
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
                    if ($tiporeporte == "1"){ // abre el reporte de cruce de variable accidente (solo los datos del accidente)
                        $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidentesCrystalVar".$numvar);
                        $nombreReporteAccidentes = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidentesCrystalVar".$numvar).date("dmY-HisA");                    
                    }else{ // trae el reporte de cruce de variable accidente x trabajador (incluye los datos del accidente y del trabajador)
                        $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidentesTrabajadorCrystalVar".$numvar);
                        $nombreReporteAccidentes = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidentesTrabajadorVar".$numvar).date("dmY-HisA");                    
                    }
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

                //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
                if ($tiporeporte == "1"){ // abre el reporte de accidente (solo los datos del accidente)
                    $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidentesCrystal");
                    $nombreReporteAccidentes = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidentes").date("dmY-HisA");
                }else{ // trae el reporte de accidente x trabajador (incluye los datos del accidente y del trabajador)
                    $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidentesxTrabajadorCrystal");
                    $nombreReporteAccidentes = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidentesxTrabajador").date("dmY-HisA");
                }
                
            }
            
            $num_parametros = $num; // no hay consulta con procedimiento
            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
           
            $myreport = new Crystalreport();
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteAccidentes, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);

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
                    $html = $myreport->open_html($nombreReporteAccidentes, $carpetaReportesExportados, "html");
                   
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "EXPORTAR", $nombreReporteCrystal, NULL, NULL, "Filtros:".$filtro." - Parametros: ".$parametros, NULL);                            
                    if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria EXPORTAR en $nombreReporteCrystal, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                return;
                    }                  
                    
                    $this->mostrar_form_accidente($html,$nombreReporteAccidentes);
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
    

    function exportar_pdf($nombreReporteAccidentes){
       $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $myreport = new Crystalreport();
        $myreport->open_file_pdf($nombreReporteAccidentes, $carpetaReportesExportados, "pdf");        
    }
    
}


?>

