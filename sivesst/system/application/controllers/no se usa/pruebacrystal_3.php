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
    
    function index($tipo) {
          


        //$creport = null;
        //$crapp = null;
        //$ObjectFactory = null;        
        
        //- Variables - for your RPT and PDF
       /* 
        echo "Print Report Test";
        $my_report = "C:\\Report3.rpt"; //rpt source file
        $my_pdf = "C:\\Report3.pdf"; // RPT export to pdf file
        //-Create new COM object-depends on your Crystal Report version
        $ObjectFactory = new COM("CrystalReports11.ObjectFactory.1") or die ("Error on load"); // call COM port
        $crapp = $ObjectFactory->CreateObject("CrystalDesignRunTime.Application.11"); // create an instance for Crystal
        $creport = $crapp->OpenReport($my_report); // call rpt report
      

        // to refresh data before

        //- Set database logon info - must have
        $creport->Database->Tables(1)->SetLogOnInfo("servername", "DBname", "user", "password");

        //- field prompt or else report will hang - to get through
        $creport->EnableParameterPrompting = 0;

        //- DiscardSavedData - to refresh then read records
        $creport->DiscardSavedData;
        $creport->ReadRecords();


        //export to PDF process
        $creport->ExportOptions->DiskFileName=$my_pdf; //export to pdf
        $creport->ExportOptions->PDFExportAllPages=true;
        $creport->ExportOptions->DestinationType=1; // export to file
        $creport->ExportOptions->FormatType=31; // PDF type
        $creport->Export(false);        

        */
        
        /*
        $o_CrObjectFactory = new COM('CrystalReports11.ObjectFactory.1');

        // Register the typelibrary.
        //com_load_typelib('CrystalDesignRunTime.Application');
        
        // Create the Crystal Reports Runtime Application.
        $o_CrApplication = $o_CrObjectFactory->CreateObject("CrystalRunTime.Application .11");


        // Load the report.
        $o_CrReport = $o_CrApplication->OpenReport('C:\Report3.pdf', 1); 
        // 1 == crOpenReportByTempCopy.
        */
        
        /*
        //$creport=new com("CrystalRuntime.Application") or die("cannot load cr com");
	$rn="C:\Report3.rpt";
        $creport = new COM("CrystalRuntime.Application") or die ("Error on load"); // call COM port
        //$rap=$creport->OpenReport($rn);
        $rap=$creport->OpenReport($rn,1);
	$rap->ExportOptions->DiskFileName="C:\Report3.pdf";
	$rap->ExportOptions->DestinationType=4; // Export to File
	$rap->Export(true);
	
	$creport = null;
	$rap = null;
		
	echo "echo"     ;
        */
        
        
       
        try{
        /*
            $connection = odbc_connect("MysqlODBC","sivesst_user", "confurca.sivesst");        
            //$connection = odbc_pconnect("odbc3","newuser","pass");
            if (!$connection){
                echo "no hizo conexion";
            }
            
            $query = odbc_exec($connection,"SELECT cpk_accidente, cfkn_cedula, c_fecha_accidente, c_hora_accidente FROM t_accidente where cpk_accidente = 1");                      
            
            
            echo "<table border=1>";
		echo "<tr><td>ID</td><td>FECHA</td></tr>";
		while (odbc_fetch_row($query))
		 {
                    //$result = odbc_result($query,"cpk_accidente");
                    echo "<tr>";
                    echo"<td>".odbc_result($query,'cpk_accidente')."</td>";
                    echo "<td>".odbc_result($query,'c_fecha_accidente')."</td>";
                    echo"</tr>";
		}
		odbc_close($conn);
            echo "</table>";
                
        */
            
            $my_report = "C:\\wamp\\www\\sivesst\\reportes\\crystal\\Report3.rpt";
            $ObjectFactory= New COM("CrystalReports11.ObjectFactory.1");
            $crapp = $ObjectFactory->CreateObject("CrystalDesignRunTime.Application.11");
            $creport = $crapp->OpenReport($my_report); 
            
            
            // to refresh data before
            //- Set database logon info - must have
            $creport->Database->Tables(1)->SetLogOnInfo("MysqlODBC", "sivesst", "sivesst_user", "confurca.sivesst");
            //$creport->Database->Tables(1)->SetLogOnInfo("CrystalReportMyODBC", "sivesst", "sivesst_user", "confurca.sivesst");
            //$creport->Database->Tables(1)->SetLogOnInfo("server", "DB", "user", "password");
            
            /*$creport->FormulaSyntax = 0;
            
            //$creport->RecordSelectionFormula = "{cadastro.id}>10 and {cadastro.id}<20";             
            //$creport->RecordSelectionFormula= "{t_accidente.cfkn_cedula}=".$id;             
            $creport->RecordSelectionFormula = "{t_accidente.cfkn_cedula}=16825880 and {t_accidente.cpk_accidente}=1";             
            */

            // PARA HACER LA CONSULTA SQL
            
            $id = 16825880;
            $localidad = 3;
            //$query = "Select * from t_accidente where cfkn_cedula = ".$id;  
            $query = "SELECT * FROM t_accidente INNER JOIN (t_trabajador INNER JOIN t_antecedentes_laborales ON t_trabajador.cpk_cedula = t_antecedentes_laborales.cfkn_cedula and t_antecedentes_laborales.cfkn_localidad <> ".$localidad." and t_antecedentes_laborales.c_trabajo_actual = 1 and t_antecedentes_laborales.c_estado = 1) ON t_accidente.cfkn_cedula = t_trabajador.cpk_cedula";
            //$creport->Database->SetDataSource($query); // Recordset            
            $creport->SQLQueryString = $query;
            
            //- field prompt or else report will hang - to get through
            $creport->EnableParameterPrompting = 0;

            //- DiscardSavedData - to refresh then read records
            $creport->DiscardSavedData;
            $creport->ReadRecords();      
            
          // Establesco las opciones de exportación. 
            //0=no destination,1=diskfile,2=mapi,3=mailVIM,4=MicrosoftExchange
            //found under CRExportDestinationType in the Object Browser
            $creport->ExportOptions->DestinationType = 1;     
            
            $creport->ExportOptions->UseReportNumberFormat = true;
            $creport->ExportOptions->UseReportDateFormat = true;
            //$creport->ExportOptions->FormatType = 8;  //export text
            //$creport->ExportOptions->FormatType = 14;  //export word
            
            if ($tipo == "pdf"){
                $exp = "C:\\wamp\\www\\sivesst\\reportes\\Report1.pdf";                
                $creport->ExportOptions->DiskFileName = $exp;  
                $creport->ExportOptions->PDFExportAllPages = true;                  
                $creport->ExportOptions->FormatType = 31; //expor pdf    
            }
            if ($tipo == "xls"){//excel
                $exp = "C:\\wamp\\www\\sivesst\\reportes\\Report1.xls";                
                $creport->ExportOptions->DiskFileName = $exp;  
                $creport->ExportOptions->FormatType = 29; //export excel                
            }            
            if ($tipo == "html"){
                $exp = "C:\\wamp\\www\\sivesst\\reportes\\html\\Report1.html";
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
            $rs = null;
            $conn = null;

      
            if ($tipo == "html"){
                
                $mensaje = array(
                    "nombre_mensaje"=>$this->lang->line('mensaje_exito'),
                    "mensaje_exito"=>"El reporte en html se ha realizado satisfactoriamente. <br> <a href='".$this->config->item('base_url')."/reportes/html/Report11.html' target='_blank'>Ver Reporte</a>",
                    "ir_a"=>"",
                    "mensaje_enlace"=>$this->lang->line('aceptar')
                );

                $this->contenido =  $this->contenido . $this->load->view("mensajes/mensaje_exitos",$mensaje,true);
                
                $this->plantilla->crearplantilla($this->control, $this->contenido, $this->plantilla->crearmenu(1), true);
                
            }else{

                $direccion = $_SERVER["DOCUMENT_ROOT"]."sivesst/reportes/Report1.pdf";
                $abrir = "reportes/Report1.".$tipo;
                
                if (file_exists($abrir)) {
                    // truco para leer los archivo  
                    // truco para leer el PDF resultado y enviarlo al navegador Web para descargar o abrir en el equipo del usuario  
                    $len = filesize($abrir);  
/*                    header("Content-type: application/".$tipo);  
                    header("Content-Length: $len");  
                    header("Content-Disposition: attachment; filename=Descripcion_".$opcion."_".$id.rand(1,10000).".".$tipo);  
*/                    
                    //$len = filesize($exp);
                    header('Cache-Control: public'); // needed for i.e.
                    header("Content-type: application/".$tipo);
                    header("Content-Length: $len");
                    header("Content-Disposition: attachment; filename=Report1.".$tipo);
                    ob_clean();
                    flush();
                    //readfile("reportin.pdf");                 


                    // Con esto leeo el archivo para que en conjuncion con el envio de headers el navegador del cliente interprete el contenido del archivo.  
                    //$direccion = $this->config->item('base_url')."reportes/Report1.pdf";
                    readfile($abrir);
                    //die(); // stop execution of further script because we are only outputting the pdf
                    exit;
                }else{
                    echo "no existe el archivo";
                }
                    
                            
            }           
            //exit;
            //echo $this->config->item('base_url');
        }catch(Exception $e){
            echo 'Message: ' .$e->getMessage();
        }
                

                
    }    


}


/*
$my_report = "C:\\Report1.rpt";
            $ObjectFactory= New COM("CrystalReports11.ObjectFactory.1");
            $crapp = $ObjectFactory->CreateObject("CrystalDesignRunTime.Application.11");
            $creport = $crapp->OpenReport($my_report,1); 
            
            
            //$creport->Database->SetDataSource($query); // Recordset            
            
            // to refresh data before
            //- Set database logon info - must have
            $creport->Database->Tables(1)->SetLogOnInfo("CrystalReportMyODBC", "sivesst", "sivesst_user", "confurca.sivesst");
            //$creport->Database->Tables(1)->SetLogOnInfo("server", "DB", "user", "password");
            
            //- field prompt or else report will hang - to get through
            //$creport->EnableParameterPrompting = 0;
            
            //------ Connect to DataBase ------ 
            //$crapp->LogOnServer('MysqlODBC','sivesst','t_accidente','sivesst_user','confurca.sivesst');
            
            //$crapp->SQLQuery = "Select * from t_accidente";
            //$creport->FormulaSyntax = 0;
            //$cedula = 1;
            //$creport->RecordSelectionFormula= "{TABLENAME.FIELDNAME}='$USRID'"; 
            //$creport->RecordSelectionFormula= "{YOUR_TABLE.FIELD}='ANY_VALUE'";             
            //$creport->RecordSelectionFormula= "{t_accidente.cpk_accidente}=".$cedula; 
            
            //- field prompt or else report will hang - to get through
            $creport->EnableParameterPrompting = 0;


            //- DiscardSavedData - to refresh then read records
            $creport->DiscardSavedData;
            $creport->ReadRecords();
            
            //$zz= $creport->ParameterFields(1)->SetCurrentValue(500);             
            
            

            // Don't tell anyone what is going on when running live.
            //$o_CrReport->DisplayProgressDialog = False;
            
            */
?>

