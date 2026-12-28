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
class Usuario extends Controller{
    //put your code here

    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $control; // nro del menu
    var $contenido;
    var $aplicacion;

    function Usuario() {
        parent::Controller();
        
	$this->contenido = "";
        $this->control = 2;
        $this->load->library("plantilla");
        $this->load->library('form_validation');                
        $this->lang->load('es','es');
        
        /* tomar el usuario de la sesion */
	if ($this->session->userdata('usuario')) {
            $this->usuario = unserialize($this->session->userdata('usuario'));
           /* $dir_localidades= array();
            foreach ($this->usuario->localidades as $item) {
                $dir_localidades[]=$item->cpk_localidad;
            }
            $this->localidades_usuario = $dir_localidades;  */ 
        }
         
        $titulo['titulo_form'] = "Usuarios";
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

    //function listar($start=0,$b_c_correo=0,$b_c_usuario=0,$b_c_grupo=0,$busqueda=0) {
    function listar($start=0,$b_c_cedula=0,$b_c_usuario=0,$b_c_grupo=0,$busqueda=0) {
 
         $q=Doctrine_Query::create();
         $q->from("TUsuario u, u.aplicaciones a");
         //$q->where("u.cfkn_aplicacion=?",$this->aplicacion);
         //$q->addWhere("u.c_activo=?",1);
         $q->orderBy("u.c_activo desc,u.c_usuario asc");
         //$q->orderBy("u.c_activo desc, u.cfkn_aplicacion asc, u.c_usuario asc");
         $q->limit($this->limit);
         $q->offset($start);
         $usuarios = $q->execute();
         //$total=sizeof(Doctrine::getTable("TUsuario")->findAll());
           
        $this->load->library('pagination');
        $config['base_url'] = site_url("usuario/listar/");
        $config['total_rows'] = sizeof(Doctrine::getTable("TUsuario")->findAll());
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
         

        $informacion=array(
            "usuarios"=>$usuarios,
            "start"=>$start
        );

        
        $this->contenido = $this->contenido . $this->load->view("seguridad/listar_usuarios",$informacion,true);
        $this->contenido = $this->contenido . $this->pagination->create_links();           
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7),true);

    }
    
    
    function agregar($start=0) {

        try {
            
            /* asignando los grupos */
            
            $gruposnoasociados=unserialize($this->session->userdata("gruposnoasociados"));
            //$gruposnoasociados=NULL;
            if($gruposnoasociados != null && sizeOf($gruposnoasociados) > 0) {
                $gruposinterfaz=array();
                $grupoDAO=Doctrine::getTable("TGrupo");
                foreach($gruposnoasociados as $value) {
                    $grupo=$grupoDAO->find($value);
                    $gruposinterfaz[] = $grupo;
                }
                $info["grupos"]=$gruposinterfaz;
                //$info["grupo1"]="grupo1";
            }else{
                
                //$grupos1 = Doctrine::getTable("TGrupo")->obtener_grupos($this->aplicacion);
                $grupos=Doctrine_Query::create()
                    ->from("TGrupo g")
                    ->orderBy("g.c_nombre_grupo asc")
                    ->where("g.c_activo=?",1)
                    //->whereIn("g.cpk_grupo",$grupos1)
                    ->execute();
                
                $info["grupos"]=$grupos->toArray();
                //$info["grupo2"]="grupo2";
            }

            $gruposasociados=unserialize($this->session->userdata("gruposasociados"));
            //$gruposasociados=NULL;
            if($gruposasociados != null && sizeOf($gruposasociados) > 0) {
                $gruposinterfaz=array();
                $grupoDAO=Doctrine::getTable("TGrupo");
                foreach($gruposasociados as $value) {
                    $grupo=$grupoDAO->find($value);
                    $gruposinterfaz[] = $grupo;
                }
                $info["gruposelect"]=$gruposinterfaz;
            }else{
                $info["gruposelect"]=array();
            }
            
            
            
            /* asignando los proyectos */
            
            $proyectosnoasociados=unserialize($this->session->userdata("proyectosnoasociados"));
            //$gruposnoasociados=NULL;
            if($proyectosnoasociados != null && sizeOf($proyectosnoasociados) > 0) {
                $proyectosinterfaz=array();
                $proyectoDAO=Doctrine::getTable("TLocalidad");
                foreach($proyectosnoasociados as $value) {
                    $proyecto=$proyectoDAO->find($value);
                    $proyectosinterfaz[] = $proyecto;
                }
                $info["proyectos"]=$proyectosinterfaz;
                //$info["grupo1"]="grupo1";
            }else{
                $proyectos=Doctrine_Query::create()
                    ->from("TLocalidad l")
                    ->where("l.c_activo=?",1)
                    //->whereIn("l.cpk_localidad", $this->localidades_usuario)
                    ->orderBy("l.c_nombre  asc")
                    ->execute();

                $info["proyectos"]=$proyectos->toArray();
                //$info["grupo2"]="grupo2";
            }

            $proyectosasociados=unserialize($this->session->userdata("proyectosasociados"));
            //$gruposasociados=NULL;
            if($proyectosasociados != null && sizeOf($proyectosasociados) > 0) {
                $proyectosinterfaz=array();
                $proyectoDAO=Doctrine::getTable("TLocalidad");
                foreach($proyectosasociados as $value) {
                    $proyecto=$proyectoDAO->find($value);
                    $proyectosinterfaz[] = $proyecto;
                }
                $info["proyectoselect"]=$proyectosinterfaz;
            }else{
                $info["proyectoselect"]=array();
            }            
            
            
        //$aplicaciones1=array();
        //$aplicaciones1[] = $usuario->cfkn_aplicacion;
        
        $aplicacionesnoasociadas=unserialize($this->session->userdata("aplicacionesnoasociadas"));
        if($aplicacionesnoasociadas != null && sizeOf($aplicacionesnoasociadas) > 0) {
            $aplicacionesinterfaz=array();
            $aplicacionDAO=Doctrine::getTable("TAplicacion");
            foreach($aplicacionesnoasociadas as $value) {
                $aplicacion=$aplicacionDAO->find($value);
                $aplicacionesinterfaz[] = $aplicacion;
            }
            $info["aplicaciones"]=$aplicacionesinterfaz;
        }else{
            /*$proyectos1=array();
            foreach ($usuario->localidades as $loc) {
                //$grupos1[] = $grp->c_grupo;
                $proyectos1[] = $loc->cpk_localidad;
            }*/
            
            $aplicacionesDif=Doctrine_Query::create()
                    ->from("TAplicacion a")
                    ->where("a.c_activo=?",1)
                    //->whereNotIn("a.cpk_aplicacion",$aplicaciones1)
                    ->execute();
            $info["aplicaciones"] = $aplicacionesDif->toArray();
        }          
            
        
        /* asignando proyectos */
        $aplicacionesasociadas=unserialize($this->session->userdata("aplicacionesasociadas"));
        if($aplicacionesasociadas != null && sizeOf($aplicacionesasociadas) > 0) {
            $aplicacionesinterfaz=array();
            $aplicacionDAO=Doctrine::getTable("TLocalidad");
            foreach($aplicacionesasociadas as $value) {
                $aplicacion=$aplicacionDAO->find($value);
                $aplicacionesinterfaz[] = $aplicacion;
            }
            $info["aplicacionselect"]=$aplicacionesinterfaz;
        }else{
            //$info["proyectoselect"]=$usuario->localidades->toArray();
            $info["aplicacionselect"]=$aplicaciones1;
        }


            

        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            return;
        }
 
        /*
                $grupos=Doctrine_Query::create()
                    ->from("TGrupo g")
                    ->orderBy("g.c_nombre_grupo asc")
                    ->where("g.c_activo=?",1)
                    ->execute();
*/

                /*$trabajadores=Doctrine_Query::create()
                    ->from("TTrabajador t")
                    ->orderBy("t.c_nombre asc")
                    ->where("t.c_estado=?","A")
                    ->execute();

                $info["trabajadores"]=$trabajadores;    */    

        $info["nombre"]="";
        //$info["cedula"]="";
        $info["c_clave"]="123";
        $info["c_clave_conf"]="123";
        $info["c_activo"]=1;
        $info["id"]=0;
        $info["start"]=$start;
        $info["accion"]="Agregar";

        $this->contenido.= $this->load->view("seguridad/usuario_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
    }

    
    function guardar() {

        $max_clave=$this->params->obtener_param($this->aplicacion,"MaxClave");        
        
        $start=$this->input->post("start");
        $id=$this->input->post("id");
        $accion=$this->input->post("accion");

        $nombre=$this->input->post("nombre_usuario");
        $c_clave=$this->input->post("c_clave");
        $c_activo=$this->input->post("c_activo")?1:0;
        $gruposelect=$this->input->post("gruposelect");
        $gruponoselect=$this->input->post("gruponoselect");
        $proyectoselect=$this->input->post("proyectoselect");
        $proyectonoselect=$this->input->post("proyectonoselect");
        $aplicacionselect=$this->input->post("aplicacionselect");
        $aplicacionnoselect=$this->input->post("aplicacionnoselect");
        
        
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        if ($accion == "Agregar"){
            $this->form_validation->set_rules("nombre_usuario", "Usuario", "required|alfa_numerico_no_comillas|callback__verificarUsuarioRegistrado");            
            //validando usuario ya registrado
            $this->form_validation->set_message('_verificarUsuarioRegistrado', "El usuario esta registrado.");            
            
            $this->form_validation->set_rules("c_clave", "Clave", "required|alfa_numerico_no_comillas|max_length[$max_clave]");
            $this->form_validation->set_rules("c_clave_conf", "Confirmar Clave", "required|alfa_numerico_no_comillas|matches[c_clave]|max_length[$max_clave]");            

        }
        
        if ($accion == "Modificar"){
                $this->form_validation->set_rules("c_clave", "Clave", "alfa_numerico_no_comillas|max_length[$max_clave]");
                $this->form_validation->set_rules("c_clave_conf", "Confirmar Clave", "alfa_numerico_no_comillas|matches[c_clave]|max_length[$max_clave]");                            
        }
        
        $this->form_validation->set_rules("gruposelect[]", "Grupos Asociados", "required");
        $this->form_validation->set_rules("proyectoselect[]", "Proyectos Asociados", "required");
        $this->form_validation->set_rules("aplicacionselect[]", "Aplicaciones Asociadas", "required");
        
        $this->form_validation->set_rules("id", "id");
        $this->form_validation->set_rules("start", "start");
        $this->form_validation->set_rules("accion", "accion");
        
        
        if($this->form_validation->run()) {
            
            if($accion == "Agregar") {
                $usuario=new TUsuario();
                $sqlanterior = NULL;
            }else {
                try {
                    $usuarioDAO=Doctrine::getTable("TUsuario");
                    $usuario=$usuarioDAO->find($id);
                    $sqlanterior = $usuario->exportTo('yml');
                } catch (Doctrine_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                    exit();
                }

            }            
            
            if($usuario->TGrupoUsuario != null && sizeOf($usuario->TGrupoUsuario) > 0) {
                foreach($usuario->TGrupoUsuario as $item_grupo) {
                    $item_grupo->delete();
                    $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_grupo_usuario", $item_grupo->cfkn_grupo, "cfkn_grupo and cfkn_usuario", $item_grupo->exportTo('yml'), NULL);                            
                    if ($auditoria != ""){
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_grupo_usuario Id_Nro = $item_grupo->cfkn_grupo, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                            return;
                    }                  
                }
            }

            if($usuario->TUsuarioLocalidad != null && sizeOf($usuario->TUsuarioLocalidad) > 0) {
                foreach($usuario->TUsuarioLocalidad as $item_proyecto) {
                    $item_proyecto->delete();
                    $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_usuario_localidad", $item_proyecto->cfkn_localidad, "cfkn_usuario and cfkn_localidad", $item_proyecto->exportTo('yml'), NULL);                            
                    if ($auditoria != ""){
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_usuario_localidad Id_Nro = $item_proyecto->cfkn_localidad, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                            return;
                    }                  
                }
            }
                      
/*            
            if($aplicacionselect != null && sizeOf($aplicacionselect) > 0) {
                $gruposDAO=Doctrine::getTable("TAplicacion");
                foreach($aplicacionselect as $value) {
                    $grupo=$gruposDAO->find($value);
                    $usuario->cfkn_aplicacion=$grupo->cpk_aplicacion;
                }
            }
                    
*/            
            if($usuario->TAplicacionUsuario != null && sizeOf($usuario->TAplicacionUsuario) > 0) {
                foreach($usuario->TAplicacionUsuario as $aplicacion) {
                    $aplicacion->delete();
                    $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_aplicacion_usuario", $aplicacion->cfkn_aplicacion, "cfkn_usuario and cfkn_aplicacion", $aplicacion->exportTo('yml'), NULL);                            
                    if ($auditoria != ""){
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_aplicacion_usuario Id_Nro = $aplicacion->cfkn_aplicacion, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                            return;
                    }                  
                }
            }
            
            //$usuario->cfkn_aplicacion = $this->aplicacion;
            $usuario->c_usuario=$nombre;
            //cuando modifican puede venir la clave en blanco y se deja la misma
            if ($c_clave != ""){ 
                $usuario->c_clave=md5($c_clave);
            }
            
            $usuario->c_activo=$c_activo;
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();  
            
            try {
               $usuario->save();
               $sqlactual = $usuario->exportTo('yml');
               $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_usuario", $usuario->cpk_usuario, "cpk_usuario", $sqlanterior, $sqlactual);                            
               if ($auditoria != ""){
                   $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                   $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_usuario Id_Nro = $usuario->cpk_usuario, no se registro."."<br>".$auditoria;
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
          

            //Cargando grupos seleccionados

            //$listgrupos=$this->input->post("gruposelect");

            if($gruposelect != null && sizeOf($gruposelect) > 0) {
                $gruposDAO=Doctrine::getTable("TGrupo");
                foreach($gruposelect as $value) {
                    $grupo=$gruposDAO->find($value);
                    //echo $grupo->cpk_grupo;
                    $grupousuario=new TGrupoUsuario();
                    $grupousuario->TGrupo=$grupo;
                    $grupousuario->TUsuario=$usuario;
                    try {
                        $grupousuario->save();
                        
                        $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_grupo_usuario", $grupousuario->cfkn_grupo, "cfkn_grupo and cfkn_usuario", NULL, $grupousuario->exportTo('yml'));                            
                        if ($auditoria != ""){
                            $conn->rollback();
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_grupo_usuario Id_Nro = $grupousuario->cfkn_grupo, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                            return;
                        }                  
                        
                    } catch (Doctrine_Exception $e) {
                        $conn->rollback();
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->getMessage();
                        $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true).$e->getMessage();
                        return;
                    }
                }
            }
            

            //Cargando proyectos seleccionados

            if($proyectoselect != null && sizeOf($proyectoselect) > 0) {
                $proyectosDAO=Doctrine::getTable("TLocalidad");
                foreach($proyectoselect as $value) {
                    $proyecto=$proyectosDAO->find($value);
                    //echo $grupo->cpk_grupo;
                    $usuariolocalidad=new TUsuarioLocalidad();
                    $usuariolocalidad->TLocalidad=$proyecto;
                    $usuariolocalidad->TUsuario=$usuario;
                    try {
                        $usuariolocalidad->save();
                        
                        $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_usuario_localidad", $usuariolocalidad->cfkn_usuario, "cfkn_usuario and cfkn_localidad", NULL, $usuariolocalidad->exportTo('yml'));                            
                        if ($auditoria != ""){
                            $conn->rollback();
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_usuario_localidad Id_Nro = $usuariolocalidad->cfkn_usuario, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                            return;
                        }                  
                        
                    } catch (Doctrine_Exception $e) {
                        $conn->rollback();
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->getMessage();
                        $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true).$e->getMessage();
                        return;
                    }
                }
            }

            
            //Cargando aplicaciones seleccionados

            if($aplicacionselect != null && sizeOf($aplicacionselect) > 0) {
                $aplicacionesDAO=Doctrine::getTable("TAplicacion");
                foreach($aplicacionselect as $value) {
                    $aplicacion=$aplicacionesDAO->find($value);
                    //echo $grupo->cpk_grupo;
                    $aplicacionusuario=new TAplicacionUsuario();
                    $aplicacionusuario->TAplicacion=$aplicacion;
                    $aplicacionusuario->TUsuario=$usuario;
                    try {
                        $aplicacionusuario->save();
                        
                        $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_aplicacion_usuario", $aplicacionusuario->cfkn_aplicacion, "cfkn_usuario and cfkn_aplicacion", NULL, $aplicacionusuario->exportTo('yml'));                            
                        if ($auditoria != ""){
                            $conn->rollback();
                            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                            $mensaje['mensaje_error'] = "La Auditoria REGISTRAR en t_aplicacion_usuario Id_Nro = $aplicacionusuario->cfkn_aplicacion, no se registro."."<br>".$auditoria;
                            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                            return;
                        }                  
                        
                    } catch (Doctrine_Exception $e) {
                        $conn->rollback();
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_no_borrar')."<br>".$e->getMessage();
                        $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true).$e->getMessage();
                        return;
                    }
                }
            }
            
            
            /*
            //registrando auditoria
            $this->load->library("auditoria");
            if($cpk_funcion == 0){
                $this->auditoria->crearauditoria($this->usuarioRegistrado, "Agregar Funcion", "TFuncion", $funcion->cpk_funcion);
            }else{
                $this->auditoria->crearauditoria($this->usuarioRegistrado, "Modificar Funcion", "TFuncion", $funcion->cpk_funcion);
            }
*/
          
            $conn->commit();
            
            $this->session->unset_userdata('gruposasociados');
            $this->session->unset_userdata('gruposnoasociados');
            $this->session->unset_userdata('proyectosasociados');
            $this->session->unset_userdata('proyectosnoasociados');
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
            $mensaje['ir_a'] = "usuario/listar/".$start;
            $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');
            if($id==0) {
                $mensaje['mensaje_exito'] = "Registro insertado satisfactoriamente";
            }else {
                $mensaje['mensaje_exito'] = "Registro modificado satisfactoriamente";
            }
            $this->contenido.= $this->load->view("mensajes/mensaje_exitos", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);

        }else {
            if($gruposelect != null){
                //echo "entro1->".$gruposelect[0];
                $this->session->set_userdata("gruposasociados",serialize($gruposelect));
            }
            if($gruponoselect == null){
                //echo "-entro2->".$gruponoselect[0];
                $this->session->set_userdata("gruposnoasociados",serialize($gruponoselect));
            }

            
            if($proyectoselect != null){
                //echo "entro1->".$gruposelect[0];
                $this->session->set_userdata("proyectosasociados",serialize($proyectoselect));
            }
            if($proyectonoselect == null){
                //echo "-entro2->".$gruponoselect[0];
                $this->session->set_userdata("proyectosnoasociados",serialize($proyectonoselect));
            }

            
            if($id == 0){
                //echo "-entro3-";
                $this->agregar($start);
            }else{
                $this->modificarUsuario($start,$id);
            }
        }
    }

    
    // funcion que verifica si este usuario ya ha sido registrado
    function _verificarUsuarioRegistrado($usuario)
    {
        //verificando en la tabla usuario
        $usu=Doctrine_Query::create()
        ->from("TUsuario  u, u.TAplicacionUsuario au")
        ->where("u.c_usuario=?",$usuario)
        ->addWhere("au.cfkn_aplicacion=?",$this->aplicacion)        
        //->addWhere("u.c_activo=?",1)
        ->execute();
        //-----

        $tamaÃ±o = $usu->count();

        if ($tamaÃ±o > 0){
            return false;
        }else{
            return true;
        }

    }        
    
    
    //function modificar($start,$c_usuario) {
    function modificarUsuario($start,$id) {
        
        
        try {
            $usuarioDAO=Doctrine::getTable("TUsuario");
            //$usuario=$usuarioDAO->find($c_usuario);
            $usuario=$usuarioDAO->find($id);
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
            exit();
        }

        /* asignando grupos */
        $gruposasociados=unserialize($this->session->userdata("gruposasociados"));
        if($gruposasociados != null && sizeOf($gruposasociados) > 0) {
            $gruposinterfaz=array();
            $grupoDAO=Doctrine::getTable("TGrupo");
            foreach($gruposasociados as $value) {
                $grupo=$grupoDAO->find($value);
                $gruposinterfaz[] = $grupo;
            }
            $info["gruposelect"]=$gruposinterfaz;
            
        }else{
            $info["gruposelect"]=$usuario->grupos->toArray();
        }


        $gruposnoasociados=unserialize($this->session->userdata("gruposnoasociados"));
        if($gruposnoasociados != null && sizeOf($gruposnoasociados) > 0) {
            
            $gruposinterfaz=array();
            
            $grupoDAO=Doctrine::getTable("TGrupo");
            foreach($gruposnoasociados as $value) {
                $grupo=$grupoDAO->find($value);
                $gruposinterfaz[] = $grupo;
            }
            $info["grupos"]=$gruposinterfaz;
            
        }else{

            //$grupos1 = Doctrine::getTable("TGrupo")->obtener_grupos($this->aplicacion);

            $grupos2=array();
            foreach ($usuario->grupos as $grp) {
                $grupos2[] = $grp->cpk_grupo;
            }
            
            $gruposDif=Doctrine_Query::create()
                    ->from("TGrupo g")
                    //->whereIn("g.cpk_grupo",$grupos1)
                    ->whereNotIn("g.cpk_grupo",$grupos2)
                    ->execute();
            $info["grupos"] = $gruposDif->toArray();
        }
        
        
        /* asignando proyectos */
        $proyectosasociados=unserialize($this->session->userdata("proyectosasociados"));
        if($proyectosasociados != null && sizeOf($proyectosasociados) > 0) {
            $proyectosinterfaz=array();
            $proyectoDAO=Doctrine::getTable("TLocalidad");
            foreach($proyectosasociados as $value) {
                $proyecto=$proyectoDAO->find($value);
                $proyectosinterfaz[] = $proyecto;
            }
            $info["proyectoselect"]=$proyectosinterfaz;
        }else{
            $info["proyectoselect"]=$usuario->localidades->toArray();
        }


        $proyectosnoasociados=unserialize($this->session->userdata("proyectosnoasociados"));
        if($proyectosnoasociados != null && sizeOf($proyectosnoasociados) > 0) {
            $proyectosinterfaz=array();
            $proyectoDAO=Doctrine::getTable("TLocalidad");
            foreach($proyectosnoasociados as $value) {
                $proyecto=$proyectoDAO->find($value);
                $proyectosinterfaz[] = $proyecto;
            }
            $info["proyectos"]=$proyectosinterfaz;
        }else{
            $proyectos1=array();
            foreach ($usuario->localidades as $loc) {
                //$grupos1[] = $grp->c_grupo;
                $proyectos1[] = $loc->cpk_localidad;
            }


            $proyectosDif=Doctrine_Query::create()
                    ->from("TLocalidad l")
                    ->where("l.c_activo=?",1)
                    ->whereNotIn("l.cpk_localidad",$proyectos1)
                    //->whereNotIn("g.c_grupo",$grupos1)
                    ->execute();
            $info["proyectos"] = $proyectosDif->toArray();
        }        
        
        /*$trabajadores=Doctrine_Query::create()
                    ->from("TTrabajador t")
                    ->orderBy("t.c_nombre asc")
                    ->where("t.c_estado=?","A")
                    ->execute();

        $info["trabajadores"]=$trabajadores;  */      

        
/*        
        $aplicaciones1=array();
        $aplicaciones1[] = $usuario->cfkn_aplicacion;
        
        // asignando proyectos 
        $aplicacionesasociadas=unserialize($this->session->userdata("aplicacionesasociadas"));
        if($aplicacionesasociadas != null && sizeOf($aplicacionesasociadas) > 0) {
            $aplicacionesinterfaz=array();
            $aplicacionDAO=Doctrine::getTable("TLocalidad");
            foreach($aplicacionesasociadas as $value) {
                $aplicacion=$aplicacionDAO->find($value);
                $aplicacionesinterfaz[] = $aplicacion;
            }
            $info["aplicacionselect"]=$aplicacionesinterfaz;
        }else{
            //$info["proyectoselect"]=$usuario->localidades->toArray();
            $info["aplicacionselect"]=$aplicaciones1;
        }

        
        $aplicacionesnoasociadas=unserialize($this->session->userdata("aplicacionesnoasociadas"));
        if($aplicacionesnoasociadas != null && sizeOf($aplicacionesnoasociadas) > 0) {
            $aplicacionesinterfaz=array();
            $aplicacionDAO=Doctrine::getTable("TAplicacion");
            foreach($aplicacionesnoasociadas as $value) {
                $aplicacion=$aplicacionDAO->find($value);
                $aplicacionesinterfaz[] = $aplicacion;
            }
            $info["aplicaciones"]=$aplicacionesinterfaz;
        }else{
            
            $aplicacionesDif=Doctrine_Query::create()
                    ->from("TAplicacion a")
                    ->where("a.c_activo=?",1)
                    ->whereNotIn("a.cpk_aplicacion",$aplicaciones1)
                    //->whereNotIn("g.c_grupo",$grupos1)
                    ->execute();
            $info["aplicaciones"] = $aplicacionesDif->toArray();
        }          
*/
        
        /* asignando proyectos */
        $aplicacionesasociadas=unserialize($this->session->userdata("aplicacionesasociadas"));
        if($aplicacionesasociadas != null && sizeOf($aplicacionesasociadas) > 0) {
            $aplicacionesinterfaz=array();
            $aplicacionDAO=Doctrine::getTable("TAplicacion");
            foreach($aplicacionesasociadas as $value) {
                $aplicacion=$aplicacionDAO->find($value);
                $aplicacionesinterfaz[] = $aplicacion;
            }
            $info["aplicacionselect"]=$aplicacionesinterfaz;
        }else{
            $info["aplicacionselect"]=$usuario->aplicaciones->toArray();
        }


        $aplicacionesnoasociadas=unserialize($this->session->userdata("$aplicacionesnoasociadas"));
        if($aplicacionesnoasociadas != null && sizeOf($aplicacionesnoasociadas) > 0) {
            $aplicacionesinterfaz=array();
            $aplicacionDAO=Doctrine::getTable("TAplicacion");
            foreach($aplicacionesnoasociadas as $value) {
                $aplicacion=$aplicacionDAO->find($value);
                $aplicacionesinterfaz[] = $aplicacion;
            }
            $info["aplicaciones"]=$aplicacionesinterfaz;
        }else{
            
            $aplicaciones1=array();
            foreach ($usuario->aplicaciones as $apli) {
                $aplicaciones1[] = $apli->cpk_aplicacion;
            }


            $aplicacionesDif=Doctrine_Query::create()
                    ->from("TAplicacion a")
                    ->where("a.c_activo=?",1)
                    ->whereNotIn("a.cpk_aplicacion",$aplicaciones1)
                    ->execute();
            $info["aplicaciones"] = $aplicacionesDif->toArray();            
        }        
        
        
        $info["nombre_usuario"]=$usuario->c_usuario;
        $info["c_clave"]="";
        $info["c_clave_conf"]="";
        $info["c_activo"]=$usuario->c_activo;
        $info["id"]=$usuario->cpk_usuario;
        $info["start"] = $start;        
        $info["accion"] = "Modificar";        
        
        
        $this->contenido.= $this->load->view("seguridad/usuario_formulario", $info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);

    }
    
    
    
    function detalleUsuario($start,$id) {
        try {
            
                /*$q=Doctrine_Query::create();
                $q->from("TUsuario u");
                $q->where("u.cpk_usuario=?",$id);
                $usuario = $q->execute()->getFirst();
                */
                $usuario = Doctrine::getTable("TUsuario")->find($id);
                $informacion["usuario"]=$usuario;
                $informacion["start"]=$start;
                $this->contenido.= $this->load->view("seguridad/detalle_usuario", $informacion,true);
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }

        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
    }
    
    
    
    function cambiar_estado($start,$id, $estado) {
        
        try {
            $usuarioDAO = Doctrine::getTable("TUsuario");
            $usuario = $usuarioDAO->find($id);
            $sqlanterior = $usuario->exportTo('yml');
            $usuario->c_activo = "";
            $usuario->c_activo = $estado;
            $usuario->save();
            
            $sqlactual = $usuario->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_usuario", $usuario->cpk_usuario, "cpk_usuario", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_usuario Id_Nro = $usuario->cpk_usuario, no se registro."."<br>".$auditoria;
               $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
               $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
               return;
            }                  
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $$this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje)."<br>".$e->getMessage();
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
        }
        
        $this->listar($start);

    }
    

    
}

?>
