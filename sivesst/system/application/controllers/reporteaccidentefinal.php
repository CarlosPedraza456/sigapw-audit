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


class Reporteaccidentefinal extends Controller {

    var $contenido; // variable para guardar las vistas que se van a mostrar
    var $control; // nro del menu
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // nro de registros para mostrar los listados
    // para saber el usuario lgueado y a que localidades tiene acceso 
    var $usuario; 
    var $localidades_usuario = array();        
    var $url_base;    
    var $aplicacion;    
    var $fecha_reporte;
    var $acc;
    var $id_acc;
    var $localidad_acc;
    var $acc_trabj;
    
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
        $titulo['titulo_form'] = "Reporte de Accidente Final";
	$this->contenido = $this->load->view("titulo_basic_form", $titulo, true);
        
	$this->load->library("CrystalReport");                    
        $this->load->library("auditoria");        

    }
    
    function index() {
                    
                $this->mostrar_form_accidente();
     
                
    }
    
    
    //mostrar formulario de busqueda para el reportes de accidentes
    function mostrar_form_accidente($html='0',$nombre_reporte='0', $fecha_reporte=0, $localidad_acc = 0, $id_acc_trab = 0, $id_reporte = 0, $accion="Agregar") {
        
        //echo "html ".$html." -nombre ".$nombre_reporte." -fecha ".$fecha_reporte." -local ".$localidad_acc." -id ".$id_acc_trab." -id_reporte ".$id_reporte. " -accion ".$accion;
        
        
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
                $data["select_severidadHumanaR"] = -1;                    
                $data["select_nivelSeveridadhr"] = -1;                    
                $data["select_severidadHumanaP"] = -1;                    
                $data["select_nivelSeveridadhp"] = -1;                    
                
                
                if ($html!='0'){
                        $data["preview_web"] = $html;
                        $data["exportar"] = 0;                    
                        $data["base_url"]= site_url("reporteaccidentefinal/index");
                        $data["urlpdf"] = "exportar_pdf";
                        $data["nombre_reporte"] = $nombre_reporte;
                        $data["fecha_reporte"] = $fecha_reporte;
                        $data["localidad_acc"] = $localidad_acc;
                        $data["id_acc_trab"] = $id_acc_trab;

                }else{
                        $data["id_acc_trab"] = 0;
                        $data["exportar"] = 1;                    
                        $data["url"] = site_url("reporteaccidentefinal/exportar_accidentes");                    
                }
                
                $data["accion"] = $accion;
                $data["id_reporte"] = $id_reporte;
                $data["urllistado"] = site_url("reporteaccidentefinal/listar_reportes");                    
                    
                    
                if ($id_reporte != 0){
                
                     $reporte = Doctrine :: getTable("TReporte")->findOneByCpk_reporte($id_reporte);                       
                     $acc_trab = Doctrine :: getTable("TAccidenteTrabajador")->findOneByCpk_accidente_trabajador($reporte->id_evento);                       
                     
                     $data["fechaAccini"] = date('d-m-Y', strtotime($acc_trab->TAccidente->c_fecha_accidente));                    
                     $data["cedula"] = $acc_trab->cfkn_cedula;                    
                     
                     $data["antecedente"] = $acc_trab->c_rf_antecedente;
                     $data["diag_medico"] = $acc_trab->c_rf_diagnostico;  
                     if ($acc_trab->c_rf_anexa_esquema == 1){
                         $data["esquema"] = "SI";  
                     }else{
                         $data["esquema"] = "NO";  
                     }
                     $data["accion_inmediata"] = $acc_trab->c_rf_accion;                    
                     if ($acc_trab->c_rf_causa_arbol == 1){
                         $data["arbol"] = "SI";  
                     }else{
                         $data["arbol"] = "NO";  
                     }
                     $data["conclusion"] = $acc_trab->c_rf_conclusion;                    
                     $data["select_severidadHumanaR"] = $acc_trab->c_rf_tipo_chr;                    
                     $data["select_nivelSeveridadhr"] = $acc_trab->c_rf_valor_chr;                    
                     $data["select_severidadHumanaP"] = $acc_trab->c_rf_tipo_chp;                    
                     $data["select_nivelSeveridadhp"] = $acc_trab->c_rf_valor_chp;                    
                     $data["select_severidadAmbienteR"] = $acc_trab->c_rf_tipo_car;                    
                     $data["select_nivelSeveridadar"] = $acc_trab->c_rf_valor_car;                    
                     $data["select_severidadAmbienteP"] = $acc_trab->c_rf_tipo_cap;                    
                     $data["select_nivelSeveridadap"] = $acc_trab->c_rf_valor_cap;                    
                     $data["select_severidadMaterialR"] = $acc_trab->c_rf_tipo_cmr;                    
                     $data["select_nivelSeveridadmr"] = $acc_trab->c_rf_valor_cmr;                    
                     $data["select_severidadMaterialP"] = $acc_trab->c_rf_tipo_cmp;                    
                     $data["select_nivelSeveridadmp"] = $acc_trab->c_rf_valor_cmp;                    
                    
                }
                
		$this->contenido =  $this->contenido . $this->load->view('reportes/reporte_accidente_final', $data, true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                
    }    
    
    
    function verificar_reporte_registrado() {
        
        $cedula=$this->input->post("cedula");
        $fecha=$this->input->post("fecha_acc");
        $accion=$this->input->post("accion");
        
        $nombreReporteAccidentes = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidenteFinalCrystal");
        $fecha = date('Y-m-d', strtotime($fecha));
        
        $q = Doctrine_Manager::getInstance()->connection();
        $query="SELECT * FROM t_reportes as r
        INNER JOIN ( t_accidente_trabajador AS at 
        INNER JOIN t_accidente AS a ON at.cfkn_accidente = a.cpk_accidente) 
        ON r.id_evento = at.cpk_accidente_trabajador WHERE r.c_nombre_tipo_reporte  = '$nombreReporteAccidentes' and a.c_fecha_accidente = '$fecha' and at.cfkn_cedula = $cedula";
        $reporte = $q->execute($query);
        
        $tamano = $reporte->rowCount();
        
        if ($tamano>0){
            if ($accion == "Modificar"){
                echo 0;
            }else{
                echo 1;
            }
        }else{
            echo 0;
        }
    }
    
    
    //function exportar_accidentes($extension) {
    function exportar_accidentes() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("cedula", "Cedula", "required|numeric");
        $this->form_validation->set_rules("fechaAccini", "Fecha Accidente", "required|alfa_numerico_no_comillas");

        $this->form_validation->set_rules("antecedente", "Fecha Accidente", "alfa_numerico_no_comillas");
        $this->form_validation->set_rules("diag_medico", "Diagnostico Medico", "alfa_numerico_no_comillas");
        $this->form_validation->set_rules("esquema", "Fecha Accidente");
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
            
            $this->mostrar_form_accidente();
            
        }else{ // si todos los datos estan correctos
            
            $filtro="1=1";
            $sql = "";
            $parametros = array();
            $num = 0;

            $fecha_ini = date('Y-m-d', strtotime($this->input->post("fechaAccini"))); 
            $cedula = $this->input->post("cedula");
            $antecedente = $this->input->post("antecedente");
            $diag_medico = $this->input->post("diag_medico");
            $esquema = $this->input->post("esquema");
            $accion_inm = $this->input->post("accion_inmediata");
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

            $accion = $this->input->post("accion");
            $id_reporte = $this->input->post("id_reporte");

            $acc = new TAccidente();
            //ACTUALIZAR LOS DATOS DE REPORTE EN LA TABLA ACCIDENTE - REGISTRO DEL ACCIDENTE
            $this->acc = $acc->obtener_accidente_x_fecha_cedula($fecha_ini,$cedula);
            $this->id_acc = $this->acc->cpk_accidente;
            $this->localidad_acc = $this->acc->cfkn_localidad;
            $this->acc_trabj = $this->buscarTrabajadorAccidente($this->id_acc,$cedula);
            $sqlanterior = $this->acc_trabj->exportTo('yml');
            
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
                //$sql_where.=" and date(r.c_fecha_p)>='$fecha_poder_desde'";
                //$filtro.=" and {vw.reporte_accidente.c_fecha_accidente} >= '$fecha_ini'";
                //$filtro.=" and {vw_reporte_accidente.c_fecha_accidente} >= ".date('Y-m-d', strtotime($fecha_ini));
                $filtro.=" and {Command.c_fecha_accidente} >= DateTime('$fecha_ini')";
            }

            $num++;
            if(trim($antecedente)!=""){
                $parametros[$num] = strval($antecedente);
                $this->acc_trabj->c_rf_antecedente=$antecedente;
            }else{
                $parametros[$num] = strval(" ");
            }
            $num++;
            
            if(trim($diag_medico)!=""){
                $parametros[$num] = strval($diag_medico);
                $this->acc_trabj->c_rf_diagnostico=$diag_medico;
            }else{
                $parametros[$num] = strval(" ");
            }
            $num++;

            if(trim($esquema)== "SI"){
                $parametros[$num] = strval("X");
                $num++;
                $parametros[$num] = strval(" ");
                $this->acc_trabj->c_rf_anexa_esquema=1;
            }else{
                $parametros[$num] = strval(" ");
                $num++;
                $parametros[$num] = strval("X");
                $this->acc_trabj->c_rf_anexa_esquema=0;
            }
            $num++;
            
            if(trim($accion_inm)!=""){
                $parametros[$num] = strval($accion_inm);
                $this->acc_trabj->c_rf_accion=$accion_inm;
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
            
            $this->acc_trabj->c_rf_tipo_chr=$shR;
            $this->acc_trabj->c_rf_valor_chr=$nshr;
            $this->acc_trabj->c_rf_tipo_chp=$shP;
            $this->acc_trabj->c_rf_valor_chp=$nshp;
            $this->acc_trabj->c_rf_tipo_car=$saR;
            $this->acc_trabj->c_rf_valor_car=$nsar;
            $this->acc_trabj->c_rf_tipo_cap=$saP;
            $this->acc_trabj->c_rf_valor_cap=$nsap;
            $this->acc_trabj->c_rf_tipo_cmr=$smR;
            $this->acc_trabj->c_rf_valor_cmr=$nsmr;
            $this->acc_trabj->c_rf_tipo_cmp=$smP;
            $this->acc_trabj->c_rf_valor_cmp=$nsmp;            
            
            if(trim($arbol)== "SI"){
                $parametros[$num] = strval("X");
                $num++;
                $parametros[$num] = strval(" ");
                $this->acc_trabj->c_rf_causa_arbol=1;
            }else{
                $parametros[$num] = strval(" ");
                $num++;
                $parametros[$num] = strval("X");
                $this->acc_trabj->c_rf_causa_arbol=0;
            }
            $num++;
            
            if(trim($conclusion)!=""){
                $parametros[$num] = strval($conclusion);
                $this->acc_trabj->c_rf_conclusion=$conclusion;
            }else{
                $parametros[$num] = strval(" ");
            }
            $num++;
            
            /*if(trim($id_acc)!=""){
                $parametros[$num] = intval($id_acc);
                //$parametros[$num] = strval($id_acc);
            }else{
                $parametros[$num] = intval(0);
                //$parametros[$num] = strval("0");
            }*/
               
            //REGISTRANDO LOS DATOS DEL REPORTE DE ACCIDENTE
            try {
                $this->acc_trabj->save();
                $sqlactual = $this->acc_trabj->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR REPORTE ACCIDENTE FINAL", "t_accidente_trabajador", $this->acc_trabj->cpk_accidente_trabajador, "cpk_accidente_trabajador", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje_error = "La Auditoria MODIFICAR REPORTE ACCIDENTE FINAL en t_accidente_trabajador Id_Nro = $this->acc_trabj->cpk_accidente_trabajador, no se registro."."<br>".$auditoria.".<br>";
                }                  

            } catch (Doctrine_Connection_Mysql_Exception $e) {
                $mensaje = array(
                        "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                        "mensaje_exito"=>"No se registraron los datos del reporte de accidente final en la tabla t_accidente_trabajador."."<br>".$e->getMessage(),
                        "ir_a"=>"reporteaccidentefinal/index",
                        "mensaje_enlace"=>$this->lang->line('volver')
                );
                
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                return;                
            }                

                    
            $tipo_consulta = 1; //consulta con parametros y filtros
            $this->fecha_reporte = date("Y-m-d h:i:s");
            //$fechar = date('dmY-His', strtotime($this->fecha_reporte));
            //tomo los datos estandarizados para el reporte de la tabla parametros de configuracion
            $reporteCrystal = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidenteFinalCrystal");
            $nombreReporteAccidentes = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidenteFinal").$this->id_acc."-".$cedula;

                
            //$cadenafecha = "%d-%m-%Y %h:%i %a";
            //$tiempo = time();
            //$fecha_actual=  mdate($cadenafecha, $tiempo);  
            $extensionReporteCrystal = $this->params->obtener_param($this->aplicacion,"ExtensionReporteCrystal");
            $nombreReporteCrystal = $reporteCrystal.".".$extensionReporteCrystal;
            $carpetaReportesCrystal = $this->params->obtener_param($this->aplicacion,"DireccionArchivosCrystal");
            $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
            //$extensionArchivo = $extension;
           
            $myreport = new Crystalreport();
            $reporte = $myreport->make_crystal_report($nombreReporteCrystal, $carpetaReportesCrystal, $nombreReporteAccidentes, $carpetaReportesExportados, $tipo_consulta, $filtro, $sql, $num_parametros, $parametros);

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
                    $this->mostrar_form_accidente($html,$nombreReporteAccidentes, $this->fecha_reporte, $this->localidad_acc, $this->acc_trabj->cpk_accidente_trabajador,$id_reporte,$accion);
            }else{
                //echo "ERRORRRRRRR:  ".$myreport->mensaje_error;
                $mensaje = array(
                        "nombre_mensaje"=>$this->lang->line('mensaje_error'),
                        "mensaje_exito"=>$mensaje_error." ".$myreport->mensaje_error,
                        "ir_a"=>"reporteaccidentefinal/index",
                        "mensaje_enlace"=>$this->lang->line('volver')
                );
            
                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
		$this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                return;                
             
            }            
        }
    }
    

    function exportar_pdf($nombreReporteAccidentes,$listado=0){
       if ($listado == 0){
        $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
       }else{
        $carpetaReportesExportados = $this->params->obtener_param($this->aplicacion,"DireccionReportesExportados");   
       }
       
        $myreport = new Crystalreport();
        $descargo = $myreport->open_file_pdf($nombreReporteAccidentes, $carpetaReportesExportados, "pdf");        
        if (!$descargo){
            //echo "<script language='JavaScript'> alert('El reporte no esta disponible.');</script>";
            if ($listado == 0){
                $this->mostrar_form_accidente();
            }else{
                $this->listar_reportes();
            }
        }
    }
    
    function guardar_reporte_pdf(){
        
        $nombreReporteAccidentes = $this->input->post("nombre_reporte_accidente");
        $fechaReporteAccidentes = $this->input->post("fecha_reporte");
        $localidadReporteAccidentes = $this->input->post("loc_reporte");
        $id_acc_trab = $this->input->post("id_acc_trab");
        $accion = $this->input->post("accion");
        $id_reporte = $this->input->post("id_reporte");
        
        $nombre_tipo_reporte = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidenteFinalCrystal");
        $carpetaReportesExportados1 = $this->params->obtener_param($this->aplicacion,"DireccionArchivosExportados");
        $carpetaReportesExportados2 = $this->params->obtener_param($this->aplicacion,"DireccionReportesExportados");
        $export_type = "pdf";
        $archivo = $this->url_base.$carpetaReportesExportados1."/".$nombreReporteAccidentes.".".$export_type;
        $nuevo_archivo = $this->url_base.$carpetaReportesExportados2."/".$nombreReporteAccidentes.".".$export_type;
        
        if (!copy($archivo, $nuevo_archivo)) {
            echo false;
        }else{
            $reporte = new TReporte();
            $sqlanterior = NULL;
            $reporte->c_nombre_reporte=$nombreReporteAccidentes;
            $reporte->c_nombre_tipo_reporte=$nombre_tipo_reporte;
            $reporte->c_fecha_reporte=$fechaReporteAccidentes;
            $reporte->id_evento=$id_acc_trab;
            $reporte->cfkn_aplicacion=$this->aplicacion;
            $reporte->cfkn_localidad=$localidadReporteAccidentes;
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            
                    try {
                        $reporte->save();
                        $sqlactual = $reporte->exportTo('yml');
                        $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR REPORTE ACC FINAL", " t_reportes", $reporte->cpk_reporte, "cpk_reporte", $sqlanterior, $sqlactual);                            
                        if ($accion == "Modificar"){
                             $eliminar_reporte = $this->eliminar_reporte_indicador($id_reporte,$accion);
                        }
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
        
            $nombreReporteAccidentes = $this->params->obtener_param($this->aplicacion,"NombreReporteAccidenteFinalCrystal");
        
            $q = Doctrine_Manager::getInstance()->connection();
            $query="SELECT r.cpk_reporte, r.c_nombre_reporte, r.c_nombre_tipo_reporte, r.c_fecha_reporte, r.c_descripcion, r.id_evento, r.cfkn_aplicacion, r.cfkn_localidad, at.cpk_accidente_trabajador, at.cfkn_cedula, a.cpk_accidente, a.c_fecha_accidente 
                    FROM t_reportes as r 
                    INNER JOIN ( t_accidente_trabajador AS at 
                        INNER JOIN t_accidente AS a ON at.cfkn_accidente = a.cpk_accidente) 
                    ON r.id_evento = at.cpk_accidente_trabajador WHERE r.c_nombre_tipo_reporte  = '$nombreReporteAccidentes'  
                    ORDER BY a.c_fecha_accidente DESC, a.cpk_accidente DESC";
            $reporte_acc_final_todos = $q->execute($query);
            $limit=" LIMIT $start, $this->limit";
            $t_reporte_acc_finalDAO = $q->execute($query.$limit);

            /*$q = Doctrine_Query :: create();
            $q->from("TReporte r");
            $q->where("r.c_nombre_tipo_reporte=?",$nombreReporteAccidentes);
            $q->whereIn("r.cfkn_localidad", $this->localidades_usuario);
            $q->orderBy("r.c_fecha_reporte DESC");
            $reporte_acc_final_todos = $q->execute()->count();
            $q->limit($this->limit)->offset($start);
            $t_reporte_acc_finalDAO = $q->execute();*/
            
            
            $links=array(
                    "descargar"=>"reporteaccidentefinal/exportar_pdf",
                    "modificar"=>"reporteaccidentefinal/mostrar_form_accidente",
                    "eliminar"=>"reporteaccidentefinal/eliminar_reporte_indicador",
                    "listado"=>"reporteaccidentefinal/listar_reportes"
            );
            
            
        $this->load->library('pagination');
        $config['base_url'] = site_url("reporteaccidentefinal/listar_reportes/");
        $config['total_rows'] = $reporte_acc_final_todos->rowCount();;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        
        $informacion=array(
            "links"=>$links,
            "start"=>$start,
            "t_reporte_acc_finalDAO"=>$t_reporte_acc_finalDAO
        );

                        
        $this->contenido = $this->contenido . $this->load->view("reportes/listar_reporte_accidente_final",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1); 
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);

        
    }
    
    
    function eliminar_reporte_indicador($id_reporte="",$accion=""){
        
        if ($id_reporte == ""){
            $id_reporte = $this->input->post("id_reporte");
            //$nombreReporteAccidentes = $this->input->post("nombre_reporte_accidente");
        }
        $t_reporte = Doctrine :: getTable("TReporte")->findOneByCpk_reporte($id_reporte);
        $nombreReporteAccidentes = $t_reporte->c_nombre_reporte;
            
        try{
            $t_reporte->delete();
            $auditoria = $this->auditoria->crearauditoria($this->control, 3, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_reportes", $t_reporte->cpk_reporte, "cpk_reporte", $t_reporte->exportTo('yml'), NULL);                            
                        
                $carpetaReportesExportados2 = $this->params->obtener_param($this->aplicacion,"DireccionReportesExportados");
                $export_type = "pdf";
                $nuevo_archivo = $this->url_base.$carpetaReportesExportados2."/".$nombreReporteAccidentes.".".$export_type;
                unlink($nuevo_archivo); 
                
            if ($accion == "Modificar"){
                return true;
            }else{
                echo true;
            }
        } catch (Doctrine_Exception $e) {
            if ($accion == "Modificar"){
                return false;
            }else{
                echo false;
            }
        }
            
    }    
        
    
    
    
    
    //funciona que busca los datos del trabajador involucrado con los del accidente
    function buscarTrabajadorAccidente($id,$cedula) {
        
    	$accidente_trabajador=Doctrine_Query::create()
                //->from("TAccidenteTrabajador ac, ac.TAccidente a")
                ->from("TAccidenteTrabajador ac, ac.TAccidente a, a.TClasificacionAccidente cla, cla.TTipoClasificacionAccidente tcla")
                ->where("ac.cfkn_cedula=?",$cedula)
                ->addWhere("a.cpk_accidente=?",$id)
                //3 - nro del tipo de clasificacion de accidente "Incidentes"
                ->addWhere("tcla.cpk_tcacc<>?",3) 
                ->execute()->getFirst();   
        
        return $accidente_trabajador; 
        
    }  
        
    
}


?>