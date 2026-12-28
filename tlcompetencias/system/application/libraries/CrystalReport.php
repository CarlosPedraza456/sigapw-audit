<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Crystalreport {

    var $CI;    
    var $url_base;
    var $url_base_proyect;
    var $name_COMCrystalReport;
    var $name_DesignRunTime;
    var $ODBCMysql;
    var $name_bd;
    var $user_bd;
    var $key_bd;
    var $mensaje_error;
    var $my_report;
    var $ObjectFactory;
    var $crapp;
    var $creport;
    
    
    function __construct(){
        
        $this->CI=& get_instance();
        $this->url_base_proyect = $this->CI->config->item('base_url');
        $this->url_base = $_SERVER["DOCUMENT_ROOT"]."tlcompetencias";
        $this->name_COMCrystalReport = "CrystalReports11.ObjectFactory.1";
        $this->name_DesignRunTime = "CrystalDesignRunTime.Application";
        //$this->name_DesignRunTime = "CrystalRunTime.Application.11";
                
        //odbc mysql 5.2
        //$this->ODBCMysql = "myodbc52"; // para este tengo que etener instalado el odbc mysql 5.1
        //$this->ODBCMysql = "myodbc351"; // para este tengo que etener instalado el odbc mysql 5.1
        //
        // para los reportes se combinan los odbc 5.1. y 5.2
        // odbc por defecto de crystal report para mysql
        $this->ODBCMysql = "MysqlODBC"; // para este tengo que etener instalado el odbc mysql 5.1
        
        //$this->name_bd = "sivesst";
        $this->name_bd = "bd_sigapw";
        $this->user_bd = "sivesst_user";
        $this->key_bd = "confurca.sivesst";       

        // Limpio las variables  
        $this->creport = null;  
        $this->crapp = null;  
        $this->ObjectFactory = null;          
    }


    
    //function make_crystal_report($my_report="", $folder_report="", $name_report_export="", $folder_report_export="", $export_type="", $type_consult=0, $filter="", $sql_filter="", $num_param=0, $params=null){
    function make_crystal_report($my_report="", $folder_report="", $name_report_export="", $folder_report_export="", $type_consult=0, $filter="", $sql_filter="", $num_param=0, $params=null){

 /*
        echo $my_report."<br>";
        echo $folder_report."<br>";
        echo $name_report_export."<br>";
        echo $folder_report_export."<br>";
        echo $export_type."<br>";
        echo $type_consult." - tipo consulta<br>";
        echo $filter." - filtro-<br>";
        echo $sql_filter." - sql-<br>";
        echo $num_param." - num-param<br>";
        echo $params;
        exit;
  */
         
        try{
            
            $this->my_report = $this->url_base."/".$folder_report."/".$my_report;
            //$this->my_report = $this->url_base."/".$folder_report."/Report3.rpt";
            
            $this->ObjectFactory = New COM($this->name_COMCrystalReport);
            $this->crapp = $this->ObjectFactory->CreateObject($this->name_DesignRunTime);
            $this->creport = $this->crapp->OpenReport($this->my_report); 

            $this->creport->Database->Tables(1)->SetLogOnInfo($this->ODBCMysql, $this->name_bd, $this->user_bd, $this->key_bd);            
            // Mi reporte tiene ODBC establecido, por lo cual unicamente le indico user y pass.  
            //$this->creport->Database->Tables(1)->ConnectionProperties["User ID"] =  $this->user_bd;  
            //$this->creport->Database->Tables(1)->ConnectionProperties["Password"] = $this->key_bd;  
            
            
            //- DiscardSavedData - to refresh then read records
            //to save new data consult in report.rpt
            $this->creport->DiscardSavedData();
            //$creport->DiscardSavedData;
            
            //Ini formula register selection
            $this->creport->FormulaSyntax = 0;
            
            
            // esto es prueba de aqui 
            //$id = 1;
            //$filter = "1=1";
            //$filter.=" and {t_menu.cpk_menu} = ".$id;
            // hasta aqui///
            
            
            $this->asignar_filtros($filter);
            
            
            if ($type_consult == 1){
                //$this->asignar_consulta($sql_filter); 
                //echo "entro";
                //exit;
                $this->asignar_parametros($num_param, $params);
            }
            
            
            // esto es prueba de aqui 
            //$this->creport->EnableParameterPrompting = 0;
            //$i = 1;
            //$resultado = strval("lo hizo");
            //$zz = $this->creport->ParameterFields($i)->SetCurrentValue($resultado);                                             
            //$zz = $this->creport->ParameterFields(1)->SetCurrentValue(strval(date('Y-m-d', strtotime('17-10-2012'))));                                             
            //$zz = $this->creport->ParameterFields(2)->SetCurrentValue(strval(date('Y-m-d', strtotime('01-01-2012'))));                                             
            //$zz = $this->creport->ParameterFields(3)->SetCurrentValue(strval("cfkn_cedula"));                                             
            //$zz = $this->creport->ParameterFields(4)->SetCurrentValue(strval("CEDULA"));                                             
            //$zz = $this->creport->ParameterFields(5)->SetCurrentValue(strval("(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19)"));                                             
            //$zz = $this->creport->ParameterFields(1)->SetCurrentValue(  intval( $param, 10) );  
            /// hasta aqui

            //read data
            $this->creport->ReadRecords();    
           
            //Establesco las opciones de exportación. 
            //0=no destination,1=diskfile,2=mapi,3=mailVIM,4=MicrosoftExchange
            //found under CRExportDestinationType in the Object Browser
            $this->creport->ExportOptions->DestinationType = 1;     
            
            $this->creport->ExportOptions->UseReportNumberFormat = true;
            $this->creport->ExportOptions->UseReportDateFormat = true;
            
            //exporto el reporte en pdf
            //$exp = $this->url_base."/".$folder_report_export."/".$name_report_export.".".$export_type; 
            $exp = $this->url_base."/".$folder_report_export."/".$name_report_export.".pdf"; 
            
            //if ($export_type == "pdf"){
                $this->creport->ExportOptions->DiskFileName = $exp;  
                $this->creport->ExportOptions->PDFExportAllPages = true;                  
                $this->creport->ExportOptions->FormatType = 31; //expor pdf    
            //}
            /*if ($export_type == "xls"){//excel
                $this->creport->ExportOptions->DiskFileName = $exp;  
                $this->creport->ExportOptions->FormatType = 29; //export excel                
            } */           
                
            //$exp = $this->url_base."/".$folder_report_export."/".$name_report_export.".html"; 
            /*if ($export_type == "html"){
                $this->creport->ExportOptions->HTMLFileName = $exp;
                $this->creport->ExportOptions->HTMLHasPageNavigator = true;
                $this->creport->ExportOptions->HTMLEnableSeparatedPages = true;
                $this->creport->ExportOptions->FormatType = 32; //export html40                
            }*/            
            
            // Exporto el reporte  
            $this->creport->Export( false );  

            $exp = $this->url_base."/".$folder_report_export."/".$name_report_export.".html"; 
                $this->creport->ExportOptions->HTMLFileName = $exp;
                $this->creport->ExportOptions->HTMLHasPageNavigator = true;
                $this->creport->ExportOptions->HTMLEnableSeparatedPages = true;
                $this->creport->ExportOptions->FormatType = 32; //export html40                
             
            // Exporto el reporte en html
            $this->creport->Export( false );  
            
            
            $exp = $this->url_base."/".$folder_report_export."/".$name_report_export.".xls"; 
                $this->creport->ExportOptions->DiskFileName = $exp;  
                $this->creport->ExportOptions->FormatType = 29; //export excel  
                $this->creport->ExportOptions->ExcelTabHasColumnHeadings = true;
                $this->creport->ExportOptions->ExcelUseConstantColumnWidth = false;
                //$this->creport->ExportOptions->ExcelConstantColumnWidth = 500;
                $this->creport->ExportOptions->ExcelExportAllPages = true;
                //             
            // Exporto el reporte en xls
            $this->creport->Export( false ); 
            
            
            // Limpio las variables  
            $this->creport = null;  
            $this->crapp = null;  
            $this->ObjectFactory = null;    
            
            return true;
      
        }catch(Exception $e){
            //echo 'Message: ' .$e->getMessage();
            $this->mensaje_error = $e->getMessage();
            return false;
        }

    }    
    
    function asignar_consulta($query){
        /*
        echo $query;
        exit;
        */                       
            //asign sql call consulta sql with parameters
            $this->creport->SQLQueryString = $query;   

    }
    
    function asignar_filtros($query){
        /*
        echo $query;
        exit;
        */
            // Asign filters to views or tables
            $this->creport->RecordSelectionFormula = $query;        
    }
    
    function asignar_parametros($num_param,$params){
        //echo $params;
        //exit;
            //- field prompt or else report will hang - to get through
            $this->creport->EnableParameterPrompting = 0;

            //Importante, aqui asigno los parametros para el filtro de reporte, 
            //es necesario aplicar conversion implicita de parametros a entero.
            
                        //$result=array();
                        $i=1;
                        foreach ($params as $resultado){
                         //echo $resultado."-$i-<br>";
                            $zz = $this->creport->ParameterFields($i)->SetCurrentValue($resultado);                                             
                            //$zz = $this->creport->ParameterFields(1)->SetCurrentValue(strval("2012-01-01"));
                            //$zz = $this->creport->ParameterFields(2)->SetCurrentValue(strval("2012-07-31"));
                            $i++;
                        }
                        //exit;
    }

    function make_crystal_report_procedimientos($my_report, $folder_report, $name_report_export, $folder_report_export, $export_type, $sql_filter) {
        
        try{
            $my_report = $this->url_base."/".$folder_report."/".$my_report;
            $ObjectFactory= New COM($this->name_COMCrystalReport);
            $crapp = $ObjectFactory->CreateObject($this->name_DesignRunTime);
            $creport = $crapp->OpenReport($my_report); 
            
            $creport->Database->Tables(1)->SetLogOnInfo("MysqlODBC", "sivesst", "sivesst_user", "confurca.sivesst");
            //$creport->Database->Tables(1)->SetLogOnInfo("myodbc52", "sivesst", "sivesst_user", "confurca.sivesst");
            // Mi reporte tiene ODBC establecido, por lo cual unicamente le indico user y pass.  
            //$creport->Database->Tables(1)->ConnectionProperties["User ID"] =  $this->user_bd;  
            //$creport->Database->Tables(1)->ConnectionProperties["Password"] = $this->key_bd;  
            
            
            $id = 1;
            $param = intval($id, 10); 
            
            //$query = "SELECT * FROM vw_reporte_accidente where vw_reporte_accidente.cpk_accidente = 1";
            //$ejecutar_sp=mysqli_query("call sp_que_quiero_ejecutar($parametro_1,$parametro2)");
            $query = "call procconparam($param)";
            $creport->SQLQueryString = $query;            
            
            
            // Limpio la formula de selección
            //$selection_formula = "";

            // Establesco la formula de selección de registro en una variable que asignare posteriormente, uso el parametro ya con su conversion a tipo entero
            //$selection_formula = "{Command.numproyecto} = $param;";            
            
            //Ini formula register selection
            $creport->FormulaSyntax = 0;
            // Asign filters
            //$creport->RecordSelectionFormula = $selection_formula;
            
            //- field prompt or else report will hang - to get through
            $creport->EnableParameterPrompting = 0;
            
            //Importante, aqui asigno los parametros para el filtro de reporte, es necesario aplicar conversion implicita de parametros a entero.
            //$zz = $creport->ParameterFields(1)->SetCurrentValue(intval($param,10)); 

            //- DiscardSavedData - to refresh then read records
            //to save new data consult in report.rpt
            //$creport->DiscardSavedData;            
            //read data
            $creport->ReadRecords();      

            //Establesco las opciones de exportación. 
            //0=no destination,1=diskfile,2=mapi,3=mailVIM,4=MicrosoftExchange
            //found under CRExportDestinationType in the Object Browser
            $creport->ExportOptions->DestinationType = 1;     
            
            $creport->ExportOptions->UseReportNumberFormat = true;
            $creport->ExportOptions->UseReportDateFormat = true;
            
            $exp = $this->url_base."/".$folder_report_export."/".$name_report_export.".".$export_type; 
            if ($export_type == "pdf"){
                $creport->ExportOptions->DiskFileName = $exp;  
                $creport->ExportOptions->PDFExportAllPages = true;                  
                $creport->ExportOptions->FormatType = 31; //expor pdf    
            }
            if ($export_type == "xls"){//excel
                $creport->ExportOptions->DiskFileName = $exp;  
                $creport->ExportOptions->FormatType = 29; //export excel                
            }            
            if ($export_type == "html"){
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
            
            return true;
      
        }catch(Exception $e){
            //echo 'Message: ' .$e->getMessage();
            $this->mensaje_error = $e->getMessage();
            return false;
        }

    }    
    
    
    function make_crystal_report_anterior($my_report, $folder_report, $name_report_export, $folder_report_export, $export_type, $sql_filter) {
        
        try{
            //$my_report = "C:\\wamp\\www\\sivesst\\reportes\\crystal\\ReporteAccidentes.rpt";
            $my_report = $this->url_base."/".$folder_report."/".$my_report;
            
            $ObjectFactory= New COM($this->name_COMCrystalReport);
            $crapp = $ObjectFactory->CreateObject($this->name_DesignRunTime);
            

/*            
            $ObjectFactory= New COM("CrystalReports11.ObjectFactory.1");
            $crapp = $ObjectFactory->CreateObject("CrystalDesignRunTime.Application.11");
            */
            
    
       
            $creport = $crapp->OpenReport($my_report); 
            
     
            
            //$creport = $crapp->OpenReport($this->url_base.$folder_report."/".$my_report); 
            
            
            $creport->Database->Tables(1)->SetLogOnInfo("MysqlODBC", "sivesst", "sivesst_user", "confurca.sivesst");
            //$creport->Database->Tables(1)->SetLogOnInfo("myodbc52", "sivesst", "sivesst_user", "confurca.sivesst");
            
            // Mi reporte tiene ODBC establecido, por lo cual unicamente le indico user y pass.  
            //$creport->Database->Tables(1)->ConnectionProperties["User ID"] =  $this->user_bd;  
            //$creport->Database->Tables(1)->ConnectionProperties["Password"] = $this->key_bd;  

           
            //$query = "Select * from vw_reporte_accidente where 2=1";  
            //$query = "SELECT * FROM t_accidente where t_accidente.cpk_accidente = ".$id;
            //$creport->SQLQueryString = $sql_filter;
            
            
            // Ini formula register selection
            $creport->FormulaSyntax = 0;
            // Asign filters
            //$creport->RecordSelectionFormula= "{vw_reporte_accidente.c_labor} = 'H' and {vw_reporte_accidente.c_causa_raiz} = 'er'"; 
            //echo "$sql_filter";
            //exit;
            //$id = 12345678;
            //$fecha = 01-07-2012;
            //$creport->RecordSelectionFormula = "1=1 and {vw_reporte_accidente.c_fecha_accidente} = Date('20-03-2012')";
            //$creport->RecordSelectionFormula = "1=1 and {vw_reporte_accidente.c_nombre_clasificacion} = 'Clasificación Accidente 1'";
            $creport->RecordSelectionFormula = $sql_filter;
            //- field prompt or else report will hang - to get through
            $creport->EnableParameterPrompting = 0;

            //$fechainicio ="2012-01-01";
            //$fechafinal ="2012-31-01";
            
            //$creport->FormulaFields("@prueba")->Text = "{t_incapacidad.cpk_incapacidad} = 1";                  

/*     
       $incapacidad = "prueba";
       $creport->ParameterFields(1)->ClearCurrentValueAndRange();
       $zz = $creport->ParameterFields(1)->SetCurrentValue($incapacidad);
*/      
       
            /*
            $m_Stuff = new Variant();

            $o_CrPeriodsParam = $creport->ParameterFields->GetItemByName('incapacidad', $m_Stuff);
            $o_CrPeriodsParam->ClearCurrentValueAndRange();

            
            $o_CrPeriodsParam->AddCurrentValue(1);
            */
            
            //$creport->ParameterFields->GetItemByName("incapacidad")->ClearCurrentValueAndRange();
            //$creport->ParameterFields->GetItemByName("incapacidad")->AddCurrentValue(2);
/*            
            $creport->ParameterFields->GetItemByName("paramprueba")->ClearCurrentValueAndRange();
            $field=$creport->ParameterFields->GetItemByName("paramprueba");
            $res=@$field->SetCurrentValue("prueba");
			if($res==0){
				echo "success setting parameter value";
			}else{
				echo "Failed to create report.  Failed to set parameter incapacidad with value 2";
                                
			}
 */
 

                      
            //- DiscardSavedData - to refresh then read records
            //to save new data consult in report.rpt
            //$creport->DiscardSavedData;
                        //read data
            $creport->ReadRecords();      

            //Establesco las opciones de exportación. 
            //0=no destination,1=diskfile,2=mapi,3=mailVIM,4=MicrosoftExchange
            //found under CRExportDestinationType in the Object Browser
            $creport->ExportOptions->DestinationType = 1;     
            
            $creport->ExportOptions->UseReportNumberFormat = true;
            $creport->ExportOptions->UseReportDateFormat = true;
            
            $exp = $this->url_base."/".$folder_report_export."/".$name_report_export.".".$export_type; 
            if ($export_type == "pdf"){
                $creport->ExportOptions->DiskFileName = $exp;  
                $creport->ExportOptions->PDFExportAllPages = true;                  
                $creport->ExportOptions->FormatType = 31; //expor pdf    
            }
            if ($export_type == "xls"){//excel
                $creport->ExportOptions->DiskFileName = $exp;  
                $creport->ExportOptions->FormatType = 27; //export excel o 29                
            }            
            if ($export_type == "html"){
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
            
            return true;
      
        }catch(Exception $e){
            //echo 'Message: ' .$e->getMessage();
            $this->mensaje_error = $e->getMessage();
            return false;
        }

    }
    
    //open report .html in a new page
    function open_html($name_report_export, $folder_report_export, $export_type){
       /* 
       echo $name_report_export."<br>";
       echo $folder_report_export."<br>";
       echo $export_type."<br>";
       echo "Location: ".$this->url_base_proyect."/".$folder_report_export."/".$name_report_export."1.".$export_type;
       exit;
       */
        
       //cometado el 100912 
       //header("Location: ".$this->url_base_proyect."/".$folder_report_export."/".$name_report_export."1.".$export_type); 
       
       $atts = array(
                        'width'      => '1060',
                        'height'     => '780',
                        'scrollbars' => 'yes', 
                        'status' => 'yes', 
                        'resizable' => 'yes',     
                        'screenx'    => '\'+((parseInt(screen.width) - 1060)/2)+\'',
                        'screeny'    => '\'+((parseInt(screen.height) - 780)/2)+\'',
       );
              
       //$html = anchor_popup($this->config->item('base_url')."/".$carpetaReportesExportados."/".$nombreReporteAccidentes."1.".$extensionArchivo, 'Preview Web!',$atts);
       $html = anchor_popup($this->url_base_proyect."/".$folder_report_export."/".$name_report_export."1.".$export_type, 'Preview Web!',$atts);
       return $html;
    }


    //open report .pdf
    function open_file_pdf($name_report_export, $folder_report_export, $export_type) {
        

        $this->CI->load->helper("download");
        
        $filename = $folder_report_export."/".$name_report_export.".".$export_type;
        
            $data = file_get_contents($filename); // Read the file's contents

            force_download($name_report_export.".".$export_type, $data);
            /*
        
                
        // truco para leer los archivo  
        if (file_exists($filename)) {
            // truco para leer el PDF resultado y enviarlo al navegador Web para descargar o abrir en el equipo del usuario  
            $len = filesize($filename);  
            header('Cache-Control: public'); // needed for i.e.
            header('Pragma: no-cache');
            header("Content-type: application/".$tipo);
            header("Content-Length: $len");
            header("Content-Disposition: attachment; filename=".$name_report_export.".".$tipo);
            //ob_clean();
            //flush();
            // Con esto leeo el archivo para que en conjuncion con el envio de headers el navegador del cliente interprete el contenido del archivo.  
            readfile($filename);
            return true;
            //exit;
        }else{
            //return false;
            echo "no existe el archivo";
        }
             * 
             */
    }


    //open report .xls
    function open_file_excel($name_report_export, $folder_report_export, $export_type) {
        
        
        $filename = $folder_report_export."/".$name_report_export.".".$export_type;
        
        // truco para leer los archivo  
        if (file_exists($filename)) {
            // truco para leer el PDF resultado y enviarlo al navegador Web para descargar o abrir en el equipo del usuario  
            $len = filesize($filename);  
            //header ( "Cache-Control: no-cache, must-revalidate" );
            //header ( "Pragma: no-cache" );
            //header('Cache-Control: public'); // needed for i.e.
            //header ( "Content-type: application/x-msexcel" );
            ob_clean();            
            header("Content-type: application/xls");
            header("Content-Length: $len");
            header("Content-Disposition: attachment; filename=".$name_report_export.".xls;");
            flush();
            // Con esto leeo el archivo para que en conjuncion con el envio de headers el navegador del cliente interprete el contenido del archivo.  
            readfile($filename);
            //return true;
            //exit;
        }else{
            //return false;
            echo "no existe el archivo excel";
        }
             
             
    }
    

}

/*
 *     oExport.FormatType = 1 && Crystal Report

    oExport.FormatType = 2 && Data Interchange

    oExport.FormatType = 3 && Record Style

    oExport.FormatType = 5 && Comma seperated values

    oExport.FormatType = 6 && Tab seperated values

    oExport.FormatType = 7 && Character seperated values

    oExport.FormatType = 8 && Text

    oExport.FormatType = 9 && Tab seperated text

    oExport.FormatType = 10 && Paginated Text

    oExport.FormatType = 11 && Lotus 123WKS

    oExport.FormatType = 12 && Lotus 123WK1

    oExport.FormatType = 13 && Lotus 123WK3

    oExport.FormatType = 14 && Word for Windows

    oExport.FormatType = 21 && Excel 5.0

    oExport.FormatType = 22 && Excel 5.0 tabular

    oExport.FormatType = 23 && ODBC

    oExport.FormatType = 24 && HTML32 standard

    oExport.FormatType = 25 && Explorer32 Extend

    oExport.FormatType = 27 && Excel 7.0

    oExport.FormatType = 28 && Excel 7.0 tabular

    oExport.FormatType = 29 && Excel 8.0

    oExport.FormatType = 30 && Excel 8.0 tabluar

    oExport.FormatType = 31 && Portable Document format (PDF)

    oExport.FormatType = 32 && HTML40

    oExport.FormatType = 33 && Crystal Report 7.0

    oExport.FormatType = 34 && Report definition

    oExport.FormatType = 35 && Exact Rich Text

    oExport.FormatType = 36 && XML 
 

 */
    

?>