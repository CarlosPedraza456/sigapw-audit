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
	var $usuario_admin; /* para saber el usuario lgueado es administrador*/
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
                
                $this->usuario_admin = false;
                if ($this->usuario != "0") {
                    $this->usuario_admin = $this->usuario->esAdmin();
                }
		
                /* Para el id de la aplicacion */        
                $this->aplicacion = $this->session->userdata('aplicacion');  
                
                $this->params=new TParametroConfiguracion();
                $this->limit = $this->params->obtener_param($this->aplicacion,"CantRegListados");        
                $this->link = $this->params->obtener_param($this->aplicacion,"CantLinkListados");        

	}

	function index(){
            
            //$this->buscar(1);
            $this->buscar();
	}
        
        
	//function buscar($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $gerencia = '0', $localidad = '0', $start = 0) {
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
		//$this->listartrabajadores($ver, $buscame, $cedula, $nombre, $gerencia, $localidad, $start);
		$this->listartrabajadores($ver, $buscame, $cedula, $nombre, $cargo, $departamento, $gerencia, $localidad, $start);
            
	}
        
        //function listartrabajadores($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $gerencia = '0', $localidad = '0', $start = 0) {
        function listartrabajadores($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0) {
		         
              if(!empty($this->localidades_usuario)){
                  
            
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
                    //$q->addWhere("a.c_activo=?", 1); //el proyecto este activo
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

                    $trabajadores_todos = $q->execute()->count();
                    $q->limit($this->limit)->offset($start);
                    $t_trabajadorDAO = $q->execute();
                  
               } else{
                   $trabajadores_todos =  0;
                   $t_trabajadorDAO = null;
               }


		$this->load->library('pagination');
                
                //$config['base_url'] = site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad");
                $config['base_url'] = site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad");
                $config['total_rows'] = $trabajadores_todos;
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
                $url = $ver."/".$buscame."/".$cedula."/".$nombre."/".$cargo."/".$departamento."/".$gerencia."/".$localidad;
                           
                if (!$this->usuario_admin){
                
                    $links=array(
                        //"agregar"=>"noticia/cargar_form",
                        //"eliminar"=>"noticia/eliminar",
                        //"modificar"=>"noticia/cargar_form",
                        "detalles"=>"trabajador/detalle_trabajador/".$url."/".$start,
                        "seleccionar"=>"trabajador/seleccionar_trabajador/".$url."/".$start,
                        "ver_competencias"=>"trabajadorcompetencia/listar"
                    );      
                
                }else{
                    
                    $links=array(
                        "agregar"=>"trabajador/agregar/".$url."/".$start,
                        //"eliminar"=>"noticia/eliminar",
                        "modificar"=>"trabajador/modificarTrabajador/".$url."/".$start,
                        "detalles"=>"trabajador/detalle_trabajador/".$url."/".$start
                        //"seleccionar"=>"trabajador/seleccionar_trabajador/".$url."/".$start
                    );      
                    
                }
                
                /*
		$consulta = $this->admingenerator->generaradmin($t_trabajadorDAO, "cpk_cedula", array("cpk_cedula","c_nombre","c_apellido","c_sexo","c_estado"),
                                                "Listado de Trabajadores", $links, "c_activo", array("Cedula","Nombre","Apellido","Sexo","Estatus"), "h3", true, -1, false);

		$this->contenido = $this->buscar_por . $consulta . $this->pagination->create_links();;
                
                $menu = $this->plantilla->crearmenu(1);            
                $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
                */

                $informacion=array(
                    "links"=>$links,
                    "admin" => $this->usuario_admin,
                    "t_trabajadoresDAO"=>$t_trabajadorDAO
                );
                
                
                //if (!$this->usuario_admin){
                   $menu = $this->plantilla->crearmenu(4);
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
         
        
    //function agregar($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $gerencia = '0', $localidad = '0', $start=0) {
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

        
        $info["nombre"]="";
        $info["apellido"]="";
        $info["fecha_nacimiento"]="";
        $info["lugar_nacimiento"]="";
        $info["direccion"]="";
        $info["telefono"]="";
        $info["num_hijo"]="";
        $info["correo"]="";
        $info["edad"]="";
        $info["sexo"]="M";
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
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(4), true);
    }


    
    function guardar() {
        
        
        // validar que el nombre de la localidad no sea repetido
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $name     = $_FILES['file']['name'];
        $tname    = $_FILES['file']['tmp_name'];
            
        if ($name <> ""){     
            $this->importar($name, $tname);
        }else{
            
            $accion = $this->input->post("accion");
            $detalle = $this->input->post("irdetalle");
            if ($accion == "Agregar")
                $this->form_validation->set_rules("cedula", "Cedula", "required|numeric|callback__verificarTrabajadorRegistrado");
            $this->form_validation->set_rules("nombre", "Nombre", "required|alfhanumeric");
            $this->form_validation->set_rules("apellido", "Apelido", "required|alfhanumeric");
            $this->form_validation->set_rules("direccion", "Direccion", "required|alfhanumeric");
            $this->form_validation->set_rules("telefono", "Telefonos", "required|alfhanumeric");
            $this->form_validation->set_rules("num_hijo", "Nro. de Hijos", "required|alfhanumeric");
            $this->form_validation->set_rules('fecha_nacimiento', "Fecha Nacimiento", 'required');
            $this->form_validation->set_rules("lugar", "Lugar de Nacimiento", "required");
            $this->form_validation->set_rules("estado_civil", "Estado Civil", "required");
            $this->form_validation->set_rules("correo", "Correo", "required|valid_email");
            $this->form_validation->set_rules("grupo_sangre", "Grupo Sanguineo", "required");
            $this->form_validation->set_rules("edad", "Edad", "required");
            $this->form_validation->set_rules("sexo", "Sexo", "required");
            $this->form_validation->set_rules("profesion", "Profesion", "required");
            //$this->form_validation->set_rules("c_activo", "Activo", "required");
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
                }
                    //Buscado Registro de Accidente a Modificar
                //if (($accion == "Modificar") or ($accion == "Ver"))
                if ($accion == "Modificar")
                    $trabajador = $this->buscartrabajador($cedula);

                /* registrar datos basicos */
                $trabajador->c_nombre=$this->input->post("nombre");
                $trabajador->c_apellido=$this->input->post("apellido");
                $trabajador->c_fecha_nacimiento=date('Y-m-d', strtotime($this->input->post("fecha_nacimiento")));
                $trabajador->c_lugar_nacimiento=$this->input->post("lugar");
                $trabajador->c_estado_civil = $this->input->post("estado_civil");
                $trabajador->c_direccion =$this->input->post("direccion");
                $trabajador->c_telefonos=$this->input->post("telefono");
                $trabajador->c_num_hijos=$this->input->post("num_hijo");
                $trabajador->c_correo=$this->input->post("correo");
                $trabajador->c_grupo_sanguineo=$this->input->post("grupo_sangre");
                $trabajador->c_edad=$this->input->post("edad");
                $trabajador->c_sexo=$this->input->post("sexo");
                $trabajador->c_profesion=$this->input->post("profesion");
                $trabajador->c_estado=$this->input->post("estado");

                $trabajador->save();

                $mensaje = array(
                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                    "mensaje_exito"=>"El registro del trabajador se ha realizado satisfactoriamente.",
                    "ir_a"=>$detalle."/".$trabajador->cpk_cedula,
                    "mensaje_enlace"=>"Ir -> Agregar Antecedente"
                );

                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);


                $menu = $this->plantilla->crearmenu(4);            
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
    
    
    //function agregarAntecedente($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $gerencia = '0', $localidad = '0', $start=0, $id_trabajador) {
    function agregarAntecedente($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start=0, $id_trabajador) {

        $this->sessionoff_trabajador();   
        $this->sessionon_trabajador($id_trabajador);        

        $nomina = array(
                'D' => 'Daria',
                'S' => 'Semanal',
                'Q' => 'Quincenal',
                'M' => 'Mensual'
        ); 
        $info["nomina"]=$nomina;
        $info["select_nomina"]="";

        $estado = array(
                'A' => 'Activo',
                'I' => 'Inactivo',
                'R' => 'Retirado',
                'V' => 'Votado'
        ); 
        $info["estado"]=$estado;
        $info["select_estado"]="";
        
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
       
       /* selecciona las localidades donde se va a registrar el antecedente del trabajador */
        /* que coincida con las localidades a las que tiene acceso el usuario administrador */
       $cargos=Doctrine_Query::create()
                ->from("TCargo c, c.departamentos d, d.localidades l")
        	->where("c.c_activo=?",1)
                ->whereIn("l.cpk_localidad", $this->localidades_usuario)
        	->addWhere("d.c_activo=?",1)
        	->addWhere("l.c_activo=?",1)
                ->orderBy("c.c_nombre asc")
                ->execute();
       $info["cargo"] = $cargos;
       /* no selecciona ninguna localidad de la lista por defecto*/
       $info["select_cargo"] = "";
        
        
        $info["empresa"]="";
        $info["direccion"]="";
        $info["telefono"]="";
        $info["fechaingreso"]="";
        $info["fechaegreso"]="";
        $info["cargoexterno"]="";
        $info["departamento"]="";
        $info["jefedepto"]="";
        $info["supervisor"]="";
        $info["anosexp"]="";
        $info["salario"]="";
        $info["actual"]=1;
        
        $info["accion"] = "Agregar";
        $info["trabajador"] = $id_trabajador;
        $info["antecedente"] = "";
        $info["start"]=$start;
        //$info["datosbusqueda"]= "$ver/$buscame/$cedula/$nombre/$departamento/$localidad/$start/$id_trabajador";
        //$info["base_url"]= site_url("trabajador/detalle_trabajador/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start/$id_trabajador");
        $info["base_url"]= site_url("trabajador/detalle_trabajador/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id_trabajador");
         
        $this->contenido.= $this->load->view("trabajadores/antecedente_formulario",$info,true);
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(4), true);
    }


    
    function guardarAntecedente() {
        
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        
        
        $accion = $this->input->post("accion");
        $lugar = $this->input->post("lugar");
        //echo $this->input->post("antecedente");
        
        if ($accion == "Agregar")
            $this->form_validation->set_rules('fechaingreso', "Fecha Ingreso", 'required|callback__verificarAntecedenteRegistrado');

        if ($lugar == 1){
            $this->form_validation->set_rules("localidad", "Proyecto", "required");
            $this->form_validation->set_rules("cargo", "Cargo", "required");
        }else{
            $this->form_validation->set_rules("empresa", "Empresa", "required|alfhanumeric");
            $this->form_validation->set_rules("direccion", "Direccion", "required|alfhanumeric");
            $this->form_validation->set_rules("telefono", "Telefonos", "required|alfhanumeric");
            $this->form_validation->set_rules("cargoexterno", "Cargo", "required|alfhanumeric");
            $this->form_validation->set_rules("departamento", "Departamento", "required|alfhanumeric");
        }
        
        //$this->form_validation->set_rules('fechaegreso', "Fecha Egreso", 'required|callback__verificarAntecedenteRegistrado');
        $this->form_validation->set_rules("jefedepto", "Jefe de Departamento", "required|alfhanumeric");
        $this->form_validation->set_rules("supervisor", "Supervisor", "required|alfhanumeric");
        $this->form_validation->set_rules("anosexp", "Años de Experiencia", "required|numeric");
        $this->form_validation->set_rules("salario", "Salario", "required|numeric");
        $this->form_validation->set_rules("anosexp", "Telefonos", "required|numeric");
        $this->form_validation->set_rules("nomina", "Nomina", "required");
        $this->form_validation->set_rules("estado", "Estado", "required");
        $this->form_validation->set_rules("trabajador", "Trabajador");
        $this->form_validation->set_rules("antecedente", "Antecedente");
        
        //$this->form_validation->set_rules("actual", "Activo", "required");
        //$this->form_validation->set_message("required","El campo %s es obligatorio");
        
        //validando antecedente ya registrado
        $this->form_validation->set_message('_verificarAntecedenteRegistrado', "El Antecedente ya se encuentra registrado.");
        
        
        //TOMANDO EL VALOR DE LA VALIDACION DE LOS DATOS
        $validacion = $this->form_validation->run();
        
        if ($validacion == false){  //si hay error en los datos
            
            $this->agregarAntecedente();
            
        }else{ // si todos los datos estan correctos

            $cedula = $this->input->post("trabajador");
            $antecedente = $this->input->post("antecedente");
            
            //creando registro nuevo registro de antecedentes
            if ($accion == "Agregar"){
                $antecedente = new TAntecedenteLaborale();
                $antecedente->cfkn_cedula=$cedula;
            }
            
            //Buscado Registro de Antecedente a Modificar
            if ($accion == "Modificar"){
                $antecedente = $this->buscarantecedente($antecedente);
            }                

            if ($lugar == 1){ // datos si trabaja es en confurca
                $antecedente->cfkn_localidad=$this->input->post("localidad");
                $antecedente->cfkn_cargo_confurca=$this->input->post("cargo");                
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
            /* registrar datos basicos */
            $antecedente->c_fecha_ingreso =date('Y-m-d', strtotime($this->input->post("fechaingreso")));
            $antecedente->c_fecha_egreso=date('Y-m-d', strtotime($this->input->post("fechaegreso")));
            $antecedente->c_jefe_depto=$this->input->post("jefedepto");
            $antecedente->c_supervisor=$this->input->post("supervisor");
            $antecedente->c_salario=$this->input->post("salario");
            $antecedente->c_nomina=$this->input->post("nomina");
            $antecedente->c_anos_experiencia=$this->input->post("anosexp");
            $antecedente->c_estado=$this->input->post("estado");
            $antecedente->c_trabajo_actual=$this->input->post("actual");
            
            $antecedente->save();
            
            $this->sessionoff_trabajador();   

            $mensaje = array(
                "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                "mensaje_exito"=>"El registro del antecedente se ha realizado satisfactoriamente.",
                "ir_a"=>$this->input->post("base_url"),
                "mensaje_enlace"=>$this->lang->line('aceptar')
            );

            $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);

            
            $menu = $this->plantilla->crearmenu(4);            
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
        return 	$a = Doctrine :: getTable("TAntecedente")->find($id);

    }      
    
     function buscartrabajador($cedula) {
        return 	$t = Doctrine :: getTable("TTrabajador")->find($cedula);

    }      
        
        
    //function detalle_trabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $gerencia = '0', $localidad = '0', $start = 0, $id){
    function detalle_trabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start = 0, $id){
        
	$trabajador = Doctrine :: getTable("TTrabajador")->find($id);
        
        //$cliente = $this->buscarCliente($id);

        $informacion = array(
            "trabajador"=>$trabajador,
            "admin" => $this->usuario_admin,
            //"base_url"=> site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start/$id"),
            //"url_antecedente"=> site_url("trabajador/agregarAntecedente/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start/$id")
            "base_url"=> site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id"),
            "url_antecedente"=> site_url("trabajador/agregarAntecedente/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start/$id")

            
            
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
        $menu = $this->plantilla->crearmenu(4);            
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
        
    }        
        
    
    /*function modificarTrabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $gerencia = '0', $localidad = '0', $start=0,$id) {
        $this->mostrar_informacion($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $gerencia = '0', $localidad = '0', $start,$id,"Modificar");
    }*/
    
    function modificarTrabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start=0,$id) {
        $this->mostrar_informacion($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start,$id,"Modificar");
    }
    
    
    //function mostrar_informacion($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $gerencia = '0', $localidad = '0', $start,$id, $accion) {
    function mostrar_informacion($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $cargo = '0', $departamento = '0', $gerencia = '0', $localidad = '0', $start,$id, $accion) {
        
        try {
            $trabajador = $this->buscartrabajador($id);
        } catch (Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_registro_no_encontrado')."<br>".$e->errorMessage();
            $contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
            $this->load->library("plantilla");
            $this->plantilla->crearplantilla(1, $contenido, "",true);
            exit();
        }
        
            
        $data["cedula"] = $trabajador->cpk_cedula;
        $data["nombre"] = $trabajador->c_nombre;
        $data["apellido"] = $trabajador->c_apellido;
        $data["fecha_nacimiento"] = date('d-m-Y', strtotime($trabajador->c_fecha_nacimiento));
        $data["lugar"] = $trabajador->c_lugar_nacimiento;
        $data["direccion"] = $trabajador->c_direccion;
        $data["telefono"] = $trabajador->c_telefonos;
        $data["num_hijo"] = $trabajador->c_num_hijos;
        $data["correo"] = $trabajador->c_correo;
        $data["edad"] = $trabajador->c_edad;
        $data["sexo"] = $trabajador->c_sexo;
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
        
        $data["accion"] = $accion;
        $data["trabajador"] = $trabajador->cpk_cedula;
        $data["start"]=$start;
        //$data["base_url"]= site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$gerencia/$localidad/$start");
        $data["base_url"]= site_url("trabajador/buscar/$ver/$buscame/$cedula/$nombre/$cargo/$departamento/$gerencia/$localidad/$start");

        
        
        $this->contenido = $this->contenido . $this->load->view("trabajadores/trabajador_formulario",$data,true);

        $menu = $this->plantilla->crearmenu(4);            
        $this->plantilla->crearplantilla($this->control ,$this->contenido,$menu);        
        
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
                ->addWhere("a.c_estado=?","A")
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
    function consulta_cargos(){

        /*if ($pais == 0){
            $pais=$this->input->post("e");
        }*/
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TCargo c, c.TCargoDepartamento cd, cd.TDepartamento d, d.TGerenciumDepartamento gr, gr.TGerencium g, g.TLocalidadGerencium lg");
	$q->where("c.c_activo=?",1);
        $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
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

        echo form_dropdown("cargos", $crg,"",$js);
    }

    
        
    //para llenar el combo de localidad en la vista trabajadores/buscar_por.php a partir de la seleccion de la opcion a consultar "por localidad"
    //function consulta_departamentos($pais=0){ // para la vista de suscripcion
    function consulta_departamentos(){

        /*if ($pais == 0){
            $pais=$this->input->post("e");
        }*/
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TDepartamento d, d.TGerenciumDepartamento gr, gr.TGerencium g, g.TLocalidadGerencium lg");
	$q->where("d.c_activo=?",1);
        $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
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

        echo form_dropdown("departamentos", $dep,"",$js);
    }


    

    function consulta_gerencias(){

        /*if ($pais == 0){
            $pais=$this->input->post("e");
        }*/
	$q = Doctrine_Query :: create();
	//$q->from("TDepartamento d");
	$q->from("TGerencium g, g.TLocalidadGerencium lg");
        $q->distinct(true);
	//$q->where("lg.TLocalidad.c_activo=?",1);
        $q->whereIn("lg.cfkn_localidad", $this->localidades_usuario);  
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
        
        $js = 'id="gerencias"';

        echo form_dropdown("gerencias", $ger,"",$js);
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
    //function seleccionar_trabajador($ver = 0, $buscame = '0', $cedula = '0', $nombre = '0', $gerencia = '0', $localidad = '0', $start = 0, $id){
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

        //$this->buscar($ver, $buscame, $cedula, $nombre, $gerencia, $localidad, $start);
        $this->buscar($ver, $buscame, $cedula, $nombre, $cargo, $departamento, $gerencia, $localidad, $start);
        
    }
          
    
    
    function sessionoff_trabajador(){
        $this->session->unset_userdata($this->trabajador_session);        
    }

    function sessionon_trabajador($trabajador){        
        $this->session->set_userdata($this->trabajador_session,$trabajador);           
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
    
    
    
    function importar($name,$tname){
 
        //$name     = $_FILES['file']['name'];
        //$tname    = $_FILES['file']['tmp_name'];
        
        //echo $name."<br>";
        //echo $tname;
        //exit;
 
        // Buscamos nuestra clase para leer el Excel
        //require_once BASEPATH.'libraries/excel_reader2.php';
        $this->load->library("spreadsheet_excel_reader");
        // Instanciamos nuestra clase
        //$dato = new Spreadsheet_Excel_Reader($tname);
        $dato = new Spreadsheet_Excel_Reader($tname);
 
        //Aqui vamos a leer el Excel, mostrandolo con un simple HTML
        $html = "<table cellpadding='2' border='0'>";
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
