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
    var $sqlanterior; //Auditoria - para guardar el sql anterior generado antes de la accion.
    var $sqlactual; //Auditoria - para guardar el sql actual generado al ejecutar la accion.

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
        
        $this->load->library("auditoria");        
        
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
            //"agregar"=>"cargo/agregar/".$start,
            //"eliminar"=>"cargo/eliminar/".$start,
            "modificar"=>"cargo/modificar/".$start,
            "detalles"=>"cargo/detalles/".$start,
            "publicar"=>"cargo/cambiar_estado/".$start
        );

        $this->load->library('pagination');
        $config['base_url'] = site_url("cargo/listar/");
        $config['total_rows'] = sizeof(Doctrine::getTable("TCargo")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        //$config['uri_segment'] = 9;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        try {
            $this->contenido.= $this->admingenerator->generaradmin($cargos, "cpk_cargo",
                array("c_nombre", "c_descripcion"), "Listado de Cargos", $links, "c_activo", array("Nombre","Descripcion"), "h3", true);
           
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
 /*       
        $this->session->unset_userdata('departamentosasociados');
        $this->session->unset_userdata('departamentosnoasociados');
*/
        
        $this->contenido.=$this->pagination->create_links();
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
        
    }


    function agregar($start=0) {

        try {
/*            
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
*/
            
                $competenciascond=Doctrine_Query::create()
                    ->from("TCompetencium c")
                    ->where("c.cfkn_tipo_competencia=?",2)
                    ->addWhere("c.c_activo=?",1)
                    ->orderBy("c.c_nombre_competencia asc")
                    ->execute();            
                $info["competenciasconductuales"] = $competenciascond->toArray();
                $info["competenciaconductualselect"] = "";
                
                $competenciastec=Doctrine_Query::create()
                    ->from("TCompetencium c")
                    ->where("c.cfkn_tipo_competencia=?",1)
                    ->addWhere("c.c_activo=?",1)
                    ->orderBy("c.c_nombre_competencia asc")
                    ->execute();            
                $info["competenciastecnicas"] = $competenciastec->toArray();
                $info["competenciatecnicaselect"] = "";
                
            $nivel_dominio = Doctrine::getTable("TNivelDominio")->findAll();
            $info["nivel_dominio"] = $nivel_dominio;
            /*$nivel_dominio2 = Doctrine::getTable("TNivelDominio")->findAll();
            $info["nivel_dominio2"] = $nivel_dominio2;
            $nivel_dominio3 = Doctrine::getTable("TNivelDominio")->findAll();
            $info["nivel_dominio3"] = $nivel_dominio3;
            $nivel_domini04 = Doctrine::getTable("TNivelDominio")->findAll();
            $info["nivel_dominio4"] = $nivel_dominio4;
            $nivel_dominio5 = Doctrine::getTable("TNivelDominio")->findAll();
            $info["nivel_dominio5"] = $nivel_dominio5;
            $nivel_dominio6 = Doctrine::getTable("TNivelDominio")->findAll();
            $info["nivel_dominio6"] = $nivel_dominio6;
            $nivel_dominio7 = Doctrine::getTable("TNivelDominio")->findAll();
            $info["nivel_dominio7"] = $nivel_dominio7;
            $nivel_dominio8 = Doctrine::getTable("TNivelDominio")->findAll();
            $info["nivel_dominio8"] = $nivel_dominio8;
            $nivel_dominio9 = Doctrine::getTable("TNivelDominio")->findAll();
            $info["nivel_dominio9"] = $nivel_dominio9;
            $nivel_dominio10 = Doctrine::getTable("TNivelDominio")->findAll();
            $info["nivel_dominio10"] = $nivel_dominio10;*/
            
            
            $info["nombre"]="";
            $info["descripcion"]="";
            $info["c_activo"]=1;
            $info["cargo"]="";
            $info["accion"] = "Agregar";
            $info["start"]=$start;

            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            return;
        }
 
        $this->contenido.= $this->load->view("cargos/cargo_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
    }

   
    function guardar() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("nombre", "Nombre", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("descripcion", "Descripcion", "required|alfa_numerico_no_comillas");
        
        $this->form_validation->set_rules('competenciaconductual',"Competencias Conductuales", 'required');
        //$this->form_validation->set_rules('competenciatecnica',"Competencias Tecnicas", 'required');
        
        
        $c_nombre=$this->input->post("nombre");
        $c_descripcion=$this->input->post("descripcion");
        $c_activo=$this->input->post("c_activo");
        
        $cargo=$this->input->post("cargo");       
        $accion=$this->input->post("accion");
        $start=$this->input->post("start");

        $competenciasconductuales= $this->input->post("competenciaconductual");
        $competenciastecnicas= $this->input->post("competenciatecnica");
        
        
/*        $departamentoselect=$this->input->post("departamentoselect");
        $departamentonoselect=$this->input->post("departamentonoselect");
*/
        
        if($this->form_validation->run()) {
            
                
            if($cargo=="") {
                $cargo1=new TCargo();
                $this->sqlanterior = NULL;
            }else {

                try {
                    $cargoDAO=Doctrine::getTable("TCargo");
                    $cargo1=$cargoDAO->findOneByCpk_cargo($cargo);
                    $this->sqlanterior = $cargo1->exportTo('yml');
                } catch (Doctrine_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->errorMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                    exit();
                }
                
                
                /*
                if($cargo1->TCargoDepartamento != null && sizeOf($cargo1->TCargoDepartamento) > 0) {
                    foreach($cargo1->TCargoDepartamento as $item) {
                        $item->delete();
                    }
                }
                */

                if($cargo1->TCargoCompetencium != null && sizeOf($cargo1->TCargoCompetencium) > 0) {
                    foreach($cargo1->TCargoCompetencium as $item) {
                        $item->delete();
                        $auditoria = $this->auditoria->crearauditoria($this->control, 6, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_cargo_competencia", $item->cpk_cargo_competencia, "cpk_cargo_competencia", $item->exportTo('yml'), NULL);                            
                        if ($auditoria != ""){
                            $conn->rollback();
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_cargo_competencia Id_Nro = $item->cpk_cargo_competencia, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                            return;
                        }                  
                    }
                }
                
            }

            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();
            
            $cargo1->c_nombre=$c_nombre;
            $cargo1->c_descripcion=$c_descripcion;
            $cargo1->c_activo=($c_activo == "" ? false : true);
            
            try {
                $cargo1->save();
                $this->sqlactual = $cargo1->exportTo('yml');
                $auditoria = $this->auditoria->crearauditoria($this->control, 6, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", "t_cargo", $cargo1->cpk_cargo, "cpk_cargo", $this->sqlanterior, $this->sqlactual);                            
                if ($auditoria != ""){
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_cargo Id_Nro = $cargo1->cpk_cargo, no se registro."."<br>".$auditoria;
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                    return;
                }                  
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "El cargo no se registro.<br>".$e->errorMessage();
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                exit();
            }
            
                   
            
            /*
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
                            $mensaje['mensaje_error'] = "Los departamentos no pudieron se borrados"."<br>".$e->errorMessage();
                            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                            return;
                        }
                    }
                }
                */

                $i = 0;
                $competenciaDAO=Doctrine::getTable("TCompetencium");
                $niveldominioDAO=Doctrine::getTable("TNivelDominio");
                foreach($competenciasconductuales as $var) {
                        //echo $var;
                        //$i++;
                        //echo " - valor: ".$this->input->post("nivel_dominio".$i)."<br>";
                        $cargocompDAO = new TCargoCompetencium();  
                        $crg = $cargo1->obtener_cargo_x_nombre($c_nombre);
                        $cargocompDAO->TCargo = $crg;
                        $comp=$competenciaDAO->find($var);
                        $cargocompDAO->TCompetencium = $comp;
                        $nd = $this->input->post("nivel_dominio_cc".$comp->cpk_competencia);
                        $niveldominio=$niveldominioDAO->find($nd);
                        $cargocompDAO->TNivelDominio=$niveldominio;

                        try {
                            $cargocompDAO->save(); 
                            $auditoria = $this->auditoria->crearauditoria($this->control, 6, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_cargo_competencia", $cargocompDAO->cpk_cargo_competencia, "cpk_cargo_competencia", NULL, $cargocompDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                $conn->rollback();
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_cargo_competencia Id_Nro = $cargocompDAO->cpk_cargo_competencia, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                                return;
                            }                  
                        } catch (Doctrine_Exception $e) {
                                $conn->rollback();
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "Las competencias no se cargaron."."<br>".$e->errorMessage();
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                                return;
                        }                    
                        
                }
                
                

                $i = 0;
                foreach($competenciastecnicas as $var) {
                        //echo $var;
                        //$i++;
                        //echo " - valor: ".$this->input->post("nivel_dominio".$i)."<br>";
                        $cargocompDAO = new TCargoCompetencium();  
                        $crg = $cargo1->obtener_cargo_x_nombre($c_nombre);
                        $cargocompDAO->TCargo = $crg;
                        $comp=$competenciaDAO->find($var);
                        $cargocompDAO->TCompetencium = $comp;
                        $nd = $this->input->post("nivel_dominio_ct".$comp->cpk_competencia);
                        $niveldominio=$niveldominioDAO->find($nd);
                        $cargocompDAO->TNivelDominio=$niveldominio;

                        try {
                            $cargocompDAO->save(); 
                            //$this->auditoria->crearauditoria($this->control, 6, $this->id_aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_cargo_competencia", $cargocompDAO->cpk_cargo_competencia, "cpk_cargo_competencia", NULL, $cargocompDAO->exportTo('yml'));                            
                            $auditoria = $this->auditoria->crearauditoria($this->control, 6, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_cargo_competencia", $cargocompDAO->cpk_cargo_competencia, "cpk_cargo_competencia", NULL, $cargocompDAO->exportTo('yml'));                            
                            if ($auditoria != ""){
                                $conn->rollback();
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_cargo_competencia Id_Nro = $cargocompDAO->cpk_cargo_competencia, no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                                return;
                            }                  
                        } catch (Doctrine_Exception $e) {
                                $conn->rollback();
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "Las competencias no se cargaron."."<br>".$e->errorMessage();
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
                                return;
                        }                    
                        
                }

            
                
                
                $conn->commit();
                
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
                $mensaje['ir_a'] = "cargo/listar/".$start;
                $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');

                if($cargo==null) {
                    $mensaje['mensaje_exito'] = "Registro insertado satisfactoriamente";
                    //$this->auditoria->crearauditoria($this->control, 6, $this->id_aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_cargo", $cargo1->cpk_cargo, "cpk_cargo", NULL, $sqlactual);
                }else {
                    $mensaje['mensaje_exito'] = "Registro modificado satisfactoriamente";
                    //$this->auditoria->crearauditoria($this->control, 6, $this->id_aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_cargo", $cargo1->cpk_cargo, "cpk_cargo", $sqlanterior, $sqlactual);
                }


/*                $this->session->unset_userdata('departamentosasociados');
                $this->session->unset_userdata('departamentosnoasociados');
  */              
                $this->contenido.= $this->load->view("mensajes/mensaje_exitos", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);



        }else {
  /*          
            if($departamentoselect != null){
                $this->session->set_userdata("departamentosasociados",serialize($departamentoselect));
            }
            if($departamentonoselect != null){
                $this->session->set_userdata("departamentosnoasociados",serialize($departamentonoselect));
            }
*/
            
            if($cargo==null) {
                $this->agregar();
            }else {
                $this->modificar($start,$cargo);
            }
                
        }
 
    }

    
    function eliminar($start=0,$id) {
        
        $AntLab = new TAntecedenteLaborale();
        if ($AntLab->existe_cargo_asociado($id)){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "El cargo ya esta asociado a un trabajador, no se puede eliminar!.";
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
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
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->errorMessage();
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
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
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
            exit();
        }

                /*
                if($cargo->TCargoCompetencium != null && sizeOf($cargo->TCargoCompetencium) > 0) {
                    foreach($cargo->TCargoCompetencium as $item) {
                        $item->delete();
                        //$this->auditoria->crearauditoria($this->control, 6, $this->id_aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_cargo_competencia", $item->cpk_cargo_competencia, "cpk_cargo_competencia", $item->exportTo('yml'), NULL);                            
                    }
                }
        
                $competencias=Doctrine_Query::create()
                    ->from("TCompetencium c")
                    ->where("c.c_activo=?",1)
                    ->orderBy("c.c_nombre_competencia asc")
                    ->execute();            
                $info["competencias"] = $competencias->toArray();
                $info["competenciaselect"] = "";*/
                
        
                $info["competenciasconductuales"] = $this->buscarTodasCompetenciasConductuales();
                //$info["competenciaconductualselect"] = $this->buscarCompetenciasConductuales_x_Cargo($c_cargo);
                $tcc = new TCargoCompetencium();
                $existencc = $tcc->existen_competencias_conductuales($c_cargo);
                if($existencc) {
                //if($cargo->TCargoCompetencium != null && sizeOf($cargo->TCargoCompetencium) > 0) {
                    $info["competenciaconductualselect"] = $this->buscarCompetenciasConductuales_x_Cargo($c_cargo);
                }else{
                    $info["competenciaconductualselect"] = $this->buscarTodasCompetenciasConductuales();                    
                }           
                
                
                $info["competenciastecnicas"] = $this->buscarTodasCompetenciasTecnicas();
                $info["competenciatecnicaselect"] = $this->buscarCompetenciasTecnicas_x_Cargo($c_cargo);
                
        
                /*
                $competenciascond=Doctrine_Query::create()
                    ->from("TCompetencium c")
                    ->where("c.cfkn_tipo_competencia=?",2)
                    ->addWhere("c.c_activo=?",1)
                    ->orderBy("c.c_nombre_competencia asc")
                    ->execute();            
                $info["competenciasconductuales"] = $competenciascond->toArray();
                $info["competenciaconductualselect"] = "";
                
                
                $competenciastec=Doctrine_Query::create()
                    ->from("TCompetencium c")
                    ->where("c.cfkn_tipo_competencia=?",1)
                    ->addWhere("c.c_activo=?",1)
                    ->orderBy("c.c_nombre_competencia asc")
                    ->execute();            
                $info["competenciastecnicas"] = $competenciastec->toArray();
                $info["competenciatecnicaselect"] = "";
                */
                
            $nivel_dominio = Doctrine::getTable("TNivelDominio")->findAll();
            $info["nivel_dominio"] = $nivel_dominio;
                
        
        /*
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

            */
        
        
            $info["nombre"]=$cargo->c_nombre;
            $info["descripcion"]=$cargo->c_descripcion;
            $info["c_activo"]=$cargo->c_activo;
            //$info["cargo"]=$c_cargo;
            $info["cargo"]=$cargo;
            $info["accion"] = "Modificar";
            
            $info["existencc"] = $existencc;
            
            $this->contenido.= $this->load->view("cargos/cargo_formulario", $info,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
        
    }

    
    function buscarTodasCompetenciasConductuales(){
                
                $competenciascond=Doctrine_Query::create()
                    ->from("TCompetencium c")
                    ->where("c.cfkn_tipo_competencia=?",2)
                    ->addWhere("c.c_activo=?",1)
                    ->orderBy("c.c_nombre_competencia asc")
                    ->execute();    
                return $competenciascond;                   
    }
    
    function buscarCompetenciasConductuales_x_Cargo($id_cargo) {
        
       $compcond=Doctrine_Query::create()
                ->from("TCargoCompetencium cc")
                ->where("cc.cfkn_cargo=?",$id_cargo)
                ->addWhere("cc.TCompetencium.cfkn_tipo_competencia=?",2)
                ->execute();
                               
        return $cc = $compcond;        

    } 
    
    function buscarTodasCompetenciasTecnicas(){
                
                $competenciastec=Doctrine_Query::create()
                    ->from("TCompetencium c")
                    ->where("c.cfkn_tipo_competencia=?",1)
                    ->addWhere("c.c_activo=?",1)
                    ->orderBy("c.c_nombre_competencia asc")
                    ->execute();    
                return $competenciastec;                   
    }    
    
    function buscarCompetenciasTecnicas_x_Cargo($id_cargo) {
        
       $comptec=Doctrine_Query::create()
                ->from("TCargoCompetencium cc")
                ->where("cc.cfkn_cargo=?",$id_cargo)
                ->addWhere("cc.TCompetencium.cfkn_tipo_competencia=?",1)
                ->execute();
                               
        return $ct = $comptec;        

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
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
    }

        
    function cambiar_estado($start,$id, $estado) {
        try {
            $cargoDAO = Doctrine::getTable("TCargo");
            $cargo = $cargoDAO->find($id);
            $this->sqlanterior = $cargo->exportTo('yml');

            $cargo->c_activo = "";
            $cargo->c_activo = $estado;
            $cargo->save();
            $this->sqlactual = $cargo->exportTo('yml');
            
            //$this->auditoria->crearauditoria($this->control, 6, $this->id_aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_cargo", $cargo->cpk_cargo, "cpk_cargo", $sqlanterior, $sqlactual);
            
/*
            //registrando auditoria
            $this->load->library("auditoria");
            $this->auditoria->crearauditoria($this->usuarioRegistrado, "Activar/Desactivar Grupo", "TGrupo", $id);
*/
            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = "No se pudo cambiar el estado del cargo."."<br>".$e->errorMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(6), true);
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
