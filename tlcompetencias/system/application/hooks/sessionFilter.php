<?php

/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/*
 * Description of Miclase
 *
 * @author jcsalazar
 */
class SessionFilter {
	//put your code here
	var $CI;
        var $nombreaplicacion;
        var $id_aplicacion;
        
	function __construct() {
		$this->CI = & get_instance();
                
                $this->nombreaplicacion = "tlcompetencias";        
                $aplicacion = new TAplicacion();
                $this->id_aplicacion = $aplicacion->obtener_id($this->nombreaplicacion);        
                
	}
        
	public function Security() {
            
                //echo " CONTROLADOR HOOK ===> entro en hook";
            
		if (!array_key_exists('PATH_INFO', $_SERVER)) {
			return;
		}
		//echo " ===> URI1 = ".$this->CI->uri->segment(1);
		if ($this->CI->uri->segment(1) == "login") {
                        //echo " ===> entro en login";
			return;
		}
			
                
		//$url=$this->CI->uri->segment(1)."/".$this->CI->uri->slash_segment(2);
		$url=$this->CI->uri->segment(1)."/".$this->CI->uri->segment(2);
                //echo " <BR> ===> URL A BUSCAR = ".$url." - url a buscar <br>";
                
                
                //echo $this->id_aplicacion."<br>";
                //obtener direcciones protegidas
		$listado = Doctrine_Query :: create()
			/*->from("TFuncion f")
			->where("f.c_protegida = 1")
			->addWhere("f.c_activo = 1")
			->orderBy("f.c_url_funcion asc");*/
		
			->from("TFuncion f, f.TMenu m")
			->where("m.cfkn_aplicacion=?",$this->id_aplicacion)
                        ->addWhere("f.c_activo=?",1)
			->orderBy("f.c_url_funcion asc");
                
                
		$listado=$listado->execute()->toArray();

		$dir_lock = array ();
		foreach ($listado as $funcion) {
                        //echo "<BR>".$funcion["c_nombre_funcion"];
			$dir_lock[] = $funcion["c_url_funcion"];
                        //echo " <BR> FUNCIONES PROTEGIDAS ===> ".$funcion["c_url_funcion"];
		}
                
                
		$protegido = false;
                //echo " <BR> PROTEGIDO FALSE ";
		foreach ($dir_lock as $item) {
			//if (strpos("/".$url, "/".$item) !== FALSE) {
			if (strpos("/".$url, "/".$item) !== FALSE) {
                                //echo " <BR> ACCESO A FUNCION PROTEGIDA ===> ".$item;
				$protegido = true;
                                //echo " <BR> PROTEGIDO TRUE <br>";
				break;
			}
		}
                
		//si no esta protegido lo dejo pasar
		if (!$protegido) { //$protegido = false
			return;
		} else {  //esta protegido
                    //echo " <BR> LA FUNCION ESTA PROTEGIDA NO PUEDE PASAR - REVISAR USUARIO ";
                
			//si no esta logueado redirigir a login
			//if (!$this->CI->session->userdata('user')) {
			if (!$this->CI->session->userdata('usuario')) {
				//$this->CI->session->set_userdata('direccion', $url);
				redirect('login');
                                
                        //si esta logueado comparar contra sus funciones autorizadas
			} else {
                            //echo " <BR> A REVISAR SI EL USUARIO TIENE PERMITIDA ESA FUNCION ";
                        
                
                            
				//buscar direcciones autorizadas para el usuario;
				$usuario = unserialize($this->CI->session->userdata('usuario'));
				//$user = unserialize($this->CI->session->userdata('user'));
				$dir_user = array ();
				//$grupos=$user->grupos;
				$grupos=$usuario->grupos;
                                                             
				foreach ($grupos as $item) {
					foreach ($item->funciones as $item1) {
						$dir_user[] = $item1->c_url_funcion;
                                               //echo " <BR> FUNCION A LAS QUE TIENE ACCESO EL USUARIO ".$item1->c_url_funcion;
					}
				}                                


                                //$url=substr_replace($url, "", 0, 1);
                
                                $autorizado=false;
                                //echo "<br> INICIALIZO AUTORIZADO EN FALSE ";
				foreach ($dir_user as $item) {
                                        $posicion = strpos($url, $item);
                                        //echo $url."-".$item."<br> ".$posicion;
					//if ($posicion !== FALSE) {
					if ($posicion === 0) {
						$autorizado = true;
                                                //echo "<br> AUTORIZADO A LA FUNCION = ".$item;
						break;
					}
				}
                                
                                
                                
                               
				//si esta autorizado dejar pasar
				if ($autorizado) {
					return;
                                //sino, ir a pagina de no autorizado
				} else {
                                     //echo "<br> IR A LA PAGINA DE NO-AUTORIZADO";
					//$this->CI->session->set_userdata('direccion', $url);
					redirect('noautorizado');
                                     
                                     
				}

			}
		}
		//return;
                 
                 
	}
}
?>
