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
class Cargo extends Controller{
    //put your code here

    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $control; // nro del menu
    var $contenido;
    var $aplicacion;

    public function __construct() {
        parent::__construct();
        
	$this->contenido = "";
        $this->control = 2;
        $this->load->library("plantilla");
        $this->load->library('form_validation');                
        $this->lang->load('es','es');
        
        /* tomar el usuario de la sesion */
	if ($this->session->userdata('usuario')) {
            $this->usuario = unserialize($this->session->userdata('usuario'));
        }
         
        $titulo['titulo_form'] = "Cargos";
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
        
        $cargos=Doctrine_Query::create()
            ->from("TCargo c")
            ->orderBy("c.c_nombre asc")
            ->limit($this->limit)
            ->offset($start)
            ->execute();
        
        $links=array(
            "agregar"=>"cargo/agregar/".$start,
            "eliminar"=>"cargo/eliminar/".$start,
            "modificar"=>"cargo/modificar/".$start,
            "detalles"=>"cargo/detalles/".$start,
            "publicar"=>"cargo/cambiar_estado/".$start
        );

        $this->load->library('pagination');
        $config['base_url'] = site_url("cargo/listar/");
        $config['total_rows'] = sizeof(Doctrine::getTable("TCargo")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 2;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        try {
            $this->contenido.= $this->admingenerator->generaradmin($cargos, "cpk_cargo",
                array("c_nombre", "c_descripcion"), "Listado de Cargos", $links, "c_activo", array("Nombre","Descripcion"), "h3", true);
           
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        
        $this->session->unset_userdata('departamentosasociados');
        $this->session->unset_userdata('departamentosnoasociados');

        $this->contenido.=$this->pagination->create_links();
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        
    }


    function agregar($start=0) {

        try {
            $departamentosnoasociados=unserialize($this->session->userdata("departamentosnoasociados"));
            //$gruposnoasociados=NULL;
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

            $info["nombre"]="";
            $info["descripcion"]="";
            $info["c_activo"]=1;
            $info["cargo"]="";
            $info["start"]=$start;

            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            return;
        }
 
        $this->contenido.= $this->load->view("cargos/cargo_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
    }

   
    function guardar() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("nombre", "Nombre", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("descripcion", "Descripcion", "required|alfa_numerico_no_comillas");
        $c_nombre=$this->input->post("nombre");
        $c_descripcion=$this->input->post("descripcion");
        $c_activo=$this->input->post("c_activo");
        $cargo=$this->input->post("cargo");
        
        $departamentoselect=$this->input->post("departamentoselect");
        $departamentonoselect=$this->input->post("departamentonoselect");
        
        if($this->form_validation->run()) {
            if($cargo=="") {
                $cargo1=new TCargo();
            }else {
                try {
                    $cargoDAO=Doctrine::getTable("TCargo");
                    $cargo1=$cargoDAO->findOneByCpk_cargo($cargo);
                } catch (Doctrine_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                    exit();
                }

                if($cargo1->TCargoDepartamento != null && sizeOf($cargo1->TCargoDepartamento) > 0) {
                    foreach($cargo1->TCargoDepartamento as $item) {
                        $item->delete();
                    }
                }
                                

            }
            $cargo1->c_nombre=$c_nombre;
            $cargo1->c_descripcion=$c_descripcion;
            $cargo1->c_activo=($c_activo == "" ? false : true);
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();
            
            try {
                $cargo1->save();
                
                
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                exit();
            }
            
                //Cargando departamentos seleccionados
                if($departamentoselect != null && sizeOf($departamentoselect) > 0) {
                    $departamentoDAO=Doctrine::getTable("TDepartamento");
                    foreach($departamentoselect as $value) {
                        $depto=$departamentoDAO->find($value);
                        $cargodepto=new TCargoDepartamento();
                        $cargodepto->TCargo=$cargo1;
                        $cargodepto->TDepartamento=$depto;
                        try {
                            $cargodepto->save();
                        } catch (Doctrine_Exception $e) {
                            $conn->rollback();
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "Los departamentos no pudieron se borrados"."<br>".$e->getMessage();
                            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                            return;
                        }
                    }
                }

                $conn->commit();
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "cargo/listar/".$start;
                $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');

                //$this->load->library("auditoria");

                if($cargo=="") {
                    $mensaje['mensaje_exito'] = "Registro insertado satisfactoriamente";
                    //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Agregar Grupo", "TGrupo", $grupo1->c_grupo);
                }else {
                    $mensaje['mensaje_exito'] = "Registro modificado satisfactoriamente";
                // $this->auditoria->crearauditoria($this->usuarioRegistrado, "Modificar Grupo", "TGrupo", $grupo1->c_grupo);
                }


                $this->session->unset_userdata('departamentosasociados');
                $this->session->unset_userdata('departamentosnoasociados');
                
                $this->contenido.= $this->load->view("mensajes/mensaje_exitos", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);



        }else {
            
            if($departamentoselect != null){
                $this->session->set_userdata("departamentosasociados",serialize($departamentoselect));
            }
            if($departamentonoselect != null){
                $this->session->set_userdata("departamentosnoasociados",serialize($departamentonoselect));
            }

            $this->agregar();
                
        }
 
    }

    
    function eliminar($start=0,$id) {
        
        $AntLab = new TAntecedenteLaborale();
        if ($AntLab->existe_cargo_asociado($id)){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "El cargo ya esta asociado a un trabajador, no se puede eliminar!.";
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                return;
        }else{

            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();
            
            $cargoDAO=Doctrine::getTable("TCargo");
            $cargo=$cargoDAO->find($id);
                
            try {
                $cargo->delete();
                
                //registrando auditoria
                    //$this->load->library("auditoria");
                    //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Eliminar Funciones", "TFuncion", $cpk_funcion);
                
            } catch (Doctrine_Exception $e ) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->getMessage();
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
                return;
            }
            
        }
        $this->listar();            
    }

    
    function modificar($start=0,$c_cargo) {
        
        try {
            $cargoDAO=Doctrine::getTable("TCargo");
            $cargo=$cargoDAO->find($c_cargo);
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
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
                foreach ($cargo->departamentos as $d) {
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
                $info["departamentoselect"]=$cargo->departamentos->toArray();
            }              

            
            $info["nombre"]=$cargo->c_nombre;
            $info["descripcion"]=$cargo->c_descripcion;
            $info["c_activo"]=$cargo->c_activo;
            $info["cargo"]=$c_cargo;
            $this->contenido.= $this->load->view("cargos/cargo_formulario", $info,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        
    }

    
    function detalles($start,$id) {
        try {
            $cargoDAO=Doctrine::getTable("TCargo");
            $cargo=$cargoDAO->find($id);
            $informacion["cargo"]=$cargo;
            $informacion["start"]=$start;   
            $this->contenido.= $this->load->view("cargos/detalle_cargo", $informacion,true);            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
    }

        
    function cambiar_estado($start,$id, $estado) {
        try {
            $cargoDAO = Doctrine::getTable("TCargo");
            $cargo = $cargoDAO->find($id);

            $cargo->c_activo = "";
            $cargo->c_activo = $estado;
            $cargo->save();
/*
            //registrando auditoria
            $this->load->library("auditoria");
            $this->auditoria->crearauditoria($this->usuarioRegistrado, "Activar/Desactivar Grupo", "TGrupo", $id);
*/
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "No se pudo cambiar el estado del cargo."."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(3), true);
        }
        
            $this->listar($start);

    }
    
    
/* no se ha utilizado acomodar */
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
    
    
}

?>
