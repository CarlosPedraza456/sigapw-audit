<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Autocomplete extends CI_Controller {
	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->helper('url');
	}
	public function index()
	{
		$this->load->view('autocomplete');
	}
	function ajax()
	{
		if($buscar = $this->input->get('term'))
		{
			/*$this->db->select('numero_usuario, nombre as value');
			$this->db->like('nombre', $buscar); 
			$query=$this->db->get('usuario');*/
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