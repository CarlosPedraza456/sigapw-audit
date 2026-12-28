<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

class MY_Language extends CI_Language {

	var $idioma;

	function MY_Language() {
		parent :: CI_Language();
	}

	function load($langfile = '', $idiom = '', $return = FALSE) {
            
      		//$langfile = str_replace(EXT, '', str_replace('_lang.', '', $langfile)).'_lang'.EXT;
                //echo $langfile;
		if($idiom!=""){
			$this->idioma = $idiom;
		}
		parent :: load($langfile, $this->idioma, $return);
	}

	function lineArg($line = '', $args) {
		$l = $this->line($line);

		$pedazos=explode("%s",$l);
		
		if (is_array($args)) {
			if (count($pedazos) != (count($args) + 1)) {
				$l = false;
			}else{
				$l="";
				for($i=0;$i<count($args);$i++){
					$l.=$pedazos[$i].$args[$i];
				}
				$l.=$pedazos[count($pedazos)-1];
			}
		} else {
			$l = join($args, $pedazos);
		}
		return $l;
	}
}
?>
