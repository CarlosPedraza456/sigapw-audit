<?php
/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

class Pruebacrystal extends Controller {


    public function __construct() {
        parent::__construct();
        
	$this->contenido = "";
        $this->control = 2;
        $this->load->library("plantilla");
        $this->lang->load('es','es');        

    }
    
    function index() {
                    
                $this->contenido =  $this->contenido . $this->load->view("pruebacrystalreport","",true);
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
     
    }
    
    function buscar($tipo) {
       
        try{
            $my_report = "C:\\wamp\\www\\sivesst\\reportes\\crystal\\ReporteAccidentes.rpt";
            $ObjectFactory= New COM("CrystalReports11.ObjectFactory.1");
            $crapp = $ObjectFactory->CreateObject("CrystalDesignRunTime.Application.11");
            $creport = $crapp->OpenReport($my_report); 

      
            // Mi reporte tiene ODBC establecido, por lo cual unicamente le indico user y pass.  
            $creport->Database->Tables(1)->ConnectionProperties["User ID"] =  "sivesst_user";  
            $creport->Database->Tables(1)->ConnectionProperties["Password"] = "confurca.sivesst";  
            
            //$creport->Database->Tables(1)->SetLogOnInfo("MysqlODBC", "sivesst", "sivesst_user", "confurca.sivesst");
            //$creport->Database->Tables(1)->SetLogOnInfo("MyMysqlOdbc", "sivesst", "sivesst_user", "confurca.sivesst");
            //$creport->Database->Tables(1)->SetLogOnInfo("myodbc5", "sivesst", "sivesst_user", "confurca.sivesst");
            
            //$id = 16825880;
            //$query = "Select * from vw_reporte_accidente where 2=1";  
            //$query = "SELECT * FROM t_accidente where t_accidente.cpk_accidente = ".$id;
            //$creport->Database->SetDataSource($query); // Recordset            
            //$creport->SQLQueryString = $query;
            
            
            $creport->FormulaSyntax = 0;
            //$creport->RecordSelectionFormula= " 1=1 and {vw_reporte_accidente.c_labor} = 'H' and {vw_reporte_accidente.c_causa_raiz} = 'er'"; 
            $creport->RecordSelectionFormula= "1=1 and {vw_reporte_accidente.proyecto} = 'Sede Uff'";
            
            $creport->EnableParameterPrompting = 0;
            
            
            //- DiscardSavedData - to refresh then read records
            //to save new data consult in report.rpt
            //$creport->DiscardSavedData();
            
            //Determina el número de registros leídos realmente.
            $creport->ReadRecords();      
            
            $creport->ExportOptions->DestinationType = 1;     
            
            $creport->ExportOptions->UseReportNumberFormat = true;
            $creport->ExportOptions->UseReportDateFormat = true;
            
            if ($tipo == "pdf"){
                $exp = "C:\\wamp\\www\\sivesst\\reportes\\Report1.pdf";
                $creport->ExportOptions->DiskFileName = $exp;  
                $creport->ExportOptions->PDFExportAllPages = true;                  
                $creport->ExportOptions->FormatType = 31; //expor pdf    
            }
            if ($tipo == "html"){
                $exp = "C:\\wamp\\www\\sivesst\\reportes\\Report1.html";
                $creport->ExportOptions->HTMLFileName = $exp;
                $creport->ExportOptions->HTMLHasPageNavigator = true;
                $creport->ExportOptions->HTMLEnableSeparatedPages = true;
                $creport->ExportOptions->FormatType = 32; //export html40                
            }            
            
            // Exporto el reporte  
            $creport->Export( false );  
      
            // Limpio las variables  
            $creport = null;  
            $crapp = null;  
            $ObjectFactory = null;    
      
            if ($tipo == "html"){
                
                $mensaje = array(
                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                    "mensaje_exito"=>"El reporte en html se ha realizado satisfactoriamente. <br> <a href='".$this->config->item('base_url')."/reportes/Report11.html' target='_blank'>Ver Reporte</a>",
                    "ir_a"=>"",
                    "mensaje_enlace"=>$this->lang->line('aceptar')
                );

                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
                
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                
            }else{

                $abrir = "reportes/Report1.".$tipo;
                
                // truco para leer los archivo  
                if (file_exists($abrir)) {
                    // truco para leer el PDF resultado y enviarlo al navegador Web para descargar o abrir en el equipo del usuario  
                    $len = filesize($abrir);  
                    header('Cache-Control: public'); // needed for i.e.
                    header("Content-type: application/".$tipo);
                    header("Content-Length: $len");
                    header("Content-Disposition: attachment; filename=Report1.".$tipo);
                    ob_clean();
                    flush();
                    // Con esto leeo el archivo para que en conjuncion con el envio de headers el navegador del cliente interprete el contenido del archivo.  
                    readfile($abrir);
                    exit;
                }else{
                    echo "no existe el archivo";
                }
                    
                            
            }           
        }catch(Exception $e){
            echo 'Message: ' .$e->getMessage();
        }

    }    


}


?>

