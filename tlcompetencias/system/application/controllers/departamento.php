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
class Departamento extends Controller {

    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $control; // nro del menu
    var $contenido;
    var $aplicacion;
    
    function Departamento() {
        parent::Controller();

	$this->contenido = "";
        $this->control = 2;
        $this->load->library("plantilla");
        $this->load->library('form_validation');                
        $this->lang->load('es','es');
        
        /* tomar el usuario de la sesion */
	if ($this->session->userdata('usuario')) {
            $this->usuario = unserialize($this->session->userdata('usuario'));
        }

        $titulo['titulo_form'] = "Departamentos";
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
       
        $dptos=Doctrine_Query::create()
            ->from("TDepartamento d")
            ->orderBy("d.c_nombre asc")
            ->limit($this->limit)
            ->offset($start)
            ->execute();
        
        $links=array(
            "agregar"=>"departamento/agregar/".$start,
            "eliminar"=>"departamento/eliminar/".$start,
            "modificar"=>"departamento/modificar/".$start,
            "detalles"=>"departamento/detalles/".$start,
            "publicar"=>"departamento/cambiar_estado/".$start
        );

        $this->load->library('pagination');
        $config['base_url'] = site_url("departamento/listar/");
        $config['total_rows'] = sizeof(Doctrine::getTable("TDepartamento")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        //$config['uri_segment'] = 9;        
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        try {
            $this->contenido.= $this->admingenerator->generaradmin($dptos, "cpk_departamento",
                array("c_nombre", "c_descripcion"), "Listado de Departamentos", $links, "c_activo", array("Nombre","Descripcion"), "h3", true);
           
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        
        $this->session->unset_userdata('localidadesasociados');
        $this->session->unset_userdata('localidadesasociados');
        $this->session->unset_userdata('cargosasociados');
        $this->session->unset_userdata('cargosnoasociados');

        $this->contenido.=$this->pagination->create_links();
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
        
    }


    function agregar($start=0) {
        
        try {
            
            $cargosnoasociados=unserialize($this->session->userdata("cargosnoasociados"));
            if($cargosnoasociados != null && sizeOf($cargosnoasociados) > 0) {
                $cargosinterfaz=array();
                $cargoDAO=Doctrine::getTable("TCargo");
                foreach($cargosnoasociados as $value) {
                    $cargo=$cargoDAO->find($value);
                    $cargosinterfaz[] = $cargo;
                }
                $info["cargos"]=$cargosinterfaz;
            }else{

                $cargo=Doctrine_Query::create()
                ->from("TCargo c")
                ->where("c.c_activo=?",1)
                ->orderBy("c.c_nombre asc")
                ->execute();

                $info["cargos"]=$cargo->toArray();
            }

            $cargosasociados=unserialize($this->session->userdata("cargosasociados"));
            if($cargosasociados != null && sizeOf($cargosasociados) > 0) {
                $cargosinterfaz=array();
                $cargoDAO=Doctrine::getTable("TCargo");
                foreach($cargosasociados as $value) {
                    //$usuario=$cargoDAO->findOneByCpk_cargo($value);
                    $cargo=$cargoDAO->find($value);
                    $cargosinterfaz[] = $cargo;
                }
                $info["cargoselect"]=$cargosinterfaz;
            }else{
                $info["cargoselect"]=array();
            }

            
            $localidadesnoasociados=unserialize($this->session->userdata("localidadesnoasociados"));
            if($localidadesnoasociados != null && sizeOf($localidadesnoasociados) > 0) {
                $localidadesinterfaz=array();
                $localidadDAO=Doctrine::getTable("TLocalidad");
                foreach($localidadesnoasociados as $value) {
                    $localidad=$localidadDAO->find($value);
                    $localidadesinterfaz[] = $localidad;
                }
                $info["localidades"]=$localidadesinterfaz;
            }else{
                $localidad=Doctrine_Query::create()
                ->from("TLocalidad l")
                ->where("l.c_activo=?",1)
                ->orderBy("l.c_nombre asc")
                ->execute();

                $info["localidades"]=$localidad->toArray();
            }

            $localidadesasociados=unserialize($this->session->userdata("localidadesasociados"));
            if($localidadesasociados != null && sizeOf($localidadesasociados) > 0) {
                $localidadesinterfaz=array();
                $localidadDAO=Doctrine::getTable("TLocalidad");
                foreach($localidadesasociados as $value) {
                    $localidad=$localidadDAO->find($value);
                    $localidadesinterfaz[] = $localidad;
                }
                $info["localidadselect"]=$localidadesinterfaz;
            }else{
                $info["localidadselect"]=array();
            }



        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
            return;
        }
        
        $info["nombre"]="";
        $info["descripcion"]="";
        $info["c_activo"]=1;
        $info["departamento"]="";
        $info["start"]=$start;

        $this->contenido.= $this->load->view("departamentos/departamento_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
    }

    
    function guardar() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("nombre", "Nombre", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("descripcion", "Descripcion", "required|alfa_numerico_no_comillas");

        $c_nombre=$this->input->post("nombre");
        $c_descripcion=$this->input->post("descripcion");
        $c_activo=$this->input->post("c_activo");
        $departamento=$this->input->post("departamento");
        
        $cargoselect=$this->input->post("cargoselect");
        $cargonoselect=$this->input->post("cargonoselect");
        $localidadselect=$this->input->post("localidadselect");
        $localidadnoselect=$this->input->post("localidadnoselect");
        
        
        if($this->form_validation->run()) {
            if($departamento=="") {
                $depto1=new TDepartamento();
            }else {
  
                /* arreglar
                $cargo_acc=new VwReporteAccidente();
                 $count=$cargo_acc->existe_cargos_accidente($departamento, $cargonoselect)->count();
                 echo $count;
                 exit;
*/
                                
                try {
                    $deptoDAO=Doctrine::getTable("TDepartamento");
                    $depto1=$deptoDAO->findOneByCpk_departamento($departamento);
                } catch (Doctrine_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                    exit();
                }


                
                if($depto1->TCargoDepartamento != null && sizeOf($depto1->TCargoDepartamento) > 0) {
                    foreach($depto1->TCargoDepartamento as $item) {
                        $item->delete();
                    }
                }
                                
                if($depto1->TDepartamentoLocalidad != null && sizeOf($depto1->TDepartamentoLocalidad) > 0) {
                    foreach($depto1->TDepartamentoLocalidad as $item) {
                        $item->delete();
                    }
                }


            }
            $depto1->c_nombre=$c_nombre;
            $depto1->c_descripcion=$c_descripcion;
            $depto1->c_activo=($c_activo == "" ? false : true);
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();
            
            try {
                $depto1->save();
                
                //Cargando loalidades seleccionadas
                if($localidadselect != null && sizeOf($localidadselect) > 0) {
                    $localidadesDAO=Doctrine::getTable("TLocalidad");
                    foreach($localidadselect as $value) {
                        $localidad=$localidadesDAO->find($value);
                        $deptolocalidad=new TDepartamentoLocalidad();
                        $deptolocalidad->TDepartamento=$depto1;
                        $deptolocalidad->TLocalidad=$localidad;
                        try {
                            $deptolocalidad->save();
                        } catch (Doctrine_Exception $e) {
                            $conn->rollback();
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "Los Proyectos no pudieron se borrados"."<br>".$e->errorMessage();
                            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                            return;
                        }
                    }
                }

                //Cargando cargos seleccionados
                if($cargoselect != null && sizeOf($cargoselect) > 0) {
                    $cargoDAO=Doctrine::getTable("TCargo");
                    foreach($cargoselect as $value) {
                        $cargo=$cargoDAO->find($value);
                        $cargodepto=new TCargoDepartamento();
                        $cargodepto->TDepartamento=$depto1;
                        $cargodepto->TCargo=$cargo;
                        try {
                            $cargodepto->save();
                        } catch (Doctrine_Exception $e) {
                            $conn->rollback();
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "Los cargos no pudieron se borrados"."<br>".$e->errorMessage();
                            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                            return;
                        }
                    }
                }

                $conn->commit();
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "departamento/listar";
                $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');

                //$this->load->library("auditoria");

                if($departamento=="") {
                    $mensaje['mensaje_exito'] = "Registro insertado satisfactoriamente";
                    //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Agregar Grupo", "TGrupo", $grupo1->c_grupo);
                }else {
                    $mensaje['mensaje_exito'] = "Registro modificado satisfactoriamente";
                // $this->auditoria->crearauditoria($this->usuarioRegistrado, "Modificar Grupo", "TGrupo", $grupo1->c_grupo);
                }


                $this->session->unset_userdata('localidadesasociados');
                $this->session->unset_userdata('localidadesasociados');
                $this->session->unset_userdata('cargosasociados');
                $this->session->unset_userdata('cargosnoasociados');

                $this->contenido.= $this->load->view("mensajes/mensaje_exitos", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);

                
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                exit();
            }

        }else {
            if($cargoselect != null){
                $this->session->set_userdata("cargosasociados",serialize($cargoselect));
            }
            if($cargonoselect != null){
                $this->session->set_userdata("cargosnoasociados",serialize($cargonoselect));
            }
            if($localidadselect != null){
                $this->session->set_userdata("localidadesasociados",serialize($localidadselect));
            }
            if($localidadnoselect != null){
                $this->session->set_userdata("localidadesnoasociados",serialize($localidadnoselect));
            }

            $this->agregar();
        }
 
    }

    function eliminar($start=0,$id) {
        
        $existe_cargos= new TCargoDepartamento();
        
        if ($existe_cargos->existe_cargo_asociado($id)){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "El departamento ya esta asociado a un cargo, no se puede eliminar!.";
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                return;
        }else{
            $existe_localidad = new TDepartamentoLocalidad();
            
            if ($existe_localidad->existe_localidad_asociada($id)){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "El departamento ya esta asociado a una localidad, no se puede eliminar!.";
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                return;
                
            }else{

                $deptoDAO=Doctrine::getTable("TDepartamento");
                $depto=$deptoDAO->find($id);

                try {
                    $depto->delete();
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
    
    function modificar($start=0,$c_depto) {
        
        try {
            $deptoDAO=Doctrine::getTable("TDepartamento");
            $depto=$deptoDAO->find($c_depto);
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
            exit();
        }

        
            $cargosnoasociados=unserialize($this->session->userdata("cargosnoasociados"));
            //$cargoDAO = Doctrine::getTable("TCargo");
            if($cargosnoasociados != null && sizeOf($cargosnoasociados) > 0) {
                $cargosinterfaz=array();
                $cargoDAO=Doctrine::getTable("TCargo");
                foreach($cargosnoasociados as $value) {
                    $cargo=$cargoDAO->find($value);
                    $cargosinterfaz[] = $cargo;
                }
                $info["cargos"]=$cargosinterfaz;
            }else{
                
                $cargos_select=array();
                foreach ($depto->cargos as $c) {
                    $cargos_select[] = $c->cpk_cargo;
                }
                
                $cargos_dif=Doctrine_Query::create()
                    ->from("TCargo c")
                    ->whereNotIn("c.cpk_cargo", $cargos_select)
                    ->execute();
                $info["cargos"]=$cargos_dif;
            }


            $cargosasociados=unserialize($this->session->userdata("cargosasociados"));
            if($cargosasociados != null && sizeOf($cargosasociados) > 0) {
                $cargosinterfaz=array();
                $cargoDAO=Doctrine::getTable("TCargo");
                foreach($cargosasociados as $value) {
                    //$cargo=$cargoDAO->findOneByCpk_cargo($value);
                    $cargo=$cargoDAO->find($value);
                    $cargosinterfaz[] = $cargo;
                }
                $info["cargoselect"]=$cargosinterfaz;
            }else{
                $info["cargoselect"]=$depto->cargos->toArray();
            }              
             
            
            $localidadesnoasociados=unserialize($this->session->userdata("localidadesnoasociados"));
            if($localidadesnoasociados != null && sizeOf($localidadesnoasociados) > 0) {
                
                $localidadesinterfaz=array();
                $localidadDAO=Doctrine::getTable("TLocalidad");
                foreach($localidadesnoasociados as $value) {
                    $localidad=$localidadDAO->find($value);
                    $localidadesinterfaz[] = $localidad;
                }
                $info["localidades"]=$localidadesinterfaz;
                
            }else{
                

                $localidades_select=array();
                foreach ($depto->localidades as $loc) {
                    $localidades_select[] = $loc->cpk_localidad;
                }
                $localidades_dif=Doctrine_Query::create()
                    ->from("TLocalidad l")
                    //->Where("f.c_protegida=1")
                    ->where("l.c_activo=?",1)
                    //->addWhere("f.c_portal=?",1)
                    ->whereNotIn("l.cpk_localidad", $localidades_select)
                    ->orderBy("l.c_nombre asc")
                    ->execute();
                $info["localidades"]=$localidades_dif;
                
                
            }
  
            $localidadesasociados=unserialize($this->session->userdata("localidadesasociados"));
            if($localidadesasociados != null && sizeOf($localidadesasociados) > 0) {
                $localidadesinterfaz=array();
                $localidadDAO=Doctrine::getTable("TLocalidad");
                foreach($localidadesasociados as $value) {
                    $localidad=$localidadDAO->find($value);
                    $localidadesinterfaz[] = $localidad;
                }
                $info["localidadselect"]=$localidadesinterfaz;
            }else{
                $info["localidadselect"]=$depto->localidades->toArray();
            }
        

            
        $info["nombre"]=$depto->c_nombre;
        $info["descripcion"]=$depto->c_descripcion;
        $info["c_activo"]=$depto->c_activo;
        $info["departamento"]=$c_depto;
        $this->contenido.= $this->load->view("departamentos/departamento_formulario", $info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
    }

    
    function detalles($start,$id) {
        try {
            $departamentoDAO=Doctrine::getTable("TDepartamento");
            $departamento=$departamentoDAO->find($id);
            $informacion["departamento"]=$departamento;
            $informacion["start"]=$start;   
            $this->contenido.= $this->load->view("departamentos/detalle_departamento", $informacion,true);            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
    }

/* no se ha utilizado */
      	function _verificarDepartamento($grupo)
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

        
    function cambiar_estado($start,$id, $estado) {
        //$id = url_to_mail($id);
        try {
            $departamentoDAO = Doctrine::getTable("TDepartamento");
            $departamento = $departamentoDAO->find($id);

            $departamento->c_activo = "";
            $departamento->c_activo = $estado;
            $departamento->save();
/*
            //registrando auditoria
            $this->load->library("auditoria");
            $this->auditoria->crearauditoria($this->usuarioRegistrado, "Activar/Desactivar Grupo", "TGrupo", $id);
*/
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "No se pudo cambiar el estado del departamento."."<br>".$e->errorMessage();
            $$this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
        }
        
            $this->listar($start);

    }

    
}

?>
