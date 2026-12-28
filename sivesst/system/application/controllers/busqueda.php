<?php


//YESENIA FUENTES
//NO SE ESTA USANDO ESTE CONTROLADOR
class busqueda {
    //put your code here
    
    function index() {
	$this->buscar_nombre(0);
    }   
    
    
    function ajax()
    {
        if($buscar = $this->input->get('term'))
        {
            
            $q = Doctrine_Query :: create();
            $q->select("cpk_cedula,c_nombre");
            $q->from("TTrabajador t");
            $q->where("t.c_nombre LIKE '%$letra'");
            $q->orderBy("c_nombre asc");
            $registros = $q->execute()->count();
            $nombres = $q->execute();
            
            /*$this->db->select('id, user as value');
            $this->db->like('user', $buscar);
            $query=$this->db->get('usuarios');
            */
            
            //if($query->num_rows() > 0)
            if ($registros > 0){
                foreach ($registros->result_array() as $row)
                {
                    $result[]= $row;
                }
            }
            echo json_encode($result);
         }
    }
    
    
    function buscar_nombre($letra=0){
    
       // $letra = strtolower($_GET["q"]);  
        /*if ($letra == 0)
            $letra=$this->input->post("e");
*/
	$q = Doctrine_Query :: create();
	$q->from("TTrabajador t");
	$q->where("t.c_nombre LIKE '%$letra'");
        $q->orderBy("c_nombre asc");
        $registros = $q->execute()->count();
	$nombres = $q->execute();
        
        
        /*
        $sql = "select id_municipio AS 'id', nombre_municipio AS 'Municipio' from municipios
        where nombre_municipio like '%$term%' or id_municipio like '%$term%'" ;
        $result = $conex->listaObjetos($sql); //CONSULTA A LA BASE DE DATOS
         * 
         */
        if ($registros > 0){
            
        //if ( count($result) < 0 )
        //exit;
            $data = array();
            foreach ($nombres as $r)
            {
            $data[] = array ( 'label' =>$r->c_nombre,
            'value' =>$r->c_nombre
            ); //ALMACENA LOS DATOS EN UN ARRAY
            }
            echo json_encode($data); // TRASFORMA EL ARREGLO EN FORMATO JSON Y LO MUESTRA.
            flush(); 
        }
    }
}

?>
