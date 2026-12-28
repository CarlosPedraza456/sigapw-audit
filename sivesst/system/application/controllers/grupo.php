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
class Grupo extends Controller {

    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $control; // nro del menu
    var $contenido; 
    var $aplicacion;
    
    
    function Grupo() {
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
        

        $titulo['titulo_form'] = "Grupos";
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
        
        $grupos1 = Doctrine::getTable("TGrupo")->obtener_grupos($this->aplicacion);
        $grupos=Doctrine_Query::create()
            ->from("TGrupo g")
            ->where("g.c_activo=?",1)
            ->whereIn("g.cpk_grupo",$grupos1)
            ->orderBy("g.c_nombre_grupo asc")
            ->limit($this->limit)
            ->offset($start)
            ->execute();
        
        $links=array(
            "agregar"=>"grupo/agregar/".$start,
            "eliminar"=>"grupo/eliminar/".$start,
            "modificar"=>"grupo/modificar/".$start,
            "detalles"=>"grupo/detalles/".$start,
            "publicar"=>"grupo/cambiar_estado/".$start
        );

        $this->load->library('pagination');
        $config['base_url'] = site_url("grupo/listar/");
        $config['total_rows'] = sizeof(Doctrine::getTable("TGrupo")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 2;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        try {
            $this->contenido.= $this->admingenerator->generaradmin($grupos, "cpk_grupo",
                array("c_nombre_grupo", "c_descripcion"), "Listado de Grupos", $links, "c_activo", array("Nombre","Descripcion"), "h3", true);
           
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        
        $this->session->unset_userdata('usuariosasociados');
        $this->session->unset_userdata('usuariosnoasociados');
        $this->session->unset_userdata('funcionesasociados');
        $this->session->unset_userdata('funcionesnoasociados');

        $this->contenido.=$this->pagination->create_links();
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
        
    }


    function agregar($start=0) {
        
        
        try {
            
            $usuarioDAO = Doctrine::getTable("TUsuario");

            $usuariosnoasociados=unserialize($this->session->userdata("usuariosnoasociados"));
            if($usuariosnoasociados != null && sizeOf($usuariosnoasociados) > 0) {
                $usuariosinterfaz=array();
                $usuarioDAO=Doctrine::getTable("TUsuario");
                foreach($usuariosnoasociados as $value) {
                    $usuario=$usuarioDAO->find($value);
                    $usuariosinterfaz[] = $usuario;
                }
                $info["usuarios"]=$usuariosinterfaz;
            }else{

                $usuarios=Doctrine_Query::create()
                ->from("TUsuario u")
                ->where("u.c_activo=?",1)
                ->addWhere("u.cfkn_aplicacion=?",$this->aplicacion)
                ->orderBy("u.c_usuario asc")
                ->execute();

                $info["usuarios"]=$usuarios->toArray();
            }

            $usuariosasociados=unserialize($this->session->userdata("usuariosasociados"));
            if($usuariosasociados != null && sizeOf($usuariosasociados) > 0) {
                $usuariosinterfaz=array();
                $usuarioDAO=Doctrine::getTable("TUsuario");
                foreach($usuariosasociados as $value) {
                    $usuario=$usuarioDAO->findOneByCpk_usuario($value);
                    $usuariosinterfaz[] = $usuario;
                }
                $info["usuarioselect"]=$usuariosinterfaz;
            }else{
                $info["usuarioselect"]=array();
            }

            
            $funcionesnoasociados=unserialize($this->session->userdata("funcionesnoasociados"));
            if($funcionesnoasociados != null && sizeOf($funcionesnoasociados) > 0) {
                $funcionesinterfaz=array();
                $funcionDAO=Doctrine::getTable("TFuncion");
                foreach($funcionesnoasociados as $value) {
                    $funcion=$funcionDAO->find($value);
                    $funcionesinterfaz[] = $funcion;
                }
                $info["funciones"]=$funcionesinterfaz;
            }else{
                $funciones1 = Doctrine::getTable("TFuncion")->obtener_funciones($this->aplicacion);
                $funciones=Doctrine_Query::create()
                ->from("TFuncion f")
                //->where("f.c_protegida=1")
                ->whereIn("f.cpk_funcion",$funciones1)
                ->addWhere("f.c_activo=?",1)
                //->orderBy("f.c_nombre_funcion asc")
                ->orderBy("f.cfkn_menu asc, f.c_orden asc, f.c_funcion_padre asc")
                ->execute();

                $info["funciones"]=$funciones->toArray();
            }

            $funcionesasociados=unserialize($this->session->userdata("funcionesasociados"));
            if($funcionesasociados != null && sizeOf($funcionesasociados) > 0) {
                $funcionesinterfaz=array();
                $funcionDAO=Doctrine::getTable("TFuncion");
                foreach($funcionesasociados as $value) {
                    $funcion=$funcionDAO->find($value);
                    $funcionesinterfaz[] = $funcion;
                }
                $info["funcionselect"]=$funcionesinterfaz;
            }else{
                $info["funcionselect"]=array();
            }

            $info["c_grupo"]="";
            $info["c_nombre_grupo"]="";
            $info["c_activo"]=1;
            $info["id_grupo"]=0;
            //$info["accion"]="Agregar";


        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
            return;
        }
        

        $this->contenido.= $this->load->view("seguridad/grupo_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
    }

    function guardar() {
        
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        //if ($accion == "Agregar"){
            $this->form_validation->set_rules("nombre", "Nombre de Grupo", "required|alfa_numerico_no_comillas");            
            //$this->form_validation->set_rules("nombre", "Nombre de Grupo", "required|alfa_numerico_no_comillas|callback__verificarGrupoRegistrado");            
            //validando usuario ya registrado
            //$this->form_validation->set_message('_verificarGrupoRegistrado', "El grupo esta registrado.");            
        //}
        
        $this->form_validation->set_rules("descripcion", "Descripcion", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("funcionselect[]", "Funciones Asociados", "required");
        
        
        $grupo=$this->input->post("id_grupo");
        $c_nombre=$this->input->post("nombre");
        $c_descripcion=$this->input->post("descripcion");
        $c_activo=$this->input->post("c_activo");
        $usuarioselect=$this->input->post("usuarioselect");
        $usuarionoselect=$this->input->post("usuarionoselect");
        $funcionselect=$this->input->post("funcionselect");
        $funcionnoselect=$this->input->post("funcionnoselect");
        $start=$this->input->post("start");
        //$accion=$this->input->post("accion");

        if($this->form_validation->run()) {

            if($grupo==0) {
                $grupo1=new TGrupo();
                $sqlanterior = NULL;
            }else {
                try {
                    $grupoDAO=Doctrine::getTable("TGrupo");
                    $grupo1=$grupoDAO->find($grupo);
                    //$grupo1=$grupoDAO->findOneByC_nombre_grupo($grupo);
                    $sqlanterior = $grupo1->exportTo('yml');
                } catch (Doctrine_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                    exit();
                }

            }

                if($grupo1->TGrupoUsuario != null && sizeOf($grupo1->TGrupoUsuario) > 0) {
                    foreach($grupo1->TGrupoUsuario as $item) {
                        $item->delete();
                        
                        $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_grupo_usuario", $item->cfkn_grupo, "cfkn_grupo and cfkn_usuario", $item->exportTo('yml'), NULL);                            
                        if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_grupo_usuario Id_Nro = ($item->cfkn_grupo,$item->cfkn_usuario), no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                                return;
                        }                  
                        
                    }
                }
//jc
                if($grupo1->TGrupoFuncion != null && sizeOf($grupo1->TGrupoFuncion) > 0) {
                    foreach($grupo1->TGrupoFuncion as $item) {
                        $item->delete();
                        
                        $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_grupo_funcion", $item->cfkn_grupo, "cfkn_grupo and cfkn_funcion", $item->exportTo('yml'), NULL);                            
                        if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_grupo_funcion Id_Nro = ($item->cfkn_grupo,$item->cfkn_funcion), no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                                return;
                        }                  
                        
                    }
                }
                
            $grupo1->c_nombre_grupo=$c_nombre;
            $grupo1->c_descripcion=$c_descripcion;
            $grupo1->c_activo=($c_activo == "" ? false : true);
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();
            
            try {
                $grupo1->save();
                
                $sqlactual = $grupo1->exportTo('yml');
               $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_grupo", $grupo1->cpk_grupo, "cpk_grupo", $sqlanterior, $sqlactual);                            
               if ($auditoria != ""){
                   $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                   $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_grupo Id_Nro = $grupo1->cpk_grupo, no se registro."."<br>".$auditoria;
                   $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                   $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                   return;
               }                  
                
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                exit();
            }

            //Cargando funciones seleccionados
            if($funcionselect != null && sizeOf($funcionselect) > 0) {
                $funcionesDAO=Doctrine::getTable("TFuncion");
                foreach($funcionselect as $value) {
                    $funcion=$funcionesDAO->find($value);
                    $grupofuncion=new TGrupoFuncion();
                    $grupofuncion->TGrupo=$grupo1;
                    $grupofuncion->TFuncion=$funcion;
                    try {
                        $grupofuncion->save();
                        
                        $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_grupo_funcion", $grupofuncion->cfkn_grupo, "cfkn_grupo and cfkn_funcion", NULL, $grupofuncion->exportTo('yml'));                            
                        if ($auditoria != ""){
                            $conn->rollback();
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_grupo_funcion Id_Nro = ($grupofuncion->cfkn_grupo,$grupofuncion->cfkn_funcion), no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                            return;
                        }                  
                        
                    } catch (Doctrine_Exception $e) {
                        $conn->rollback();
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->getMessage();
                        $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                        return;
                    }
                }
            }

            //Cargando usuarios seleccionados
            if($usuarioselect != null && sizeOf($usuarioselect) > 0) {
                $usuariosDAO=Doctrine::getTable("TUsuario");
                foreach($usuarioselect as $value) {
                    $usuario=$usuariosDAO->find($value);
                    $grupousuario=new TGrupoUsuario();
                    $grupousuario->TGrupo=$grupo1;
                    $grupousuario->TUsuario=$usuario;
                    try {
                        $grupousuario->save();

                        $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_grupo_usuario", $grupousuario->cfkn_grupo, "cfkn_grupo and cfkn_usuario", NULL, $grupousuario->exportTo('yml'));                            
                        if ($auditoria != ""){
                            $conn->rollback();
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_grupo_usuario Id_Nro = ($grupousuario->cfkn_grupo,$grupousuario->cfkn_usuario), no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                            return;
                        }                  
                        
                    } catch (Doctrine_Exception $e) {
                        $conn->rollback();
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->getMessage();
                        $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                        return;
                    }
                }
            }

            $conn->commit();
            
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
            $mensaje['ir_a'] = "grupo/listar";
            $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');
            
            //registrando auditoria
            //$this->load->library("auditoria");
            if($grupo==0) {
                $mensaje['mensaje_exito'] = "Registro insertado satisfactoriamente";
                //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Agregar Grupo", "TGrupo", $grupo1->c_grupo);
            }else {
                $mensaje['mensaje_exito'] = "Registro modificado satisfactoriamente";
               // $this->auditoria->crearauditoria($this->usuarioRegistrado, "Modificar Grupo", "TGrupo", $grupo1->c_grupo);
            }

            //$this->session->unset_userdata('usuariosasociados');
            //$this->session->unset_userdata('usuariosnoasociados');
            $this->session->unset_userdata('funcionesasociados');
            $this->session->unset_userdata('funcionesnoasociados');
            
            $this->contenido.= $this->load->view("mensajes/mensaje_exitos", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
            
        }else {
            if($usuarioselect != null){
                $this->session->set_userdata("usuariosasociados",serialize($usuarioselect));
            }
            if($usuarionoselect != null){
                $this->session->set_userdata("usuariosnoasociados",serialize($usuarionoselect));
            }
            if($funcionselect != null){
                $this->session->set_userdata("funcionesasociados",serialize($funcionselect));
            }
            if($funcionnoselect != null){
                $this->session->set_userdata("funcionesnoasociados",serialize($funcionnoselect));
            }

            if($grupo == 0){
                $this->agregar($start);
            }else{
                $this->modificar($start,$grupo);
            }
        }
 
    }
    


    function eliminar($start=0,$c_grupo) {
        
        $existe_funcion= new TGrupoFuncion();
        
        if ($existe_funcion->existe_funcion_asociado($c_grupo)){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "El grupo esta asociado a una funcion, no se puede eliminar!.";
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                return;
        }else{
            $existe_usuario = new TGrupoUsuario();
            
            if ($existe_usuario->existe_usuario_asociado($c_grupo)){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "El grupo esta asociado a un usuario, no se puede eliminar!.";
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                return;
                
            }else{

                $grupoDAO=Doctrine::getTable("TGrupo");
                $grupo=$grupoDAO->find($c_grupo);

                try {
                    $grupo->delete();
                    
                    $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_grupo", $grupo->cpk_grupo, "cpk_grupo", $grupo->exportTo('yml'), NULL);                            
                    if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_grupo Id_Nro = $grupo->cpk_grupo no se registro."."<br>".$auditoria;
                                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                                return;
                    }                  
                    
                } catch (Doctrine_Exception $e ) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->getMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                    return;
                }

            }
        }
        $this->listar();            
           
    }    
        
    
    

    function modificar($start=0,$c_grupo) {
        
        try {
            $grupoDAO=Doctrine::getTable("TGrupo");
            $grupo=$grupoDAO->find($c_grupo);
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
            exit();
        }

        $usuariosnoasociados=unserialize($this->session->userdata("usuariosnoasociados"));
        if($usuariosnoasociados != null && sizeOf($usuariosnoasociados) > 0) {
            $usuariosinterfaz=array();
                $usuarioDAO=Doctrine::getTable("TUsuario");
                foreach($usuariosnoasociados as $value) {
                    $usuario=$usuarioDAO->findOneByCpk_usuario($value);
                    $usuariosinterfaz[] = $usuario;
                }
                $info["usuarios"]=$usuariosinterfaz;
        }else{
            $usuarios_select=array();
            foreach ($grupo->usuarios as $usr) {
                //$usuarios_select[] = $usr->c_usuario;
                $usuarios_select[] = $usr->cpk_usuario;
            }

            $usuarios_dif=Doctrine_Query::create()
                ->from("TUsuario u")
                //->where("u.TGrupoUsuario.cfkn_pais=?",$paisSession->cpk_pais)
                ->where("u.c_activo=?",1)
                ->addWhere("u.cfkn_aplicacion=?",$this->aplicacion)    
                //->whereNotIn("u.c_usuario", $usuarios_select)
                //->whereNotIn("u.cpk_usuario", $usuarios_select)
                ->whereNotIn("u.cpk_usuario", $usuarios_select)
                ->execute();


            $info["usuarios"]=$usuarios_dif;
        }

        
        
        $usuariosasociados=unserialize($this->session->userdata("usuariosasociados"));
        if($usuariosasociados != null && sizeOf($usuariosasociados) > 0) {
                $usuariosinterfaz=array();
                $usuarioDAO=Doctrine::getTable("TUsuario");
                foreach($usuariosasociados as $value) {
                    $usuario=$usuarioDAO->findOneByCpk_usuario($value);
                    $usuariosinterfaz[] = $usuario;
                }
                $info["usuarioselect"]=$usuariosinterfaz;
        }else{
                $info["usuarioselect"]=$grupo->usuarios->toArray();
        }


        $funcionesnoasociados=unserialize($this->session->userdata("funcionesnoasociados"));
        if($funcionesnoasociados != null && sizeOf($funcionesnoasociados) > 0) {
                $funcionesinterfaz=array();
                $funcionDAO=Doctrine::getTable("TFuncion");
                foreach($funcionesnoasociados as $value) {
                    $funcion=$funcionDAO->find($value);
                    $funcionesinterfaz[] = $funcion;
                }
                $info["funciones"]=$funcionesinterfaz;
        }else{

                $funciones_select=array();
                foreach ($grupo->funciones as $usr) {
                    $funciones_select[] = $usr->cpk_funcion;
                }
                
                $funciones1 = Doctrine::getTable("TFuncion")->obtener_funciones($this->aplicacion);
                $funciones_dif=Doctrine_Query::create()
                    ->from("TFuncion f")
                    ->where("f.c_activo=?",1)
                    //->Where("f.c_protegida=1")
                    ->whereNotIn("f.cpk_funcion", $funciones_select)
                    ->whereIn("f.cpk_funcion", $funciones1)
                    //->orderBy("f.c_nombre_funcion asc")
                    ->orderBy("f.cfkn_menu asc, f.c_orden asc, f.c_funcion_padre asc")
                    ->execute();
                $info["funciones"]=$funciones_dif;
        }

        $funcionesasociados=unserialize($this->session->userdata("funcionesasociados"));
        if($funcionesasociados != null && sizeOf($funcionesasociados) > 0) {
                $funcionesinterfaz=array();
                $funcionDAO=Doctrine::getTable("TFuncion");
                foreach($funcionesasociados as $value) {
                    $funcion=$funcionDAO->find($value);
                    $funcionesinterfaz[] = $funcion;
                }
                $info["funcionselect"]=$funcionesinterfaz;
         }else{
                $info["funcionselect"]=$grupo->funciones->toArray();
         }

        $info["nombre"]=$grupo->c_nombre_grupo;
        $info["descripcion"]=$grupo->c_descripcion;
        $info["c_activo"]=$grupo->c_activo;
        $info["id_grupo"]=$c_grupo;
        //$info["accion"]="Modificar";
        
        $this->contenido.= $this->load->view("seguridad/grupo_formulario", $info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
    }

    function detalles($start,$id) {
        try {
            $grupoDAO=Doctrine::getTable("TGrupo");
            $grupo=$grupoDAO->find($id);
            $informacion["grupo"]=$grupo;
            $informacion["start"]=$start;   
            $this->contenido.= $this->load->view("seguridad/detalle_grupo", $informacion,true);            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
    }



    function cambiar_estado($start,$id, $estado) {
        
        try {
            $grupoDAO = Doctrine::getTable("TGrupo");
            $grupo = $grupoDAO->find($id);
            $sqlanterior = $grupo->exportTo('yml');
            $grupo->c_activo = "";
            $grupo->c_activo = $estado;
            $grupo->save();

            $sqlactual = $grupo->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_grupo", $grupo->cpk_grupo, "cpk_grupo", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_grupo Id_Nro = $grupo->cpk_grupo, no se registro."."<br>".$auditoria;
               $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
               $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
               return;
            }                  
            
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->getMessage();
            $$this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
        }
        
        $this->listar($start);

    }

    
       
    // funcion que verifica si este grupo ya ha sido registrado
    function _verificarGrupoRegistrado($grupo)
    {
        //verificando en la tabla grupo
        $usu=Doctrine_Query::create()
        ->from("TGrupo g")
        ->where("g.c_nombre_grupo=?",$grupo)
        ->where("g.c_activo=?",1)
        ->execute();
        //-----

        $tamaÃ±o = $usu->count();

        if ($tamaÃ±o > 0){
            return false;
        }else{
            return true;
        }

    }   
    
    
}

?>
