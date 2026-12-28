<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Plantilla {

    var $CI;

    function __construct(){
        $this->CI=& get_instance();
    }

    //function crearplantilla($plantilla,$contenido,$menu,$gestor=false) {
    function crearplantilla($plantilla,$contenido,$menu) {
        
        
        $header=$this->_cargarHeader();

        $footer=$this->_cargarPie();

        $info["plantilla"]=$plantilla;
        $info["header"]=$header;
        $info["footer"]=$footer;
        $info["menu"]=$menu;
        $info["contenido"]=$contenido;
        $info["base_url"]=$this->CI->config->item('base_url');
        
        if($plantilla == 2){
            $usuario = unserialize($this->CI->session->userdata('usuario'));
            $data['usuario']= $usuario->c_usuario;
            $bienvenido=$this->CI->load->view("bienvenido.php",$data,true);
            $info["bienvenido"]=$bienvenido;
        }        

        $this->CI->load->view("plantilla_principal",$info);
        
        
    }

    function _cargarHeader(){
        //Header
        $header=$this->CI->load->view("header",'',true);
        return $header;
    }
        
    function _cargarPie(){
        //footer
        $footer=$this->CI->load->view("footer",'',true);
        return $footer;
    }

    
    //Funcion para obtener el menu del portal
    function crearmenu($menu) {
        $datos=Doctrine_Query::create()
        ->from("TFuncion f")
        ->where("f.cfkn_menu=?",$menu)
        ->addWhere("f.c_activo = 1")
        ->addWhere("f.c_funcion_padre is NULL or f.c_funcion_padre=''")
        ->addWhere("f.c_orden !=?",0)
        ->orderBy("f.c_orden asc")
        ->execute();
        $info["listado"]=$datos;
        return $this->CI->load->view("menu.php", $info,true);
    }
    

}

?>