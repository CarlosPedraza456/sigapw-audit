<?php
/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

class Pruebareportepdf extends Controller {

    var $extension_archivo;
    var $direccion_archivos;

    public function __construct() {
        parent::__construct();
        //obteniendo la direccion de los archivos
        //$this->extension_archivo = $this->params->obtener_param("ExtesionAdjuntosCorreosCertificados");
        $this->extension_archivo = "pdf";
        //obteniendo la direccion de los archivos
        //$this->direccion_archivos = $this->params->obtener_param("DireccionArchivos");
        $this->direccion_archivos = "reportes";
        
        $this->load->library("plantilla");
        $this->load->plugin('to_pdf');
    }
    
    function index($hijos="") {
            
            $data['nombre_imagen'] = "imagenes/reportes/imagen_pie.png";
            $data['numeroreporte'] = "01";
            $data['fechareporte'] = "16 Mayo 2012 08:00pm";
            $data['motivoreporte'] = "xxxxxx xxxx xxxxx";
            $data['nombre'] = "yesenia";
            $data['cedula'] = "16825880";
            
            $plantilla_reporte = $this->load->view("reportes/plantilla_reporte2",$data,true);
            //Conviertiendo el formato en un documento pdf
            $this->generarOrdenPdf($plantilla_reporte,1,"prueba_reporte1");
            
    }

    
    //funcion para generar el formato de la orden en un archivo pdf y guardarlo temporalmente en la carpeta adjuntos;
    function generarOrdenPdf($html,$tipoVista,$nombreArchivo){

        pdf_create($html,$nombreArchivo,$this->direccion_archivos, false);

        $this->load->helper("download");

        if ($tipoVista != 0){ //PARA ESCRIBIR EL ARCHIVO Y ENVIARLO POR CORREO

            $data = file_get_contents($this->direccion_archivos."/".$nombreArchivo.".".$this->extension_archivo); // Read the file's contents

            force_download($nombreArchivo.".".$this->extension_archivo, $data);

        }

    }


    
}

?>
