<?php
/*
 * ----------------------------------------------------------------------------
 * "THE BEER-WARE LICENSE" :
 * <thepixeldeveloper@googlemail.com> wrote this file. As long as you retain this notice you
 * can do whatever you want with this stuff. If we meet some day, and you think
 * this stuff is worth it, you can buy me a beer in return Mathew Davies
 * ----------------------------------------------------------------------------
 */

class Noautorizado extends Controller {

    /**
     * index
     *
     * @return void
     * @author Mathew
     **/
    
    var $contenido;
    var $control;
    
    function  __construct() {
        parent::__construct();
        $this->contenido = "";
        $this->control = 2;
        $this->lang->load('es','es');
        $this->load->library("plantilla");        
    }
    

    function index()
    {
        /*$contenido = ""; // variable contenido
        $control = 2; //variable
        $this->lang->load('es','es');        
        $this->load->library("plantilla");*/
        //echo "<br> ENTRO A LA PAGINA DE NO-AUTORIZADO";
        
        $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error'); // este mensaje ya esta configurado en los archivos de idiomas
        $volver="<p><a href='javascript:history.back()'>&lt;&lt;".$this->lang->line("volver")."</a></p>";
        $mensaje['mensaje_error'] = $this->lang->line('usuario_error_acceso_denegado').$volver;
        $this->contenido.= $this->load->view("mensajes/mensaje_errores",$mensaje,true);        
        //$this->plantilla->crearplantilla($this->control,$this->contenido,"");
        $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(4), true);
        
    }
}