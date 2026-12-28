<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of trabajadores
 *
 * @author yfuentes
 */
class trabajador extends Controller {
    //put your code here

	var $busqueda_admin; /* usuarios gerentes o administradores */
	var $usuario; /* para saber el usuario lgueado y a que localidades tiene acceso */
	//var $usuario_admin; /* para saber el usuario lgueado es administrador*/
        var $usuario_gerente; /* para saber el usuario logueado es gerente */
        var $usuario_coordinador; /* para saber el usuario logueado es coordinador */
        var $usuario_administrador; /* para saber el usuario logueado es administrador de todos los sistemas oriente */ 
        var $localidades_usuario = array();
        var $busqueda_sia; /* usuarios que no sean administradores o gerentes */
	var $control; /* nro plantilla */
	var $contenido; /* para mostrar las plantillas en pantalla */
	var $buscar_por; /* variable para mostrar plantilla de busqueda por opciones y sus datos */
	var $pais;
        var $params; // variable para obtener la clase de la tabla parametros de configuracion
        var $limit; // parametro - nro de registros para mostrar los listados
        var $link; // parametro - nro de links para la paginacion
        var $trabajador_session;
        var $aplicacion;
        
        //tomar datos del excel
        var $new_localidad;
        var $new_gerencia;
        var $new_departamento;
        var $new_cargo;
        var $new_trabajador;
        // hasta aqui
        
        var $consul_trab;
        var $view;
        
	function __construct() {
		parent :: Controller();
		$this->control = 2;
		$this->usuario = '0';
		$this->contenido = "";
		$this->buscar_por = "";
                $this->trabajador_session = "trabajador";
		$this->load->library('form_validation');
                $this->load->library("plantilla");
                $this->lang->load('es','es');
                
                
		$this->busqueda = array (
                    'opcion0' => 'Todos',
                    'opcion1' => 'Cedula',
                    'opcion2' => 'Nombre',
                    'opcion3' => 'Cargo',
                    'opcion4' => 'Departamento',
                    'opcion5' => 'Gerencia',
                    'opcion6' => 'Proyecto',
		);                

                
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
                
                /*$this->usuario_admin = false;
                if ($this->usuario != "0") {
                    $this->usuario_admin = $this->usuario->esAdmin();
                }*/

                $this->usuario_gerente = false;
                $this->usuario_coordinador = false;
                $this->usuario_administrador = false;
                if ($this->usuario != "0") {
                    $this->usuario_gerente = $this->usuario->esGerente();
                    $this->usuario_coordinador = $this->usuario->esCoordinador();
                    $this->usuario_administrador = $this->usuario->esAdministrador();
                }
                
                /* Para el id de la aplicacion */        
                $this->aplicacion = $this->session->userdata('aplicacion');  
                
                $this->params=new TParametroConfiguracion();
                $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
                $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");        

                $this->load->library("auditoria");     
                
                /*
                $this->consul_trab= Doctrine::getTable('TTrabajador')
                    ->createQuery('t')
                    ->innerjoin('t.TAntecedenteLaborale a')
                    //->leftJoin('p.Comments c')
                    ->orderBy('t.cpk_cedula asc');
                    $this->view = new Doctrine_View($this->consul_trab, 'vw_trabajador_antecedente');
                    $this->view->create();
*/
                    
                
	}

	function index(){
            
            //$this->buscar(1);
            $this->buscar();
	}
        
        
	//function buscar($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $departamento = '0', $localidad = '0', $start = 0) {
	function buscar($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0) {
            
            /*$admin = false;
            if ($this->usuario != "0") {
            	$admin = $this->usuario->esAdmin();
            }*/
            
           /*
            $t = $this->session->userdata('trabajador');        
            if($t!= null){
                echo "entro1";
                echo $t->cpk_cedula;                    
            }                
               */     
            
            /*
            if ($ver == 1){
                $this->buscar_por = $this->buscar_por . $this->load->view("trabajadores/buscar_por.php", array (
                    "pagina" => $start,
                    "ver" => $ver,
                    "links" => $this->links,
                    "busqueda" => $this->busqueda_admin,
                    //"admin" => $admin
		), true);
		$this->listartrabajadorestodos($ver, $buscame, $cedula, $nombre, $departamento, $localidad, $start);
            }else{
                $this->buscar_por = $this->buscar_por . $this->load->view("trabajadores/buscar_por.php", array (
                    "pagina" => $start,
                    "ver" => $ver,
                    "links" => $this->links,
                    "busqueda" => $this->busqueda_sia,
                    //"admin" => $admin
		), true);
		$this->listartrabajadores($ver, $buscame, $cedula, $nombre, $departamento, $localidad, $start);
            }
*/
            
                $this->buscar_por = $this->buscar_por . $this->load->view("trabajadores/buscar_por.php", array (
                    "pagina" => $start,
                    "ver" => $ver,
                    "links" => $this->links,
                    "busqueda" => $this->busqueda,
                    //"admin" => $admin
		), true);
		//$this->listartrabajadores($ver, $buscame, $cedula, $nombre, $departamento, $localidad, $start);
		$this->listartrabajadores($ver, $buscame, $cedula, $nombre, $cargo, $departamento, $gerencia, $localidad, $start);
            
	}
        
        //function listartrabajadores($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $departamento = '0', $localidad = '0', $start = 0) {
        function listartrabajadores($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0) {

              if(!empty($this->localidades_usuario)){
                  
/*                  
                    //Doctrine_Manager :: getInstance()->setAttribute(Doctrine :: ATTR_PORTABILITY, Doctrine :: PORTABILITY_ALL ^ Doctrine :: PORTABILITY_EXPR);

                    // aqui se esta haciendo la consulta con un JOIN para que
                    // traiga todos los registros de la tabla trabajador
                    // que tengan registros en la tabla antecendentes 
                    // y que pertenezcan a un departamento especifico.                
                    $q = Doctrine_Query :: create();
                    //$q->from("TTrabajador t, t.TAntecedenteLaborale a, a.TCargo c, c.TCargoDepartamento cd, cd.TDepartamento d, d.TGerenciumDepartamento gd");
                    //modificado 181012
                    $q->from("TTrabajador t, t.TAntecedenteLaborale a");

                    //if ($this->usuario != 0){
                    $q->whereIn("a.cfkn_localidad", $this->localidades_usuario);
                    //}

                    $q->addWhere("t.c_estado<>?","R");
                    $q->addWhere("a.c_confurca=?",1);
                    $q->addWhere("a.c_trabajo_actual=?",1);
                    $q->addWhere("a.c_estado<>?","R");


                    switch ($buscame) {
                        case 'opcion1' :
                            {
                                if ($cedula != null && $cedula != "0") {
                                    $q->addWhere("t.cpk_cedula LIKE '%$cedula%'");
                                }
                            }
                        break;
                        case 'opcion2' :
                            {
                                if ($nombre != null && $nombre != "0") {
                                    $q->addWhere("t.c_nombre LIKE '%$nombre%'");
                                }
                            }
                        break;

                        case 'opcion3' :
                            {
                                //modificado 021012
                                if ($cargo != null && $cargo != "0") {
                                    $q->addWhere("a.cfkn_cargo_confurca=?",$cargo);
                                }
                            }
                        break;                    
                        
                        case 'opcion4' :
                            {
                                //modificado 021012
                                if ($departamento != null && $departamento != "0") {
                                    $q->addWhere("a.cfkn_departamento=?",$departamento);
                                }
                            }
                        break;                    

                        case 'opcion5' :
                            {
                                if ($gerencia != null && $gerencia != "0") {
                                    //$q->addWhere("gd.cfkn_gerencia=?",$gerencia);
                                    $q->addWhere("a.cfkn_gerencia=?",$gerencia);
                                }
                            }
                        break;      

                        case 'opcion6' :
                            {
                                if ($localidad != null && $localidad != "0") {
                                    $q->addWhere("a.cfkn_localidad=?",$localidad);
                                }
                            }
                        break;

                    }


                    //echo $q->getSql();
                    $q->orderBy("t.cpk_cedula asc");
                    $trabajadores_todos = $q->execute();
                    $q->limit($this->limit)->offset($start);
                    $t_trabajadorDAO = $q->execute();                  
                  
                  
*/                  
            
                    //Doctrine_Manager :: getInstance()->setAttribute(Doctrine :: ATTR_PORTABILITY, Doctrine :: PORTABILITY_ALL ^ Doctrine :: PORTABILITY_EXPR);

                    // aqui se esta haciendo la consulta con un JOIN para que
                    // traiga todos los registros de la tabla trabajador
                    // que tengan registros en la tabla antecendentes 
                    // y que pertenezcan a un departamento especifico.                
                    $q = Doctrine_Query :: create();
                    //$q->from("TTrabajador t, t.TAntecedenteLaborale a, a.TCargo c, c.TCargoDepartamento cd, cd.TDepartamento d, d.TGerenciumDepartamento gd");
                    //modificado 181012
//                    $q->from("TTrabajador t, t.TAntecedenteLaborale a");
                   $q->from("VwTrabajadorAntecedente ta");

                    //if ($this->usuario != 0){
                    $q->whereIn("ta.id_proyecto", $this->localidades_usuario);
                    $q->addWhere("ta.c_activo=?", 1); //el proyecto este activo

                    //}

                    //$q->addWhere("ta.c_activo=?",1);
                    $q->addWhere("ta.estado_trab<>?","R");
                    $q->addWhere("ta.confurca=?",1);
                    $q->addWhere("ta.trabajo_actual=?",1);
                    $q->addWhere("ta.estado_al<>?","R");


                    switch ($buscame) {
                        case 'opcion1' :
                            {
                                if ($cedula != null && $cedula != "0") {
                                    $q->addWhere("ta.cpk_cedula LIKE '%$cedula%'");
                                }
                            }
                        break;
                        case 'opcion2' :
                            {
                                if ($nombre != null && $nombre != "0") {
                                    $q->addWhere("ta.c_nombre LIKE '%$nombre%' or ta.c_apellido LIKE '%$nombre%'");
                                }
                            }
                        break;

                        case 'opcion3' :
                            {
                                //modificado 021012
                                if ($cargo != null && $cargo != "0") {
                                    $q->addWhere("ta.id_cargo=?",$cargo);
                                }
                            }
                        break;                    
                        
                        case 'opcion4' :
                            {
                                //modificado 021012
                                if ($departamento != null && $departamento != "0") {
                                    $q->addWhere("ta.id_depto=?",$departamento);
                                }
                            }
                        break;                    

                        case 'opcion5' :
                            {
                                if ($gerencia != null && $gerencia != "0") {
                                    //$q->addWhere("gd.cfkn_gerencia=?",$gerencia);
                                    $q->addWhere("ta.id_gerencia=?",$gerencia);
                                }
                            }
                        break;      

                        case 'opcion6' :
                            {
                                if ($localidad != null && $localidad != "0") {
                                    $q->addWhere("ta.id_proyecto=?",$localidad);
                                }
                            }
                        break;

                    }

                    //echo $q->getSql();
                    $q->orderBy("ta.cpk_cedula asc");
                    $trabajadores_todos = $q->execute();
                    $q->limit($this->limit)->offset($start);
                    $t_trabajadorDAO = $q->execute();                  
                    
                    
                   /*$t_DAO = Doctrine::getTable("VwTrabajadorAntecedente");
                    $t_trabajadorDAO = $t_DAO->findAll();*/
                    
                    
               } else{
                   $trabajadores_todos =  0;
                   $t_trabajadorDAO = null;
               }
                                       
		$this->load->library('pagination');
                
                //$config['base_url'] = site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad");
                $config['base_url'] = site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad");
                $config['total_rows'] = sizeof($trabajadores_todos);
                $config['per_page'] = $this->limit;
                $config['num_links'] = $this->link;
                $config['uri_segment'] = 11;             
                $config['first_link'] = $this->lang->line("primero");
                $config['last_link'] = $this->lang->line("ultimo");
                $this->pagination->initialize($config);
                
                /*
		$this->contenido = $this->contenido . $this->load->view("trabajadores/buscar_por.php", array (
				"ver" => $ver,
				"pagina" => $start,
				"links" => $this->links,
				//"busqueda" => $this->busqueda,
				"admin" => $admin
			), true);
                 * 
                 */
                
                //$url = $ver."/".$buscame."/".$cedula."/".$nombre."/".$gerencia."/".$localidad;
                $url = $ver."/".$buscame."/".$cedula."/".$nombre."/".$cargo."/".$departamento."/".$gerencia."/".$localidad."/".$start;
                           
                /*if (!$this->usuario_gerente && !$this->usuario_coordinador && !$this->usuario_administrador){
                    $links=array(
                        //"agregar"=>"noticia/cargar_form",
                        //"eliminar"=>"noticia/eliminar",
                        //"modificar"=>"noticia/cargar_form",
                        "detalles"=>"trabajador/detalle_trabajador/".$url,
                        "seleccionar"=>"trabajador/seleccionar_trabajador/".$url
                    );      
                
                }else{*/
                    
                    $links=array(
                        "agregar"=>"trabajador/agregar/".$url,
                        //"eliminar"=>"noticia/eliminar",
                        "modificar"=>"trabajador/modificarTrabajador/".$url,
                        "detalles"=>"trabajador/detalle_trabajador/".$url,
                        "seleccionar"=>"trabajador/seleccionar_trabajador/".$url
                    );      
                    
                //}
                
                /*
		$consulta = $this->admingenerator->generaradmin($t_trabajadorDAO, "cpk_cedula", array("cpk_cedula","c_nombre","c_apellido","c_sexo","c_estado"),
                                                "Listado de Trabajadores", $links, "c_activo", array("Cedula","Nombre","Apellido","Sexo","Estatus"), "h3", true, -1, false);

		$this->contenido = $this->buscar_por . $consulta . $this->pagination->create_links();;
                
                $menu = $this->plantilla->crearmenu(1);            
                $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
                */

                $informacion=array(
                    "links"=>$links,
                    //"admin" => $this->usuario_admin,
                    //"gerente" => $this->usuario_gerente,
                    "t_trabajadoresDAO"=>$t_trabajadorDAO
                );
                
                
                //if (!$this->usuario_admin){
                   $menu = $this->plantilla->crearmenu(1);
                /*}else{
                    $menu = $this->plantilla->crearmenu(3);
                }*/

                $this->contenido = $this->contenido . $this->buscar_por;
                $this->contenido = $this->contenido . $this->load->view("trabajadores/listar_trabajadores",$informacion,true);
                $this->contenido = $this->contenido . $this->pagination->create_links();
                $this->plantilla->crearplantilla($this->control, $this->contenido, $menu, true);


/*		$admin = false;
		if ($this->usuario != null && $this->usuario != "0") {
			$admin = $this->usuario->esAdmin();
		}

		$info['admin'] = $admin;*/

		/* PREGUNTANDO SI ESTAS EN EL GESTOR */
                /*
		$this->load->library("plantilla");
		if ($this->usuario != null) {

			if ($admin) { //administrador
				$this->plantilla->crearplantilla($this->control, $this->contenido, "", true);
			} else {
				$this->plantilla->crearplantilla($this->control, $this->contenido, "");
			}
		} else {
			$this->plantilla->crearplantilla($this->control, $this->contenido, "");
		}
                */

	}
         
        
    function agregar($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start=0) {

        
        $estado_civil = array(
                'S' => 'Soltero',
                'C' => 'Casado',
                'D' => 'Divorciado',
                'V' => 'Viudo'
        ); 
        $info["estado_civil"]=$estado_civil;
        $info["select_estado_civil"]="";
        
        $grupo_sangre = array(
                'O+' => 'O+',
                'O-' => 'O-',
                'A+' => 'A+',
                'A-' => 'A-',
                'B+' => 'B+',
                'B-' => 'B-',
                'AB+' => 'AB+',
                'AB-' => 'AB-'            
        );      
        $info["grupo_sangre"]=$grupo_sangre;
        $info["select_grupo_sangre"]="";        

        $nivel_educativo=Doctrine_Query::create()
        ->from("TNivelEducativo ne")
        ->where("ne.c_activo=?",1)
        ->execute();
        $info["nivel_educativo"] = $nivel_educativo;
        $info["select_nivel_educativo"] = "";

        $info["nombre"]="";
        $info["apellido"]="";
        $info["fecha_nacimiento"]="";
        $info["lugar_nacimiento"]="";
        $info["nacionalidad"]="V";
        $info["direccion"]="";
        $info["telefono"]="";
        $info["num_hijo"]="";
        $info["correo"]="";
        $info["sexo"]="M";
        $info["dominio_mano"]="D";
        $info["profesion"]="";
        $info["trabajador"]="";
        $info["estado"]="A";
        
        $info["accion"] = "Agregar";
        $info["trabajador"] = "";
        $info["start"]=$start;
        //$info["irdetalle"]= "trabajador/agregarAntecedente/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start";
        //$info["base_url"]= site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start");
        $info["irdetalle"]= "trabajador/agregarAntecedente/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start";
        $info["base_url"]= site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start");
         
        
        $this->contenido.= $this->load->view("trabajadores/trabajador_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
    }


    
    function guardar() {
        
        
        // validar que el nombre de la localidad no sea repetido
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $name     = $_FILES['file']['name'];
        $tname    = $_FILES['file']['tmp_name'];
        
        if ($name <> ""){     
            $this->importar_excel_datos_trabajadores($name, $tname);
        }else{
            
            $accion = $this->input->post("accion");
            $detalle = $this->input->post("irdetalle");
            if ($accion == "Agregar")
                $this->form_validation->set_rules("cedula", "Cedula", "required|numeric|callback__verificarTrabajadorRegistrado");
            $this->form_validation->set_rules("nombre", "Nombre", "required|alfhanumeric");
            $this->form_validation->set_rules("apellido", "Apelido", "required|alfhanumeric");
            
            $this->form_validation->set_rules('fecha_nacimiento', "Fecha Nacimiento");
            $this->form_validation->set_rules("lugar", "Lugar de Nacimiento");
            $this->form_validation->set_rules("nacionalidad", "Nacionalidad");
            $this->form_validation->set_rules("estado_civil", "Estado Civil");
            $this->form_validation->set_rules("nivel_educativo", "Nivel Educativo");
            $this->form_validation->set_rules("direccion", "Direccion");
            $this->form_validation->set_rules("telefono", "Telefonos");
            $this->form_validation->set_rules("num_hijo", "Nro. de Hijos");
            $this->form_validation->set_rules("correo", "Correo", "valid_email");
            $this->form_validation->set_rules("grupo_sangre", "Grupo Sanguineo");
            //$this->form_validation->set_rules("edad", "Edad", "required");
            $this->form_validation->set_rules("sexo", "Sexo");
            $this->form_validation->set_rules("profesion", "Profesion");
            $this->form_validation->set_rules("dominio_mano", "Dominio de la Mano");
            $this->form_validation->set_rules("c_activo", "Activo");
            //$this->form_validation->set_message("required","El campo %s es obligatorio");

            //validando accidente ya registrado
            $this->form_validation->set_message('_verificarTrabajadorRegistrado', "El Trabajador ya se encuentra registrado.");


            //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
            $validacion = $this->form_validation->run();

            if ($validacion == false){  //si hay error en los datos

                $this->agregar();

            }else{ // si todos los datos estan correctos

                $cedula = $this->input->post("cedula");
                //creando registro nuevo registro de accidentes
                if ($accion == "Agregar"){
                    $trabajador = new TTrabajador();
                    $trabajador->cpk_cedula=$cedula;                        
                    $sqlanterior = NULL;
                }
                    //Buscado Registro de Accidente a Modificar
                //if (($accion == "Modificar") or ($accion == "Ver"))
                if ($accion == "Modificar"){
                    $trabajador = $this->buscartrabajador($cedula);
                    $sqlanterior = $trabajador->exportTo('yml');
                }

                /* registrar datos basicos */
                $trabajador->c_nombre=$this->input->post("nombre");
                $trabajador->c_apellido=$this->input->post("apellido");
                $trabajador->c_fecha_nacimiento=date('Y-m-d', strtotime($this->input->post("fecha_nacimiento")));
                $trabajador->c_lugar_nacimiento=$this->input->post("lugar");
                $trabajador->c_nacionalidad = $this->input->post("nacionalidad");
                $trabajador->c_estado_civil = $this->input->post("estado_civil");
                $trabajador->cfkn_nivel_educativo = $this->input->post("nivel_educativo");
                $trabajador->c_direccion =$this->input->post("direccion");
                $trabajador->c_telefonos=$this->input->post("telefono");
                $trabajador->c_num_hijos=$this->input->post("num_hijo");
                $trabajador->c_correo=$this->input->post("correo");
                $trabajador->c_grupo_sanguineo=$this->input->post("grupo_sangre");
                
                $trabajador->c_edad=$this->calcular_edad($this->input->post("fecha_nacimiento"));
                
                $trabajador->c_sexo=$this->input->post("sexo");
                $trabajador->c_diestro = $this->input->post("dominio_mano");
                $trabajador->c_profesion=$this->input->post("profesion");
                $trabajador->c_estado=$this->input->post("estado");

                
                try {
                
                    $trabajador->save();
                    $sqlactual = $trabajador->exportTo('yml');
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", " t_trabajador", $trabajador->cpk_cedula, "cpk_cedula", $sqlanterior, $sqlactual);                            
                    if ($auditoria != ""){
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_trabajador Id_Nro = $trabajador->cpk_cedula, no se registro."."<br>".$auditoria;
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                        return;
                    }         
                    
                } catch (Doctrine_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "No se registro el trabajador."."<br>".$e->getMessage();
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;
                }                

                
                $mensaje = array(
                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                    "mensaje_exito"=>"El registro del trabajador se ha realizado satisfactoriamente.",
                    "ir_a"=>$detalle."/".$trabajador->cpk_cedula,
                    "mensaje_enlace"=>"Ir -> Agregar Antecedente"
                );

                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);


                $menu = $this->plantilla->crearmenu(1);            
                $this->plantilla->crearplantilla($this->control, $this->contenido,$menu);        
            } 
        }
    }
        
    
    // funcion que verifica si este trabajador ya ha sido registrado
    function _verificarTrabajadorRegistrado($cedula)
    {
        //verificando en la tabla trabajador
        $trabajador=Doctrine_Query::create()
        ->from("TTrabajador t")
        ->where("t.cpk_cedula=?",$cedula)
        ->execute();
        //-----

        $tamaÃ±o = $trabajador->count();

        if ($tamaÃ±o > 0){
            return false;
        }else{
            return true;
        }

    }        
    
    
    //function agregarAntecedente($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $departamento = '0', $localidad = '0', $start=0) {
    function agregarAntecedente($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start=0, $id_trabajador) {

        $this->sessionoff_trabajador();   
        $this->sessionon_trabajador($id_trabajador);        

        $nomina = array(
                'D' => 'Diaria',
                'M' => 'Mensual',
                'G' => 'Gerencial',
        ); 
        $info["nomina"]=$nomina;
        $info["select_nomina"]="";

        $info["turno_trabajo"]="D";
        $info["situacion_laboral"]="EF";
        
        $estado = array(
                'A' => 'Activo',
                'R' => 'Retirado',
                'V' => 'Vacaciones'
        ); 
        $info["estado"]=$estado;
        $info["select_estado"]="A";
        
       /* selecciona las localidades donde se va a registrar el antecedente del trabajador */
        /* que coincida con las localidades a las que tiene acceso el usuario administrador */
       $l=Doctrine_Query::create()
                ->from("TLocalidad l")
        	->where("l.c_activo=?",1)
                ->whereIn("l.cpk_localidad", $this->localidades_usuario)
                ->orderBy("l.c_nombre asc")
                ->execute();
       $info["localidad"] = $l;
       /* no selecciona ninguna localidad de la lista por defecto*/
       $info["select_localidad"] = "";
       
       
/*       
       //selecciona las localidades donde se va a registrar el antecedente del trabajador 
        //que coincida con las localidades a las que tiene acceso el usuario administrador 
       $cargos=Doctrine_Query::create()
                ->from("TCargo c, c.TCargoDepartamento cd, cd.TDepartamento d, d.TGerenciumDepartamento gr, gr.TGerencium g, g.TLocalidadGerencium lg")
        	->where("c.c_activo=?",1)
                ->whereIn("lg.cfkn_localidad", $this->localidades_usuario)
                ->orderBy("c.c_nombre asc")
                ->execute();
       
       $info["cargo"] = $cargos;
       // no selecciona ninguna localidad de la lista por defecto
       $info["select_cargo"] = "";
*/        
        
        $info["empresa"]="";
        $info["direccion"]="";
        $info["telefono"]="";
        //$info["fechaingreso"]="";
        $info["fechaegreso"]="";
        $info["cargoexterno"]="";
        $info["departamento"]="";
        $info["jefedepto"]="";
        $info["supervisor"]="";
        $info["anosexp"]="";
        $info["salario"]="";
        $info["actual"]=1;
        
        $info["lugar"] = 1;
        $info["accion"] = "Agregar";
        $info["trabajador"] = $id_trabajador;
        $info["antecedente"] = "";
        $info["start"]=$start;
        
        //$info["datosbusqueda"]= "/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id_trabajador";
        //$info["base_url"]= site_url("trabajador/detalle_trabajador/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start/$id_trabajador");
        $info["base_url"]= site_url("trabajador/detalle_trabajador/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id_trabajador");
        $this->contenido.= $this->load->view("trabajadores/antecedente_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
    }


    
    function guardarAntecedente() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $accion = $this->input->post("accion");
        $lugar = $this->input->post("lugar");
        $cedula = $this->input->post("trabajador");
        
        if ($accion == "Agregar")
            $this->form_validation->set_rules('fechaingreso', "Fecha Ingreso", 'required|callback__verificarAntecedenteRegistrado');

        if ($lugar == 1){
            $this->form_validation->set_rules("localidad", "Proyecto", "required");
            $this->form_validation->set_rules("gerencias", "Gerencia", "required");
            $this->form_validation->set_rules("departamentos", "Departamento", "required");
            $this->form_validation->set_rules("cargos", "Cargo", "required");
        }else{
            //$this->form_validation->set_rules("empresa", "Empresa", "required|alfhanumeric");
            //$this->form_validation->set_rules("direccion", "Direccion", "required|alfhanumeric");
            //$this->form_validation->set_rules("telefono", "Telefonos", "required|alfhanumeric");
            $this->form_validation->set_rules("cargoexterno", "Cargo", "required|alfhanumeric");
            $this->form_validation->set_rules("departamento", "Departamento", "required|alfhanumeric");
        }
        
        //$this->form_validation->set_rules('fechaegreso', "Fecha Egreso", 'required|callback__verificarAntecedenteRegistrado');
        $this->form_validation->set_rules("jefedepto", "Jefe de Departamento", "alfhanumeric");
        $this->form_validation->set_rules("supervisor", "Supervisor", "alfhanumeric");
        $this->form_validation->set_rules("anosexp", "Anos de Experiencia", "numeric");
        $this->form_validation->set_rules("salario", "Salario", "numeric");
        $this->form_validation->set_rules("anosexp", "Telefonos", "numeric");
        $this->form_validation->set_rules("nomina", "Nomina");
        $this->form_validation->set_rules("turno_trabajo", "turno trabajo");
        $this->form_validation->set_rules("situacion_laboral", "situacion laboral");
        $this->form_validation->set_rules("estado", "Estado", "required");
        $this->form_validation->set_rules("trabajador", "Trabajador");
        $this->form_validation->set_rules("antecedente", "Antecedente");
        $this->form_validation->set_rules("datosbusqueda", "DatosBusqueda");
        
        
        //$this->form_validation->set_rules("actual", "Activo", "required");
        //$this->form_validation->set_message("required","El campo %s es obligatorio");
        
        //validando antecedente ya registrado
        $this->form_validation->set_message('_verificarAntecedenteRegistrado', "El Antecedente ya se encuentra registrado.");
        
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->agregarAntecedente();
            
        }else{ // si todos los datos estan correctos

            
            //creando registro nuevo registro de antecedentes
            if ($accion == "Agregar"){
                $antecedente = new TAntecedenteLaborale();
                $antecedente->cpk_antecedentes=$antecedente->cpk_antecedentes;
                $antecedente->cfkn_cedula=$cedula;
                $sqlanterior = NULL;
            }
            if ($accion == "Modificar"){
                $antecedente = $this->buscarantecedente($this->input->post("antecedente"));
                $sqlanterior = $antecedente->exportTo('yml');
            }
            
            /*
            //Buscado Registro de Antecedente a Modificar
            if ($accion == "Modificar"){
                $antecedente = $this->buscarantecedente($this->input->post("antecedente"));
            }                
*/
            if ($lugar == 1){ // datos si trabaja es en confurca
                $antecedente->cfkn_localidad=$this->input->post("localidad");
                $antecedente->cfkn_gerencia=$this->input->post("gerencias");                
                $antecedente->cfkn_departamento=$this->input->post("departamentos");                
                $antecedente->cfkn_cargo_confurca=$this->input->post("cargos");                
                $antecedente->c_confurca=1;
            }
            
            if ($lugar == 2){ // datos si el trabajo es externo
                $antecedente->c_empresa=$this->input->post("empresa");
                $antecedente->c_direccion = $this->input->post("direccion");
                $antecedente->c_telefonos =$this->input->post("telefono");
                $antecedente->c_departamento =$this->input->post("departamento");
                $antecedente->c_cargo_externo=$this->input->post("cargoexterno");                
                $antecedente->c_confurca=0;
            }
            
            //registrar datos basicos
            $fecha_ingreso = $this->input->post("fechaingreso");
            if(trim($fecha_ingreso)!="" && $fecha_ingreso!="00-00-0000"){
               $antecedente->c_fecha_ingreso =date('Y-m-d', strtotime($fecha_ingreso));
            }else{
                $antecedente->c_fecha_ingreso = null;
            }
            
            $fecha_egreso = $this->input->post("fechaegreso");
            if(trim($fecha_egreso)!="" && $fecha_egreso!="00-00-0000"){
               $antecedente->c_fecha_egreso =date('Y-m-d', strtotime($fecha_egreso));
            }else{
                $antecedente->c_fecha_egreso = null;
            }
            
            $antecedente->c_jefe_depto=$this->input->post("jefedepto");
            $antecedente->c_supervisor=$this->input->post("supervisor");
            //$antecedente->c_salario=$this->input->post("salario");
            $antecedente->c_nomina=$this->input->post("nomina");
            $antecedente->c_turno_trabajo=$this->input->post("turno_trabajo");
            $antecedente->c_situacion_laboral=$this->input->post("situacion_laboral");
            $antecedente->c_anos_experiencia=$this->input->post("anosexp");
            
            $antecedente->c_estado=$this->input->post("estado");
            $antecedente->c_trabajo_actual=$this->input->post("actual");
            
            try{
                    $antecedente->save();
                    $sqlactual = $antecedente->exportTo('yml');
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", " t_antecedentes_laborales", $antecedente->cpk_antecedentes, "cpk_antecedentes && cfkn_cedula", $sqlanterior, $sqlactual);                            
                    if ($auditoria != ""){
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en  t_antecedentes_laborales Id_Nro = $antecedente->cpk_antecedentes, no se registro."."<br>".$auditoria;
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                        return;
                    }         
                    
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "No se registro el trabajador."."<br>".$e->getMessage();
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;
            }                
            
           
            $this->sessionoff_trabajador();   
            
            $mensaje = array(
                "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                "mensaje_exito"=>"El registro del antecedente se ha realizado satisfactoriamente.",
                "ir_a"=>$this->input->post("base_url"),
                "mensaje_enlace"=>$this->lang->line('aceptar')
            );

            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);

            
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control, $this->contenido,$menu);        
        } 
    }
        
    
    // funcion que verifica si el antecedente del trabajador ya ha sido registrado
    function _verificarAntecedenteRegistrado($fecha)
    {
        //verificando en la tabla trabajador
        $trabajador=Doctrine_Query::create()
        ->from("TAntecedenteLaborale a")
        ->where("a.cfkn_cedula=?",$this->trabajador_session->cpk_cedula)
        ->where("a.c_fecha_ingreso=?",$fecha)
        ->execute();
        //-----

        $tamaÃ±o = $trabajador->count();

        if ($tamaÃ±o > 0){
            return false;
        }else{
            return true;
        }

    }        
    
    
    
    
     function buscarantecedente($id) {
        return 	$a = Doctrine :: getTable("TAntecedenteLaborale")->findOneByCpk_antecedentes($id);

    }      
    
     function buscartrabajador($cedula) {
        return $t = Doctrine :: getTable("TTrabajador")->findOneByCpk_cedula($cedula);
    }      
        
        
    //function detalle_trabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $gerencia = '0', $localidad = '0', $start = 0, $id){
    function detalle_trabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0, $id=0){
        
	$trabajador = $this->buscartrabajador($id);
        
        //$cliente = $this->buscarCliente($id);

        $informacion = array(
            "trabajador"=>$trabajador,
            //"admin" => $this->usuario_admin,
            //"base_url"=> site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start/$id"),
            //"url_antecedente"=> site_url("trabajador/agregarAntecedente/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start/$id")
            "base_url"=> site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id"),
            "url_antecedente"=> site_url("trabajador/agregarAntecedente/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id"),
            "url_mod_antecedente"=> site_url("trabajador/modificarAntecedente/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id")

            /*"links"=>$this->links,*/
            /*"titulo_opciones"=>$this->lang->line("usuario_etiqueta_adm_ordenes")*/
        );

/*
        //registrando la auditoria
        /*
        $this->load->library("auditoria");
        $this->auditoria->crearauditoria($this->user, "Ver Detalle de Cliente", "TSuscripcion", $id);
*/
              
        $this->contenido = $this->contenido . $this->load->view("trabajadores/detalle_trabajador",$informacion,true);
        //$this->
        //contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1);            
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
        
    }        
        
    
    function modificarTrabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start=0,$id) {
        $this->mostrar_informacion($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start,$id,"Modificar");
    }
    
    //function mostrar_informacion($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start,$id, $accion) {
    function mostrar_informacion($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start,$id, $accion) {
        
        try {
            $trabajador = $this->buscartrabajador($id);
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->load->library("plantilla");
            $this->plantilla->crearplantilla(1, $contenido, "",true);
            return;
        }
        
            
        $data["cedula"] = $trabajador->cpk_cedula;
        $data["nombre"] = $trabajador->c_nombre;
        $data["apellido"] = $trabajador->c_apellido;
        $data["fecha_nacimiento"] = date('d-m-Y', strtotime($trabajador->c_fecha_nacimiento));
        $data["lugar"] = $trabajador->c_lugar_nacimiento;
        $data["nacionalidad"] = $trabajador->c_nacionalidad;
        $data["direccion"] = $trabajador->c_direccion;
        $data["telefono"] = $trabajador->c_telefonos;
        $data["num_hijo"] = $trabajador->c_num_hijos;
        $data["correo"] = $trabajador->c_correo;
        $data["edad"] = $trabajador->c_edad;
        $data["sexo"] = $trabajador->c_sexo;
        $data["dominio_mano"] = $trabajador->c_diestro;
        $data["profesion"] = $trabajador->c_profesion;
        $data["estado"] = $trabajador->c_estado;
        
        $estado_civil = array(
                'S' => 'Soltero',
                'C' => 'Casado',
                'D' => 'Divorciado',
                'V' => 'Viudo'
        ); 
        $data["estado_civil"]=$estado_civil;
        $data["select_estado_civil"] = $trabajador->c_estado_civil;
        
        $grupo_sangre = array(
                'O+' => 'O+',
                'O-' => 'O-',
                'A+' => 'A+',
                'A-' => 'A-',
                'B+' => 'B+',
                'B-' => 'B-',
                'AB+' => 'AB+',
                'AB-' => 'AB-'            
        );      
        $data["grupo_sangre"]=$grupo_sangre;
        $data["select_grupo_sangre"] = $trabajador->c_grupo_sanguineo;
        
        $nivel_educativo=Doctrine_Query::create()
        ->from("TNivelEducativo ne")
        ->where("ne.c_activo=?",1)
        ->execute();
        $data["nivel_educativo"] = $nivel_educativo;
        $data["select_nivel_educativol"] = $trabajador->cfkn_nivel_educativo;
        
        $data["accion"] = "Modificar";
        $data["trabajador"] = $trabajador->cpk_cedula;
        $data["start"]=$start;
        $data["irdetalle"]= "trabajador/detalle_trabajador/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start";
        //$data["base_url"]= site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start");
        $data["base_url"]= site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start");

        
        
        
        $this->contenido = $this->contenido . $this->load->view("trabajadores/trabajador_formulario",$data,true);

        $menu = $this->plantilla->crearmenu(1);            
        $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
        
    }
    
    
    function modificarAntecedente($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start=0,$id = '0', $id_antecedente = '0') {
        
        //echo $ver.$buscame.$cedula.$nombre.$cargo.$departamento.$gerencia.$localidad.$start.$id.$id_antecedente;
        
        $nomina = array(
                'D' => 'Diaria',
                'M' => 'Mensual',
                'G' => 'Gerencial',
        ); 
        $info["nomina"]=$nomina;

        $estado = array(
                'A' => 'Activo',
                'R' => 'Retirado',
                'V' => 'Vacaciones'
        ); 
        $info["estado"]=$estado;
        
       /* selecciona las localidades donde se va a registrar el antecedente del trabajador */
        /* que coincida con las localidades a las que tiene acceso el usuario administrador */
       $l=Doctrine_Query::create()
                ->from("TLocalidad l")
        	->where("l.c_activo=?",1)
                ->whereIn("l.cpk_localidad", $this->localidades_usuario)
                ->orderBy("l.c_nombre asc")
                ->execute();
       $info["localidad"] = $l;

       
        try {
            $antecedente = $this->buscarantecedente($id_antecedente);
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
            return;
        }
        
        if ($antecedente->c_confurca == 1){
            $info["lugar"] = '1';    
            $info["select_localidad"] = $antecedente->cfkn_localidad;
            $info["select_gerencia"] = $antecedente->cfkn_gerencia;
            $info["select_departamento"] = $antecedente->cfkn_departamento;
            $info["select_cargo"] = $antecedente->cfkn_cargo_confurca;
        }else{
            $info["lugar"] = '2';                
            $info["departamento"] = $antecedente->cfkn_departamento;
            $info["jefedepto"] = $antecedente->cfkn_gerencia;
            $info["supervisor"] = $antecedente->cfkn_localidad;
            $info["cargoexterno"] = $antecedente->cfkn_cargo_confurca;
            $info["empresa"] = $antecedente->cfkn_cargo_confurca;
            $info["direccion"] = $antecedente->cfkn_cargo_confurca;
            $info["telefono"] = $antecedente->cfkn_cargo_confurca;
            $info["direccion"] = $antecedente->cfkn_cargo_confurca;
        }
        
        $info["fechaingreso"] = date('d-m-Y', strtotime($antecedente->c_fecha_ingreso));
        if ($antecedente->c_fecha_egreso == null){
            $info["fechaegreso"] = "";
        }else{
            $info["fechaegreso"] = date('d-m-Y', strtotime($antecedente->c_fecha_egreso));
        }
        $info["anosexp"] = $antecedente->c_anos_experiencia;
        $info["select_nomina"] = $antecedente->c_nomina;
        $info["turno_trabajo"] = $antecedente->c_turno_trabajo;
        $info["situacion_laboral"] = $antecedente->c_situacion_laboral;
        $info["select_estado"] = $antecedente->c_estado;
        $info["actual"] = $antecedente->c_trabajo_actual;
        

        $info["accion"] = "Modificar";
        $info["trabajador"] = $id_trabajador;
        $info["antecedente"] = $id_antecedente;
        $info["start"]=$start;
        
        $info["base_url"]= site_url("trabajador/detalle_trabajador/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id");
        $this->contenido.= $this->load->view("trabajadores/antecedente_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                
    }
    
    
    //para llenar el combo de localidad en la vista trabajadores/buscar_por.php a partir de la seleccion de la opcion a consultar "por localidad"
    //function consulta_departamentos($pais=0){ // para la vista de suscripcion
    //function consulta_trabajador_cedula($cedula){
    function consulta_trabajador_cedula(){

        //if ($cedula == 0){
            $cedula=$this->input->post("e");
        //}

        
    	$trabajador=Doctrine_Query::create()
                //->select("t.cpk_cedula, t.c_nombre, t.c_apellido")
                ->from("TAntecedenteLaborale a")
                ->where("a.cfkn_cedula=?",$cedula)
                ->addWhere("a.c_estado<>?","R")
                ->addWhere("a.c_confurca=?",1)
                ->addWhere("a.c_trabajo_actual=?",1)
                ->whereIn("a.cfkn_localidad", $this->localidades_usuario)
                ->execute()->getFirst();                
        
/*    	$trabajador=Doctrine_Query::create()
                ->from("TTrabajador t, t.TAntecedenteLaborale a")
                ->where("t.cpk_cedula=?",$cedula)
                ->whereIn("a.cfkn_localidad", $this->localidades_usuario)
                ->addWhere("a.c_estado=?","A")
                ->execute()->getFirst();  
*/        
        $data = array(
                'name' => 'nombre',
                'id' => 'nombre',
                //'value' => $trabajador->c_nombre." ".$trabajador->c_apellido
                'value' => $trabajador->TTrabajador->c_nombre." ".$trabajador->TTrabajador->c_apellido
                /*'style' => 'width:100px'       */
        );

            
        /* quitar trabajador de session*/
        $this->sessionoff_trabajador();
        
        if ($trabajador!=null && sizeof($trabajador)>0){
            /* color nuevo trabajador seleccionado en session*/
            $this->sessionon_trabajador($trabajador);        
        }

        echo form_input($data);      
        
    }
    
    
    function eliminar_trabajador_seleccionado(){

        /* quitar trabajador de session*/
        $this->sessionoff_trabajador();            
        
    }    
    

        //para llenar el combo de localidad en la vista trabajadores/buscar_por.php a partir de la seleccion de la opcion a consultar "por localidad"
    //function consulta_departamentos($pais=0){ // para la vista de suscripcion
    function consulta_trabajador_nombre($nombre){

        if ($nombre == 0){
            $nombre=$this->input->post("e");
        }

	$q=Doctrine_Query::create();
	$q->from("TTrabajador t");
	$q->where("t.c_nombre LIKE '%$nombre%'");
	$q->orderBy("m.c_nombre");
	$trabajador=$q->execute();
        
        $data = array(
            'name' => 'cedula',
            'id' => 'cedula',
            'value' => $trabajador->cpk_cedula
            /*'style' => 'width:100px'       */
        );
        echo form_input($data);      
    }


//pra llebar combo cargos        
    function consulta_cargos($crgo=0){

        //if ($crgo == 1){
        $id_departamento=$this->input->post("id_departamento");
        //}
        $select_cargo = $this->input->post("select_cargo");
        
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TCargo c, c.TCargoDepartamento cd, cd.TDepartamento d, d.TGerenciumDepartamento gr, gr.TGerencium g, g.TLocalidadGerencium lg");
        $q->distinct(true);
	$q->where("c.c_activo=?",1);
        if ($crgo == 1){
            $q->where("cd.cfkn_departamento=?", $id_departamento);  
        }else{
            $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
        }
        $q->orderBy("c.c_nombre asc");
	$cargos = $q->execute();
        
        $crg=array();
        //if ($pais == ""){
            $crg[""]= "Seleccionar";
        //}
        foreach ($cargos as $resultado){
            $crg[$resultado->cpk_cargo]= $resultado->c_nombre;
        }
        
        $js = 'id="cargos"';

        echo form_dropdown("cargos", $crg,$select_cargo,$js);
    }
    
    
        
    //para llenar el combo de localidad en la vista trabajadores/buscar_por.php a partir de la seleccion de la opcion a consultar "por localidad"
    //function consulta_departamentos($pais=0){ // para la vista de suscripcion
    //para llenar el combo de localidad en la vista trabajadores/buscar_por.php a partir de la seleccion de la opcion a consultar "por localidad"
    //function consulta_departamentos($pais=0){ // para la vista de suscripcion
    function consulta_departamentos($dpto=0){

        // si estan consultando por un id de gerencia especifico
        //if ($dpto == 1){
        $id_gerencia=$this->input->post("id_gerencia");
        //}
        $select_departamento=$this->input->post("select_departamento");
        
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TDepartamento d, d.TGerenciumDepartamento gr, gr.TGerencium g, g.TLocalidadGerencium lg");
        $q->distinct(true);
	$q->where("d.c_activo=?",1);
        if ($dpto == 1){ // si estan consultando por un id de gerencia especifico
            $q->where("gr.cfkn_gerencia=?",$id_gerencia);
        }else{
            $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
        }
        $q->orderBy("d.c_nombre asc");
	$departamentos = $q->execute();
        
        $dep=array();
        //if ($pais == ""){
            $dep[""]= "Seleccionar";
        //}
        foreach ($departamentos as $resultado){
            $dep[$resultado->cpk_departamento]= $resultado->c_nombre;
        }
        
        $js = 'id="departamentos"';

        echo form_dropdown("departamentos", $dep,$select_departamento,$js);
    }



    function consulta_gerencias($ger=0){

        $id_localidad=$this->input->post("id_localidad");
        $select_gerencia = $this->input->post("select_gerencia");
        
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TGerencium g, g.TLocalidadGerencium lg");
        $q->distinct(true);
	$q->where("g.c_activo=?",1);
        if ($ger == 1){
            $q->where("lg.cfkn_localidad=?",$id_localidad);
        }else{
            $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
        }
        $q->orderBy("g.c_nombre asc");

        
        //echo $q->getSql();
        
	$gerencias = $q->execute();
        
        $ger=array();
        //if ($pais == ""){
            $ger[""]= "Seleccionar";
        //}
        foreach ($gerencias as $resultado){
            $ger[$resultado->cpk_gerencia]= $resultado->c_nombre;
        }
        
        //$js = 'id="gerencias" onmouseover="this.style.width='."'auto'".'"';
        $js = 'id="gerencias"';

        echo form_dropdown("gerencias", $ger,$select_gerencia,$js);
    }
    
    
    
    
    //para llenar el combo de localidad en la vista trabajadores/buscar_por.php a partir de la seleccion de la opcion a consultar "por localidad"
    //function consulta_departamentos($pais=0){ // para la vista de suscripcion
    function consulta_localidades(){

        /*if ($pais == 0){
            $pais=$this->input->post("e");
        }*/
        
	$q = Doctrine_Query :: create();
	$q->from("TLocalidad l");
	$q->where("l.c_activo=?",1);
        $q->whereIn("l.cpk_localidad", $this->localidades_usuario);  
        $q->orderBy("l.c_nombre asc");
	$localidades = $q->execute();
        
        $loc=array();
        //if ($pais == ""){
            $loc[""]= "Seleccionar";
        //}
        foreach ($localidades as $resultado){
            $loc[$resultado->cpk_localidad]= $resultado->c_nombre;
        }
        
        $js = 'id="localidades"';

        echo form_dropdown("localidades", $loc,"",$js);
    }
    
    
        
        
    /* funcion para seleccionar el trabajador en session del listado */         
    //function seleccionar_trabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0, $id){
    function seleccionar_trabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0, $id){
        
        //echo "entro";
	//$trabajador = Doctrine :: getTable("TTrabajador")->find($cedula);
        
        
    	$trabajador=Doctrine_Query::create()
                //->select("t.cpk_cedula, t.c_nombre, t.c_apellido")
                ->from("TAntecedenteLaborale a")
                ->where("a.cfkn_cedula=?",$id)
                //->whereIn("a.cfkn_localidad", $this->localidades_usuario)
                ->addWhere("a.c_estado<>?","R")
                //->addWhere("a.c_confurca=?",1)
                ->addWhere("a.c_trabajo_actual=?",1)
                ->execute()->getFirst();        
              
/*        
    	$trabajador=Doctrine_Query::create()
                ->from("TTrabajador t")
                ->where("t.cpk_cedula=?",$id)
                ->addWhere("t.c_estado=?","A")
                ->execute()->getFirst();      
*/                
        
        /* quitar trabajador de session*/
        $this->sessionoff_trabajador();
        /* color nuevo trabajador seleccionado en session*/
        $this->sessionon_trabajador($trabajador);

        //$this->buscar($ver, $buscame, $cedula, $nombre, $departamento, $gerencia, $localidad, $start);
        $this->buscar($ver, $buscame, $cedula, $nombre, $cargo, $departamento, $gerencia, $localidad, $start);

    }
          
    
    
    function sessionoff_trabajador(){
        $this->session->unset_userdata($this->trabajador_session);        
    }

    function sessionon_trabajador($trabajador){        
        $this->session->set_userdata($this->trabajador_session,$trabajador);           
    }
    
    
    function calcular_edad($fecha_nacimiento){
        $aFecha = explode( '-', $fecha_nacimiento);
        $edad = floor(( (date("Y") - $aFecha[2] ) * 372 + ( date("m") - $aFecha[1] ) * 31 + Date("d" ) - $aFecha[0] )/372) ;            
        return $edad;
    }
    
    
    function leer_txt(){
        
        // archivo txt
        $filas=file('C:\wamp\www\sivesst\reportes\nomina_barcelona.txt');
        // iniciamos contador y la fila a cero
        $i=0;
        $numero_fila=0;
        // mientras exista una fila
        while($filas[$i]!=NULL){
            // incremento contador de la fila
            $row = $filas[$i]; 
            // genero array con por medio del separador ";" que es el que tiene el archivo txt
            $sql = explode(";",$row);
            
            //genero array con por medio del separador "," que es el que tiene el nombre del trabajador
            $nombre_completo = explode(",",$sql[1]);
            $apellidos = $nombre_completo[0];
            $nombres = $nombre_completo[1];

            // incrementamos contador
            $i++;
            $numero_fila++;
            // imprimimos datos en pantalla
            echo 'Id: '.$numero_fila.'<br/>';
            echo 'Ficha: '.$sql[0].'<br/>';
            echo 'Nombre: '.$nombres.'<br/>';
            echo 'Apellido: '.$apellidos.'<br/>';
            echo 'Cedula: '.$sql[2].'<br/>';
            echo 'Fecha Nacimiento: '.$sql[3].'<br/>';
            echo 'Sueldo: '.$sql[4].'<br/>';
            echo 'Cargo: '.$sql[5].'<br/>';
            echo 'Fecha Ingreso.: '.$sql[6].'<br/>';
            echo 'Departamento: '.$sql[7].'<br/><br/>';
            
        }
        
    }    
    
    
    function importar_excel_datos_trabajadores($name,$tname){
 
 
        // Buscamos nuestra clase para leer el Excel
        $this->load->library("spreadsheet_excel_reader");
        
        // Instanciamos nuestra clase
        $dato = new Spreadsheet_Excel_Reader($tname);
 
        //Aqui vamos a leer el Excel, empezando desde la fila 2
        for ($i = 2; $i <= $dato->rowcount($sheet_index=0); $i++) {
 
            //Verificamos que cada celda la fila no se encuentra vacia
            if($dato->val($i,1) != ''){
                
                $this->new_localidad = null;
                $this->new_gerencia = null;
                $this->new_departamento = null;
                $this->new_cargo = null;
                $this->new_trabajador = null;
                // leemos columna por columna
                for ($j = 1; $j <= $dato->colcount($sheet_index=0); $j++) {
 
                    $ced_trab = $value   = $dato->val($i,6);  
                    $trabajador = new TTrabajador();
                    $existe_trab = $trabajador->existe_trabajador($ced_trab);
                    $estatus = $dato->val($i,18);
                 
                    if (($existe_trab)||(!$existe_trab && ($estatus != 3))){
                        
                        $value   = $dato->val($i,$j);
                        
                        // si la columna del excel es la nro 1 (nombres de localidades proyectos)     
                        if ($j==1){
                            $localidad = new TLocalidad();
                            $existe_loc = $localidad->existe_localidad($value);

                            if (!$existe_loc){
                                $localidad->c_numero_contrato = $value;
                                $localidad->c_nombre = $value;
                                $localidad->c_descripcion = $value;
                                $localidad->c_fecha_inicio =  date("Y-m-d");

                                try {
                                    $localidad->save();
                                    $this->new_localidad = $localidad->cpk_localidad;
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La localidad: ".$this->new_localidad->c_nombre." bajo el nro de contrato: ".$value." no se registro.<br>".$e->getMessage();
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
                                }                               
                            }else{
                                $this->new_localidad = $localidad->obtener_localidad_x_nro_contrato($value)->cpk_localidad;
                            }

                        }                                                  
                        
                        // si la columna del excel es la nro 2 (nombres de gerencias)     
                        if ($j==2){

                            $gerencia = new TGerencium();
                            $gerloc = new TLocalidadGerencium();                        
                            $existe_ger = $gerencia->existe_gerencia($value);                                             

                            if ($existe_ger){

                                $this->new_gerencia = $gerencia->obtener_gerencia_x_nombre($value)->cpk_gerencia;

                                $existe_rel_lg = $gerloc->existe_relacion_loc_ger($this->new_localidad, $this->new_gerencia);

                                if (!$existe_rel_lg){

                                    $gerloc->cfkn_localidad = $this->new_localidad;
                                    $gerloc->cfkn_gerencia = $this->new_gerencia;

                                    try {
                                        $gerloc->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La localidad $this->new_localidad no se pudo relacionar a la gerencia $this->new_gerencia"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                   

                                }
/*                              
echo "existe".$value."-Localidad:".$this->new_localidad."-Gerencia:".$this->new_gerencia."-Departamento:".$this->new_departamento."-Cargo:".$this->new_cargo;
echo "<br>".$i."-".$j;
//break;
*/
                            }else{

                                $gerencia->c_nombre = $value;
                                $gerencia->c_descripcion = $value;

                                try {
                                    $gerencia->save();
                                    $this->new_gerencia = $gerencia->cpk_gerencia ;
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La gerencia $value no se registro"."<br>".$e->getMessage();
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
                                } 

                                $gerloc->cfkn_localidad = $this->new_localidad;
                                $gerloc->cfkn_gerencia = $this->new_gerencia;

                                try {
                                        $gerloc->save();
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La localidad $this->new_localidad no se pudo relacionar a la gerencia $this->new_gerencia"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                }                               
/*
echo "no existe".$value."-".$this->new_localidad."-Gerencia:".$this->new_gerencia."-Departamento:".$this->new_departamento."-Cargo:".$this->new_cargo;
echo "<br>".$i."-".$j;
//break;                              
*/

                            }
                        }

                        // si la columna del excel es la nro 3 (nombres de departamentos)     
                        if ($j==3){

                            $departamento = new TDepartamento();
                            $gerdepto = new TGerenciumDepartamento();                        
                            $existe_dep = $departamento->existe_departamento($value);                                             

                            if ($existe_dep){

                                $this->new_departamento = $departamento->obtener_departamento_x_nombre($value)->cpk_departamento;

                                $existe_rel_gd = $gerdepto->existe_relacion_ger_depto($this->new_gerencia, $this->new_departamento);

                                if (!$existe_rel_gd){

                                    $gerdepto->cfkn_gerencia = $this->new_gerencia;
                                    $gerdepto->cfkn_departamento = $this->new_departamento;

                                    try {
                                        $gerdepto->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El departamento $this->new_departamento no se pudo relacionar a la gerencia $this->new_gerencia"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                   

                                }

                            }else{

                                $departamento->c_nombre = $value;
                                $departamento->c_descripcion = $value;

                                try {
                                    $departamento->save();
                                    $this->new_departamento = $departamento->cpk_departamento;
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "El departamento $value no se registro"."<br>".$e->getMessage();
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
                                } 

                                $gerdepto->cfkn_gerencia= $this->new_gerencia;
                                $gerdepto->cfkn_departamento = $this->new_departamento;

                                try {
                                        $gerdepto->save();
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El departamento: ".$this->new_departamento.", no se pudo relacionar a la gerencia: ".$this->new_gerencia.".<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                }    

                            }

                        }                    

                        // si la columna del excel es la nro 5 (nombres de cargos)     
                        if ($j==5){

                            $cargo = new TCargo();
                            $cargodepto = new TCargoDepartamento(); 
                            $existe_cargo = $cargo->existe_cargo_nombre($value); 

                            if ($existe_cargo){    

                                $this->new_cargo = $cargo->obtener_cargo_x_nombre($value)->cpk_cargo;

                                $existe_rel_cd = $cargodepto->existe_relacion_cargo_depto($this->new_departamento,$this->new_cargo);

                                if (!$existe_rel_cd){

                                    $cargodepto->cfkn_departamento = $this->new_departamento;
                                    $cargodepto->cfkn_cargo = $this->new_cargo;

                                    try {
                                        $cargodepto->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El cargo: ".$this->new_cargo." no se pudo relacionar al departamento: ".$this->new_departamento.".<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                   

                                }

                            }else{

                                $cargo->c_nombre = $value;
                                $cargo->c_descripcion = $value;

                                try {
                                    $cargo->save();
                                    $this->new_cargo = $cargo->cpk_cargo;
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "El cargo $value no se registro"."<br>".$e->getMessage();
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
                                } 

                                $cargodepto->cfkn_cargo= $this->new_cargo;
                                $cargodepto->cfkn_departamento = $this->new_departamento;

                                try {
                                        $cargodepto->save();
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El cargo: ".$this->new_cargo." no se pudo relacionar al departamento: ".$this->new_departamento.".<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                }   

                            }

                        }                    

                        if ($j==6){


                            $antecedente = new TAntecedenteLaborale();
                            
                            if ($existe_trab){

                                /* registrar datos basicos */
                                $trabajador = $this->buscartrabajador($value);

                                $trabajador->c_nombre= $dato->val($i,7);
                                $trabajador->c_apellido=$dato->val($i,8);;
                                $trabajador->c_fecha_nacimiento=date('Y-m-d', strtotime($dato->val($i,9)));
                                $trabajador->c_lugar_nacimiento=$dato->val($i,10);

                                $estado_civil = $dato->val($i,11);
                                if ($estado_civil == 1) $ec = "C";
                                if ($estado_civil == 2) $ec = "D";
                                if ($estado_civil == 3) $ec = "CC";
                                if ($estado_civil == 4) $ec = "S";
                                if ($estado_civil == 5) $ec = "V";
                                $trabajador->c_estado_civil = $ec;


                                $trabajador->c_direccion = $dato->val($i,12);
                                $trabajador->c_telefonos= $dato->val($i,13);
                                $trabajador->c_sexo=$dato->val($i,14);

                                if ($estatus == 1) $e = "A";
                                if ($estatus == 2) $e = "V";                            
                                if ($estatus == 3) $e = "R";                            
                                $trabajador->c_estado= $e;


                                try {
                                    $trabajador->save();
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "El trabajador $value no se registro"."<br>".$e->getMessage();
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
                                }                             

//echo $value."<br>";
                                $antecedente_actual = $antecedente->obtener_antecedente_actual($value);
                                /*
echo "existe trabajador:".$trabajador->cpk_cedula." - Antecedente actual:".$antecedente_actual->cpk_antecedentes." - ".$value."-Localidad:".$this->new_localidad."-Gerencia:".$this->new_gerencia."-Departamento:".$this->new_departamento."-Cargo:".$this->new_cargo;
echo "<br>";
echo $this->new_cargo." != ".$antecedente_actual->cfkn_cargo_confurca." || ".$this->new_departamento." != ".$antecedente_actual->cfkn_departamento." || ".$this->new_gerencia." != ".$antecedente_actual->cfkn_gerencia." || ".$this->new_localidad." != ".$antecedente_actual->cfkn_localidad."<br>";
echo "<br>".$i."-".$j;
break;	
*/								
                                if (($this->new_cargo != $antecedente_actual->cfkn_cargo_confurca)||($this->new_departamento != $antecedente_actual->cfkn_departamento)||($this->new_gerencia != $antecedente_actual->cfkn_gerencia)||($this->new_localidad != $antecedente_actual->cfkn_localidad)){

                                    /* registrar datos de antecedentes */
                                    $antecedente->cfkn_cedula = $value;
                                    $antecedente->cfkn_localidad = $this->new_localidad;
                                    $antecedente->cfkn_gerencia=$this->new_gerencia;  
                                    $antecedente->cfkn_departamento=$this->new_departamento;  
                                    $antecedente->cfkn_cargo_confurca=$this->new_cargo;  
                                    $antecedente->c_fecha_ingreso =date('Y-m-d', strtotime($dato->val($i,15)));
                                    
                                    $fecha_retiro = $dato->val($i,16);
                                    if (($fecha_retiro != "  -   -") && ($fecha_retiro != "")){
                                        $antecedente->c_fecha_egreso=date('Y-m-d', strtotime($fecha_retiro));
                                    }
                                    
                                    if ($estatus == 1) $e = "A";
                                    if ($estatus == 2) $e = "V";                            
                                    if ($estatus == 3) $e = "R";                            
                                    $antecedente->c_estado= $e;

                                    $nomina = $dato->val($i,17);
                                    if ($nomina == 1) $nom = "D";
                                    if ($nomina == 2) $nom = "M";                            
                                    if ($nomina == 3) $nom = "G";                            
                                    $antecedente->c_nomina= $nom;                            

                                    $antecedente->c_confurca=1;
                                    $antecedente->c_trabajo_actual=1;

                                    $antecedente_actual->c_trabajo_actual=0;
                                    $antecedente_actual->c_estado= "R";                                    

                                    $conn =  Doctrine_Manager::connection();
                                    $conn->beginTransaction();  


                                    try {
                                        $antecedente->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El Antecedente anterior del trabajador $value no se actualizo"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }    

echo "existe trabajador y cargo dif:".$trabajador->cpk_cedula."-Antecedente actual".$antecedente_actual->cpk_antecedentes."-".$value."-Localidad:".$this->new_localidad."-Gerencia:".$this->new_gerencia."-Departamento:".$this->new_departamento."-Cargo:".$this->new_cargo."<br>";
echo $this->new_cargo." != ".$antecedente_actual->cfkn_cargo_confurca." || ".$this->new_departamento." != ".$antecedente_actual->cfkn_departamento." || ".$this->new_gerencia." != ".$antecedente_actual->cfkn_gerencia." || ".$this->new_localidad." != ".$antecedente_actual->cfkn_localidad."<br>";
echo "<br>".$i."-".$j;
//break;	

                                    try {
                                        $antecedente_actual->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El Antecdente nuevo del trabajador $value no se registro"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                  

                                    $conn->commit();

                                }else{
                                    // si existe pero el cargo/depto/ger/loc no es distinto - solo actualiza los demas datos
                                    
                                    $fecha_retiro = $dato->val($i,16);
                                    if (($fecha_retiro != "  -   -") && ($fecha_retiro != "")){
                                        $antecedente_actual->c_fecha_egreso=date('Y-m-d', strtotime($fecha_retiro));
                                    }
                                    
                                    if ($estatus == 1) $e = "A";
                                    if ($estatus == 2) $e = "V";                            
                                    if ($estatus == 3) $e = "R";                            
                                    $antecedente_actual->c_estado= $e;                                    
                                    

                                    $nomina = $dato->val($i,17);
                                    if ($nomina == 1) $nom = "D";
                                    if ($nomina == 2) $nom = "M";                            
                                    if ($nomina == 3) $nom = "G";                            
                                    $antecedente_actual->c_nomina= $nom;                            

echo "existe trabajador y cargo igual:".$trabajador->cpk_cedula."-Antecedente actual:".$antecedente_actual->cpk_antecedentes."-".$value."-Localidad:".$this->new_localidad."-Gerencia:".$this->new_gerencia."-Departamento:".$this->new_departamento."-Cargo:".$this->new_cargo."<br>";
echo $this->new_cargo." != ".$antecedente_actual->cfkn_cargo_confurca." || ".$this->new_departamento." != ".$antecedente_actual->cfkn_departamento." || ".$this->new_gerencia." != ".$antecedente_actual->cfkn_gerencia." || ".$this->new_localidad." != ".$antecedente_actual->cfkn_localidad."<br>";
echo "<br>".$i."-".$j;
//break;

                                    try {
                                        $antecedente_actual->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El Antecdente nuevo del trabajador $value no se registro"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                  

                                    
                                    
                                }
                              


                            }else{

                                    /* registrar datos basicos */
                                    $trabajador->cpk_cedula=$value; 
                                    $trabajador->c_nombre= $dato->val($i,7);
                                    $trabajador->c_apellido=$dato->val($i,8);;
                                    $trabajador->c_fecha_nacimiento=date('Y-m-d', strtotime($dato->val($i,9)));
                                    $trabajador->c_lugar_nacimiento=$dato->val($i,10);

                                    $estado_civil = $dato->val($i,11);
                                    if ($estado_civil == 1) $ec = "C";
                                    if ($estado_civil == 2) $ec = "D";
                                    if ($estado_civil == 3) $ec = "CC";
                                    if ($estado_civil == 4) $ec = "S";
                                    if ($estado_civil == 5) $ec = "V";
                                    $trabajador->c_estado_civil = $ec;


                                    $trabajador->c_direccion = $dato->val($i,12);
                                    $trabajador->c_telefonos= $dato->val($i,13);
                                    $trabajador->c_sexo=$dato->val($i,14);

                                    if ($estatus == 1) $e = "A";
                                    if ($estatus == 2) $e = "V";                            
                                    if ($estatus == 3) $e = "R";                            
                                    $trabajador->c_estado= $e;                                    

                                    try {
                                        $trabajador->save();
                                        $this->new_trabajador = $trabajador;
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El trabajador $value no se registro"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                             

                                    /* registrar datos de antecedentes */
                                    $antecedente->cfkn_cedula = $value;
                                    $antecedente->cfkn_localidad = $this->new_localidad;
                                    $antecedente->cfkn_gerencia=$this->new_gerencia;  
                                    $antecedente->cfkn_departamento=$this->new_departamento;  
                                    $antecedente->cfkn_cargo_confurca=$this->new_cargo;  

                                    $antecedente->c_fecha_ingreso =date('Y-m-d', strtotime($dato->val($i,15)));
                                    if (($fecha_retiro != "  -   -") && ($fecha_retiro != "")){
                                        $antecedente->c_fecha_egreso=date('Y-m-d', strtotime($fecha_retiro));
                                    }
                                    
                                    if ($estatus == 1) $e = "A";
                                    if ($estatus == 2) $e = "V";                            
                                    if ($estatus == 3) $e = "R";                            
                                    $antecedente->c_estado= $e;                                                                        

                                    $nomina = $dato->val($i,17);
                                    if ($nomina == 1) $nom = "D";
                                    if ($nomina == 2) $nom = "M";                            
                                    if ($nomina == 3) $nom = "G";                            
                                    $antecedente->c_nomina= $nom;                            

                                    $antecedente->c_confurca=1;
                                    $antecedente->c_trabajo_actual=1;

                                    try {
                                        $antecedente->save();                                
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El trabajador $value no se registro"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                             
echo "TRABAJADOR NO EXISTE ".$ced_trab." Y ESTATUS = ".$estatus." SE REGISTRO NUEVO<BR>";
echo $i."-".$j."<br>";
                            }
                        
                        }
                        
                    }else{
						echo "TRABAJADOR NO EXISTE ".$ced_trab." Y ESTATUS = ".$estatus."<BR>";
						echo $i."-".$j."<br>";
					}
                }
                //break;    
            }
            
        }
        
                        $mensaje = array(
                                "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                "mensaje_exito"=>"La actualizacion de los trabajadores se ha realizado satisfactoriamente.",
                                "ir_a"=>"trabajador/index",
                                "mensaje_enlace"=>$this->lang->line('aceptar')
                        );

                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
        
    }        
    
    // no se usa - solo para saber como se leen los datos de un excel
    function importar_excel_prueba_inicial($name,$tname){
 
 
        // Buscamos nuestra clase para leer el Excel
        //require_once BASEPATH.'libraries/excel_reader2.php';
        $this->load->library("spreadsheet_excel_reader");
        
        // Instanciamos nuestra clase
        $dato = new Spreadsheet_Excel_Reader($tname);
 
        //Aqui vamos a leer el Excel, mostrandolo con un simple HTML
        $html = "<table cellpadding='2' border='1'>";
        for ($i = 1; $i <= $dato->rowcount($sheet_index=0); $i++) {
 
            //Verificamos que cada celda la fila no se encuentra vacia
            if($dato->val($i,1) != ''){
                $html .= "<tr>";
                // leemos columna por columna
                for ($j = 1; $j <= $dato->colcount($sheet_index=0); $j++) {
 
                    $value   = $dato->val($i,$j);
                    $html .="<td>".$value." </td>";
 
                    // Aqui podemos insertar cada fila del excel en una tabla Mysql
                }
                $html .="</tr>";
            }
        }
        $html .="</table>";  
 
        // Imprimimos el HMTL
 
        echo $html;
    }      
    
    
    
        /* no esta funcionando todavia - para las busqueda del trabajador por autocomplete*/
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


<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of trabajadores
 *
 * @author yfuentes
 */
class trabajador extends Controller {
    //put your code here

	var $busqueda_admin; /* usuarios gerentes o administradores */
	var $usuario; /* para saber el usuario lgueado y a que localidades tiene acceso */
	//var $usuario_admin; /* para saber el usuario lgueado es administrador*/
        var $usuario_gerente; /* para saber el usuario logueado es gerente */
        var $usuario_coordinador; /* para saber el usuario logueado es coordinador */
        var $usuario_administrador; /* para saber el usuario logueado es administrador de todos los sistemas oriente */ 
        var $localidades_usuario = array();
        var $busqueda_sia; /* usuarios que no sean administradores o gerentes */
	var $control; /* nro plantilla */
	var $contenido; /* para mostrar las plantillas en pantalla */
	var $buscar_por; /* variable para mostrar plantilla de busqueda por opciones y sus datos */
	var $pais;
        var $params; // variable para obtener la clase de la tabla parametros de configuracion
        var $limit; // parametro - nro de registros para mostrar los listados
        var $link; // parametro - nro de links para la paginacion
        var $trabajador_session;
        var $aplicacion;
        
        //tomar datos del excel
        var $new_localidad;
        var $new_gerencia;
        var $new_departamento;
        var $new_cargo;
        var $new_trabajador;
        // hasta aqui
        
        var $consul_trab;
        var $view;
        
	function __construct() {
		parent :: Controller();
		$this->control = 2;
		$this->usuario = '0';
		$this->contenido = "";
		$this->buscar_por = "";
                $this->trabajador_session = "trabajador";
		$this->load->library('form_validation');
                $this->load->library("plantilla");
                $this->lang->load('es','es');
                
                
		$this->busqueda = array (
                    'opcion0' => 'Todos',
                    'opcion1' => 'Cedula',
                    'opcion2' => 'Nombre',
                    'opcion3' => 'Cargo',
                    'opcion4' => 'Departamento',
                    'opcion5' => 'Gerencia',
                    'opcion6' => 'Proyecto',
		);                

                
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
                
                /*$this->usuario_admin = false;
                if ($this->usuario != "0") {
                    $this->usuario_admin = $this->usuario->esAdmin();
                }*/

                $this->usuario_gerente = false;
                $this->usuario_coordinador = false;
                $this->usuario_administrador = false;
                if ($this->usuario != "0") {
                    $this->usuario_gerente = $this->usuario->esGerente();
                    $this->usuario_coordinador = $this->usuario->esCoordinador();
                    $this->usuario_administrador = $this->usuario->esAdministrador();
                }
                
                /* Para el id de la aplicacion */        
                $this->aplicacion = $this->session->userdata('aplicacion');  
                
                $this->params=new TParametroConfiguracion();
                $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
                $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");        

                $this->load->library("auditoria");     
                
                /*
                $this->consul_trab= Doctrine::getTable('TTrabajador')
                    ->createQuery('t')
                    ->innerjoin('t.TAntecedenteLaborale a')
                    //->leftJoin('p.Comments c')
                    ->orderBy('t.cpk_cedula asc');
                    $this->view = new Doctrine_View($this->consul_trab, 'vw_trabajador_antecedente');
                    $this->view->create();
*/
                    
                
	}

	function index(){
            
            //$this->buscar(1);
            $this->buscar();
	}
        
        
	//function buscar($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $departamento = '0', $localidad = '0', $start = 0) {
	function buscar($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0) {
            
            /*$admin = false;
            if ($this->usuario != "0") {
            	$admin = $this->usuario->esAdmin();
            }*/
            
           /*
            $t = $this->session->userdata('trabajador');        
            if($t!= null){
                echo "entro1";
                echo $t->cpk_cedula;                    
            }                
               */     
            
            /*
            if ($ver == 1){
                $this->buscar_por = $this->buscar_por . $this->load->view("trabajadores/buscar_por.php", array (
                    "pagina" => $start,
                    "ver" => $ver,
                    "links" => $this->links,
                    "busqueda" => $this->busqueda_admin,
                    //"admin" => $admin
		), true);
		$this->listartrabajadorestodos($ver, $buscame, $cedula, $nombre, $departamento, $localidad, $start);
            }else{
                $this->buscar_por = $this->buscar_por . $this->load->view("trabajadores/buscar_por.php", array (
                    "pagina" => $start,
                    "ver" => $ver,
                    "links" => $this->links,
                    "busqueda" => $this->busqueda_sia,
                    //"admin" => $admin
		), true);
		$this->listartrabajadores($ver, $buscame, $cedula, $nombre, $departamento, $localidad, $start);
            }
*/
            
                $this->buscar_por = $this->buscar_por . $this->load->view("trabajadores/buscar_por.php", array (
                    "pagina" => $start,
                    "ver" => $ver,
                    "links" => $this->links,
                    "busqueda" => $this->busqueda,
                    //"admin" => $admin
		), true);
		//$this->listartrabajadores($ver, $buscame, $cedula, $nombre, $departamento, $localidad, $start);
		$this->listartrabajadores($ver, $buscame, $cedula, $nombre, $cargo, $departamento, $gerencia, $localidad, $start);
            
	}
        
        //function listartrabajadores($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $departamento = '0', $localidad = '0', $start = 0) {
        function listartrabajadores($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0) {

              if(!empty($this->localidades_usuario)){
                  
/*                  
                    //Doctrine_Manager :: getInstance()->setAttribute(Doctrine :: ATTR_PORTABILITY, Doctrine :: PORTABILITY_ALL ^ Doctrine :: PORTABILITY_EXPR);

                    // aqui se esta haciendo la consulta con un JOIN para que
                    // traiga todos los registros de la tabla trabajador
                    // que tengan registros en la tabla antecendentes 
                    // y que pertenezcan a un departamento especifico.                
                    $q = Doctrine_Query :: create();
                    //$q->from("TTrabajador t, t.TAntecedenteLaborale a, a.TCargo c, c.TCargoDepartamento cd, cd.TDepartamento d, d.TGerenciumDepartamento gd");
                    //modificado 181012
                    $q->from("TTrabajador t, t.TAntecedenteLaborale a");

                    //if ($this->usuario != 0){
                    $q->whereIn("a.cfkn_localidad", $this->localidades_usuario);
                    //}

                    $q->addWhere("t.c_estado<>?","R");
                    $q->addWhere("a.c_confurca=?",1);
                    $q->addWhere("a.c_trabajo_actual=?",1);
                    $q->addWhere("a.c_estado<>?","R");


                    switch ($buscame) {
                        case 'opcion1' :
                            {
                                if ($cedula != null && $cedula != "0") {
                                    $q->addWhere("t.cpk_cedula LIKE '%$cedula%'");
                                }
                            }
                        break;
                        case 'opcion2' :
                            {
                                if ($nombre != null && $nombre != "0") {
                                    $q->addWhere("t.c_nombre LIKE '%$nombre%'");
                                }
                            }
                        break;

                        case 'opcion3' :
                            {
                                //modificado 021012
                                if ($cargo != null && $cargo != "0") {
                                    $q->addWhere("a.cfkn_cargo_confurca=?",$cargo);
                                }
                            }
                        break;                    
                        
                        case 'opcion4' :
                            {
                                //modificado 021012
                                if ($departamento != null && $departamento != "0") {
                                    $q->addWhere("a.cfkn_departamento=?",$departamento);
                                }
                            }
                        break;                    

                        case 'opcion5' :
                            {
                                if ($gerencia != null && $gerencia != "0") {
                                    //$q->addWhere("gd.cfkn_gerencia=?",$gerencia);
                                    $q->addWhere("a.cfkn_gerencia=?",$gerencia);
                                }
                            }
                        break;      

                        case 'opcion6' :
                            {
                                if ($localidad != null && $localidad != "0") {
                                    $q->addWhere("a.cfkn_localidad=?",$localidad);
                                }
                            }
                        break;

                    }


                    //echo $q->getSql();
                    $q->orderBy("t.cpk_cedula asc");
                    $trabajadores_todos = $q->execute();
                    $q->limit($this->limit)->offset($start);
                    $t_trabajadorDAO = $q->execute();                  
                  
                  
*/                  
            
                    //Doctrine_Manager :: getInstance()->setAttribute(Doctrine :: ATTR_PORTABILITY, Doctrine :: PORTABILITY_ALL ^ Doctrine :: PORTABILITY_EXPR);

                    // aqui se esta haciendo la consulta con un JOIN para que
                    // traiga todos los registros de la tabla trabajador
                    // que tengan registros en la tabla antecendentes 
                    // y que pertenezcan a un departamento especifico.                
                    $q = Doctrine_Query :: create();
                    //$q->from("TTrabajador t, t.TAntecedenteLaborale a, a.TCargo c, c.TCargoDepartamento cd, cd.TDepartamento d, d.TGerenciumDepartamento gd");
                    //modificado 181012
//                    $q->from("TTrabajador t, t.TAntecedenteLaborale a");
                   $q->from("VwTrabajadorAntecedente ta");

                    //if ($this->usuario != 0){
                    $q->whereIn("ta.id_proyecto", $this->localidades_usuario);
                    $q->addWhere("ta.c_activo=?", 1); //el proyecto este activo

                    //}

                    //$q->addWhere("ta.c_activo=?",1);
                    $q->addWhere("ta.estado_trab<>?","R");
                    $q->addWhere("ta.confurca=?",1);
                    $q->addWhere("ta.trabajo_actual=?",1);
                    $q->addWhere("ta.estado_al<>?","R");


                    switch ($buscame) {
                        case 'opcion1' :
                            {
                                if ($cedula != null && $cedula != "0") {
                                    $q->addWhere("ta.cpk_cedula LIKE '%$cedula%'");
                                }
                            }
                        break;
                        case 'opcion2' :
                            {
                                if ($nombre != null && $nombre != "0") {
                                    $q->addWhere("ta.c_nombre LIKE '%$nombre%' or ta.c_apellido LIKE '%$nombre%'");
                                }
                            }
                        break;

                        case 'opcion3' :
                            {
                                //modificado 021012
                                if ($cargo != null && $cargo != "0") {
                                    $q->addWhere("ta.id_cargo=?",$cargo);
                                }
                            }
                        break;                    
                        
                        case 'opcion4' :
                            {
                                //modificado 021012
                                if ($departamento != null && $departamento != "0") {
                                    $q->addWhere("ta.id_depto=?",$departamento);
                                }
                            }
                        break;                    

                        case 'opcion5' :
                            {
                                if ($gerencia != null && $gerencia != "0") {
                                    //$q->addWhere("gd.cfkn_gerencia=?",$gerencia);
                                    $q->addWhere("ta.id_gerencia=?",$gerencia);
                                }
                            }
                        break;      

                        case 'opcion6' :
                            {
                                if ($localidad != null && $localidad != "0") {
                                    $q->addWhere("ta.id_proyecto=?",$localidad);
                                }
                            }
                        break;

                    }

                    //echo $q->getSql();
                    $q->orderBy("ta.cpk_cedula asc");
                    $trabajadores_todos = $q->execute();
                    $q->limit($this->limit)->offset($start);
                    $t_trabajadorDAO = $q->execute();                  
                    
                    
                   /*$t_DAO = Doctrine::getTable("VwTrabajadorAntecedente");
                    $t_trabajadorDAO = $t_DAO->findAll();*/
                    
                    
               } else{
                   $trabajadores_todos =  0;
                   $t_trabajadorDAO = null;
               }
                                       
		$this->load->library('pagination');
                
                //$config['base_url'] = site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad");
                $config['base_url'] = site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad");
                $config['total_rows'] = sizeof($trabajadores_todos);
                $config['per_page'] = $this->limit;
                $config['num_links'] = $this->link;
                $config['uri_segment'] = 11;             
                $config['first_link'] = $this->lang->line("primero");
                $config['last_link'] = $this->lang->line("ultimo");
                $this->pagination->initialize($config);
                
                /*
		$this->contenido = $this->contenido . $this->load->view("trabajadores/buscar_por.php", array (
				"ver" => $ver,
				"pagina" => $start,
				"links" => $this->links,
				//"busqueda" => $this->busqueda,
				"admin" => $admin
			), true);
                 * 
                 */
                
                //$url = $ver."/".$buscame."/".$cedula."/".$nombre."/".$gerencia."/".$localidad;
                $url = $ver."/".$buscame."/".$cedula."/".$nombre."/".$cargo."/".$departamento."/".$gerencia."/".$localidad."/".$start;
                           
                /*if (!$this->usuario_gerente && !$this->usuario_coordinador && !$this->usuario_administrador){
                    $links=array(
                        //"agregar"=>"noticia/cargar_form",
                        //"eliminar"=>"noticia/eliminar",
                        //"modificar"=>"noticia/cargar_form",
                        "detalles"=>"trabajador/detalle_trabajador/".$url,
                        "seleccionar"=>"trabajador/seleccionar_trabajador/".$url
                    );      
                
                }else{*/
                    
                    $links=array(
                        "agregar"=>"trabajador/agregar/".$url,
                        //"eliminar"=>"noticia/eliminar",
                        "modificar"=>"trabajador/modificarTrabajador/".$url,
                        "detalles"=>"trabajador/detalle_trabajador/".$url,
                        "seleccionar"=>"trabajador/seleccionar_trabajador/".$url
                    );      
                    
                //}
                
                /*
		$consulta = $this->admingenerator->generaradmin($t_trabajadorDAO, "cpk_cedula", array("cpk_cedula","c_nombre","c_apellido","c_sexo","c_estado"),
                                                "Listado de Trabajadores", $links, "c_activo", array("Cedula","Nombre","Apellido","Sexo","Estatus"), "h3", true, -1, false);

		$this->contenido = $this->buscar_por . $consulta . $this->pagination->create_links();;
                
                $menu = $this->plantilla->crearmenu(1);            
                $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
                */

                $informacion=array(
                    "links"=>$links,
                    //"admin" => $this->usuario_admin,
                    //"gerente" => $this->usuario_gerente,
                    "t_trabajadoresDAO"=>$t_trabajadorDAO
                );
                
                
                //if (!$this->usuario_admin){
                   $menu = $this->plantilla->crearmenu(1);
                /*}else{
                    $menu = $this->plantilla->crearmenu(3);
                }*/

                $this->contenido = $this->contenido . $this->buscar_por;
                $this->contenido = $this->contenido . $this->load->view("trabajadores/listar_trabajadores",$informacion,true);
                $this->contenido = $this->contenido . $this->pagination->create_links();
                $this->plantilla->crearplantilla($this->control, $this->contenido, $menu, true);


/*		$admin = false;
		if ($this->usuario != null && $this->usuario != "0") {
			$admin = $this->usuario->esAdmin();
		}

		$info['admin'] = $admin;*/

		/* PREGUNTANDO SI ESTAS EN EL GESTOR */
                /*
		$this->load->library("plantilla");
		if ($this->usuario != null) {

			if ($admin) { //administrador
				$this->plantilla->crearplantilla($this->control, $this->contenido, "", true);
			} else {
				$this->plantilla->crearplantilla($this->control, $this->contenido, "");
			}
		} else {
			$this->plantilla->crearplantilla($this->control, $this->contenido, "");
		}
                */

	}
         
        
    function agregar($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start=0) {

        
        $estado_civil = array(
                'S' => 'Soltero',
                'C' => 'Casado',
                'D' => 'Divorciado',
                'V' => 'Viudo'
        ); 
        $info["estado_civil"]=$estado_civil;
        $info["select_estado_civil"]="";
        
        $grupo_sangre = array(
                'O+' => 'O+',
                'O-' => 'O-',
                'A+' => 'A+',
                'A-' => 'A-',
                'B+' => 'B+',
                'B-' => 'B-',
                'AB+' => 'AB+',
                'AB-' => 'AB-'            
        );      
        $info["grupo_sangre"]=$grupo_sangre;
        $info["select_grupo_sangre"]="";        

        $nivel_educativo=Doctrine_Query::create()
        ->from("TNivelEducativo ne")
        ->where("ne.c_activo=?",1)
        ->execute();
        $info["nivel_educativo"] = $nivel_educativo;
        $info["select_nivel_educativo"] = 1;

        $info["nombre"]="";
        $info["apellido"]="";
        $info["fecha_nacimiento"]="";
        $info["lugar_nacimiento"]="";
        $info["nacionalidad"]="V";
        $info["direccion"]="";
        $info["telefono"]="";
        $info["num_hijo"]="";
        $info["correo"]="";
        $info["sexo"]="M";
        $info["dominio_mano"]="D";
        $info["profesion"]="";
        $info["trabajador"]="";
        $info["estado"]="A";
        
        $info["accion"] = "Agregar";
        $info["trabajador"] = "";
        $info["start"]=$start;
        //$info["irdetalle"]= "trabajador/agregarAntecedente/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start";
        //$info["base_url"]= site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start");
        $info["irdetalle"]= "trabajador/agregarAntecedente/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start";
        $info["base_url"]= site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start");
         
        
        $this->contenido.= $this->load->view("trabajadores/trabajador_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
    }


    
    function guardar() {
        
        
        // validar que el nombre de la localidad no sea repetido
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $name     = $_FILES['file']['name'];
        $tname    = $_FILES['file']['tmp_name'];
        
        if ($name <> ""){     
            $this->importar_excel_datos_trabajadores($name, $tname);
        }else{
            
            $accion = $this->input->post("accion");
            $detalle = $this->input->post("irdetalle");
            if ($accion == "Agregar")
                $this->form_validation->set_rules("cedula", "Cedula", "required|numeric|callback__verificarTrabajadorRegistrado");
            $this->form_validation->set_rules("nombre", "Nombre", "required|alfhanumeric");
            $this->form_validation->set_rules("apellido", "Apelido", "required|alfhanumeric");
            
            $this->form_validation->set_rules('fecha_nacimiento', "Fecha Nacimiento");
            $this->form_validation->set_rules("lugar", "Lugar de Nacimiento");
            $this->form_validation->set_rules("nacionalidad", "Nacionalidad");
            $this->form_validation->set_rules("estado_civil", "Estado Civil");
            $this->form_validation->set_rules("nivel_educativo", "Nivel Educativo");
            $this->form_validation->set_rules("direccion", "Direccion");
            $this->form_validation->set_rules("telefono", "Telefonos");
            $this->form_validation->set_rules("num_hijo", "Nro. de Hijos");
            $this->form_validation->set_rules("correo", "Correo", "valid_email");
            $this->form_validation->set_rules("grupo_sangre", "Grupo Sanguineo");
            //$this->form_validation->set_rules("edad", "Edad", "required");
            $this->form_validation->set_rules("sexo", "Sexo");
            $this->form_validation->set_rules("profesion", "Profesion");
            $this->form_validation->set_rules("dominio_mano", "Dominio de la Mano");
            $this->form_validation->set_rules("c_activo", "Activo");
            //$this->form_validation->set_message("required","El campo %s es obligatorio");

            //validando accidente ya registrado
            $this->form_validation->set_message('_verificarTrabajadorRegistrado', "El Trabajador ya se encuentra registrado.");


            //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
            $validacion = $this->form_validation->run();

            if ($validacion == false){  //si hay error en los datos

                $this->agregar();

            }else{ // si todos los datos estan correctos

                $cedula = $this->input->post("cedula");
                //creando registro nuevo registro de accidentes
                if ($accion == "Agregar"){
                    $trabajador = new TTrabajador();
                    $trabajador->cpk_cedula=$cedula;                        
                    $sqlanterior = NULL;
                }
                    //Buscado Registro de Accidente a Modificar
                //if (($accion == "Modificar") or ($accion == "Ver"))
                if ($accion == "Modificar"){
                    $trabajador = $this->buscartrabajador($cedula);
                    $sqlanterior = $trabajador->exportTo('yml');
                }

                /* registrar datos basicos */
                $trabajador->c_nombre=$this->input->post("nombre");
                $trabajador->c_apellido=$this->input->post("apellido");
		if ($this->input->post("fecha_nacimiento") != ""){
					$trabajador->c_fecha_nacimiento=date('Y-m-d', strtotime($this->input->post("fecha_nacimiento")));
					$trabajador->c_edad=$this->calcular_edad($this->input->post("fecha_nacimiento"));
		}else{
					$trabajador->c_fecha_nacimiento=NULL;
					$trabajador->c_edad=0;
			}
                $trabajador->c_lugar_nacimiento=$this->input->post("lugar");
                $trabajador->c_nacionalidad = $this->input->post("nacionalidad");
                $trabajador->c_estado_civil = $this->input->post("estado_civil");
                $trabajador->cfkn_nivel_educativo = $this->input->post("nivel_educativo");
                $trabajador->c_direccion =$this->input->post("direccion");
                $trabajador->c_telefonos=$this->input->post("telefono");
                $trabajador->c_num_hijos=$this->input->post("num_hijo");
                $trabajador->c_correo=$this->input->post("correo");
                $trabajador->c_grupo_sanguineo=$this->input->post("grupo_sangre");
                $trabajador->c_sexo=$this->input->post("sexo");
                $trabajador->c_diestro = $this->input->post("dominio_mano");
                $trabajador->c_profesion=$this->input->post("profesion");
                $trabajador->c_estado=$this->input->post("estado");

                
                try {
                
                    $trabajador->save();
                    $sqlactual = $trabajador->exportTo('yml');
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", " t_trabajador", $trabajador->cpk_cedula, "cpk_cedula", $sqlanterior, $sqlactual);                            
                    if ($auditoria != ""){
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en t_trabajador Id_Nro = $trabajador->cpk_cedula, no se registro."."<br>".$auditoria;
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                        return;
                    }         
                    
                } catch (Doctrine_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "No se registro el trabajador."."<br>".$e->getMessage();
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;
                }                

                
                $mensaje = array(
                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                    "mensaje_exito"=>"El registro del trabajador se ha realizado satisfactoriamente.",
                    "ir_a"=>$detalle."/".$trabajador->cpk_cedula,
                    "mensaje_enlace"=>"Ir -> Agregar Antecedente"
                );

                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);


                $menu = $this->plantilla->crearmenu(1);            
                $this->plantilla->crearplantilla($this->control, $this->contenido,$menu);        
            } 
        }
    }
        
    
    // funcion que verifica si este trabajador ya ha sido registrado
    function _verificarTrabajadorRegistrado($cedula)
    {
        //verificando en la tabla trabajador
        $trabajador=Doctrine_Query::create()
        ->from("TTrabajador t")
        ->where("t.cpk_cedula=?",$cedula)
        ->execute();
        //-----

        $tamaÃ±o = $trabajador->count();

        if ($tamaÃ±o > 0){
            return false;
        }else{
            return true;
        }

    }        
    
    
    //function agregarAntecedente($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $departamento = '0', $localidad = '0', $start=0) {
    function agregarAntecedente($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start=0, $id_trabajador) {

        $this->sessionoff_trabajador();   
        $this->sessionon_trabajador($id_trabajador);        

        $nomina = array(
                'D' => 'Diaria',
                'M' => 'Mensual',
                'G' => 'Gerencial',
        ); 
        $info["nomina"]=$nomina;
        $info["select_nomina"]="";

        $info["turno_trabajo"]="D";
        $info["situacion_laboral"]="EF";
        
        $estado = array(
                'A' => 'Activo',
                'R' => 'Retirado',
                'V' => 'Vacaciones'
        ); 
        $info["estado"]=$estado;
        $info["select_estado"]="A";
        
       /* selecciona las localidades donde se va a registrar el antecedente del trabajador */
        /* que coincida con las localidades a las que tiene acceso el usuario administrador */
       $l=Doctrine_Query::create()
                ->from("TLocalidad l")
        	->where("l.c_activo=?",1)
                ->whereIn("l.cpk_localidad", $this->localidades_usuario)
                ->orderBy("l.c_nombre asc")
                ->execute();
       $info["localidad"] = $l;
       /* no selecciona ninguna localidad de la lista por defecto*/
       $info["select_localidad"] = "";
       
       
/*       
       //selecciona las localidades donde se va a registrar el antecedente del trabajador 
        //que coincida con las localidades a las que tiene acceso el usuario administrador 
       $cargos=Doctrine_Query::create()
                ->from("TCargo c, c.TCargoDepartamento cd, cd.TDepartamento d, d.TGerenciumDepartamento gr, gr.TGerencium g, g.TLocalidadGerencium lg")
        	->where("c.c_activo=?",1)
                ->whereIn("lg.cfkn_localidad", $this->localidades_usuario)
                ->orderBy("c.c_nombre asc")
                ->execute();
       
       $info["cargo"] = $cargos;
       // no selecciona ninguna localidad de la lista por defecto
       $info["select_cargo"] = "";
*/        
        
        $info["empresa"]="";
        $info["direccion"]="";
        $info["telefono"]="";
        //$info["fechaingreso"]="";
        $info["fechaegreso"]="";
        $info["cargoexterno"]="";
        $info["departamento"]="";
        $info["jefedepto"]="";
        $info["supervisor"]="";
        $info["anosexp"]="";
        $info["salario"]="";
        $info["actual"]=1;
        
        $info["lugar"] = 1;
        $info["accion"] = "Agregar";
        $info["trabajador"] = $id_trabajador;
        $info["antecedente"] = "";
        $info["start"]=$start;
        
        //$info["datosbusqueda"]= "/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id_trabajador";
        //$info["base_url"]= site_url("trabajador/detalle_trabajador/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start/$id_trabajador");
        $info["base_url"]= site_url("trabajador/detalle_trabajador/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id_trabajador");
        $this->contenido.= $this->load->view("trabajadores/antecedente_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
    }


    
    function guardarAntecedente(){
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $accion = $this->input->post("accion");
        $lugar = $this->input->post("lugar");
        $cedula = $this->input->post("trabajador");
        
        if ($accion == "Agregar")
            $this->form_validation->set_rules('fechaingreso', "Fecha Ingreso", 'required|callback__verificarAntecedenteRegistrado');

        if ($lugar == 1){
            $this->form_validation->set_rules("localidad", "Proyecto", "required");
            $this->form_validation->set_rules("gerencias", "Gerencia", "required");
            $this->form_validation->set_rules("departamentos", "Departamento", "required");
            $this->form_validation->set_rules("cargos", "Cargo", "required");
        }else{
            //$this->form_validation->set_rules("empresa", "Empresa", "required|alfhanumeric");
            //$this->form_validation->set_rules("direccion", "Direccion", "required|alfhanumeric");
            //$this->form_validation->set_rules("telefono", "Telefonos", "required|alfhanumeric");
            $this->form_validation->set_rules("cargoexterno", "Cargo", "required|alfhanumeric");
            $this->form_validation->set_rules("departamento", "Departamento", "required|alfhanumeric");
        }
        
        //$this->form_validation->set_rules('fechaegreso', "Fecha Egreso", 'required|callback__verificarAntecedenteRegistrado');
        $this->form_validation->set_rules("jefedepto", "Jefe de Departamento", "alfhanumeric");
        $this->form_validation->set_rules("supervisor", "Supervisor", "alfhanumeric");
        $this->form_validation->set_rules("anosexp", "Anos de Experiencia", "numeric");
        $this->form_validation->set_rules("salario", "Salario", "numeric");
        $this->form_validation->set_rules("anosexp", "Telefonos", "numeric");
        $this->form_validation->set_rules("nomina", "Nomina");
        $this->form_validation->set_rules("turno_trabajo", "turno trabajo");
        $this->form_validation->set_rules("situacion_laboral", "situacion laboral");
        $this->form_validation->set_rules("estado", "Estado", "required");
        $this->form_validation->set_rules("trabajador", "Trabajador");
        $this->form_validation->set_rules("antecedente", "Antecedente");
        $this->form_validation->set_rules("datosbusqueda", "DatosBusqueda");
        
        
        //$this->form_validation->set_rules("actual", "Activo", "required");
        //$this->form_validation->set_message("required","El campo %s es obligatorio");
        
        //validando antecedente ya registrado
        $this->form_validation->set_message('_verificarAntecedenteRegistrado', "El Antecedente ya se encuentra registrado.");
        
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->agregarAntecedente();
            
        }else{ // si todos los datos estan correctos

            
            //creando registro nuevo registro de antecedentes
            if ($accion == "Agregar"){
                $antecedente = new TAntecedenteLaborale();
                $antecedente->cpk_antecedentes=$antecedente->cpk_antecedentes;
                $antecedente->cfkn_cedula=$cedula;
                $sqlanterior = NULL;
            }
            if ($accion == "Modificar"){
                $antecedente = $this->buscarantecedente($this->input->post("antecedente"));
                $sqlanterior = $antecedente->exportTo('yml');
            }
            
            /*
            //Buscado Registro de Antecedente a Modificar
            if ($accion == "Modificar"){
                $antecedente = $this->buscarantecedente($this->input->post("antecedente"));
            }                
*/
            if ($lugar == 1){ // datos si trabaja es en confurca
                $antecedente->cfkn_localidad=$this->input->post("localidad");
                $antecedente->cfkn_gerencia=$this->input->post("gerencias");                
                $antecedente->cfkn_departamento=$this->input->post("departamentos");                
                $antecedente->cfkn_cargo_confurca=$this->input->post("cargos");                
                $antecedente->c_confurca=1;
            }
            
            if ($lugar == 2){ // datos si el trabajo es externo
                $antecedente->c_empresa=$this->input->post("empresa");
                $antecedente->c_direccion = $this->input->post("direccion");
                $antecedente->c_telefonos =$this->input->post("telefono");
                $antecedente->c_departamento =$this->input->post("departamento");
                $antecedente->c_cargo_externo=$this->input->post("cargoexterno");                
                $antecedente->c_confurca=0;
            }
            
            //registrar datos basicos
            $fecha_ingreso = $this->input->post("fechaingreso");
            if(trim($fecha_ingreso)!="" && $fecha_ingreso!="00-00-0000"){
               $antecedente->c_fecha_ingreso =date('Y-m-d', strtotime($fecha_ingreso));
            }else{
                $antecedente->c_fecha_ingreso = null;
            }
            
            $fecha_egreso = $this->input->post("fechaegreso");
            if(trim($fecha_egreso)!="" && $fecha_egreso!="00-00-0000"){
               $antecedente->c_fecha_egreso =date('Y-m-d', strtotime($fecha_egreso));
            }else{
                $antecedente->c_fecha_egreso = null;
            }
            
            $antecedente->c_jefe_depto=$this->input->post("jefedepto");
            $antecedente->c_supervisor=$this->input->post("supervisor");
            //$antecedente->c_salario=$this->input->post("salario");
            $antecedente->c_nomina=$this->input->post("nomina");
            $antecedente->c_turno_trabajo=$this->input->post("turno_trabajo");
            $antecedente->c_situacion_laboral=$this->input->post("situacion_laboral");
            $antecedente->c_anos_experiencia=$this->input->post("anosexp");
            
            $antecedente->c_estado=$this->input->post("estado");
            $antecedente->c_trabajo_actual=$this->input->post("actual");
            
            try{
                    $antecedente->save();
                    $sqlactual = $antecedente->exportTo('yml');
                    $auditoria = $this->auditoria->crearauditoria($this->control, 1, $this->aplicacion, $this->usuario->cpk_usuario, "REGISTRAR/MODIFICAR", " t_antecedentes_laborales", $antecedente->cpk_antecedentes, "cpk_antecedentes && cfkn_cedula", $sqlanterior, $sqlactual);                            
                    if ($auditoria != ""){
                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                        $mensaje['mensaje_error'] = "La Auditoria REGISTRAR/MODIFICAR en  t_antecedentes_laborales Id_Nro = $antecedente->cpk_antecedentes, no se registro."."<br>".$auditoria;
                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                        return;
                    }         
                    
            } catch (Doctrine_Connection_Mysql_Exception $e) {
                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                    $mensaje['mensaje_error'] = "No se registro el trabajador."."<br>".$e->getMessage();
                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                    return;
            }                
            
           
            $this->sessionoff_trabajador();   
            
            $mensaje = array(
                "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                "mensaje_exito"=>"El registro del antecedente se ha realizado satisfactoriamente.",
                "ir_a"=>$this->input->post("base_url"),
                "mensaje_enlace"=>$this->lang->line('aceptar')
            );

            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);

            
            $menu = $this->plantilla->crearmenu(1);            
            $this->plantilla->crearplantilla($this->control, $this->contenido,$menu);        
        } 
    }
        
    
    // funcion que verifica si el antecedente del trabajador ya ha sido registrado
    function _verificarAntecedenteRegistrado($fecha)
    {
        //verificando en la tabla trabajador
        $trabajador=Doctrine_Query::create()
        ->from("TAntecedenteLaborale a")
        ->where("a.cfkn_cedula=?",$this->trabajador_session->cpk_cedula)
        ->where("a.c_fecha_ingreso=?",$fecha)
        ->execute();
        //-----

        $tamaÃ±o = $trabajador->count();

        if ($tamaÃ±o > 0){
            return false;
        }else{
            return true;
        }

    }        
    
    
    
    
     function buscarantecedente($id) {
        return 	$a = Doctrine :: getTable("TAntecedenteLaborale")->findOneByCpk_antecedentes($id);

    }      
    
     function buscartrabajador($cedula) {
        return $t = Doctrine :: getTable("TTrabajador")->findOneByCpk_cedula($cedula);
    }      
        
        
    //function detalle_trabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $gerencia = '0', $localidad = '0', $start = 0, $id){
    function detalle_trabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0, $id=0){
        
	$trabajador = $this->buscartrabajador($id);
        
        //$cliente = $this->buscarCliente($id);

        $informacion = array(
            "trabajador"=>$trabajador,
            //"admin" => $this->usuario_admin,
            //"base_url"=> site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start/$id"),
            //"url_antecedente"=> site_url("trabajador/agregarAntecedente/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start/$id")
            "base_url"=> site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id"),
            "url_antecedente"=> site_url("trabajador/agregarAntecedente/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id"),
            "url_mod_antecedente"=> site_url("trabajador/modificarAntecedente/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id")

            /*"links"=>$this->links,*/
            /*"titulo_opciones"=>$this->lang->line("usuario_etiqueta_adm_ordenes")*/
        );

/*
        //registrando la auditoria
        /*
        $this->load->library("auditoria");
        $this->auditoria->crearauditoria($this->user, "Ver Detalle de Cliente", "TSuscripcion", $id);
*/
              
        $this->contenido = $this->contenido . $this->load->view("trabajadores/detalle_trabajador",$informacion,true);
        //$this->
        //contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1);            
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
        
    }        
        
    
    function modificarTrabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start=0,$id) {
        $this->mostrar_informacion($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start,$id,"Modificar");
    }
    
    //function mostrar_informacion($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start,$id, $accion) {
    function mostrar_informacion($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start,$id, $accion) {
        
        try {
            $trabajador = $this->buscartrabajador($id);
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->load->library("plantilla");
            $this->plantilla->crearplantilla(1, $contenido, "",true);
            return;
        }
        
            
        $data["cedula"] = $trabajador->cpk_cedula;
        $data["nombre"] = $trabajador->c_nombre;
        $data["apellido"] = $trabajador->c_apellido;
		if ($trabajador->c_fecha_nacimiento != NULL){
			$data["fecha_nacimiento"] = date('d-m-Y', strtotime($trabajador->c_fecha_nacimiento));
			$data["edad"] = $trabajador->c_edad;
		}else{
			$data["fecha_nacimiento"] = "";
		    $data["edad"] = 0;
		}		
        $data["lugar"] = $trabajador->c_lugar_nacimiento;
        $data["nacionalidad"] = $trabajador->c_nacionalidad;
        $data["direccion"] = $trabajador->c_direccion;
        $data["telefono"] = $trabajador->c_telefonos;
        $data["num_hijo"] = $trabajador->c_num_hijos;
        $data["correo"] = $trabajador->c_correo;
        $data["sexo"] = $trabajador->c_sexo;
        $data["dominio_mano"] = $trabajador->c_diestro;
        $data["profesion"] = $trabajador->c_profesion;
        $data["estado"] = $trabajador->c_estado;
        
        $estado_civil = array(
                'S' => 'Soltero',
                'C' => 'Casado',
                'D' => 'Divorciado',
                'V' => 'Viudo'
        ); 
        $data["estado_civil"]=$estado_civil;
        $data["select_estado_civil"] = $trabajador->c_estado_civil;
        
        $grupo_sangre = array(
                'O+' => 'O+',
                'O-' => 'O-',
                'A+' => 'A+',
                'A-' => 'A-',
                'B+' => 'B+',
                'B-' => 'B-',
                'AB+' => 'AB+',
                'AB-' => 'AB-'            
        );      
        $data["grupo_sangre"]=$grupo_sangre;
        $data["select_grupo_sangre"] = $trabajador->c_grupo_sanguineo;
        
        $nivel_educativo=Doctrine_Query::create()
        ->from("TNivelEducativo ne")
        ->where("ne.c_activo=?",1)
        ->execute();
        $data["nivel_educativo"] = $nivel_educativo;
        $data["select_nivel_educativol"] = $trabajador->cfkn_nivel_educativo;
        
        $data["accion"] = "Modificar";
        $data["trabajador"] = $trabajador->cpk_cedula;
        $data["start"]=$start;
        $data["irdetalle"]= "trabajador/detalle_trabajador/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start";
        //$data["base_url"]= site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start");
        $data["base_url"]= site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start");

        
        
        
        $this->contenido = $this->contenido . $this->load->view("trabajadores/trabajador_formulario",$data,true);

        $menu = $this->plantilla->crearmenu(1);            
        $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
        
    }
    
    
    function modificarAntecedente($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start=0,$id = '0', $id_antecedente = '0') {
        
        //echo $ver.$buscame.$cedula.$nombre.$cargo.$departamento.$gerencia.$localidad.$start.$id.$id_antecedente;
        
        $nomina = array(
                'D' => 'Diaria',
                'M' => 'Mensual',
                'G' => 'Gerencial',
        ); 
        $info["nomina"]=$nomina;

        $estado = array(
                'A' => 'Activo',
                'R' => 'Retirado',
                'V' => 'Vacaciones'
        ); 
        $info["estado"]=$estado;
        
       /* selecciona las localidades donde se va a registrar el antecedente del trabajador */
        /* que coincida con las localidades a las que tiene acceso el usuario administrador */
       $l=Doctrine_Query::create()
                ->from("TLocalidad l")
        	->where("l.c_activo=?",1)
                ->whereIn("l.cpk_localidad", $this->localidades_usuario)
                ->orderBy("l.c_nombre asc")
                ->execute();
       $info["localidad"] = $l;

       
        try {
            $antecedente = $this->buscarantecedente($id_antecedente);
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->getMessage();
            $this->contenido.= $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
            return;
        }
        
        if ($antecedente->c_confurca == 1){
            $info["lugar"] = '1';    
            $info["select_localidad"] = $antecedente->cfkn_localidad;
            $info["select_gerencia"] = $antecedente->cfkn_gerencia;
            $info["select_departamento"] = $antecedente->cfkn_departamento;
            $info["select_cargo"] = $antecedente->cfkn_cargo_confurca;
        }else{
            $info["lugar"] = '2';                
            $info["departamento"] = $antecedente->cfkn_departamento;
            $info["jefedepto"] = $antecedente->cfkn_gerencia;
            $info["supervisor"] = $antecedente->cfkn_localidad;
            $info["cargoexterno"] = $antecedente->cfkn_cargo_confurca;
            $info["empresa"] = $antecedente->cfkn_cargo_confurca;
            $info["direccion"] = $antecedente->cfkn_cargo_confurca;
            $info["telefono"] = $antecedente->cfkn_cargo_confurca;
            $info["direccion"] = $antecedente->cfkn_cargo_confurca;
        }
        
        $info["fechaingreso"] = date('d-m-Y', strtotime($antecedente->c_fecha_ingreso));
        if ($antecedente->c_fecha_egreso == null){
            $info["fechaegreso"] = "";
        }else{
            $info["fechaegreso"] = date('d-m-Y', strtotime($antecedente->c_fecha_egreso));
        }
        $info["anosexp"] = $antecedente->c_anos_experiencia;
        $info["select_nomina"] = $antecedente->c_nomina;
        $info["turno_trabajo"] = $antecedente->c_turno_trabajo;
        $info["situacion_laboral"] = $antecedente->c_situacion_laboral;
        $info["select_estado"] = $antecedente->c_estado;
        $info["actual"] = $antecedente->c_trabajo_actual;
        

        $info["accion"] = "Modificar";
        $info["trabajador"] = $id_trabajador;
        $info["antecedente"] = $id_antecedente;
        $info["start"]=$start;
        
        $info["base_url"]= site_url("trabajador/detalle_trabajador/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id");
        $this->contenido.= $this->load->view("trabajadores/antecedente_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                
    }
    
    
    //para llenar el combo de localidad en la vista trabajadores/buscar_por.php a partir de la seleccion de la opcion a consultar "por localidad"
    //function consulta_departamentos($pais=0){ // para la vista de suscripcion
    //function consulta_trabajador_cedula($cedula){
    function consulta_trabajador_cedula(){

        //if ($cedula == 0){
            $cedula=$this->input->post("e");
        //}

        
    	$trabajador=Doctrine_Query::create()
                //->select("t.cpk_cedula, t.c_nombre, t.c_apellido")
                ->from("TAntecedenteLaborale a")
                ->where("a.cfkn_cedula=?",$cedula)
                ->addWhere("a.c_estado<>?","R")
                ->addWhere("a.c_confurca=?",1)
                ->addWhere("a.c_trabajo_actual=?",1)
                ->whereIn("a.cfkn_localidad", $this->localidades_usuario)
                ->execute()->getFirst();                
        
/*    	$trabajador=Doctrine_Query::create()
                ->from("TTrabajador t, t.TAntecedenteLaborale a")
                ->where("t.cpk_cedula=?",$cedula)
                ->whereIn("a.cfkn_localidad", $this->localidades_usuario)
                ->addWhere("a.c_estado=?","A")
                ->execute()->getFirst();  
*/        
        $data = array(
                'name' => 'nombre',
                'id' => 'nombre',
                //'value' => $trabajador->c_nombre." ".$trabajador->c_apellido
                'value' => $trabajador->TTrabajador->c_nombre." ".$trabajador->TTrabajador->c_apellido
                /*'style' => 'width:100px'       */
        );

            
        /* quitar trabajador de session*/
        $this->sessionoff_trabajador();
        
        if ($trabajador!=null && sizeof($trabajador)>0){
            /* color nuevo trabajador seleccionado en session*/
            $this->sessionon_trabajador($trabajador);        
        }

        echo form_input($data);      
        
    }
    
    
    function eliminar_trabajador_seleccionado(){

        /* quitar trabajador de session*/
        $this->sessionoff_trabajador();            
        
    }    
    

        //para llenar el combo de localidad en la vista trabajadores/buscar_por.php a partir de la seleccion de la opcion a consultar "por localidad"
    //function consulta_departamentos($pais=0){ // para la vista de suscripcion
    function consulta_trabajador_nombre($nombre){

        if ($nombre == 0){
            $nombre=$this->input->post("e");
        }

	$q=Doctrine_Query::create();
	$q->from("TTrabajador t");
	$q->where("t.c_nombre LIKE '%$nombre%'");
	$q->orderBy("m.c_nombre");
	$trabajador=$q->execute();
        
        $data = array(
            'name' => 'cedula',
            'id' => 'cedula',
            'value' => $trabajador->cpk_cedula
            /*'style' => 'width:100px'       */
        );
        echo form_input($data);      
    }


//pra llebar combo cargos        
    function consulta_cargos($crgo=0){

        //if ($crgo == 1){
        $id_departamento=$this->input->post("id_departamento");
        //}
        $select_cargo = $this->input->post("select_cargo");
        
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TCargo c, c.TCargoDepartamento cd, cd.TDepartamento d, d.TGerenciumDepartamento gr, gr.TGerencium g, g.TLocalidadGerencium lg");
        $q->distinct(true);
	$q->where("c.c_activo=?",1);
        if ($crgo == 1){
            $q->where("cd.cfkn_departamento=?", $id_departamento);  
        }else{
            $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
        }
        $q->orderBy("c.c_nombre asc");
	$cargos = $q->execute();
        
        $crg=array();
        //if ($pais == ""){
            $crg[""]= "Seleccionar";
        //}
        foreach ($cargos as $resultado){
            $crg[$resultado->cpk_cargo]= $resultado->c_nombre;
        }
        
        $js = 'id="cargos"';

        echo form_dropdown("cargos", $crg,$select_cargo,$js);
    }
    
    
        
    //para llenar el combo de localidad en la vista trabajadores/buscar_por.php a partir de la seleccion de la opcion a consultar "por localidad"
    //function consulta_departamentos($pais=0){ // para la vista de suscripcion
    //para llenar el combo de localidad en la vista trabajadores/buscar_por.php a partir de la seleccion de la opcion a consultar "por localidad"
    //function consulta_departamentos($pais=0){ // para la vista de suscripcion
    function consulta_departamentos($dpto=0){

        // si estan consultando por un id de gerencia especifico
        //if ($dpto == 1){
        $id_gerencia=$this->input->post("id_gerencia");
        //}
        $select_departamento=$this->input->post("select_departamento");
        
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TDepartamento d, d.TGerenciumDepartamento gr, gr.TGerencium g, g.TLocalidadGerencium lg");
        $q->distinct(true);
	$q->where("d.c_activo=?",1);
        if ($dpto == 1){ // si estan consultando por un id de gerencia especifico
            $q->where("gr.cfkn_gerencia=?",$id_gerencia);
        }else{
            $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
        }
        $q->orderBy("d.c_nombre asc");
	$departamentos = $q->execute();
        
        $dep=array();
        //if ($pais == ""){
            $dep[""]= "Seleccionar";
        //}
        foreach ($departamentos as $resultado){
            $dep[$resultado->cpk_departamento]= $resultado->c_nombre;
        }
        
        $js = 'id="departamentos"';

        echo form_dropdown("departamentos", $dep,$select_departamento,$js);
    }



    function consulta_gerencias($ger=0){

        $id_localidad=$this->input->post("id_localidad");
        $select_gerencia = $this->input->post("select_gerencia");
        
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TGerencium g, g.TLocalidadGerencium lg");
        $q->distinct(true);
	$q->where("g.c_activo=?",1);
        if ($ger == 1){
            $q->where("lg.cfkn_localidad=?",$id_localidad);
        }else{
            $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
        }
        $q->orderBy("g.c_nombre asc");

        
        //echo $q->getSql();
        
	$gerencias = $q->execute();
        
        $ger=array();
        //if ($pais == ""){
            $ger[""]= "Seleccionar";
        //}
        foreach ($gerencias as $resultado){
            $ger[$resultado->cpk_gerencia]= $resultado->c_nombre;
        }
        
        //$js = 'id="gerencias" onmouseover="this.style.width='."'auto'".'"';
        $js = 'id="gerencias"';

        echo form_dropdown("gerencias", $ger,$select_gerencia,$js);
    }
    
    
    
    
    //para llenar el combo de localidad en la vista trabajadores/buscar_por.php a partir de la seleccion de la opcion a consultar "por localidad"
    //function consulta_departamentos($pais=0){ // para la vista de suscripcion
    function consulta_localidades(){

        /*if ($pais == 0){
            $pais=$this->input->post("e");
        }*/
        
	$q = Doctrine_Query :: create();
	$q->from("TLocalidad l");
	$q->where("l.c_activo=?",1);
        $q->whereIn("l.cpk_localidad", $this->localidades_usuario);  
        $q->orderBy("l.c_nombre asc");
	$localidades = $q->execute();
        
        $loc=array();
        //if ($pais == ""){
            $loc[""]= "Seleccionar";
        //}
        foreach ($localidades as $resultado){
            $loc[$resultado->cpk_localidad]= $resultado->c_nombre;
        }
        
        $js = 'id="localidades"';

        echo form_dropdown("localidades", $loc,"",$js);
    }
    
    
        
        
    /* funcion para seleccionar el trabajador en session del listado */         
    //function seleccionar_trabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0, $id){
    function seleccionar_trabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0, $id){
        
        //echo "entro";
	//$trabajador = Doctrine :: getTable("TTrabajador")->find($cedula);
        
        
    	$trabajador=Doctrine_Query::create()
                //->select("t.cpk_cedula, t.c_nombre, t.c_apellido")
                ->from("TAntecedenteLaborale a")
                ->where("a.cfkn_cedula=?",$id)
                //->whereIn("a.cfkn_localidad", $this->localidades_usuario)
                ->addWhere("a.c_estado<>?","R")
                //->addWhere("a.c_confurca=?",1)
                ->addWhere("a.c_trabajo_actual=?",1)
                ->execute()->getFirst();        
              
/*        
    	$trabajador=Doctrine_Query::create()
                ->from("TTrabajador t")
                ->where("t.cpk_cedula=?",$id)
                ->addWhere("t.c_estado=?","A")
                ->execute()->getFirst();      
*/                
        
        /* quitar trabajador de session*/
        $this->sessionoff_trabajador();
        /* color nuevo trabajador seleccionado en session*/
        $this->sessionon_trabajador($trabajador);

        //$this->buscar($ver, $buscame, $cedula, $nombre, $departamento, $gerencia, $localidad, $start);
        $this->buscar($ver, $buscame, $cedula, $nombre, $cargo, $departamento, $gerencia, $localidad, $start);

    }
          
    
    
    function sessionoff_trabajador(){
        $this->session->unset_userdata($this->trabajador_session);        
    }

    function sessionon_trabajador($trabajador){        
        $this->session->set_userdata($this->trabajador_session,$trabajador);           
    }
    
    
    function calcular_edad($fecha_nacimiento){
        $aFecha = explode( '-', $fecha_nacimiento);
        $edad = floor(( (date("Y") - $aFecha[2] ) * 372 + ( date("m") - $aFecha[1] ) * 31 + Date("d" ) - $aFecha[0] )/372) ;            
        return $edad;
    }
    
    
    function leer_txt(){
        
        // archivo txt
        $filas=file('C:\wamp\www\sivesst\reportes\nomina_barcelona.txt');
        // iniciamos contador y la fila a cero
        $i=0;
        $numero_fila=0;
        // mientras exista una fila
        while($filas[$i]!=NULL){
            // incremento contador de la fila
            $row = $filas[$i]; 
            // genero array con por medio del separador ";" que es el que tiene el archivo txt
            $sql = explode(";",$row);
            
            //genero array con por medio del separador "," que es el que tiene el nombre del trabajador
            $nombre_completo = explode(",",$sql[1]);
            $apellidos = $nombre_completo[0];
            $nombres = $nombre_completo[1];

            // incrementamos contador
            $i++;
            $numero_fila++;
            // imprimimos datos en pantalla
            echo 'Id: '.$numero_fila.'<br/>';
            echo 'Ficha: '.$sql[0].'<br/>';
            echo 'Nombre: '.$nombres.'<br/>';
            echo 'Apellido: '.$apellidos.'<br/>';
            echo 'Cedula: '.$sql[2].'<br/>';
            echo 'Fecha Nacimiento: '.$sql[3].'<br/>';
            echo 'Sueldo: '.$sql[4].'<br/>';
            echo 'Cargo: '.$sql[5].'<br/>';
            echo 'Fecha Ingreso.: '.$sql[6].'<br/>';
            echo 'Departamento: '.$sql[7].'<br/><br/>';
            
        }
        
    }    
    
    
    function importar_excel_datos_trabajadores($name,$tname){
 
 
        // Buscamos nuestra clase para leer el Excel
        $this->load->library("spreadsheet_excel_reader");
        
        // Instanciamos nuestra clase
        $dato = new Spreadsheet_Excel_Reader($tname);
 
        //Aqui vamos a leer el Excel, empezando desde la fila 2
        for ($i = 2; $i <= $dato->rowcount($sheet_index=0); $i++) {
 
            //Verificamos que cada celda la fila no se encuentra vacia
            if($dato->val($i,1) != ''){
                
                $this->new_localidad = null;
                $this->new_gerencia = null;
                $this->new_departamento = null;
                $this->new_cargo = null;
                $this->new_trabajador = null;
                // leemos columna por columna
                for ($j = 1; $j <= $dato->colcount($sheet_index=0); $j++) {
 
                    $ced_trab = $value   = $dato->val($i,6);  
                    $trabajador = new TTrabajador();
                    $existe_trab = $trabajador->existe_trabajador($ced_trab);
                    $estatus = $dato->val($i,18);
                 
                    if (($existe_trab)||(!$existe_trab && ($estatus != 3))){
                        
                        $value   = $dato->val($i,$j);
                        
                        // si la columna del excel es la nro 1 (nombres de localidades proyectos)     
                        if ($j==1){
                            $localidad = new TLocalidad();
                            $existe_loc = $localidad->existe_localidad($value);

                            if (!$existe_loc){
                                $localidad->c_numero_contrato = $value;
                                $localidad->c_nombre = $value;
                                $localidad->c_descripcion = $value;
                                $localidad->c_fecha_inicio =  date("Y-m-d");

                                try {
                                    $localidad->save();
                                    $this->new_localidad = $localidad->cpk_localidad;
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La localidad: ".$this->new_localidad->c_nombre." bajo el nro de contrato: ".$value." no se registro.<br>".$e->getMessage();
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
                                }                               
                            }else{
                                $this->new_localidad = $localidad->obtener_localidad_x_nro_contrato($value)->cpk_localidad;
                            }

                        }                                                  
                        
                        // si la columna del excel es la nro 2 (nombres de gerencias)     
                        if ($j==2){

                            $gerencia = new TGerencium();
                            $gerloc = new TLocalidadGerencium();                        
                            $existe_ger = $gerencia->existe_gerencia($value);                                             

                            if ($existe_ger){

                                $this->new_gerencia = $gerencia->obtener_gerencia_x_nombre($value)->cpk_gerencia;

                                $existe_rel_lg = $gerloc->existe_relacion_loc_ger($this->new_localidad, $this->new_gerencia);

                                if (!$existe_rel_lg){

                                    $gerloc->cfkn_localidad = $this->new_localidad;
                                    $gerloc->cfkn_gerencia = $this->new_gerencia;

                                    try {
                                        $gerloc->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La localidad $this->new_localidad no se pudo relacionar a la gerencia $this->new_gerencia"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                   

                                }
/*                              
echo "existe".$value."-Localidad:".$this->new_localidad."-Gerencia:".$this->new_gerencia."-Departamento:".$this->new_departamento."-Cargo:".$this->new_cargo;
echo "<br>".$i."-".$j;
//break;
*/
                            }else{

                                $gerencia->c_nombre = $value;
                                $gerencia->c_descripcion = $value;

                                try {
                                    $gerencia->save();
                                    $this->new_gerencia = $gerencia->cpk_gerencia ;
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "La gerencia $value no se registro"."<br>".$e->getMessage();
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
                                } 

                                $gerloc->cfkn_localidad = $this->new_localidad;
                                $gerloc->cfkn_gerencia = $this->new_gerencia;

                                try {
                                        $gerloc->save();
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "La localidad $this->new_localidad no se pudo relacionar a la gerencia $this->new_gerencia"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                }                               
/*
echo "no existe".$value."-".$this->new_localidad."-Gerencia:".$this->new_gerencia."-Departamento:".$this->new_departamento."-Cargo:".$this->new_cargo;
echo "<br>".$i."-".$j;
//break;                              
*/

                            }
                        }

                        // si la columna del excel es la nro 3 (nombres de departamentos)     
                        if ($j==3){

                            $departamento = new TDepartamento();
                            $gerdepto = new TGerenciumDepartamento();                        
                            $existe_dep = $departamento->existe_departamento($value);                                             

                            if ($existe_dep){

                                $this->new_departamento = $departamento->obtener_departamento_x_nombre($value)->cpk_departamento;

                                $existe_rel_gd = $gerdepto->existe_relacion_ger_depto($this->new_gerencia, $this->new_departamento);

                                if (!$existe_rel_gd){

                                    $gerdepto->cfkn_gerencia = $this->new_gerencia;
                                    $gerdepto->cfkn_departamento = $this->new_departamento;

                                    try {
                                        $gerdepto->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El departamento $this->new_departamento no se pudo relacionar a la gerencia $this->new_gerencia"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                   

                                }

                            }else{

                                $departamento->c_nombre = $value;
                                $departamento->c_descripcion = $value;

                                try {
                                    $departamento->save();
                                    $this->new_departamento = $departamento->cpk_departamento;
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "El departamento $value no se registro"."<br>".$e->getMessage();
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
                                } 

                                $gerdepto->cfkn_gerencia= $this->new_gerencia;
                                $gerdepto->cfkn_departamento = $this->new_departamento;

                                try {
                                        $gerdepto->save();
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El departamento: ".$this->new_departamento.", no se pudo relacionar a la gerencia: ".$this->new_gerencia.".<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                }    

                            }

                        }                    

                        // si la columna del excel es la nro 5 (nombres de cargos)     
                        if ($j==5){

                            $cargo = new TCargo();
                            $cargodepto = new TCargoDepartamento(); 
                            $existe_cargo = $cargo->existe_cargo_nombre($value); 

                            if ($existe_cargo){    

                                $this->new_cargo = $cargo->obtener_cargo_x_nombre($value)->cpk_cargo;

                                $existe_rel_cd = $cargodepto->existe_relacion_cargo_depto($this->new_departamento,$this->new_cargo);

                                if (!$existe_rel_cd){

                                    $cargodepto->cfkn_departamento = $this->new_departamento;
                                    $cargodepto->cfkn_cargo = $this->new_cargo;

                                    try {
                                        $cargodepto->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El cargo: ".$this->new_cargo." no se pudo relacionar al departamento: ".$this->new_departamento.".<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                   

                                }

                            }else{

                                $cargo->c_nombre = $value;
                                $cargo->c_descripcion = $value;

                                try {
                                    $cargo->save();
                                    $this->new_cargo = $cargo->cpk_cargo;
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "El cargo $value no se registro"."<br>".$e->getMessage();
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
                                } 

                                $cargodepto->cfkn_cargo= $this->new_cargo;
                                $cargodepto->cfkn_departamento = $this->new_departamento;

                                try {
                                        $cargodepto->save();
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El cargo: ".$this->new_cargo." no se pudo relacionar al departamento: ".$this->new_departamento.".<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                }   

                            }

                        }                    

                        if ($j==6){


                            $antecedente = new TAntecedenteLaborale();
                            
                            if ($existe_trab){

                                /* registrar datos basicos */
                                $trabajador = $this->buscartrabajador($value);

                                $trabajador->c_nombre= $dato->val($i,7);
                                $trabajador->c_apellido=$dato->val($i,8);;
                                $trabajador->c_fecha_nacimiento=date('Y-m-d', strtotime($dato->val($i,9)));
                                $trabajador->c_lugar_nacimiento=$dato->val($i,10);

                                $estado_civil = $dato->val($i,11);
                                if ($estado_civil == 1) $ec = "C";
                                if ($estado_civil == 2) $ec = "D";
                                if ($estado_civil == 3) $ec = "CC";
                                if ($estado_civil == 4) $ec = "S";
                                if ($estado_civil == 5) $ec = "V";
                                $trabajador->c_estado_civil = $ec;


                                $trabajador->c_direccion = $dato->val($i,12);
                                $trabajador->c_telefonos= $dato->val($i,13);
                                $trabajador->c_sexo=$dato->val($i,14);

                                if ($estatus == 1) $e = "A";
                                if ($estatus == 2) $e = "V";                            
                                if ($estatus == 3) $e = "R";                            
                                $trabajador->c_estado= $e;


                                try {
                                    $trabajador->save();
                                } catch (Doctrine_Connection_Mysql_Exception $e) {
                                    $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                    $mensaje['mensaje_error'] = "El trabajador $value no se registro"."<br>".$e->getMessage();
                                    $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                    $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                    return;
                                }                             

//echo $value."<br>";
                                $antecedente_actual = $antecedente->obtener_antecedente_actual($value);
                                /*
echo "existe trabajador:".$trabajador->cpk_cedula." - Antecedente actual:".$antecedente_actual->cpk_antecedentes." - ".$value."-Localidad:".$this->new_localidad."-Gerencia:".$this->new_gerencia."-Departamento:".$this->new_departamento."-Cargo:".$this->new_cargo;
echo "<br>";
echo $this->new_cargo." != ".$antecedente_actual->cfkn_cargo_confurca." || ".$this->new_departamento." != ".$antecedente_actual->cfkn_departamento." || ".$this->new_gerencia." != ".$antecedente_actual->cfkn_gerencia." || ".$this->new_localidad." != ".$antecedente_actual->cfkn_localidad."<br>";
echo "<br>".$i."-".$j;
break;	
*/								
                                if (($this->new_cargo != $antecedente_actual->cfkn_cargo_confurca)||($this->new_departamento != $antecedente_actual->cfkn_departamento)||($this->new_gerencia != $antecedente_actual->cfkn_gerencia)||($this->new_localidad != $antecedente_actual->cfkn_localidad)){

                                    /* registrar datos de antecedentes */
                                    $antecedente->cfkn_cedula = $value;
                                    $antecedente->cfkn_localidad = $this->new_localidad;
                                    $antecedente->cfkn_gerencia=$this->new_gerencia;  
                                    $antecedente->cfkn_departamento=$this->new_departamento;  
                                    $antecedente->cfkn_cargo_confurca=$this->new_cargo;  
                                    $antecedente->c_fecha_ingreso =date('Y-m-d', strtotime($dato->val($i,15)));
                                    
                                    $fecha_retiro = $dato->val($i,16);
                                    if (($fecha_retiro != "  -   -") && ($fecha_retiro != "")){
                                        $antecedente->c_fecha_egreso=date('Y-m-d', strtotime($fecha_retiro));
                                    }
                                    
                                    if ($estatus == 1) $e = "A";
                                    if ($estatus == 2) $e = "V";                            
                                    if ($estatus == 3) $e = "R";                            
                                    $antecedente->c_estado= $e;

                                    $nomina = $dato->val($i,17);
                                    if ($nomina == 1) $nom = "D";
                                    if ($nomina == 2) $nom = "M";                            
                                    if ($nomina == 3) $nom = "G";                            
                                    $antecedente->c_nomina= $nom;                            

                                    $antecedente->c_confurca=1;
                                    $antecedente->c_trabajo_actual=1;

                                    $antecedente_actual->c_trabajo_actual=0;
                                    $antecedente_actual->c_estado= "R";                                    

                                    $conn =  Doctrine_Manager::connection();
                                    $conn->beginTransaction();  


                                    try {
                                        $antecedente->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El Antecedente anterior del trabajador $value no se actualizo"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }    

echo "existe trabajador y cargo dif:".$trabajador->cpk_cedula."-Antecedente actual".$antecedente_actual->cpk_antecedentes."-".$value."-Localidad:".$this->new_localidad."-Gerencia:".$this->new_gerencia."-Departamento:".$this->new_departamento."-Cargo:".$this->new_cargo."<br>";
echo $this->new_cargo." != ".$antecedente_actual->cfkn_cargo_confurca." || ".$this->new_departamento." != ".$antecedente_actual->cfkn_departamento." || ".$this->new_gerencia." != ".$antecedente_actual->cfkn_gerencia." || ".$this->new_localidad." != ".$antecedente_actual->cfkn_localidad."<br>";
echo "<br>".$i."-".$j;
//break;	

                                    try {
                                        $antecedente_actual->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El Antecdente nuevo del trabajador $value no se registro"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                  

                                    $conn->commit();

                                }else{
                                    // si existe pero el cargo/depto/ger/loc no es distinto - solo actualiza los demas datos
                                    
                                    $fecha_retiro = $dato->val($i,16);
                                    if (($fecha_retiro != "  -   -") && ($fecha_retiro != "")){
                                        $antecedente_actual->c_fecha_egreso=date('Y-m-d', strtotime($fecha_retiro));
                                    }
                                    
                                    if ($estatus == 1) $e = "A";
                                    if ($estatus == 2) $e = "V";                            
                                    if ($estatus == 3) $e = "R";                            
                                    $antecedente_actual->c_estado= $e;                                    
                                    

                                    $nomina = $dato->val($i,17);
                                    if ($nomina == 1) $nom = "D";
                                    if ($nomina == 2) $nom = "M";                            
                                    if ($nomina == 3) $nom = "G";                            
                                    $antecedente_actual->c_nomina= $nom;                            

echo "existe trabajador y cargo igual:".$trabajador->cpk_cedula."-Antecedente actual:".$antecedente_actual->cpk_antecedentes."-".$value."-Localidad:".$this->new_localidad."-Gerencia:".$this->new_gerencia."-Departamento:".$this->new_departamento."-Cargo:".$this->new_cargo."<br>";
echo $this->new_cargo." != ".$antecedente_actual->cfkn_cargo_confurca." || ".$this->new_departamento." != ".$antecedente_actual->cfkn_departamento." || ".$this->new_gerencia." != ".$antecedente_actual->cfkn_gerencia." || ".$this->new_localidad." != ".$antecedente_actual->cfkn_localidad."<br>";
echo "<br>".$i."-".$j;
//break;

                                    try {
                                        $antecedente_actual->save();
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $conn->rollback();
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El Antecdente nuevo del trabajador $value no se registro"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                                  

                                    
                                    
                                }
                              


                            }else{

                                    /* registrar datos basicos */
                                    $trabajador->cpk_cedula=$value; 
                                    $trabajador->c_nombre= $dato->val($i,7);
                                    $trabajador->c_apellido=$dato->val($i,8);;
                                    $trabajador->c_fecha_nacimiento=date('Y-m-d', strtotime($dato->val($i,9)));
                                    $trabajador->c_lugar_nacimiento=$dato->val($i,10);

                                    $estado_civil = $dato->val($i,11);
                                    if ($estado_civil == 1) $ec = "C";
                                    if ($estado_civil == 2) $ec = "D";
                                    if ($estado_civil == 3) $ec = "CC";
                                    if ($estado_civil == 4) $ec = "S";
                                    if ($estado_civil == 5) $ec = "V";
                                    $trabajador->c_estado_civil = $ec;


                                    $trabajador->c_direccion = $dato->val($i,12);
                                    $trabajador->c_telefonos= $dato->val($i,13);
                                    $trabajador->c_sexo=$dato->val($i,14);

                                    if ($estatus == 1) $e = "A";
                                    if ($estatus == 2) $e = "V";                            
                                    if ($estatus == 3) $e = "R";                            
                                    $trabajador->c_estado= $e;                                    

                                    try {
                                        $trabajador->save();
                                        $this->new_trabajador = $trabajador;
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El trabajador $value no se registro"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                             

                                    /* registrar datos de antecedentes */
                                    $antecedente->cfkn_cedula = $value;
                                    $antecedente->cfkn_localidad = $this->new_localidad;
                                    $antecedente->cfkn_gerencia=$this->new_gerencia;  
                                    $antecedente->cfkn_departamento=$this->new_departamento;  
                                    $antecedente->cfkn_cargo_confurca=$this->new_cargo;  

                                    $antecedente->c_fecha_ingreso =date('Y-m-d', strtotime($dato->val($i,15)));
                                    if (($fecha_retiro != "  -   -") && ($fecha_retiro != "")){
                                        $antecedente->c_fecha_egreso=date('Y-m-d', strtotime($fecha_retiro));
                                    }
                                    
                                    if ($estatus == 1) $e = "A";
                                    if ($estatus == 2) $e = "V";                            
                                    if ($estatus == 3) $e = "R";                            
                                    $antecedente->c_estado= $e;                                                                        

                                    $nomina = $dato->val($i,17);
                                    if ($nomina == 1) $nom = "D";
                                    if ($nomina == 2) $nom = "M";                            
                                    if ($nomina == 3) $nom = "G";                            
                                    $antecedente->c_nomina= $nom;                            

                                    $antecedente->c_confurca=1;
                                    $antecedente->c_trabajo_actual=1;

                                    try {
                                        $antecedente->save();                                
                                    } catch (Doctrine_Connection_Mysql_Exception $e) {
                                        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
                                        $mensaje['mensaje_error'] = "El trabajador $value no se registro"."<br>".$e->getMessage();
                                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_errores", $mensaje,true);
                                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                                        return;
                                    }                             
echo "TRABAJADOR NO EXISTE ".$ced_trab." Y ESTATUS = ".$estatus." SE REGISTRO NUEVO<BR>";
echo $i."-".$j."<br>";
                            }
                        
                        }
                        
                    }else{
						echo "TRABAJADOR NO EXISTE ".$ced_trab." Y ESTATUS = ".$estatus."<BR>";
						echo $i."-".$j."<br>";
					}
                }
                //break;    
            }
            
        }
        
                        $mensaje = array(
                                "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                                "mensaje_exito"=>"La actualizacion de los trabajadores se ha realizado satisfactoriamente.",
                                "ir_a"=>"trabajador/index",
                                "mensaje_enlace"=>$this->lang->line('aceptar')
                        );

                        $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
                        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
        
    }        
    
    // no se usa - solo para saber como se leen los datos de un excel
    function importar_excel_prueba_inicial($name,$tname){
 
 
        // Buscamos nuestra clase para leer el Excel
        //require_once BASEPATH.'libraries/excel_reader2.php';
        $this->load->library("spreadsheet_excel_reader");
        
        // Instanciamos nuestra clase
        $dato = new Spreadsheet_Excel_Reader($tname);
 
        //Aqui vamos a leer el Excel, mostrandolo con un simple HTML
        $html = "<table cellpadding='2' border='1'>";
        for ($i = 1; $i <= $dato->rowcount($sheet_index=0); $i++) {
 
            //Verificamos que cada celda la fila no se encuentra vacia
            if($dato->val($i,1) != ''){
                $html .= "<tr>";
                // leemos columna por columna
                for ($j = 1; $j <= $dato->colcount($sheet_index=0); $j++) {
 
                    $value   = $dato->val($i,$j);
                    $html .="<td>".$value." </td>";
 
                    // Aqui podemos insertar cada fila del excel en una tabla Mysql
                }
                $html .="</tr>";
            }
        }
        $html .="</table>";  
 
        // Imprimimos el HMTL
 
        echo $html;
    }      
    
    
    
        /* no esta funcionando todavia - para las busqueda del trabajador por autocomplete*/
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
