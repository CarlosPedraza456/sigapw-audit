<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Admingenerator {

    function Admingenerator() {}

    /*function generarAdmin() {
        
        $numargs=func_num_args();

        $lista=func_get_arg(0);
        
        $campo_id=func_get_arg(1);

		$campo_publicacion="";
        if($numargs>=6 && !is_array(func_get_arg(2))) { //Si se llama con 2 parametros para los campos a mostrar
            $campo=func_get_arg(2);
            $campo2=func_get_arg(3);
            $campos=array(0=>$campo);
            if($campo2!=null && $campo2!="") {
                $campos[]=$campo2;
            }

            $cosas=func_get_arg(4);
            $links=func_get_arg(5);
            
            if($numargs==7){
            	$campo_publicacion=func_get_arg(6);
            }
            
        }else { //Si se llama con un arreglo de campos a mostrar
            $campos=func_get_arg(2);
            $cosas=func_get_arg(3);
            $links=func_get_arg(4);
            
            if($numargs==6){
            	$campo_publicacion=func_get_arg(5);
            }
            
        }

		

		if($campo_publicacion!=""){
        	$this->generarAdminA($lista, $campo_id, $campos, $cosas, $links,$campo_publicacion);
		}else{
			$this->generarAdminA($lista, $campo_id, $campos, $cosas, $links);
		}

    }*/

    function generarAdmin($lista, $campo_id, $campos, $cosas, $links, $campo_publicacion="", $titulos="", $tag="h2",
        $string=false, $data_propia = -1,$volver=TRUE) {
        
        if ($data_propia != -1) {
            $listado =  $data_propia         ;
        } else {
            $listado=$lista->toArray(); 
        }


        $columnas = $lista->getTable()->getColumns();
        $datos=array();
        $datos["listado"]=$listado;
        $datos["campo_id"]=$campo_id;
        $datos["links"]=$links;
        $datos["columnas"]=$columnas;
        $datos["cosas"]=$cosas;
        $datos["campo_publicacion"]=$campo_publicacion;
        $datos["titulos"]=$titulos;
        $datos["volver"]=$volver;
        $datos["num_registros"]=$lista->count();
        $datos["tag"]=$tag;
        if(is_array($campos)) {
            $datos["campos"]=$campos;
        }else {
            $datos["campos"]=array(0=>$campos);
        }
        $datos["columna_propia"]=$columnas;

        $CI =& get_instance();
        $CI->load->helper('fecha_helper');

        $str=$CI->load->view("admin",$datos,$string);
        return $str;

    }
}

?>