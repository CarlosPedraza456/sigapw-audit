<?php
/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */
class Pruebausuario extends Controller {

    public function __construct() {
        parent::__construct();
         $this->load->library("plantilla");
    }
    
    function index() {
        $this->listar();
    }

    function listar($start=0,$busqueda=0) {
        //$this->params=new TParametroConfig();
        //$limit=$this->params->obtener_param("CantRegListados");
        $limit=2;
        
        //$t_funcionDAO = Doctrine::getTable("TFuncion");
        $q = Doctrine_Query::create();
        $q->from("TFuncion f");
        $q->where("f.cpk_funcion<=?",4);
        
        $ntotal= $q->execute();

        $q->orderBy("f.c_orden");
        $q->limit($limit);
        $q->offset($start);

        $t_funcionDAO= $q->execute();

        $links=array(
            "agregar"=>"pruebausuario/agregar/".$start,
            "modificar"=>"pruebausuario/modificar/".$start,
            "detalles"=>"pruebausuario/detalles/".$start,
            "eliminar"=>"pruebausuario/eliminar/".$start
        );
        $this->load->library('pagination');
        $config['base_url'] = site_url("pruebausuario/listar/");
        $config['total_rows'] = sizeof($ntotal);
        $config['per_page'] = $limit;
        $config['num_links'] = 3;
        $config['first_link'] = "Primero";
        $config['last_link'] = "Ultimo";
        $this->pagination->initialize($config);
//        try {
            //$contenido.=$this->admingenerator->generaradmin($usuarios, "c_usuario", array("c_usuario", "c_correo"), "Usuarios", $links,"c_activo",array("Nombre","Correo"),"h1",true);
        
            $contenido.=  $this->admingenerator->generaradmin($t_funcionDAO, "cpk_funcion", array("c_nombre_funcion","c_descripcion_funcion","c_url_funcion"),
                                                "Titulo de los listados", $links, "c_activo", array("Nombre","Descripcion","Url"), "h3", true, -1, false);
            
            
  /*      } catch (Doctrine_Connection_Mysql_Exception $e) {
            $mensaje['nombre_mensaje'] = $this->lang->line('mensaje_error');
            $mensaje['mensaje_error'] = $this->lang->line('mensaje_error_db_no_conexion');
            $contenido = $this->load->view("mensajes/mensaje_errores", $mensaje,true);
        }
        $this->session->unset_userdata('gruposasociados');
        $this->session->unset_userdata('gruposnoasociados');*/
        $contenido.=$this->pagination->create_links();
        $menu = $this->plantilla->crearmenu();            
        $this->plantilla->crearplantilla(2, $contenido, $menu,true);
    }


function mostrar_select_multiple(){
   $causas=Doctrine_Query::create()
                ->from("TCausa c")
                ->where("c.c_activo=?",1)
                ->orderBy("c.c_nombre_causa asc")
                ->execute();
                $data["causa"] = $causas;
                //para no seleccionar algun evento en especifico
                //$data["select_causa"] = "";        
        
        $this->contenido = $this->contenido . $this->load->view("prueba_select",$data,true);
        //$this->contenido = $this->contenido . $this->pagination->create_links();
        $menu = $this->plantilla->crearmenu(1);            
        $this->plantilla->crearplantilla($this->control, $this->contenido, $menu,true);
}    
    
    
    //prueba para completar datos del formulario de select multiple - ejercicio    
 function mostrar_datos(){
        $causa = $this->input->post("causa");
        if(($causa =! "") and ($causa =! NULL)) {

                echo "<html>\n<body style='width: 400px; margin: 2em auto; font-family: Arial;'>";

                if(!empty($_POST['causa'])) {

                        echo "\n<p><strong>You selected the following cities:</strong></p>\n<ul>";

                        foreach($_POST['causa'] as $city) {

                                // exclude any items with chars we don't want, just in case someone is playing
                                if(!preg_match('/^[-A-Z0-9\., ]+$/iD', $city)) continue; 

                                // print the city
                                echo "\n\t<li>" . htmlspecialchars($city) . "</li>";
                        }

                        echo "\n</ul>";

                } else {
                        echo "\n<p>No items selected</p>";
                }

                echo "\n<p><a href='example1.html'>Try Again?</a></p>"; 

                echo "\n</body>\n</html>";

        } else {
                // if someone arrived here not having started at example.html
                // then show example.html instead
                $this->index();
        }    
    }

    
    
    
}

?>
