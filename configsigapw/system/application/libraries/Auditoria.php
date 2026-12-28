<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Auditoria {

    //var $aplicacion;
    var $contenido;
    var $CI;    
    

    function __construct(){
        $this->CI=& get_instance();
	$this->contenido = "";
        $this->CI->load->library("plantilla");
        $this->CI->load->library('form_validation');                
        $this->CI->lang->load('es','es');        
    }



    function crearauditoria($num_control, $num_menu, $aplicacion, $usuario, $funcion, $tabla, $registro, $campo, $valor_ant, $valor_nvo) {
        
        $auditoria=new TAuditorium();
        $auditoria->cfkn_aplicacion = $aplicacion;
        $auditoria->c_fecha_registro =  date("Y-m-d H:i:s");  
        $auditoria->c_usuario=$usuario;
        $auditoria->c_nombre_funcion=$funcion;
        $auditoria->c_tabla=$tabla;
        $auditoria->c_numero_registro=$registro;
        $auditoria->c_nombre_campo=$campo;
        $auditoria->c_valor_anterior=$valor_ant;
        $auditoria->c_valor_nuevo=$valor_nvo;
        
        try {
                $auditoria->save();
                $error = "";
                return $error ;
        } catch (Doctrine_Connection_Mysql_Exception $e) {
            
                /*
                $mensaje['nombre_mensaje'] = $this->CI->lang->line('mensaje_error');
                $mensaje['mensaje_error'] = $this->CI->lang->line('mensaje_error_db_no_conexion').$e->getMessage();
                $this->contenido = $this->CI->load->view("mensajes/mensaje_errores", $mensaje,true);
                
                if ($num_menu == ""){
                    $this->CI->plantilla->crearplantilla($num_control, $this->contenido, "");                        
                }else{
                    $menu = $this->CI->plantilla->crearmenu($num_menu); 
                    $this->CI->plantilla->crearplantilla($num_control, $this->contenido, $menu,true);                     
                }    
                */
            
                $error = $this->CI->lang->line('mensaje_error_db_no_conexion').$e->getMessage();
                return $error ;
                
        }

    }





}

?>