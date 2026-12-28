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

class Funcion extends Controller{
    //put your code here

    var $usuario; // para saber el usuario lgueado y a que localidades tiene acceso 
    var $localidades_usuario = array();    
    var $params; // variable para obtener la clase de la tabla parametros de configuracion
    var $limit; // parametro - nro de registros para mostrar los listados
    var $link; // parametro - nro de links para la paginacion
    var $control; // nro del menu
    var $contenido;   
    var $aplicacion;
    

    function Funcion() {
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
    
        $titulo['titulo_form'] = "Funciones";
	$this->contenido = $this->load->view("titulo_basic_form", $titulo, true);

        /* Para el id de la aplicacion */        
        $this->aplicacion = $this->session->userdata('aplicacion');  
        
        $this->params = new TParametroConfiguracion();
        $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
        $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");        
        
        $this->load->library("auditoria");        
        
    }

    function index() {
        $this->listar();
    }

    function listar($start=0) {
        
        //si hay una busqueda en el listado:
        $busqueda=$this->input->post("busqueda");
        //tomo el valor del nombre de la funcion buscada
        $buscar=trim($this->input->post("funcion"));

        //$funciones1 = Doctrine::getTable("TFuncion")->obtener_todas_funciones($this->aplicacion);
        
        if($busqueda == 1){
            if($buscar == NULL){
                $q = Doctrine_Query::create();
                $q->from("TFuncion f");
                //$q->whereIn("f.cpk_funcion",$funciones1);
                $q->orderBy("f.c_nombre_funcion asc, f.cfkn_menu asc, f.c_orden asc");
                $total = $q->execute()->count();
                $q->limit($this->limit)->offset($start);
                $funciones = $q->execute();
                //$total=sizeof(Doctrine::getTable("TFuncion")->findAll());
            }else{
                    $q = Doctrine_Query::create();
                    $q->from("TFuncion f");
                    $q->where("c_nombre_funcion like :name or c_descripcion_funcion like :name or c_url_funcion like :name",array(':name' => '%'.$buscar.'%'));
                    //$q->whereIn("f.cpk_funcion",$funciones1);
                    $q->orderBy("f.c_nombre_funcion asc, f.cfkn_menu asc, f.c_orden asc");
                    $total = $q->execute()->count();
                    $q->limit($this->limit)->offset($start);
                    $funciones = $q->execute();
                    /*$total=sizeof(Doctrine_Query::create()
                        ->from("TFuncion f")
                        ->whereIn("f.cpk_funcion",$funciones1)
                        ->where("c_nombre_funcion like :name or c_descripcion_funcion like :name or c_url_funcion like :name",array(':name' => '%'.$buscar.'%'))
                        ->orderBy("f.c_nombre_funcion asc")
                        ->execute()
                    );*/
            }
           // $this->session->set_userdata("buscar",$buscar);
        }else{
            //if($this->session->userdata("buscar") == NULL){
            //if(NULL == NULL){
            
                $q = Doctrine_Query::create();
                $q->from("TFuncion f");
                //$q->whereIn("f.cpk_funcion",$funciones1);
                $q->orderBy("f.c_nombre_funcion asc, f.cfkn_menu asc, f.c_orden asc");
                $total = $q->execute()->count();
                $q->limit($this->limit)->offset($start);
                $funciones = $q->execute();                
                //$total=sizeof(Doctrine::getTable("TFuncion")->findAll());
                
            /*}else{
                    //$buscar=$this->session->userdata("buscar");
                    //$buscar=$this->session->userdata("buscar");
                    $funciones=Doctrine_Query::create()
                    ->from("TFuncion f")
                    ->where("c_nombre_funcion like :name or c_descripcion_funcion like :name or c_url_funcion like :name",array(':name' => '%'.$buscar.'%'))
                    ->orderBy("f.c_nombre_funcion asc")
                    ->limit($this->limit)
                    ->offset($start)
                    ->execute();
                    $total=sizeof(Doctrine_Query::create()
                        ->from("TFuncion f")
                        ->where("c_nombre_funcion like :name or c_descripcion_funcion like :name or c_url_funcion like :name",array(':name' => '%'.$buscar.'%'))
                        ->orderBy("f.c_nombre_funcion asc")
                        ->execute()
                    );

            }*/
        }
        $info["funcion"]=$buscar;
        $this->contenido.= $this->load->view("seguridad/consulta_Funcion", $info,true);

        $links=array(
            "agregar"=>"funcion/agregar/".$start,
            "eliminar"=>"funcion/eliminar/".$start,
            "modificar"=>"funcion/modificar/".$start,
            "detalles"=>"funcion/detalles/".$start,
            "publicar"=>"funcion/cambiar_estado/".$start
        );
        
        $this->load->library('pagination');
        $config['base_url'] = site_url("funcion/listar/");
        $config['total_rows'] = $total;
        $config['per_page'] = $this->limit;
        $config['num_links'] = $this->link;
        $config['uri_segment'] = 3;
        $config['first_link'] = $this->lang->line("primero");
        $config['last_link'] = $this->lang->line("ultimo");

        $this->pagination->initialize($config);
        
        try {
            $this->contenido.= $this->admingenerator->generaradmin($funciones, "cpk_funcion",
                array("c_nombre_funcion", "c_descripcion_funcion","cfkn_menu","c_orden","c_protegida"), "Listado de Funciones", $links, "c_activo", array("Funcion","Descripcion","Menu","Orden","Protegido"), "h3", true);

        } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        
        $this->session->unset_userdata('gruposasociados');
        $this->session->unset_userdata('gruposnoasociados');
        
        $this->contenido.=$this->pagination->create_links();
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(7), true);
    }


    function agregar($start=0) {

        try {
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
                $grupos=Doctrine_Query::create()
                    ->from("TGrupo g")
                    ->where("g.c_activo=?",1)
                    //->whereIn("g.cpk_grupo",$grupos1)
                    ->orderBy("g.c_nombre_grupo asc")
                    ->execute();

                $info["grupos"]=$grupos->toArray();
            }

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
                $info["gruposelect"]=array();
            }
            

            $info["menus"]=Doctrine_Query::create()
                        ->from("TMenu m")
                        ->where("m.c_activo=?",1)
                        //->addWhere("m.cfkn_aplicacion=?",$this->aplicacion)
                        ->orderBy("m.c_nombre_menu asc")
                        ->execute();
            
            //$funciones1 = Doctrine::getTable("TFuncion")->obtener_funciones($this->aplicacion);
            $info["funciones_select"]=Doctrine_Query::create()
                        ->from("TFuncion f")
                        ->where("f.c_activo=?",1)
                        //->whereIn("f.cpk_funcion",$funciones1)
                        ->orderBy("f.c_nombre_funcion asc")
                        ->execute();

            $info["cpk_funcion"]=0;
            $info["c_nombre_funcion"]="";
            $info["c_descripcion_funcion"]="";
            $info["c_url_funcion"]="";
            $info["c_activo"]=1;
            $info["c_funcion_padre"]=0;
            $info["cfkn_menu"]=0;
            $info["c_orden"]=0;
            $info["c_protegida"]=0;
            $info["start"]=$start;            

        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            return;
        }
        
        $this->contenido.= $this->load->view("seguridad/funcion_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
    }

    
    function guardar() {

        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        $this->form_validation->set_rules("c_nombre_funcion", "Funcion", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("c_descripcion_funcion", "Descripcion", "required|alfa_numerico_no_comillas");
        $this->form_validation->set_rules("c_url_funcion", "Url", "required|alfa_numerico_no_comillas");
        //$this->form_validation->set_rules("c_grupo", "Grupo", "required");
        //$this->form_validation->set_rules("c_activo", "Activo", "required");
        
        $gruposelect=$this->input->post("gruposelect");
        $gruponoselect=$this->input->post("gruponoselect");
        $c_nombre_funcion=$this->input->post("c_nombre_funcion");
        $c_descripcion_funcion=$this->input->post("c_descripcion_funcion");
        $c_url_funcion=$this->input->post("c_url_funcion");
        $id_funcion=$this->input->post("cpk_funcion");
        $c_protegida=$this->input->post("c_protegida")?1:0;
        $c_menu=$this->input->post("c_menu");
        $c_orden=$this->input->post("c_orden");
        $c_funcion_padre=$this->input->post("c_funcion_padre");
        $c_activo=$this->input->post("c_activo")?1:0;
        $start=$this->input->post("start");
        
        if($this->form_validation->run()) {
            
            if($id_funcion==0) {
                $funcion=new TFuncion();
                $sqlanterior = NULL;
            }else {
                try {
                    $funcionDAO=Doctrine::getTable("TFuncion");
                    $funcion=$funcionDAO->find($id_funcion);
                    $sqlanterior = $funcion->exportTo('yml');
                } catch (Doctrine_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion')."<br>".$e->getMessage();
                    $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                    exit();
                }

            }

            if($funcion->TGrupoFuncion != null && sizeOf($funcion->TGrupoFuncion) > 0) {
                    foreach($funcion->TGrupoFuncion as $item) {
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

            $funcion->c_nombre_funcion=$c_nombre_funcion;
            $funcion->c_descripcion_funcion=$c_descripcion_funcion;
            $funcion->c_url_funcion=utf8_decode($c_url_funcion);
            //$funcion->c_grupo=$c_grupo;
            $funcion->c_activo=$c_activo;
            $funcion->c_protegida=$c_protegida;
            if($c_menu > 0){
                $funcion->cfkn_menu=$c_menu;
            }else{
                $funcion->cfkn_menu=NULL;
            }
            if($c_orden > 0){
                $funcion->c_orden=$c_orden;
            }else{
                $funcion->c_orden=NULL;
            }

            if($c_funcion_padre > 0){
                $funcion->c_funcion_padre=$c_funcion_padre;
            }else{
                $funcion->c_funcion_padre=NULL;
            }

            $funcion->c_activo=$c_activo;
            
            
            $conn =  Doctrine_Manager::connection();
            $conn->beginTransaction();
            
            try {
               $funcion->save();
               
               $sqlactual = $funcion->exportTo('yml');
               $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR", "t_funcion", $funcion->cpk_funcion, "cpk_funcion", $sqlanterior, $sqlactual);                            
               if ($auditoria != ""){
                   $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                   $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_funcion Id_Nro = $funcion->cpk_funcion, no se registro."."<br>".$auditoria;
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

            if($gruposelect != null && sizeOf($gruposelect) > 0) {
                $gruposDAO=Doctrine::getTable("TGrupo");
                foreach($gruposelect as $value) {
                    $grupo=$gruposDAO->find($value);
                    $grupofuncion=new TGrupoFuncion();
                    $grupofuncion->TGrupo=$grupo;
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
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true).$e->getMessage();
                        return;
                    }
                }
            }
            
            $conn->commit();
            
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_exito');
            $mensaje['ir_a'] = "funcion/listar/".$start;
            $mensaje['mensaje_enlace'] = $this->lang->line('aceptar');
            
            //registrando auditoria
            //$this->load->library("auditoria");
            if($id_funcion==0) {
                $mensaje['mensaje_exito'] = "Registro insertado satisfactoriamente";
                    //$this->auditoria->crearauditoria($this->usuarioRegistrado, "Agregar Grupo", "TGrupo", $grupo1->c_grupo);
            }else {
                $mensaje['mensaje_exito'] = "Registro modificado satisfactoriamente";
                // $this->auditoria->crearauditoria($this->usuarioRegistrado, "Modificar Grupo", "TGrupo", $grupo1->c_grupo);                
            }
            
            $this->session->unset_userdata('gruposasociados');
            $this->session->unset_userdata('gruposnoasociados');
            
            $this->contenido.= $this->load->view("mensajes/mensaje_exitos", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);

            
        }else {
            
            if($gruposelect != null){
                $this->session->set_userdata("gruposasociados",serialize($gruposelect));
            }
            if($gruponoselect == null){
                $this->session->set_userdata("gruposnoasociados",serialize($gruponoselect));
            }

            if($id_funcion == 0){
                $this->agregar($start);
            }else{
                $this->modificar($start,$id_funcion);
            }
        }
    }


    function eliminar($start=0,$id_funcion) {
        
        $grupo = new TGrupoFuncion();
        if ($grupo->existe_grupo_asociado($id_funcion)){
                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = "la funcion esta asociada a un grupo, no se puede eliminar!.";
                $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
                return;
        }else{

            $funcionDAO=Doctrine::getTable("TFuncion");
            $funcion=$funcionDAO->find($id_funcion);
                
            try {
                $funcion->delete();
                
                $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "ELIMINAR", "t_funcion", $funcion->cpk_funcion, "cpk_funcion", $funcion->exportTo('yml'), NULL);                            
                if ($auditoria != ""){
                                $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                $mensaje['mensaje_error'] = "La Auditoria ELIMINAR en t_funcion Id_Nro = $funcion->cpk_funcion no se registro."."<br>".$auditoria;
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
        
        $this->listar();            
    }    
    
    

    function modificar($start=0,$id_funcion) {
        
      try {
        $funcionDAO=Doctrine::getTable("TFuncion");
        $funcion=$funcionDAO->find($id_funcion);
      } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
            exit();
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
                $grupos_select=array();
                foreach ($funcion->grupos as $grp) {
                    $grupos_select[] = $grp->cpk_grupo;
                }
                
                //$grupos1 = Doctrine::getTable("TGrupo")->obtener_grupos($this->aplicacion);
                $grupos_dif=Doctrine_Query::create()
                    ->from("TGrupo g")
                    ->where("g.c_activo=?",1)
                    //->whereIn("g.cpk_grupo",$grupos1)
                    ->whereNotIn("g.cpk_grupo", $grupos_select)
                    ->execute();
                $info["grupos"]=$grupos_dif;
            }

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
                $info["gruposelect"]=$funcion->grupos->toArray();
            }

        
        $info["menus"]=Doctrine_Query::create()
                    ->from("TMenu m")
                    ->where("m.c_activo=?",1)
                    //->addWhere("m.cfkn_aplicacion=?",$this->aplicacion)
                    ->orderBy("m.c_nombre_menu asc")
                    ->execute();
        
        //$funciones1 = Doctrine::getTable("TFuncion")->obtener_funciones($this->aplicacion);
        $info["funciones_select"]=Doctrine_Query::create()
                    ->from("TFuncion f")
                    ->where("f.c_activo=?",1)
                    //->whereIn("f.cpk_funcion",$funciones1)
                    ->orderBy("f.c_nombre_funcion asc")
                    ->execute();

        $info["c_nombre_funcion"]=$funcion->c_nombre_funcion;
        $info["c_descripcion_funcion"]=$funcion->c_descripcion_funcion;
        $info["c_url_funcion"]= utf8_encode($funcion->c_url_funcion);
        $info["c_activo"]=$funcion->c_activo;
        $info["cpk_funcion"]=$funcion->cpk_funcion;
        $info["c_funcion_padre"]=$funcion->c_funcion_padre;
        $info["c_menu"]=$funcion->cfkn_menu;
        $info["c_orden"]=$funcion->c_orden;
        $info["c_protegida"]=$funcion->c_protegida;
        $info["start"]=$start;

        $this->contenido.= $this->load->view("seguridad/funcion_formulario", $info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);

    }

    function detalles($start,$id_funcion) {
        try {
            $funcionDAO=Doctrine::getTable("TFuncion");
            $funcion=$funcionDAO->find($id_funcion);
            $funcion_padre=$funcionDAO->find($funcion->c_funcion_padre);
            $informacion["funcion"]=$funcion;
            if($funcion_padre){
                $informacion["funcionPadre"]=$funcion_padre->c_nombre_funcion;
            }else{
                $informacion["funcionPadre"]="";
            }
            $informacion["start"]=$start;
            $this->contenido.= $this->load->view("seguridad/detalle_funcion", $informacion,true);
        } catch (Doctrine_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(2), true);
    }

    
    function cambiar_estado($start,$id, $estado) {

        try {
            $funcionDAO = Doctrine::getTable("TFuncion");
            $funcion = $funcionDAO->find($id);
            $sqlanterior = $funcion->exportTo('yml');
            $funcion->c_activo = "";
            $funcion->c_activo = $estado;
            $funcion->save();

            $sqlactual = $funcion->exportTo('yml');
            $auditoria = $this->auditoria->crearauditoria($this->control, 2, $this->aplicacion, $this->usuario->cpk_usuario, "MODIFICAR", "t_funcion", $funcion->cpk_funcion, "cpk_funcion", $sqlanterior, $sqlactual);                            
            if ($auditoria != ""){
               $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
               $mensaje['mensaje_error'] = "La Auditoria MODIFICAR en t_funcion Id_Nro = $funcion->cpk_funcion, no se registro."."<br>".$auditoria;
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
    
    
/* no se ha utilizado acomodar */
      	function _verificarFuncion($nombre)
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
