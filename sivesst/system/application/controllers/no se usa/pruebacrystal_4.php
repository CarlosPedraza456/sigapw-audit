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
            $my_report = "C:\\wamp\\www\\sivesst\\reportes\\crystal\\Report4Group.rpt";
            $ObjectFactory= New COM("CrystalReports11.ObjectFactory.1");
            $crapp = $ObjectFactory->CreateObject("CrystalDesignRunTime.Application.11");
            $creport = $crapp->OpenReport($my_report); 
            // to refresh data before
            //- Set database logon info - must have
            $creport->Database->Tables(1)->SetLogOnInfo("MysqlODBC", "sivesst", "sivesst_user", "confurca.sivesst");
/*
            // PARA HACER LA CONSULTA SQL
            $id = 16825880;
            $localidad = 3;
            //$query = "Select * from t_accidente where cfkn_cedula = ".$id;  
            $query = "SELECT * FROM t_accidente INNER JOIN (t_trabajador INNER JOIN t_antecedentes_laborales ON t_trabajador.cpk_cedula = t_antecedentes_laborales.cfkn_cedula and t_antecedentes_laborales.cfkn_localidad <> ".$localidad." and t_antecedentes_laborales.c_trabajo_actual = 1 and t_antecedentes_laborales.c_estado = 1) ON t_accidente.cfkn_cedula = t_trabajador.cpk_cedula";
            $creport->SQLQueryString = $query;
*/            
            /*
            $cedula = 2;
            $creport->RecordSelectionFormula= "{t_accidente.cfkn_clasificacion}=".$cedula; 
            */
            
            //Report.GroupSelectionFormula = "{PresasRelFinal.Cod_NOrden} = " & CInt(IndiceInforme) 
            //$creport->GroupSelectionFormula= "{t_accidente.cfkn_clasificacion} <>".$cedula; 
                    
            
            //- field prompt or else report will hang - to get through
            $creport->EnableParameterPrompting = 0;

            //$m_Stuff = new Variant();
            //$creport->ParameterFields(1)->SetCurrentValue("Hola mundo");  
            //$creport->ParameterFields('nuevoparametro')->AddCurrentValue("Hola mundo");
            
            // por ultimo creo un objeto que contendra el valor parametro
            //$creport->SetParameterValue("nuevoparametro", $objParametroValue);
            //$o_CrPeriodsParam->AddCurrentValue("Hola mundo");
            //$creport->ParameterFields(1)->SetCurrentValue("Hola mundo");  
            //->AddCurrentValue("{Hola mundo}");
            
/*
            //$paramFields = new ParameterFields();
            $paramField = new ParameterField();
            $paramDiscreteValue = new ParameterDiscreteValue();
            $paramField->Name = "newparam";
            $paramDiscreteValue->Value = "BAD-0511-PRO-2";
            $paramField->CurrentValues->Add($paramDiscreteValue);
            //$paramFields->Add($paramField);

            $creport->ParameterFieldInfo = $paramFields;
*/            
            
/*            
ReportDocument doc = new ReportDocument();
doc.Load(Path.Combine(basePath, report.Name + ".rpt"));
doc.SetDataSource(dataTable);

// set parameters defined in Paramenter fields inside the rpt
var value = new ParameterDiscreteValue();
value.Value = valueYouWantToPass;
doc.ParameterFields["nameOfTheParamenterField"].CurrentValues.Add(value);
*/            
            
            //- DiscardSavedData - to refresh then read records
            $creport->DiscardSavedData;
            $creport->ReadRecords();      

            
            // Establesco las opciones de exportación. 
            //0=no destination,1=diskfile,2=mapi,3=mailVIM,4=MicrosoftExchange
            //found under CRExportDestinationType in the Object Browser
            $creport->ExportOptions->DestinationType = 1;     
            
            $creport->ExportOptions->UseReportNumberFormat = true;
            $creport->ExportOptions->UseReportDateFormat = true;
            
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

                //$direccion = $_SERVER["DOCUMENT_ROOT"]."sivesst/reportes/Report1.pdf";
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

