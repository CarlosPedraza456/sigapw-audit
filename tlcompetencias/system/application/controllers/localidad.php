<?php
/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of funcion
 *
 * @author yfuentes
 */
class Localidad extends Controller{
    //put your code here

    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $control; // nro del menu
    var $contenido;
    var $aplicacion;
    

    function Localidad() {
        parent::Controller();
        
        
	$this->contenido = "";
        $this->control = 2;
        $this->load->library("plantilla");
        $this->load->library('form_validation');                
        $this->lang->load('es','es');
        
        
        /* tomar el usuario de la sesion */
	if ($this->session->userdata('usuario')) {
            $this->usuario = unserialize($this->session->userdata('usuario'));
            
            $dir_localidades= array();
            foreach ($this->usuario->localidades as $item) {
                $dir_localidades[]=$item->cpk_localidad;
            }
            $this->localidades_usuario = $dir_localidades;
	}
         
        $titulo['titulo_form'] = "Proyectos";
	$this->contenido = $this->load->view("titulo_basic_form", $titulo, true);
        
        /* Para el id de la aplicacion */        
        $this->aplicacion = $this->session->userdata('aplicacion');  
       
        $this->params=new TParametroConfiguracion();
        $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
        $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");        
        
    }

    function index() {
        $this->listar();
    }

    function listar($start =0) {
        
        $localidades=Doctrine_Query::create()
            ->from("TLocalidad l")
            ->orderBy("l.c_nombre asc")
            ->limit($this->limit)
            ->offset($start)
            ->execute();
        
        $links=array(
            "agregar"=>"localidad/agregar/".$start,
            "eliminar"=>"localidad/eliminar/".$start,
            "modificar"=>"localidad/modificar/".$start,
            "detalles"=>"localidad/detalles/".$start,
            "publicar"=>"localidad/cambiar_estado/".$start
        );

        $this->load->library('pagination');
        $config['base_url'] = site_url("localidad/listar/");
        $config['total_rows'] = sizeof(Doctrine::getTable("TLocalidad")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        //$config['uri_segment'] = 9;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        try {
            $this->contenido.= $this->admingenerator->generaradmin($localidades, "cpk_localidad",
                array("c_nombre", "c_descripcion", "c_direccion", "c_nombre_cliente"), "Listado de Proyectos", $links, "c_activo", array("Nombre","Descripcion","Direccion","Cliente"), "h3", true);
           
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        
        $this->session->unset_userdata('departamentosasociados');
        $this->session->unset_userdata('departamentosnoasociados');

        $this->contenido.=$this->pagination->create_links();
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
        
    }


    function agregar($start=0, $activo=1) {

        try {
            $departamentosnoasociados=unserialize($this->session->userdata("departamentosnoasociados"));
            if($departamentosnoasociados != null && sizeOf($departamentosnoasociados) > 0) {
                $deptosinterfaz=array();
                $departamentoDAO=Doctrine::getTable("TDepartamento");
                foreach($departamentosnoasociados as $value) {
                    $departamento=$departamentoDAO->find($value);
                    $deptosinterfaz[] = $departamento;
                }
                $info["departamentos"]=$deptosinterfaz;
            }else{
                $departamentos=Doctrine_Query::create()
                    ->from("TDepartamento d")
                    ->where("d.c_activo=?",1)
                    ->orderBy("d.c_nombre asc")
                    ->execute();

                $info["departamentos"]=$departamentos->toArray();
            }

            $departamentosasociados=unserialize($this->session->userdata("departamentosasociados"));
            if($departamentosasociados != null && sizeOf($departamentosasociados) > 0) {
                $deptosinterfaz=array();
                $departamentoDAO=Doctrine::getTable("TDepartamento");
                foreach($departamentosasociados as $value) {
                    $departamento=$departamentoDAO->find($value);
                    $deptosinterfaz[] = $departamento;
                }
                $info["departamentoselect"]=$deptosinterfaz;
            }else{
                $info["departamentoselect"]=array();
            }

            
            $info["gerente"] = $this->buscarTrabajadores();
            $info["select_gerente"] = "";
            
            $info["coordinador"] = $this->buscarTrabajadores();
            $info["select_coordinador"] = "";

            $info["medico"] = $this->buscarTrabajadores();
            $info["select_medico"] = "";

            $info["tecnico"] = $this->buscarTrabajadores();
            $info["select_tecnico"] = "";
            
            $info["nombre"]="";
            $info["descripcion"]="";
            $info["direccion"]="";
            $info["telefonos"]="";
            $info["num_trabajadores"]="";
            $info["nombre_cliente"]="";
            $info["c_activo"]=$activo;
            $info["localidad"]="";
            $info["start"]=$start;

            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            return;
        }
 
        $this->contenido.= $this->load->view("localidades/localidad_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
    }


    
    function guardar() {
        
        // validar que el nombre de la localidad no sea repetido
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("nombre", "Nombre", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("descripcion", "Descripcion", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules('fechainicio', 'Fecha Inicio Proyecto', 'required');
        $this->form_validation->set_rules("direccion", "Direccion", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("telefono", "Telefonos", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("num_trabajadores", "Nro. de Trabajadores", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("nombre_cliente", "Nombre Cliente", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("gerente", "Gerente de Proyecto", "required");
        $this->form_validation->set_rules("medico", "Medico ocupacional", "required");
        $this->form_validation->set_rules("coordinador", "Coordinador SST", "required");
        $this->form_validation->set_rules("tecnico", "Tecnico SST", "required");
        $this->form_validation->set_rules("departamentoselect", "Departamento", "required");
        
        $c_activo=$this->input->post("c_activo");
        if($c_activo == ""){
            $this->form_validation->set_rules('fechafin', 'Fecha Fin Proyecto', 'required|validar_fechas[fechainicio]');
            $c_fechafin=$this->input->post("fechafin");
        }
  
        //$this->form_validation->set_message("required","El campo %s es obligatorio");
        $c_nombre=$this->input->post("nombre");
        $c_descripcion=$this->input->post("descripcion");
        $c_fechaini=$this->input->post("fechainicio");
        $c_direccion=$this->input->post("direccion");
        $c_telefonos=$this->input->post("telefono");
        $c_num_trabajadores=$this->input->post("num_trabajadores");
        $c_nombre_cliente=$this->input->post("nombre_cliente");
        $c_gerente=$this->input->post("gerente");
        $c_medico=$this->input->post("medico");
        $c_coordinador=$this->input->post("coordinador");
        $c_tenico=$this->input->post("tecnico");
        
        $localidad=$this->input->post("localidad");
        
        $departamentoselect=$this->input->post("departamentoselect");
        $departamentonoselect=$this->input->post("departamentonoselect");

        if($this->form_validation->run()) {
            if($localidad=="") {
                $localidad1=new TLocalidad();
            }else {
                try {
                    $localidadDAO=Doctrine::getTable("TLocalidad");
                    $localidad1=$localidadDAO->findOneByCpk_localidad($localidad);
                } catch (Doctrine_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                    exit();
                }
               
                
                if($localidad1->TDepartamentoLocalidad != null && sizeOf($localidad1->TDepartamentoLocalidad) > 0) {
                    foreach($localidad1->TDepartamentoLocalidad as $item) {
                        $item->delete();
                    }
                }
                                

            }
            
            
            $localidad1->c_nombre=$c_nombre;
            $localidad1->c_descripcion=$c_descripcion;
            $localidad1->c_fecha_inicio=date('Y-m-d', strtotime($c_fechaini));
            $localidad1->c_direccion=$c_direccion;
            $localidad1->c_telefonos=$c_telefonos;
            $localidad1->c_num_trabajadores=$c_num_trabajadores;
            $localidad1->c_nombre_cliente=$c_nombre_cliente;
            $localidad1->c_nombre_cliente=$c_nombre_cliente;
            $localidad1->c_nombre_cliente=$c_nombre_cliente;
            $localidad1->cfkn_gerente_proyecto=$c_gerente;
            $localidad1->cfkn_coordinador_sst=$c_coordinador;
            $localidad1->cfkn_medico_ocupacional=$c_medico;
            $localidad1->cfkn_tecnico_seguridad=$c_tenico;
            $localidad1->c_activo=($c_activo == "" ? false : true);
            if($c_activo == ""){
                $localidad1->c_fecha_cierre=date('Y-m-d', strtotime($c_fechafin));
            }else{
                $localidad1->c_fecha_cierre = null;
            }
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();
            
            try {
                $localidad1->save();                                
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                exit();
            }                
                //Cargando departamentos seleccionados
                if($departamentoselect != null && sizeOf($departamentoselect) > 0) {
                    $departamentoDAO=Doctrine::getTable("TDepartamento");
                    foreach($departamentoselect as $value) {
                        $depto=$departamentoDAO->find($value);
                        $localdepto=new TDepartamentoLocalidad();
                        $localdepto->TLocalidad=$localidad1;
                        $localdepto->TDepartamento=$depto;
                        try {
                            $localdepto->save();
                        } catch (Doctrine_Exception $e) {
                            $conn->rollback();
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "Los departamentos no pudieron ser cargados."."<br>".$e->errorMessage();
                            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                            return;
                        }
                    }
                }

                $conn->commit();
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "localidad/listar";
                $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');

                //$this->load->library("auditoria");

                if($localidad=="") {
                    $mensaje['mensaje_exito'] = "Registro insertado satisfactoriamente";
                    //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Agregar Grupo", "TGrupo", $grupo1->c_grupo);
                }else {
                    $mensaje['mensaje_exito'] = "Registro modificado satisfactoriamente";
                // $this->auditoria->crearauditoria($this->usuarioRegistrado, "Modificar Grupo", "TGrupo", $grupo1->c_grupo);
                }


                $this->session->unset_userdata('departamentosasociados');
                $this->session->unset_userdata('departamentosnoasociados');
                
                $this->contenido.= $this->load->view("mensajes/mensaje_exitos", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);



        }else {
            if($departamentoselect != null){
                $this->session->set_userdata("departamentosasociados",serialize($departamentoselect));
            }
            if($departamentonoselect != null){
                $this->session->set_userdata("departamentosnoasociados",serialize($departamentonoselect));
            }

                $this->agregar(0,$c_activo);
        }
 
    }
    
    
    function eliminar($start=0,$id) {
        
        $existe_depto= new TDepartamentoLocalidad();
        
        if ($existe_depto->existe_depto_asociado($id)){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "La localidad esta asociada a un departamento, no se puede eliminar!.";
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                return;
        }else{
            $existe_usuario = new TUsuarioLocalidad();
            
            if ($existe_usuario->existe_usuario_asociado($id)){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "La localidad esta asociada a un usuario, no se puede eliminar!.";
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                return;
                
            }else{

                $localidadDAO=Doctrine::getTable("TLocalidad");
                $localidad=$localidadDAO->find($id);

                try {
                    $localidad->delete();
                } catch (Doctrine_Exception $e ) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->errorMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                    return;
                }

            }
        }
        $this->listar();            
    }  
    

    
    function modificar($start=0,$c_localidad) {
        
        try {
            $localidadDAO=Doctrine::getTable("TLocalidad");
            $localidad=$localidadDAO->find($c_localidad);
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
            exit();
        }

        
            $departamentosnoasociados=unserialize($this->session->userdata("departamentosnoasociados"));
            if($departamentosnoasociados != null && sizeOf($departamentosnoasociados) > 0) {
                $deptosinterfaz=array();
                $deptoDAO=Doctrine::getTable("TDepartamento");
                foreach($departamentosnoasociados as $value) {
                    $depto=$deptoDAO->find($value);
                    $deptosinterfaz[] = $depto;
                }
                $info["departamentos"]=$deptosinterfaz;
            }else{
                
                $deptos_select=array();
                foreach ($localidad->departamentos as $d) {
                    $deptos_select[] = $d->cpk_departamento;
                }
                
                $deptos_dif=Doctrine_Query::create()
                    ->from("TDepartamento d")
                    ->whereNotIn("d.cpk_departamento", $deptos_select)
                    ->execute();
                $info["departamentos"]=$deptos_dif;
            }


            $departamentosasociados=unserialize($this->session->userdata("departamentosasociados"));
            if($departamentosasociados != null && sizeOf($departamentosasociados) > 0) {
                $deptosinterfaz=array();
                $deptoDAO=Doctrine::getTable("TDepartamento");
                foreach($departamentosasociados as $value) {
                    //$cargo=$cargoDAO->findOneByCpk_cargo($value);
                    $depto=$deptoDAO->find($value);
                    $deptosinterfaz[] = $depto;
                }
                $info["departamentoselect"]=$deptosinterfaz;
            }else{
                $info["departamentoselect"]=$localidad->departamentos->toArray();
            }              

            
            $info["nombre"]=$localidad->c_nombre;
            $info["descripcion"]=$localidad->c_descripcion;
            $info["direccion"]=$localidad->c_direccion;
            $info["telefono"]=$localidad->c_telefonos;
            $info["num_trabajadores"]=$localidad->c_num_trabajadores;
            $info["nombre_cliente"]=$localidad->c_nombre_cliente;
            $info["fechainicio"]=date('d-m-Y', strtotime($localidad->c_fecha_inicio));

            $info["gerente"] = $this->buscarTrabajadores();
            $info["select_gerente"] = $localidad->cfkn_gerente_proyecto;
            
            $info["coordinador"] = $this->buscarTrabajadores();
            $info["select_coordinador"] = $localidad->cfkn_coordinador_sst;

            $info["medico"] = $this->buscarTrabajadores();
            $info["select_medico"] = $localidad->cfkn_medico_ocupacional;

            $info["tecnico"] = $this->buscarTrabajadores();
            $info["select_tecnico"] = $localidad->cfkn_tecnico_seguridad;
            
            if ($localidad->c_activo == 1){
                $info["c_activo"]=1;
            }else{
                $info["c_activo"]="";
                $info["fechafin"]=date('d-m-Y', strtotime($localidad->c_fecha_cierre));
            }
            
            $info["localidad"]=$c_localidad;
            $info["start"]=$start;
            
            $this->contenido.= $this->load->view("localidades/localidad_formulario", $info,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
        
    }

    
    function detalles($start,$id,$starthh=0) {
        
        try {
            $localidadDAO=Doctrine::getTable("TLocalidad");
            $localidad=$localidadDAO->find($id);
            $informacion["localidad"]=$localidad;
            $informacion["start"]=$start;   
            $this->contenido.= $this->load->view("localidades/detalle_localidad", $informacion,true);            

        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }

            $q=Doctrine_Query::create()
            ->from("THhTrabajada h")
            ->where("cfkn_localidad=?",$id)
            ->orderBy("h.c_fechaini_mes asc");
            
            $hhtrabajadas_todos = $q->execute()->count();
            $q->limit($this->limit)->offset($starthh);
            $hhtrabajadas = $q->execute();            

            $links=array(
                "agregar"=>"localidad/agregarhhtrabajadas/$start/$id/$starthh",
                "eliminar"=>"localidad/eliminarhhtrabajadas/$start/$id/$starthh",
                "modificar"=>"localidad/modificarhhtrabajadas/$start/$id/$starthh",
                //"detalles"=>"localidad/detalles/".$start,
                //"publicar"=>"localidad/cambiar_estado/".$start
            );
            

            $this->load->library('pagination');
            $config['base_url'] = site_url("localidad/detalles/$start/$id");
            $config['total_rows'] = $hhtrabajadas_todos;
            $config['per_page'] = $this->limit;
            $config['num_links'] = $this->link;
            $config['uri_segment'] = 5;
            $config['first_link'] = $this->lang->line("primero");
            $config['last_link'] = $this->lang->line("ultimo");

            $this->pagination->initialize($config);
            
            try {
                $this->contenido.= $this->admingenerator->generaradmin($hhtrabajadas, "cpk_hh_trabajadas",
                    array("c_fechaini_mes", "c_fechafin_mes", "c_valor"), "Listado de Horas Trabajadas", $links, "c_activo", array("Fecha Inicio","Fecha Fin","Valor"), "h3", true);

            } catch (Doctrine_Connection_Mysql_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            }
            
        $this->contenido.= $this->pagination->create_links();
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
    }

        
    function cambiar_estado($start,$id, $estado) {
        try {
            $localidadDAO = Doctrine::getTable("TLocalidad");
            $localidad = $localidadDAO->find($id);

            $localidad->c_activo = "";
            $localidad->c_activo = $estado;
            $localidad->save();
/*
            //registrando auditoria
            $this->load->library("auditoria");
            $this->auditoria->crearauditoria($this->usuarioRegistrado, "Activar/Desactivar Grupo", "TGrupo", $id);
*/
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "No se pudo cambiar el estado del proyecto."."<br>".$e->errorMessage();
            $$this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
        }
            
        $this->listar($start);

    }   
    
    

    function agregarhhtrabajadas($start,$localidad,$starthht,$id) {

        $info["hhtrabajadas"]=$id;
        $info["localidad"]=$localidad;
        $info["start"]=$start;
        $info["starthht"]=$starthht;

        $this->contenido.= $this->load->view("localidades/horastrabajadas_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
    }    
    
    function guardarhorastrabajadas() {
        
        // validar que el nombre de la localidad no sea repetido
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules('fechainicio', 'Fecha Mes Inicio', 'required');
        $this->form_validation->set_rules('fechafin', 'Fecha Mes Fin', 'required|validar_fechas[fechainicio]');
        $this->form_validation->set_rules('valor', 'Nro. de Horas Trabajadas', 'required|numeric');
  
        $c_fechainicio=$this->input->post("fechainicio");
        $c_fechafin=$this->input->post("fechafin");
        $valor=$this->input->post("valor");
        $hhtrabajadas=$this->input->post("hhtrabajadas");
        $localidad=$this->input->post("localidad");
        $start=$this->input->post("start");
        $starthh=$this->input->post("starthht");
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos  
            
            if($hhtrabajadas=="") {
                
                $this->agregarhhtrabajadas($start,$localidad,$starthh,$hhtrabajadas);
                
            }else{
                
                $this->modificarhhtrabajadas($start,$localidad,$starthh,$hhtrabajadas);
                
            }            
            
        }else {                    
        
            if($hhtrabajadas=="") {
                
                $hht=new THhTrabajada();
                //echo $hhtrabajadas;
                //echo "----entro a agregar";
                //exit;
                $hht->cfkn_localidad=$localidad;
                
            }else {
                
                try {
                    
                    $hhtDAO=Doctrine::getTable("THhTrabajada");
                    $hht=$hhtDAO->find($hhtrabajadas);
                   // echo $hhtrabajadas;
                   // echo "----entro a modificar";
                   // exit;
                    
                } catch (Doctrine_Exception $e) {
                    
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                    exit();
                    
                }
                
            }
                        
            $hht->c_fechaini_mes=date('Y-m-d', strtotime($c_fechainicio));
            $hht->c_fechafin_mes=date('Y-m-d', strtotime($c_fechafin));            
            $hht->c_valor=$valor;

            
            try {
                
                $hht->save(); 
                
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                exit();
            }                
                
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
            $mensaje['ir_a'] = "localidad/detalles/$start/$localidad";
            $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');

            //$this->load->library("auditoria");

            if($hhtrabajadas=="") {
                $mensaje['mensaje_exito'] = "Registro insertado satisfactoriamente";
                    //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Agregar Grupo", "TGrupo", $grupo1->c_grupo);
            }else {
                $mensaje['mensaje_exito'] = "Registro modificado satisfactoriamente";
                // $this->auditoria->crearauditoria($this->usuarioRegistrado, "Modificar Grupo", "TGrupo", $grupo1->c_grupo);
            }


            $this->contenido.= $this->load->view("mensajes/mensaje_exitos", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
        }
    }
    
    
    
    function modificarhhtrabajadas($start,$localidad,$starthht,$id) {
        
        try {
            $hhtDAO=Doctrine::getTable("THhTrabajada");
            $hht=$hhtDAO->find($id);
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
            return;
        }

            $info["fechainicio"]=date('d-m-Y', strtotime($hht->c_fechaini_mes));
            $info["fechafin"]=date('d-m-Y', strtotime($hht->c_fechafin_mes));
            $info["valor"]=$hht->c_valor;
            
            $info["hhtrabajadas"]=$id;
            $info["localidad"]=$localidad;
            $info["start"]=$start;
            $info["starthht"]=$starthht;
            
            $this->contenido.= $this->load->view("localidades/horastrabajadas_formulario", $info,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
        
    }
    
    
    
    function eliminarhhtrabajadas($start,$localidad,$starthht,$id){
        
        $hhtDAO=Doctrine::getTable("THhTrabajada");
        $hht=$hhtDAO->find($id);

                try {
                    $hht->delete();
                } catch (Doctrine_Exception $e ) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->errorMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                    return;
                }
                    
        $this->detalles($start,$localidad,$starthht);           
    }  
        
    
    
    function buscarTrabajadores() {
        
    	$trabajadores=Doctrine_Query::create()
                //->select("t.cpk_cedula, t.c_nombre, t.c_apellido")
                ->from("TTrabajador t, t.TAntecedenteLaborale a")
                //->where("t.cpk_cedula=?",$cedula)
                ->where("a.c_estado=?","A")
                //->whereIn("a.cfkn_localidad", $this->localidades_usuario)
                ->whereIn("a.cfkn_localidad", $this->localidades_usuario)
                ->addWhere("a.c_confurca=?",1)
                ->addWhere("a.c_trabajo_actual=?",1)
                ->orderBy("t.c_nombre asc")                
                ->execute();          
      
        //return $a = Doctrine :: getTable("TTrabajador")->findAll();
                /*foreach($trabajadores as $var) {                
                  echo $var->cpk_cedula;
                } */       
        return $trabajadores;
        

    }         
    

    
/* no se ha utilizado acomodar */
      	function _verificarLocalidad($grupo)
	{

        //verificando en la tabla suscripcion
            $usuarioDAO=Doctrine::getTable("TGrupo");
            $group=Doctrine_Query::create()
               ->from("TGrupo u")
               ->where("u.c_nombre_grupo=?",$grupo)
               ->execute()->getFirst();
            //-----

            // para saber si la consulta trajo registros - se tiene que restar 1 por el getfirst() que siempre trae 1
            $tamano = (sizeof($group) - 1);
            if ($tamano > 0){
                return false;
            }else{
                return true;
            }
        }
    
    
}

?>
