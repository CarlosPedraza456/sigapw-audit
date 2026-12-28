<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

//YESENIA FUENTES
//NO SE ESTA USANDO ESTE CONTROLADOR
class Autocomplete extends Controller {

        var $CI;

	function __construct() {
		parent :: Controller();
                $this->CI=& get_instance();
		$this->CI->load->database();                
		$this->CI->load->helper('url');                
                
        }    
    
	public function index()
	{
                $info["base_url"]=$this->CI->config->item('base_url');
                $this->CI->load->view("autocomplete",$info);
		//$this->load->view('autocomplete',$info);
	}
	function ajax()
	{
		if($buscar = $this->input->get('term'))
		{
                    /*
                    $q = Doctrine_Query :: create();
                    $q->select("t.cpk_cedula,t.c_nombre as value");
                    $q->from("TTrabajador t");
                    $q->where("t.c_nombre LIKE '%$buscar'");
                    //$q->orderBy("t.c_nombre asc");
                    $registros = $q->execute()->count();
                    $nombres = $q->execute();

                    if ($registros > 0){
                        foreach ($nombres->result_array() as $row)
                        {
                            $result[]= $row;
                        }
                    }
                    echo json_encode($result);
                    */
                    
			$this->db->select('cpk_cedula, c_nombre as value');
			$this->db->like('c_nombre', $buscar); 
			$query=$this->db->get('t_trabajador');
			if($query->num_rows() > 0)
			{
				foreach ($query->result_array() as $row)
				{
					$result[]= $row;
				}
			}
			echo json_encode($result);
                     
		}
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/autocomplete.php */