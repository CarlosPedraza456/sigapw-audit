<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class MY_Form_validation extends CI_Form_validation{
	
    function __construct() {
        parent::__construct();    
	$CI=& get_instance();
	$CI->lang->load("form_validation",'es');
    }                   
	
	function alfa_numerico($str)
    {
        return ( ! preg_match("/^([a-z0-9\sáéíóúñüäëïöàèìòù\.,\&ÁÉÍÓÚÄËÏÖÜÀÈÌÒÙÑ])+$/i", $str)) ? FALSE : TRUE;
    }

    
    function alfa_numerico_no_comillas($str)
    {
        return (preg_match("/(.*)[\"']+(.*)/i", $str)) ? FALSE : TRUE;
    }


    function telefono($str)
    {
        return ( ! preg_match("/^([0-9\s-])+$/i", $str)) ? FALSE : TRUE;
    }
	
    function numero_mayor_n($str,$val){
		if(!((bool)preg_match( '/^[\-+]?[0-9]*\.?[0-9]+$/', $str))){
			return FALSE;
		}
		$entero=(float) $str;
		return (bool)($entero > $val);
    }
	
    function numero_no_cero($str){
		return $this->numero_mayor_n($str,0);
    }

        
	// --------------------------------------------------------------------

	/**
	 * Validar si una fecha es menor que otra
	 *
	 * @access	public
	 * @param	campo fecha ini
	 * @param	campo fecha final
	 * @return	bool
	 */
	public function validar_fechas($str, $field)
	{
		if ( ! isset($_POST[$field]))
		{
			return FALSE;
		}

		$field = date('Y-m-d', strtotime($_POST[$field]));
                $str = date('Y-m-d', strtotime($str));
                
		return ($str < $field) ? FALSE : TRUE;
	}                 

        
	public function meses_entre_2fechas($fecha_ini, $fecha_fin)
	{
                $diferencia = $fecha_ini->diff($fecha_fin);
                $meses = ( $diferencia->y * 12 ) + $diferencia->m;
                return $meses;
	}  
        
	public function validar_12meses_entre_2fechas($str, $field)
	{
		if ( ! isset($_POST[$field]))
		{
			return FALSE;
		}
                $fechainicial = new DateTime(strval(date('Y-m-d', strtotime($_POST[$field]))));
                $fechafinal = new DateTime(strval(date('Y-m-d', strtotime($str))));  
                $meses = $this->meses_entre_2fechas($fechainicial, $fechafinal);
		return ($meses > 12) ? FALSE : TRUE;
	}       
                
}
?>
