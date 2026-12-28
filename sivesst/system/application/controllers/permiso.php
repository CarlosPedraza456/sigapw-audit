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
class Permiso extends Controller {

    var $contenido; // variable para guardar las vistas que se van a mostrar
    var $control; // nro del menu
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $trabajador; //variable para guardar el trabajador seleccionado a registrar accidente
    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $aplicacion;
    
            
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
        }  
                
         //$this->trabajador = "16825880";
         $data["titulo_evento"] = "Permiso";
         $data["cedula"] = $this->trabajador->TTrabajador->cpk_cedula;
         $data["nombre"] = $this->trabajador->TTrabajador->c_nombre." ".$this->trabajador->TTrabajador->c_apellido;         
         $data["evento"] = "Permiso";           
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
        
       $q = Doctrine_Query :: create();
       $q->from("TPermiso p");
       $q->where("p.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula);
       $q->orderBy("p.c_fecha_permiso asc");
       $permisos_todos = $q->execute()->count();
       $q->limit($this->limit)->offset($start);
       $t_permisosDAO = $q->execute();

        $links=array(
            "agregar"=>"permiso/agregar/".$start,
            //"eliminar"=>"parametro/eliminar",
            "modificar"=>"permiso/modificarPermiso/".$start,
            "detalles"=>"permiso/detallePermiso/".$start
        );

        $this->load->library('pagination');
        $config['base_url'] = site_url("permiso/listar/");
        $config['total_rows'] = $permisos_todos;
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
            "trabajador_select"=>$this->trabajador,            
            "t_permisosDAO"=>$t_permisosDAO
        );

        
        $this->contenido = $this->contenido . $this->load->view("permisos/listar_permisos",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1);            
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
    }
    
    
    
    function agregar($start=0,$accion="Agregar") {
    
            try {
                $motivo=Doctrine_Query::create()
                ->from("TMotivoPermiso m")
                ->where("m.c_activo=?",1)
                ->orderBy("m.c_nombre_permiso asc")
                ->execute();
                $data["motivo"] = $motivo;
                //para no seleccionar motivo en especifico
                $data["select_motivo"] = "";
                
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
               
            $this->contenido = $this->contenido.$this->load->view("permisos/form",$data,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        

        
    }    
    
      
    //funcion para el registro de los datos del permiso del trabajador.
    function registro_permiso(){

        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $accion = $this->input->post("accion");
        $start= $this->input->post("start");
        $this->form_validation->set_rules('motivo',"Motivo", 'required');
        if ($accion == "Agregar"){
            $this->form_validation->set_rules('fechapermiso', "Fecha del Permiso", 'required|callback__verificarPermisoRegistrado');
            $this->form_validation->set_rules('fechareingreso', "Fecha Reingreso", 'required|validar_fechas[fechapermiso]');
            $this->form_validation->set_message('_verificarPermisoRegistrado', "El Permiso ya fue registrado con la misma fecha.");
        }
        if ($accion == "Modificar"){
            $this->form_validation->set_rules('fecha', "Fecha del Permiso", 'required');
            $this->form_validation->set_rules('fechareingreso', "Fecha Reingreso", 'required|validar_fechas[fecha]');            
        }            
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->agregar($start,$accion);
            
        }else{ // si todos los datos estan correctos
           
        
            //creando registro nuevo registro de permiso
            if ($accion == "Agregar"){
                $permiso = new TPermiso();
                $sqlanterior = NULL;
                $permiso->cfkn_cedula=$this->trabajador->TTrabajador->cpk_cedula;            
                $permiso->cfkn_antecedentes=$this->trabajador;            
                $permiso->c_fecha_permiso=date('Y-m-d', strtotime($this->input->post("fechapermiso")));
                $fechainicio = date('d-m-Y', strtotime($this->input->post("fechapermiso")));
            }               
                //Buscado Registro de permiso a Modificar
            if ($accion == "Modificar"){
                $permiso = $this->buscarpermiso($this->input->post("id"));
                $fechainicio = date('d-m-Y', strtotime($this->input->post("fecha")));
                $sqlanterior = $permiso->exportTo('yml');
            }
            
            $permiso->cfkn_localidad=$this->trabajador->cfkn_localidad;            
            $permiso->cfkn_motivo=$this->input->post("motivo");          
            $permiso->c_fecha_reingreso=date('Y-m-d', strtotime($this->input->post("fechareingreso")));
            
            $fechafin = date('d-m-Y', strtotime($this->input->post("fechareingreso")));
            $permiso->c_tiempo_ausencia= $this->restaFechas($fechainicio, $fechafin);                  
            
            try{
                $permiso->save();
                $sqlactual = $permiso->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", " t_permiso", $permiso->cpk_permiso, "cpk_permiso", $sqlanterior, $sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_permiso Id_Nro = $permiso->cpk_permiso, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;
                }                  
                
            
            } catch (Doctrine_Connection_Mysql_Exception $e) {
            
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); // este mensaje ya esta configurado en los archivos de idiomas
                    $mensaje_error = $this->lang->line('mensaje_error_db_no_conexion');
                    $mensaje['mensaje_error'] = $mensaje_error."<br>"."El registro de permiso no se pudo llevar a cabo."."<br>".$e->getMessage();
                    $this->contenido = $this->contenido.$this->load->view("mensajes/mensaje_errores",$mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    exit();
                        
            }
            
            $mensaje = array(
                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                    "mensaje_exito"=>"El registro del permiso se ha realizado satisfactoriamente.",
                    "ir_a"=>"permiso",
                    "mensaje_enlace"=>$this->lang->line('aceptar')
            );

            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
        }
    }

    // funcion que verifica si el permiso ya fue registrado bajo la misma fecha
    function _verificarPermisoRegistrado($fecha)
    {        
        //verificando en la tabla permiso
        $permiso=Doctrine_Query::create()
        ->from("TPermiso p")
        ->where("p.cfkn_cedula=?",$this->trabajador->TTrabajador->cpk_cedula)
        ->where("p.c_fecha_permiso=?",date('Y-m-d', strtotime($fecha)))
        ->execute();
        //-----

        $tamaÃ±o = $permiso->count();

        if ($tamaÃ±o > 0){
            return false;
        }else{
            return true;
        }

    }        
          
    function buscarpermiso($id) {
        return $a = Doctrine :: getTable("TPermiso")->findOneByCpk_permiso($id);

    }      
    
    function detallePermiso($start=0,$id) {
        $this->mostrar_informacion($start,$id,"Ver");
    }        
    
//    function modificar($start,$c_usuario) {
    function modificarPermiso($start=0,$id) {
        $this->mostrar_informacion($start,$id,"Modificar");
    }
    
    function mostrar_informacion($start,$id, $accion) {
        
        try {
            $permiso = $this->buscarpermiso($id);
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "No se encontro el registro del permiso para mostrar."."<br>".$e->getMessage();
            $this->contenido = $this->contenido.$this->load->view("mensajes/mensaje_errores",$mensaje,true);
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
            exit();
        }
        
        try {
                $motivo=Doctrine_Query::create()
                ->from("TMotivoPermiso m")
                ->where("m.c_activo=?",1)
                ->orderBy("m.c_nombre_permiso asc")
                ->execute();
                $data["motivo"] = $motivo;
                //para no seleccionar alguna clasificacion en especifico
                $data["select_motivo"] = "";
                
                /* mostra datos de la enfermedad */
                $data["select_motivo"]=$permiso->cfkn_motivo;

                if ($accion != "Modificar"){
                    $data["fechapermiso"]= date('d-m-Y', strtotime($permiso->c_fecha_permiso));            
                }else{
                    $data["fecha"]=date('d-m-Y', strtotime($permiso->c_fecha_permiso));                
                }

                $data["fechareingreso"]=date('d-m-Y', strtotime($permiso->c_fecha_reingreso));
                $data["tiempo_ausencia"]=$permiso->c_tiempo_ausencia;

                $data["accion"] = $accion;
                $data["id"] = $permiso->cpk_permiso;
                $data["start"]=$start;

                $this->contenido = $this->contenido . $this->load->view("permisos/form",$data,true);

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
