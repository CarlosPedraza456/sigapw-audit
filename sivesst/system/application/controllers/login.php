<?php
/*
 * ----------------------------------------------------------------------------
 * "THE BEER-WARE LICENSE" :
 * <thepixeldeveloper@googlemail.com> wrote this file. As long as you retain this notice you
 * can do whatever you want with this stuff. If we meet some day, and you think
 * this stuff is worth it, you can buy me a beer in return Mathew Davies
 * ----------------------------------------------------------------------------
 */
class Login extends Controller {

    /**
     * index
     *
     * @return void
     * @author Mathew
     **/
    
    var $nombreaplicacion;
    var $id_aplicacion;    
    var $control; // nro de la plantilla
    var $contenido;
    var $varuser = array();
    
    
    function  __construct() {
        parent::__construct();
        $this->contenido = "";
        $this->control = 1;
        $this->nombreaplicacion = "sivesst";        
        $this->lang->load('es','es');
        $this->load->library("plantilla");        
        $this->load->library('form_validation');
        
        $aplicacion = new TAplicacion();
        $this->id_aplicacion = $aplicacion->obtener_id($this->nombreaplicacion);        
       
        $this->load->library("auditoria");        
         
    }

    /*muestra formulario para el ingreso del usuario en el sistema*/
    function index($num=0)
    {
        
        $usuario=unserialize($this->session->userdata('usuario'));
        //echo $usuario->c_usuario;
        if ($num == 1){        
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('usuario_error_login_invalido');
            //$this->lang->line('mensaje_error_db_no_conexion');
            $this->contenido.= $this->load->view("mensajes/mensaje_errores",$mensaje,true);
        }

        if ($num == 2){        
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); 
            $mensaje['mensaje_error'] = $this->lang->line('usuario_error_acceso_denegado');
            //$this->lang->line('mensaje_error_db_no_conexion');
            $this->contenido.= $this->load->view("mensajes/mensaje_errores",$mensaje,true);
        }

        if ($num == 3){        
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); 
            $mensaje['mensaje_error'] = $this->lang->line('usuario_error_acceso_denegado_aplicacion');
            //$this->lang->line('mensaje_error_db_no_conexion');
            $this->contenido.= $this->load->view("mensajes/mensaje_errores",$mensaje,true);
        }
        
        //redirect('login/status');
        $this->contenido.= $this->load->view('seguridad/login.php',"",true);

        $this->plantilla->crearplantilla($this->control,$this->contenido,"");


    }

    /*valida el acceso del usuario al sistema*/
    function login_user()
    {
    	//$this->_cargarpais();
        $this->form_validation->set_rules('usuario', "lang:usuario_etiqueta_usuario", 'required');
        $this->form_validation->set_rules('password', "lang:usuario_etiqueta_password", 'required');
        //$this->form_validation->set_error_delimiters('<h3>', '</h3>');
        $this->form_validation->set_error_delimiters('<h3 style="color:red">', '</h3>');        

        if ($this->form_validation->run() == false){
            //$data['content'] = $this->load->view('seguridad/login.php', null, true);
            
            //$this->index(1);
            $this->contenido.= $contenido.$this->load->view('seguridad/login.php',"",true);
            $this->plantilla->crearplantilla($this->control,$this->contenido,"");
        
        }else{
            
            $usuario = $this->input->post('usuario');
            $password = $this->input->post('password');
            $login_ldap = $this->autenticarLdap($usuario,$password);
            
            if($login_ldap){
                
                //se comento porque ya se valida la clave es contra el ldap y no en la bd mysql
                //$login = $this->autentica_aplicacion($usuario,$password);
                $login = $this->autentica_aplicacion($usuario);
                
                if($login){
                    
                    //obtener funciones autorizadas para el usuario
                    $usuario=unserialize($this->session->userdata('usuario'));

                            $dir_user= array();
                            foreach ($usuario->grupos as $item) {
                                foreach ($item->funciones as $item1) {
                                    $dir_user[]=$item1->c_url_funcion;
                                    //echo "<br>".$item1->c_url_funcion."<br>";
                                }
                            }

                            //comparar contra la url requerida
                            $protegido = false;
                            //$direccion = $this->session->userdata('direccion');
                            $direccion = "trabajador/index";
                            foreach ($dir_user as $item) {
                                //if(strpos($this->session->userdata('direccion'),$item) !== FALSE){
                                if(strpos($direccion,$item) !== FALSE){
                                    //echo "<br>".$item."<br>";
                                    $protegido = true;
                                    break;
                                }
                            }

                            //si esta autorizado dejar pasar
                            if($protegido){
                                $this->auditoria->crearauditoria($this->control, "", $this->id_aplicacion, $usuario->cpk_usuario, "Inicio Sesion", "TUsuario", $usuario->cpk_usuario, NULL, NULL, NULL);
                                //$this->auditoria->crearauditoria($this->control, "", $usuario->cpk_usuario, "Usuario Inicio Sesion", "TUsuario", $usuario->cpk_usuario, NULL, NULL, NULL);                            
                                redirect($direccion);
                                //sino, ir a pagina de login
                            }else{
                                //$this->session->set_userdata('direccion',$_SERVER["PATH_INFO"]);
                                $this->index(2);
                            }
                            
                }else{
                    $this->index(3);
                }
                
            }else{
                    $this->index(1);                
            }
                        
        }
    }

    /**
     * logout
     *
     * @return void
     * @author Mathew
     **/
    /* salir de sesión*/
    function logout($id_usuario)
    {
    	//$this->session->unset_userdata('direccion');
        $usuario=unserialize($this->session->userdata('usuario'));
        $this->auditoria->crearauditoria($this->control, "", $this->id_aplicacion, $usuario->cpk_usuario, "Finalizo Sesion", "TUsuario", $usuario->cpk_usuario, NULL, NULL, NULL);        
    	$this->session->unset_userdata('usuario'); //usuario en session    	
    	$this->session->unset_userdata('trabajador'); //trabajador seleccionado para registrar evento    	
        $this->session->unset_userdata('aplicacion'); //aplicacion seleccionada    	 
    	//$this->session->unset_userdata('menu');    	       
        $this->session->destroy();
        redirect('login');
    }

    
    /*valida el login y password del usuario en la bd y que tenga acceso a la aplicacion*/
   //se comento porque ya se valida la clave es contra el ldap y no en la bd mysql
    //public function autentica_aplicacion($c_usuario,$c_clave){
    public function autentica_aplicacion($c_usuario){
        $usuario=Doctrine_Query::create()
            ->from("TUsuario u, u.TAplicacionUsuario au")
            ->where("u.c_activo=1")
            ->addWhere("u.c_usuario=?",$c_usuario)
            ->addWhere("au.cfkn_aplicacion=?",$this->id_aplicacion)    
            ->execute()->getFirst();

        //if($usuario != null && (md5($c_clave) == $usuario->c_clave)){
        if($usuario != null){
            $usuario->grupos;
            $usuario->localidades;
            $this->session->set_userdata('usuario',serialize($usuario));
            $this->sessionon_aplicacion();            
            return true;
        }
        return false;
    }
    
    
    function sessionon_aplicacion(){        
        
        $this->session->set_userdata('aplicacion',$this->id_aplicacion);           
    }       

        
    /**
    * Autenticacion de los credenciales del usuario contra LDAP
    *
    * @access	public
    * @return	boolean True si el usuario es valido
    */
    function autenticarLdap($usuario, $clave){
        // leer en la configuración
        $config_ldap = $this->config->item('ldap');
        if(!$config_ldap)
        $config_ldap = array();

        log_message('debug', "Configuración LDAP: " . print_r($config_ldap, true));

        // cargar la libreria LDAP con su configuración
        $this->load->library('ldap/src/adLDAP', $config_ldap);

        // autenticar con el LDAP
        return $this->adldap->authenticate($usuario, $clave);
    }    
    
    
}

/* End of file login.php */
/* Location: ./system/application/controllers/login.php */
