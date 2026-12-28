<?php

/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of funcion
 *
 * @author yesenia
 */
class Reposo extends Controller {

    var $contenido; // variable para guardar las vistas que se van a mostrar
    var $control; // nro del menu
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $trabajador; //variable para guardar el trabajador seleccionado a registrar accidente
    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();   
    var $fr;
    var $tipoevento;
    var $aplicacion;
    var $fecha_acc;
    var $fecha_enf;
    var $fecha_incorporacion;
            
    function __construct() {
	parent :: Controller();
	$this->contenido = "";
        $this->control = 2;
        $this->load->library("plantilla");
        $this->load->library('form_validation');                
        $this->lang->load('es','es');

        
        /* Para agarrar la cedula del trabjador al que se le van a mostrar y agregar accidentes */        
        $t = $this->session->userdata('trabajador');         
        if($t!= null){
            $this->trabajador = $t;
        }else{
            $this->trabajador = "";            
        }
        
        /* tomar el usuario de la sesion */
	if ($this->session->userdata('usuario')) {
            $this->usuario = unserialize($this->session->userdata('usuario'));
        }
              
        
         //$this->trabajador = "16825880";
         $data["titulo_evento"] = "Reposo";
         $data["cedula"] = $this->trabajador->TTrabajador->cpk_cedula;
         $data["nombre"] = $this->trabajador->TTrabajador->c_nombre." ".$this->trabajador->TTrabajador->c_apellido;         
         $data["evento"] = "Reposo";  
         $this->contenido = $this->load->view("busqueda",$data,true);            
         
        /* Para el id de la aplicacion */        
        $this->aplicacion = $this->session->userdata('aplicacion');  
         
         $this->params=new TParametroConfiguracion();
         $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
         $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");        
         
        $this->load->library("auditoria");        
                
    }

    
    function index() {
        $this->listar();
    }
    
  
    function listar($start=0) {
        
      
        $q = Doctrine_Manager::getInstance()->connection();
        $query="SELECT r.cpk_reposo, r.c_fecha_reposo, r.c_fecha_incorporacion, r.c_dias_perdidos, r.c_causa, r.c_evento 
            FROM t_reposo as r INNER JOIN t_enfermedad AS e 
            ON ( cfkn_enfermedad = e.cpk_enfermedad AND cfkn_cedula = '".$this->trabajador->TTrabajador->cpk_cedula."') 
            ORDER BY c_fecha_reposo DESC";
        //comentado porque ya los reposos no tienen nada que ver con los accidente, estan atados solo a las atenciones medicas
        /*$query="SELECT r.cpk_reposo, r.c_fecha_reposo, r.c_fecha_incorporacion, r.c_dias_perdidos, r.c_causa, r.c_evento 
            FROM t_reposo as r INNER JOIN t_accidente AS a 
            ON (cfkn_accidente = a.cpk_accidente AND cfkn_cedula = '".$this->trabajador->TTrabajador->cpk_cedula."') 
            UNION 
            SELECT r.cpk_reposo, r.c_fecha_reposo, r.c_fecha_incorporacion, r.c_dias_perdidos, r.c_causa, r.c_evento 
            FROM t_reposo as r INNER JOIN t_enfermedad AS e 
            ON ( cfkn_enfermedad = e.cpk_enfermedad AND cfkn_cedula = '".$this->trabajador->TTrabajador->cpk_cedula."') 
            ORDER BY c_fecha_reposo DESC";
         */
        $reposos = $q->execute($query);
        $limit=" LIMIT $start, $this->limit";
        $t_repososDAO = $q->execute($query.$limit);
        
        $links=array(
            "agregar"=>"reposo/agregar/".$start,
            //"eliminar"=>"parametro/eliminar",
            "modificar"=>"reposo/modificarReposo/".$start,
            "detalles"=>"reposo/detalleReposo/".$start,
        );

        $this->load->library('pagination');
        $config['base_url'] = site_url("reposo/listar/");
        $config['total_rows'] = $reposos->rowCount();
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 2;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        /*
        try {
            
            $this->contenido =  $this->contenido. $this->admingenerator->generaradmin($t_accidentesDAO, "cpk_accidente", array("c_fecha_accidente","c_hora_accidente","cfkn_clasificacion","c_accidente_comun","c_labor_habitual"),
                                                "Listado de Accidentes", $links, "c_activo", array("Fecha Acc.","Hora Acc.","Clasificacion","Acc. Comun","Labor Hab."), "h3", true, -1, false);
            
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion');
            $this->contenido = $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        */
        
        $informacion=array(
            "links"=>$links,
            "rep"=>$reposos,  
            "trabajador_select"=>$this->trabajador,            
            "t_repososDAO"=>$t_repososDAO
        );
        
        $this->contenido = $this->contenido . $this->load->view("reposos/listar_reposos",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1);            
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
    }
    
    
    /* se reciben estos dos parametros si vienen del modulo de accidente o enfemrdad
     * $evento = "A" accidente 
     * $evento = "E" enfemrdad
    */    
    function agregar($start=0, $evento=" ",$id_evento=" ",$accion="Agregar") {
    
            try {
                /*$accidentes=Doctrine_Query::create()
                ->from("TAccidente a")
                ->where("a.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
                ->orderBy("a.c_fecha_accidente desc")
                ->execute();
                $data["accidentes"] = $accidentes;
                //para no seleccionar algun accidente en especifico
                $data["select_accidentes"] = "";
                if ($evento == "A"){
                    $data["tipo"]="A";
                    $data["select_accidentes"] = $id_evento;                    
                }*/
                       
                $enfermedades=Doctrine_Query::create()
                ->from("TEnfermedad e")
                ->where("e.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
                ->orderBy("e.c_fecha_diagnostico desc")
                ->execute();
                $data["enfermedades"] = $enfermedades;
                //para no seleccionar alguna enfermedad en especifico
                $data["select_enfermedades"] = "";
                if ($evento == "E"){
                    $data["evento"]="E";
                    $data["select_enfermedades"] = $id_evento;
                }
                
                $data["accion"] = $accion;
                $data["id"] = "";
                $data["start"]=$start;
                
            } catch (Doctrine_Exception $e) {

                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); // este mensaje ya esta configurado en los archivos de idiomas
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido = $this->contenido.$this->load->view("mensajes/mensaje_errores",$mensaje,true);
                $menu = $this->plantilla->crearmenu(1);            
                $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
                exit;

            }
               
            $this->contenido = $this->contenido.$this->load->view("reposos/form",$data,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        

        
    }    
    
      
    //funcion para el registro de los datos de accidentes del trabajador.
    function registro_reposo(){
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $this->form_validation->set_rules('accion', "Accion");
        $accion = $this->input->post("accion");
        
        $start= $this->input->post("start");
        $this->form_validation->set_rules('start', "Start");
        $evento= $this->input->post("evento");
        $this->form_validation->set_rules('evento', "Evento");
        
        $this->tipoevento = $this->input->post('tipo');
        $this->form_validation->set_rules('tipo',"Tipo de Evento", 'required');

        $this->form_validation->set_rules('observacion',"Observacion", 'alfa_numerico_no_comillas|max_length[250]');

        if ($accion == "Agregar"){
            $this->fr = date('Y-m-d', strtotime($this->input->post("fechareposo")));
            $this->form_validation->set_rules('fechareposo', "Fecha del Reposo", 'required|callback__verificarReposoRegistrado');
            $this->form_validation->set_rules('fechaincorporacion', "Fecha Incorporacion", 'required|validar_fechas[fechareposo]');
        }
        if ($accion == "Modificar"){
            $this->fr = date('Y-m-d', strtotime($this->input->post("fecha")));
            $this->form_validation->set_rules('fecha', "Fecha del Reposo");
            $this->form_validation->set_rules('fechaincorporacion', "Fecha Incorporacion", 'required|validar_fechas[fecha]');
        }
        
        $this->fecha_incorporacion = $this->input->post("fechaincorporacion");
        $this->fecha_acc = $this->input->post("fecha_accidente");
        $this->fecha_enf = $this->input->post("fecha_enfermedad");
        
        if ($this->tipoevento == 1){ //Accidente
            $this->form_validation->set_rules('fecha_accidente',"Fecha Accidente", 'required');
            if ($this->fr != "")
                $this->form_validation->set_rules('error_fecha_accidente',"Fecha Accidente", 'callback__verificarFechaAccidente');
        }
        if ($this->tipoevento == 2){ //Enfermedad
            $this->form_validation->set_rules('fecha_enfermedad',"Fecha Enfermedad", 'required');
            if ($this->fr != "")
                $this->form_validation->set_rules('error_fecha_enfermedad',"Fecha Enfermedad", 'callback__verificarFechaEnfermedad');
        }
        
        
        //validando reposo ya registrado con la misma fecha
        $this->form_validation->set_message('_verificarReposoRegistrado', "El trabajador ya tiene registrado un reposo en la misma fecha o periodo.");

        //validando que la fecha del reposo no sea menor que la del accidente
        $this->form_validation->set_message('_verificarFechaAccidente', "La Fecha de reposo debe ser mayor o igual a la Fecha del Accidente.");

        //validando que la fecha del reposo no sea menor que la del accidente
        $this->form_validation->set_message('_verificarFechaEnfermedad', "La Fecha de reposo debe ser mayor o igual a la Fecha de la Enfermedad.");        
        
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->agregar($start,$evento,"",$accion);
            
        }else{ // si todos los datos estan correctos
            //$cedula=unserialize($this->session->userdata("cedula"));        
            //$submenu = $this->input->post("submenu");
            //$cedula="16825880";
            //creando registro nuevo registro de accidentes
            if ($accion == "Agregar"){
                $reposo = new TReposo();
                $sqlanterior = NULL;
                $reposo->c_fecha_reposo=date('Y-m-d', strtotime($this->input->post("fechareposo")));
                $fechainicio = date('d-m-Y', strtotime($this->input->post("fechareposo")));
            }
                //Buscado Registro de Accidente a Modificar
            if ($accion == "Modificar"){
                $reposo = $this->buscarreposo($this->input->post("id"));
                $sqlanterior = $reposo->exportTo('yml');
                $fechainicio = date('d-m-Y', strtotime($this->input->post("fecha")));
            }
            
            $fechafin = date('d-m-Y', strtotime($this->input->post("fechaincorporacion")));
            $reposo->c_fecha_incorporacion=date('Y-m-d', strtotime($this->input->post("fechaincorporacion")));
            $reposo->c_dias_perdidos= $this->restaFechas($fechainicio, $fechafin);                  
            
            
            $reposo->c_observacion=$this->input->post("observacion");
            
            if($this->tipoevento == 1){             
                $reposo->c_evento="A";
                $reposo->cfkn_accidente=$this->input->post("fecha_accidente");
                $reposo->c_causa=$this->buscarAccidente($this->input->post("fecha_accidente"));          
            }else{
                $reposo->c_evento="E";            
                $reposo->cfkn_enfermedad=$this->input->post("fecha_enfermedad");
                $reposo->c_causa=$this->buscarEnfermedad($this->input->post("fecha_enfermedad"));          
            }
            $reposo->cfkn_localidad=$this->trabajador->cfkn_localidad;
            
            try{
                $reposo->save();
                $sqlactual = $reposo->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", " t_reposo", $reposo->cpk_reposo, "cpk_reposo", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_reposo Id_Nro = $reposo->cpk_reposo, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;
                }                  
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); // este mensaje ya esta configurado en los archivos de idiomas
                    $mensaje_error = $this->lang->line('mensaje_error_db_no_conexion');
                    $mensaje['mensaje_error'] = $mensaje_error."<br>"."El registro de reposo no se pudo llevar a cabo."."<br>".$e->getMessage();
                    $this->contenido = $this->contenido.$this->load->view("mensajes/mensaje_errores",$mensaje,true);
                    $menu = $this->plantilla->crearmenu(1);            
                    $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
                    exit;    
            }
            
                
            $mensaje = array(
                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                    "mensaje_exito"=>"El registro del reposo se ha realizado satisfactoriamente.",
                    "ir_a"=>"reposo",
                    "mensaje_enlace"=>$this->lang->line('aceptar')
            );

            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        

        }
    }
          
    
    // funcion que verifica si el reposo ya fue registrado bajo la misma fecha
    function _verificarReposoRegistrado($fecha_reposo)
    {        
        
        //verificando en la tabla reposo
        $q = Doctrine_Manager::getInstance()->connection();
        
        if ($this->tipoevento == 1){
            $evento = "A";
            $query="SELECT * FROM t_reposo as r INNER JOIN t_accidente AS a 
                ON (cfkn_accidente = a.cpk_accidente 
                    AND cfkn_cedula = '".$this->trabajador->TTrabajador->cpk_cedula."' 
                    AND '".date('Y-m-d', strtotime($fecha_reposo))."' >= r.c_fecha_reposo 
                    AND '".date('Y-m-d', strtotime($fecha_reposo))."' <= r.c_fecha_incorporacion)";
        }else{
            $evento = "E";            
            $query="SELECT * FROM t_reposo as r INNER JOIN t_enfermedad AS e 
                ON ( r.cfkn_enfermedad = e.cpk_enfermedad 
                    AND e.cfkn_cedula = '".$this->trabajador->TTrabajador->cpk_cedula."' 
                    AND '".date('Y-m-d', strtotime($fecha_reposo))."' >= r.c_fecha_reposo 
                    AND '".date('Y-m-d', strtotime($fecha_reposo))."' <= r.c_fecha_incorporacion)";
        }
        //echo $query;
        $reposo = $q->execute($query);
        
        $count=$reposo->rowCount();
        if ($count > 0){ // si la consulta trajo al menos un registro
            return false;
            
        }else{
            return true;
        }

    }        
    
    
    function _verificarFechaAccidente()
    {        
        //echo $this->fr;
        $acc = $this->buscarAccidente($this->fecha_acc);
        $fa = date('Y-m-d', strtotime($acc->c_fecha_accidente));
        //echo $fa;        
        
        return ($this->fr < $fa) ? FALSE : TRUE;
        
    }        

    function _verificarFechaEnfermedad()
    {        
        
        //echo $this->fr;
        $enf = $this->buscarEnfermedad($this->fecha_enf);
        $fe = date('Y-m-d', strtotime($enf->c_fecha_diagnostico));
        //echo $fe;
               
        return ($this->fr < $fe) ? FALSE : TRUE;
        
    }        
    
    
    function buscarreposo($id) {
        return $a = Doctrine :: getTable("TReposo")->findOneByCpk_reposo($id);

    }      
    
    function buscarAccidente($id) {
        return $a = Doctrine :: getTable("TAccidente")->findOneByCpk_accidente($id);

    }    
    
    function buscarEnfermedad($id) {
        return $e = Doctrine :: getTable("TEnfermedad")->findOneByCpk_enfermedad($id);

    }         
    
    function detalleReposo($start=0,$id) {
        $this->mostrar_informacion($start,$id,"Ver");
    }        
    
    function modificarReposo($start=0,$id) {
        $this->mostrar_informacion($start,$id,"Modificar");
    }

    
    function mostrar_informacion($start,$id, $accion) {
        
        try {
            $reposo = $this->buscarreposo($id);
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "No se encontro el registro del reposo para mostrar."."<br>".$e->getMessage();
            $contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->load->library("plantilla");
            $this->plantilla->crearplantilla(4, $contenido, "",true);
            exit();
        }
        
        try {
            
                /*$accidentes=Doctrine_Query::create()
                ->from("TAccidente a")
                ->where("a.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
                ->orderBy("a.c_fecha_accidente desc")
                ->execute();
                $data["accidentes"] = $accidentes;
                //para no seleccionar algun accidente en especifico
                $data["select_accidentes"] = $reposo->cfkn_accidente;*/

                $enfermedades=Doctrine_Query::create()
                ->from("TEnfermedad e")
                ->where("e.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
                ->orderBy("e.c_fecha_diagnostico desc")
                ->execute();
                $data["enfermedades"] = $enfermedades;
                //para no seleccionar alguna enfermedad en especifico
                $data["select_enfermedades"] = $reposo->cfkn_enfermedad;
                
                if ($accion != "Modificar"){
                    $data["fechareposo"]= date('d-m-Y', strtotime($reposo->c_fecha_reposo));            
                }else{
                    $data["fecha"]=date('d-m-Y', strtotime($reposo->c_fecha_reposo));                
                }
                
                $data["fechaincorporacion"]=date('d-m-Y', strtotime($reposo->c_fecha_incorporacion));
                $data["dias_perdidos"]=$reposo->c_dias_perdidos;
                $data["observacion"]=$reposo->c_observacion;
                //$data["evento"]=$reposo->c_evento;
                $data["tipo"]=$reposo->c_evento;

                if ($reposo->c_evento == "A"){
                    $q=Doctrine_Query::create()
                    ->from("TClasificacionAccidente ca")
                    ->where("ca.cpk_clasificacion=?",$reposo->c_causa)
                    ->execute()->getFirst();
                    $causa_reposo_accidente = $q->c_nombre_clasificacion;
                    $data["causa"] = $causa_reposo_accidente;
                }else{
                    $q=Doctrine_Query::create()
                    ->from("TClasificacionEnfermedad ce")
                    ->where("ce.cpk_clasificacion=?",$reposo->c_causa)
                    ->execute()->getFirst();
                    $causa_reposo_enfermedad = $q->c_nombre_clasificacion;
                    $data["causa"] = $causa_reposo_enfermedad;
                }
                
                $data["accion"] = $accion;
                $data["id"] = $reposo->cpk_reposo;
                $data["start"]=$start;


                $this->contenido = $this->contenido . $this->load->view("reposos/form",$data,true);

        } catch (Doctrine_Exception $e) {

                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); // este mensaje ya esta configurado en los archivos de idiomas
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido = $this->contenido.$this->load->view("mensajes/mensaje_errores",$mensaje,true);
         }     
                

        $menu = $this->plantilla->crearmenu(1);            
        $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
        
    }
    
    
    function restaFechas($dFecIni, $dFecFin)
    {
        $dFecIni = str_replace("-","",$dFecIni);
        $dFecIni = str_replace("/","",$dFecIni);
        $dFecFin = str_replace("-","",$dFecFin);
        $dFecFin = str_replace("/","",$dFecFin);

        ereg( "([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})", $dFecIni, $aFecIni);
        ereg( "([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})", $dFecFin, $aFecFin);

        $date1 = mktime(0,0,0,$aFecIni[2], $aFecIni[1], $aFecIni[3]);
        $date2 = mktime(0,0,0,$aFecFin[2], $aFecFin[1], $aFecFin[3]);

        return round(($date2 - $date1) / (60 * 60 * 24));
    }    

        /* no esta funcionando todavia - para las busqueda del trabajador*/
    	function ajax()
	{
            
            $buscar = $this->input->get('term');
            if($buscar){
                    $q = Doctrien_Query :: create();
                    $q->select("t.cpk_cedula,t.c_nombre as value");
                    $q->from("TTrabajador t");
                    $q->where("t.c_nombre LIKE '%$buscar'");
                    $q->orderBy("t.c_nombre asc");
                    //$registros = $q->execute()->count();
                    $nombres = $q->execute();

                    //if ($registros > 0){
                        $result=array();
                    
                        foreach ($nombres as $resultado){
                        {
                            $result= $resultado;
                        }
                    //}
                    echo json_encode($result);
		}
            }
        }


        
        
        
    
}

?>
