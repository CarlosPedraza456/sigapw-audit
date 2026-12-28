<script type="text/javascript">
       var total_af = 0; //para contar las n veces que se duplica un form los antecedentes familiares
       var total_ao = 0; //para contar las n veces que se duplica un form los tratamientos
       var total_e = 0; //para contar las n veces que se duplica un form los estudios
       var total_r = 0;
       var total_ref = 0;
       var variables = "";
       var variables_medico = "";
       
$(document).ready(function () {
           
            /*$("#mySelectBox").toChecklist({
                showCheckboxes : true
            });      */  
            
            /* activando el jquery del campo hora */
            //$('#hora').timepickr({handle: '#trigger-test'});
            $('#hora').timepicker();
            $("#patologia").mcDropdown("#patologia_menu");
            
            $('#tipo_consulta').hide(); 
            $('#ant_medicos').hide();             
            $('#ant_familiares').hide(); 
            $('#ant_ocupacionales').hide(); 
            $('#ant_patologicos').hide();  
            $('#ant_psicobiologicos').hide();  
            $('#ant_riesgos_ocp_org').hide();  
            $('#ant_riesgos_ocp_sbr').hide();  
            $('#ant_riesgos_expuestos').hide();  
            $('#motivo').hide();            
            $('#examen_fisico').hide(); 
            $('#signos_vitales').hide(); 
            $('#mediciones').hide(); 
            $('#referencias').hide(); 
            $('#tratamientos').hide(); 
            $('#estudios').hide();
            $('#resultados').hide();
            $('#diagnosticos').hide();
            //$('#vigilancia_epidemiologica').hide();
            
            
            $('#splitter').jqxSplitter({ width: 600, height: 350, panels: [{ size: '27%', max: 1000, min: 250 }, { size: '73%', max: 2000}] });
            //$('#splitter').jqxSplitter({ width: 600, height: 500, panels: [{ size: 150 }, { size: 450}] });          
            //$('#mainSplitter').jqxSplitter({ width: 600, height: 300, panels: [{ size: 150}, {size: 450}] });
            //$('#splitter').jqxSplitter('disable');
            
//MENU ARBOL            
            // second example
            $("#navigation").treeview({
                    persist: "location",
                    collapsed: true,
                    unique: true
            });
//HASTA AQUI       

            variables_medico = "cedula=" + $("#cedula_medico").val();
            variables_medico+= "&disable=" + $("#disable").val();
            
            $.post("<?php echo site_url("consultamedica/consulta_trabajadores")?>",
                    /*{
                        "e": $("#cedula_medico").val()
                    },*/
                    variables_medico,
                    function(data){
                        $("#por_trabajador").html(data);
                    },
                    "html"
            ); 
            
            $("#fecha_consulta").datepicker({
                dateFormat: "dd-mm-yy",
                //altField: "#fechaAcc",
                //altFormat: "yy-mm-dd",
                duration: '',
                beforeShow: function(){
                    var fecha=new Date();
                    $(this).datepicker("option","maxDate",fecha);
                }
                ,
                monthNames: [
                    "<?php echo $this->lang->line("mes_1");?>",
                    "<?php echo $this->lang->line("mes_2");?>",
                    "<?php echo $this->lang->line("mes_3");?>",
                    "<?php echo $this->lang->line("mes_4");?>",
                    "<?php echo $this->lang->line("mes_5");?>",
                    "<?php echo $this->lang->line("mes_6");?>",
                    "<?php echo $this->lang->line("mes_7");?>",
                    "<?php echo $this->lang->line("mes_8");?>",
                    "<?php echo $this->lang->line("mes_9");?>",
                    "<?php echo $this->lang->line("mes_10");?>",
                    "<?php echo $this->lang->line("mes_11");?>",
                    "<?php echo $this->lang->line("mes_12");?>"
                ],
                dayNamesMin: [
                    "<?php echo $this->lang->line("f_dia_1");?>",
                    "<?php echo $this->lang->line("f_dia_2");?>",
                    "<?php echo $this->lang->line("f_dia_3");?>",
                    "<?php echo $this->lang->line("f_dia_4");?>",
                    "<?php echo $this->lang->line("f_dia_5");?>",
                    "<?php echo $this->lang->line("f_dia_6");?>",
                    "<?php echo $this->lang->line("f_dia_7");?>"
                ]
            });

            $("#fechaini_vig").datepicker({
                dateFormat: "dd-mm-yy",
                //altField: "#fechaAcc",
                //altFormat: "yy-mm-dd",
                duration: '',
                beforeShow: function(){
                    var fecha=new Date();
                    $(this).datepicker("option","maxDate",fecha);
                }
                ,
                monthNames: [
                    "<?php echo $this->lang->line("mes_1");?>",
                    "<?php echo $this->lang->line("mes_2");?>",
                    "<?php echo $this->lang->line("mes_3");?>",
                    "<?php echo $this->lang->line("mes_4");?>",
                    "<?php echo $this->lang->line("mes_5");?>",
                    "<?php echo $this->lang->line("mes_6");?>",
                    "<?php echo $this->lang->line("mes_7");?>",
                    "<?php echo $this->lang->line("mes_8");?>",
                    "<?php echo $this->lang->line("mes_9");?>",
                    "<?php echo $this->lang->line("mes_10");?>",
                    "<?php echo $this->lang->line("mes_11");?>",
                    "<?php echo $this->lang->line("mes_12");?>"
                ],
                dayNamesMin: [
                    "<?php echo $this->lang->line("f_dia_1");?>",
                    "<?php echo $this->lang->line("f_dia_2");?>",
                    "<?php echo $this->lang->line("f_dia_3");?>",
                    "<?php echo $this->lang->line("f_dia_4");?>",
                    "<?php echo $this->lang->line("f_dia_5");?>",
                    "<?php echo $this->lang->line("f_dia_6");?>",
                    "<?php echo $this->lang->line("f_dia_7");?>"
                ]
            });


            $("#fechafin_vig").datepicker({
                dateFormat: "dd-mm-yy",
                //altField: "#fechaAcc",
                //altFormat: "yy-mm-dd",
                duration: '',
                /*beforeShow: function(){
                    var fecha=new Date();
                    $(this).datepicker("option","maxDate",fecha);
                }
                ,*/
                monthNames: [
                    "<?php echo $this->lang->line("mes_1");?>",
                    "<?php echo $this->lang->line("mes_2");?>",
                    "<?php echo $this->lang->line("mes_3");?>",
                    "<?php echo $this->lang->line("mes_4");?>",
                    "<?php echo $this->lang->line("mes_5");?>",
                    "<?php echo $this->lang->line("mes_6");?>",
                    "<?php echo $this->lang->line("mes_7");?>",
                    "<?php echo $this->lang->line("mes_8");?>",
                    "<?php echo $this->lang->line("mes_9");?>",
                    "<?php echo $this->lang->line("mes_10");?>",
                    "<?php echo $this->lang->line("mes_11");?>",
                    "<?php echo $this->lang->line("mes_12");?>"
                ],
                dayNamesMin: [
                    "<?php echo $this->lang->line("f_dia_1");?>",
                    "<?php echo $this->lang->line("f_dia_2");?>",
                    "<?php echo $this->lang->line("f_dia_3");?>",
                    "<?php echo $this->lang->line("f_dia_4");?>",
                    "<?php echo $this->lang->line("f_dia_5");?>",
                    "<?php echo $this->lang->line("f_dia_6");?>",
                    "<?php echo $this->lang->line("f_dia_7");?>"
                ]
            });


            if ($('input[name=vig_epid]:checked', '#formulario').val() == 1){
            //if($("#tipo").val()==1){
                    $('#vigilancia_epidemiologica').show();                 
            }else{
                    $('#vigilancia_epidemiologica').hide();                 
            }   

            $("#vig_epid").click(function(){
                if ($(this).is(':checked')){        
                    $('#vigilancia_epidemiologica').show();                    
                }else{
                    $('#vigilancia_epidemiologica').hide();                   
                }
            }); 


            $("#mas_ant_fam").click(function(){
                
                total_af = parseInt($("#total_parentescos").val());
                cambiarTotal(1,"ant_fam");
                var codigo = "<table id='ant_fam" + total_af + "' border='0px' style='width: 95%;'>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "<b>Parentesco" + total_af + ":</b>";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "&nbsp;";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Parentesco:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<select style='width:100%' name='parentesco" + total_af + "' id='parentesco" + total_af + "'>";
                codigo += "<option selected='selected' value=''><?php echo 'Seleccione Parentesco'; ?></option>";
                var array_parentesco = $("#array_parentesco").val().split("-");
                var nap = $("#nro_array_parentesco").val();
                var j= 1;
                for(i=0;i<nap;i++){
                    codigo += "<option value='" + j + "'>" + array_parentesco[i] + "</option>";
                    j++;
                }
                codigo += "</select>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Nombres:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<input style='width:97%' type='text' name='nombres_parentesco" + total_af + "' id='nombres_parentesco" + total_af + "' value=''>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Edad:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<input style='width:97%' type='text' name='edad_parentesco" + total_af + "' id='edad_parentesco" + total_af + "' value=''>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Vive:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<select style='width:100%' name='vive_parentesco" + total_af + "' id='vive_parentesco" + total_af + "'>";
                codigo += "<option selected='selected' value=''><?php echo 'Seleccione'; ?></option>";
                codigo += "<option value='1'>Si</option>";
                codigo += "<option value='0'>No</option>";
                codigo += "</select>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Patologia";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<input style='width:97%' type='text' name='patologia_parentesco" + total_af + "' id='patologia_parentesco" + total_af + "' value=''>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<\/table>";
                $(codigo).insertBefore("#fila_cont_ant_fam");
                return false;
            });
            
            $("#menos_ant_fam").click(function(){
                total_af = parseInt($("#total_parentescos").val());
                return borrarElementos("ant_fam" + total_af,"ant_fam");
            });            

            $("#mas_ant_ocup").click(function(){
                total_ao = parseInt($("#total_ant_ocupacionales").val());
                //alert(total_ao);
                cambiarTotal(1,"ant_ocup");
                var codigo = "<table id='ant_ocup" + total_ao + "' border='0px' style='width: 95%;'>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "<b>Antecedente Ocupacional" + total_ao + ":</b>";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "&nbsp;";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                var array_id_ocupacional = $("#array_id_ant_ocupacional").val().split("-");
                var array_ocupacional = $("#array_ant_ocupacional").val().split("-");
                var nao = $("#nro_array_ant_ocupacional").val();
                var j= 1;
                for(i=0;i<nao;i++){
                    //codigo += "<option value='" + j + "'>" + array_parentesco[i] + "</option>";
                    codigo += "<tr>";
                    codigo += "<td style='width:20%'>";
                    codigo += array_ocupacional[i];
                    codigo += "<\/td>";
                    codigo += "<td style='width:75%'>";
                    codigo += "<textarea style='width: 98%' name='antecedente_ocupacional" + array_id_ocupacional[i] + "_" + total_ao + "' id='antecedente_ocupacional" + array_id_ocupacional[i] + "_" + total_ao + "'></textarea>";
                    codigo += "<\/td>";
                    codigo += "<\/tr>";
                    //j++;
                }
                codigo += "<\/table>";
                $(codigo).insertBefore("#fila_cont_ant_ocup");
                return false;
            });
            
            $("#menos_ant_ocup").click(function(){
                total_ao = parseInt($("#total_ant_ocupacionales").val());
                return borrarElementos("ant_ocup" + total_ao,"ant_ocup");
            });            


            $("#mas_referencias").click(function(){
                
                total_t = parseInt($("#total_referencias").val());
                cambiarTotal(1,"referencias");
                var codigo = "<table id='referencias" + total_ref + "' border='0px' style='width: 95%;'>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "<b>Referencia" + total_ref + ":</b>";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "&nbsp;";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Nombre Clinica:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<input style='width:98%' type='text' name='nombre_clinica" + total_ref + "' id='nombre_clinica" + total_ref + "' value=''>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Nombre Medico:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<input style='width:98%' type='text' name='nombre_medico" + total_ref + "' id='nombre_medico" + total_ref + "' value=''>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Nombre Especialidad:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<select style='width:100%' name='nombre_especialidad" + total_ref + "' id='nombre_especialidad" + total_ref + "'>";
                codigo += "<option selected='selected value=''><?php echo 'Seleccione Especialidad'; ?></option>";
                var array_id_especialidad = $("#array_id_especialidad").val().split("-");
                var array_especialidad = $("#array_especialidad").val().split("-");
                var ne = $("#nro_array_especialidad").val();
                for(i=0;i<ne;i++){
                    codigo += "<option value='" + array_id_especialidad[i] + "'>" + array_especialidad[i] + "</option>";
                }
                codigo += "</select>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Resumen Medico:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<textarea style='width: 98%' name='resumen_medico" + total_ref + "' id='resumen_medico" + total_ref + "'></textarea>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<\/table>";
                $(codigo).insertBefore("#fila_cont_referencias");
                return false;
            });

            $("#menos_referencias").click(function(){
                total_ref = parseInt($("#total_referencias").val());
                return borrarElementos("referencias" + total_ref,"referencias");
            });

            $("#mas_tratamientos").click(function(){
                
                total_t = parseInt($("#total_tratamientos").val());
                cambiarTotal(1,"tratamientos");
                var codigo = "<table id='tratamientos" + total_t + "' border='0px' style='width: 95%;'>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "<b>Tratamiento" + total_t + ":</b>";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "&nbsp;";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Nombre:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<input style='width:98%' type='text' name='nombre_medicamento" + total_t + "' id='nombre_medicamento" + total_t + "' value=''>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Preescripcion:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<textarea style='width: 98%' name='prescripcion_medicamento" + total_t + "' id='prescripcion_medicamento" + total_t + "'></textarea>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Duracion:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<input style='width:98%' type='text' name='duracion_medicamento" + total_t + "' id='duracion_medicamento" + total_t + "' value=''>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Observacion:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<textarea style='width: 98%' name='observacion_medicamento" + total_t + "' id='observacion_medicamento" + total_t + "'></textarea>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<\/table>";
                $(codigo).insertBefore("#fila_cont_tratamientos");
                return false;
            });

            $("#menos_tratamientos").click(function(){
                total_t = parseInt($("#total_tratamientos").val());
                return borrarElementos("tratamientos" + total_t,"tratamientos");
            });


            $("#mas_estudios").click(function(){
               
                total_e = parseInt($("#total_estudios").val());
                cambiarTotal(1,"estudios");
                var codigo = "<table id='estudios" + total_e + "' border='0px' style='width: 95%;'>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "<b>Estudio/Examen" + total_e + ":</b>";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "&nbsp;";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Nombre:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<select style='width:100%' name='nombre_estudio" + total_e + "' id='nombre_estudio" + total_e + "'>";
                //codigo += "<select style='width:100%' name='nombre_estudio" + total_e + "[]' id='nombre_estudio" + total_e + "' multiple='multiple'>";
                codigo += "<option selected='selected value=''><?php echo 'Seleccione Estudio'; ?></option>";
                var array_id_estudio = $("#array_id_estudio").val().split("-");
                var array_estudio = $("#array_estudio").val().split("-");
                var ne = $("#nro_array_estudio").val();
                for(i=0;i<ne;i++){
                    codigo += "<option value='" + array_id_estudio[i] + "'>" + array_estudio[i] + "</option>";
                }
                codigo += "</select>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Observacion:";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<textarea style='width: 98%' name='observacion_estudio" + total_e + "' id='observacion_estudio" + total_e + "'></textarea>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<\/table>";
                $(codigo).insertBefore("#fila_cont_estudios");
                return false;            
            });  
            
            $("#menos_estudios").click(function(){
                total_e = parseInt($("#total_estudios").val());
                return borrarElementos("estudios" + total_e,"estudios");
            });

            $("#mas_resultados").click(function(){
               
                total_r = parseInt($("#total_resultados").val());
                cambiarTotal(1,"resultados");
                var codigo = "<table id='resultados" + total_r + "' border='0px' style='width: 95%;'>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Estudio / Examen Adjunto" + total_r + ":";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<input style='width:100%' type='file' class='adjunto_file' id='adjunto_estudio" + total_r + "' name='adjunto_estudio" + total_r + "'>";
                codigo += "<!-- un input escondido para saber cuales resultados van a ser guardados y cuales no -->";
                codigo += "<input type='hidden' id='adjunto" + total_r + "' name='adjunto" + total_r + "' value='0'>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td style='width:20%'>";
                codigo += "Observacion Resultado" + total_r + ":";
                codigo += "<\/td>";
                codigo += "<td style='width:75%'>";
                codigo += "<textarea style='width: 98%' name='observacion_resultado" + total_r + "' id='observacion_resultado" + total_r + "'></textarea>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<\/table>";
                $(codigo).insertBefore("#fila_cont_resultados");
                return false;            
            });  
            
            $("#menos_resultados").click(function(){
                total_r = parseInt($("#total_resultados").val());
                return borrarElementos("resultados" + total_r,"resultados");
            });

            if($('#accion').val()=="Agregar"){
                $('#ir_agregar_consulta').show();        
                $('#ir_modificar_consulta').hide();        
            }

/*
            if($('#accion').val()=="Modificar"){
                $('#ir_agregar_consulta').hide();        
                $('#ir_modificar_consulta').show();        
            }   
*/
            if($('#accion').val()=="Ver"){                     
                $('#ir_agregar_consulta').hide();        
                $('#ir_modificar_consulta').show();        
                inactivar_objetos_consulta();                                             
            }
            
            
            $("#enviar").click(function(){
                
                var n = $("#total_resultados").val();
                /*variables = 
                    "motivo_consulta_medica="+$("#motivo_consulta_medica").val()+
                    "&fecha_consulta="+ $("#fecha_consulta").val()+
                    "&medico_tratante_consulta="+ $("#medico_tratante_consulta").val()+
                    "&diagnostico="+ $("#diagnostico").val()+
                    "&total_resultados="+ $("#total_resultados").val();
                */
                for (i = 1; i <= n; i++) {
                    variables+= "&adjunto_estudio" + i + "=" + $("#adjunto_estudio" + i).val();
                }
/*

                $.ajax({
                type: "POST",
                url: "<?php //echo site_url("consultamedica/verificarDatos")?>",
                data: $("#formulario").serialize()
                }).done(function(data) {
                            if ((data != "")&&(data!=null)){
                                mostrar_mensajes(data,"Error");                                
                            }else{
                                mostrar_mensajes("Esta Seguro que desea registrar la consulta?","Exito");                                
                            }
                });
*/            

                //$("#formulario").serialize()
                
                $.post("<?php echo site_url("consultamedica/verificarDatos")?>", $("#formulario").serialize()+variables, function(data){
                            
                            if ((data != "")&&(data!=null)){
                                mostrar_mensajes(data,"Error");                                
                            }else{
                                mostrar_mensajes("Esta Seguro que desea registrar la consulta?","Exito");                                
                            }
                            
                        }
                );  
                    
        });
                            
            
});


    function EliminarResultadoAdjunto(id,num_elemento){

	$.alerts.okButton="Aceptar";
	$.alerts.cancelButton="Cancelar";

        jConfirm("¿Esta usted seguro que desea eliminar este registro?", "", function(r){
            if (r) {
                //procesar_links(url);
                $.post("<?php echo site_url("consultamedica/EliminarResultadosAdjuntos")?>",
                        {
                            "id": id
                        },
                        function(data){
                            alert(data);
                            total_r = parseInt($("#total_resultados").val()) + 1;
                            borrarElementos("resultados" + num_elemento,"resultados");
                            
                        },
                        "html"
                ); 
                
            }
        }); 
    
    }

    function borrarElementos(obj,form){
    
        $('#'+obj).remove();
        //$(obj).parent().parent().remove();
        cambiarTotal(-1,form);
        return false;
    };        
       
    function cambiarTotal(n,form){
        if (form == "ant_fam"){
            total_af = total_af + n;  
            $("#total_parentescos").val(total_af);
        } 
        if (form == "ant_ocup"){
            total_ao = total_ao + n;  
            $("#total_ant_ocupacionales").val(total_ao);
        }               
        if (form == "referencias"){
            total_ref += n;            
            $("#total_referencias").val(total_ref);
        } 
        if (form == "tratamientos"){
            total_t += n;            
            $("#total_tratamientos").val(total_t);
        } 
        if (form == "estudios"){
            total_e += n;            
            $("#total_estudios").val(total_e);
        } 
        if (form == "resultados"){
            total_r += n;            
            $("#total_resultados").val(total_r);
        } 
    }
    
    function mostrar_ficha(id){
            if (id == "tipo_consulta"){
                    $('#tipo_consulta').show(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "ant_medicos"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').show();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "ant_familiares"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').show();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "ant_ocupacionales"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').show(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "ant_patologicos"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').show();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "ant_psicobiologicos"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').show();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "ant_riesgos_ocp_org"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').show();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "ant_riesgos_ocp_sbr"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').show();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "ant_riesgos_expuestos"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').show();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "motivo"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').show();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "examen_fisico"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').show(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "signos_vitales"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').show(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "mediciones"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').show(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "referencias"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').show(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "tratamientos"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').show(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "estudios"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').show(); 
                    $('#resultados').hide();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "resultados"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').show();
                    $('#diagnosticos').hide();
                    //$('#vigilancia_epidemiologica').hide();
            }
            if (id == "diagnosticos"){
                    $('#tipo_consulta').hide(); 
                    $('#ant_medicos').hide();        
                    $('#ant_familiares').hide();        
                    $('#ant_ocupacionales').hide(); 
                    $('#ant_patologicos').hide();  
                    $('#ant_psicobiologicos').hide();  
                    $('#ant_riesgos_ocp_org').hide();  
                    $('#ant_riesgos_ocp_sbr').hide();  
                    $('#ant_riesgos_expuestos').hide();  
                    $('#motivo').hide();            
                    $('#examen_fisico').hide(); 
                    $('#signos_vitales').hide(); 
                    $('#mediciones').hide(); 
                    $('#referencias').hide(); 
                    $('#tratamientos').hide(); 
                    $('#estudios').hide(); 
                    $('#resultados').hide();
                    $('#diagnosticos').show();
                    //$('#vigilancia_epidemiologica').hide();
            }            
    }   

function inactivar_objetos_consulta(){
    
    /*
            $("#navigation").treeview({
                    persist: "location",
                    collapsed: true,
                    unique: true
            });
            */
          $('#tipo_consulta_medica').attr('disabled','disabled');
          // se hace esto porque los select en IE8 no refleja la opcion seleccionada cuando esta activo "disable"
          $('#tipo_consulta_medica option[selected]').css('background-color', '#316AC5');
          
          var array_id_ant_medico = $("#array_id_ant_medico").val().split("-");
          var nap = $("#nro_array_ant_medico").val();
          var j= 1;
          for(i=0;i<nap;i++){
            $('#antecedente_medico' + array_id_ant_medico[i]).attr('disabled','disabled');
            j++;
          }

          $('#mas_menos_ant_fam').hide();  
          var nap = $("#total_parentescos").val();
          var j= 1;
          for(i=0;i<nap;i++){
            //document.getElementById('parentesco' + j).disabled = true;
            $('#parentesco' + j).attr('disabled','disabled');
            $('#nombres_parentesco' + j).attr('disabled','disabled');
            $('#edad_parentesco' + j).attr('disabled','disabled');
            //document.getElementById('vive_parentesco' + j).disabled = true;
            $('#vive_parentesco' + j).attr('disabled','disabled');
            $('#patologia_parentesco' + j).attr('disabled','disabled');
            j++;
          }

          var array_id_ant_ocupacional = $("#array_id_ant_ocupacional").val().split("-");
          var nap = $("#nro_array_ant_ocupacional").val();
          var total_ant_ocupacional = parseInt($("#total_ant_ocupacionales").val());
          for(i=1;i<=total_ant_ocupacional;i++){
            for(j=0;j<nap;j++){
                $('#antecedente_ocupacional' + array_id_ant_ocupacional[j] + '_' + i).attr('disabled','disabled');
            }
          }

          $('#antecedente_patologico').attr('disabled','disabled');
          // se hace esto porque los select en IE8 no refleja la opcion seleccionada cuando esta activo "disable"
          $('#antecedente_patologico option[selected]').css('background-color', '#316AC5');
          
          $('#antecedente_psicobiologico').attr('disabled','disabled');
          // se hace esto porque los select en IE8 no refleja la opcion seleccionada cuando esta activo "disable"
          $('#antecedente_psicobiologico option[selected]').css('background-color', '#316AC5');

          $('#antecedente_riesgo_ocp_sbr').attr('disabled','disabled');
          // se hace esto porque los select en IE8 no refleja la opcion seleccionada cuando esta activo "disable"
          $('#antecedente_riesgo_ocp_sbr option[selected]').css('background-color', '#316AC5');
          
          
          var array_ant_ocup_org = $("#array_ant_ocup_org").val().split("-");
          var total_ant_ocup_org = parseInt($("#total_ant_ocup_org").val());
          for(i=0;i<total_ant_ocup_org;i++){
                $(".antecedente_riesgo_ocp_org" + array_ant_ocup_org[i]).attr('disabled','disabled');
                // se hace esto porque los select en IE8 no refleja la opcion seleccionada cuando esta activo "disable"
                $('.antecedente_riesgo_ocp_org' + array_ant_ocup_org[i] + ' option[selected]').css('background-color', '#316AC5');
          }

          $('#antecedente_riesgo_exp').attr('disabled','disabled');
          // se hace esto porque los select en IE8 no refleja la opcion seleccionada cuando esta activo "disable"
          $('#antecedente_riesgo_exp option[selected]').css('background-color', '#316AC5');

          $('#motivo_consulta').attr('disabled','disabled');

          var array_signo = $("#array_id_signo").val().split("-");
          var nap = $("#nro_array_signo").val();
          var j= 1;
          for(i=0;i<nap;i++){
            $('#examen_fisico_signo_vital' + array_signo[i]).attr('disabled','disabled');
            j++;
          }

          var array_medicion = $("#array_id_medicion").val().split("-");
          var nap = $("#nro_array_medicion").val();
          var j= 1;
          for(i=0;i<nap;i++){
            $('#examen_fisico_medicion' + array_medicion[i]).attr('disabled','disabled');
            j++;
          }

          var array_pc = $("#array_id_partes_cuerpo").val().split("-");
          var nap = $("#nro_array_partes_cuerpo").val();
          var j= 1;
          for(i=0;i<nap;i++){
            $('#examen_fisico_parte_cuerpo' + array_pc[i]).attr('disabled','disabled');
            j++;
          }

          $('#mas_menos_referencias').hide();  
          var nap = $("#total_referencias").val();
          var j= 1;
          for(i=0;i<nap;i++){
            $('#nombre_clinica' + j).attr('disabled','disabled');
            $('#nombre_medico' + j).attr('disabled','disabled');
            $('#nombre_especialidad' + j).attr('disabled','disabled');
            $('#resumen_medico' + j).attr('disabled','disabled');
            j++;
          }

          $('#mas_menos_tratamientos').hide();  
          var nap = $("#total_tratamientos").val();
          var j= 1;
          for(i=0;i<nap;i++){
            $('#nombre_medicamento' + j).attr('disabled','disabled');
            $('#prescripcion_medicamento' + j).attr('disabled','disabled');
            $('#duracion_medicamento' + j).attr('disabled','disabled');
            $('#observacion_medicamento' + j).attr('disabled','disabled');
            j++;
          }

          $('#mas_menos_estudios').hide();  
          var nap = $("#total_estudios").val();
          var j= 1;
          for(i=0;i<nap;i++){
            $('#nombre_estudio' + j).attr('disabled','disabled');
            $('#observacion_estudio' + j).attr('disabled','disabled');
            j++;
          }

          $('#mas_menos_resultados').hide();  
          var nap = $("#total_resultados").val();
          var j= 1;
          for(i=0;i<nap;i++){
              $('#eliminar_resultados'+ j).hide(); 
            j++;
          }
          
          //$('#tipo_consulta').attr('disabled','disabled');
          $(':radio:not(:checked)').attr('disabled', true);          
          $('#fecha_consulta').attr('disabled','disabled');
          $('#hora').attr('disabled','disabled');
          $('#area').attr('disabled','disabled');
          $('#medico_tratante_consulta').attr('disabled','disabled');
          $('#diagnostico').attr('disabled','disabled');
          $('#ind_medica').attr('disabled','disabled');
          $('#observacion_consulta').attr('disabled','disabled');
          $('#condicion_general').attr('disabled','disabled');
          
          $(':checkbox:not(:checked)').attr('disabled', true); 
          $(':checkbox:checked').attr('disabled', true); 
          
          var dd = $("#patologia").mcDropdown();
          dd.disable(true);
          
}                                             

function activar_objetos_consulta(){
    
        document.getElementById('tipo_consulta_medica').disabled = false;
        $('#tipo_consulta_medica option[selected]').css('background-color', '#FFFFFF');

          var array_id_ant_medico = $("#array_id_ant_medico").val().split("-");
          var nap = $("#nro_array_ant_medico").val();
          var j= 1;
          for(i=0;i<nap;i++){
            document.getElementById('antecedente_medico' + array_id_ant_medico[i]).disabled = false;          
            j++;
          }

          $('#mas_menos_ant_fam').show();  
          var nap = $("#total_parentescos").val();
          var j= 1;
          for(i=0;i<nap;i++){
            document.getElementById('parentesco' + j).disabled = false;          
            document.getElementById('nombres_parentesco' + j).disabled = false;          
            document.getElementById('edad_parentesco' + j).disabled = false;          
            document.getElementById('vive_parentesco' + j).disabled = false;          
            document.getElementById('patologia_parentesco' + j).disabled = false;          
            j++;
          }

          var array_id_ant_ocupacional = $("#array_id_ant_ocupacional").val().split("-");
          var nap = $("#nro_array_ant_ocupacional").val();
          var total_ant_ocupacional = parseInt($("#total_ant_ocupacionales").val());
          for(i=1;i<=total_ant_ocupacional;i++){
            for(j=0;j<nap;j++){
                document.getElementById('antecedente_ocupacional' + array_id_ant_ocupacional[j] + '_' + i).disabled = false;          
            }
          }
          
          document.getElementById('antecedente_patologico').disabled = false;          
          // se hace esto porque los select en IE8 no refleja la opcion seleccionada cuando esta activo "disable"
          $('#antecedente_patologico option[selected]').css('background-color', '#FFFFFF');
          
          document.getElementById('antecedente_psicobiologico').disabled = false;          
          // se hace esto porque los select en IE8 no refleja la opcion seleccionada cuando esta activo "disable"
          $('#antecedente_psicobiologico option[selected]').css('background-color', '#FFFFFF');

          document.getElementById('antecedente_riesgo_ocp_sbr').disabled = false;          
          // se hace esto porque los select en IE8 no refleja la opcion seleccionada cuando esta activo "disable"
          $('#antecedente_riesgo_ocp_sbr option[selected]').css('background-color', '#FFFFFF');
          
          var array_ant_ocup_org = $("#array_ant_ocup_org").val().split("-");
          var total_ant_ocup_org = parseInt($("#total_ant_ocup_org").val());
          for(i=0;i<total_ant_ocup_org;i++){
                $(':checkbox:not(:checked)').attr('disabled', false);
                $(':checkbox:checked').attr('disabled', false);
                // se hace esto porque los select en IE8 no refleja la opcion seleccionada cuando esta activo "disable"
                $('.antecedente_riesgo_ocp_org' + array_ant_ocup_org[i] + ' option[selected]').css('background-color', '#FFFFFF');
          }
          
          document.getElementById('antecedente_riesgo_exp').disabled = false;          
          // se hace esto porque los select en IE8 no refleja la opcion seleccionada cuando esta activo "disable"
          $('#antecedente_riesgo_exp option[selected]').css('background-color', '#FFFFFF');

          document.getElementById('motivo_consulta').disabled = false;          

          var array_signo = $("#array_id_signo").val().split("-");
          var nap = $("#nro_array_signo").val();
          var j= 1;
          for(i=0;i<nap;i++){
            document.getElementById('examen_fisico_signo_vital' + array_signo[i]).disabled = false;          
            j++;
          }

          var array_medicion = $("#array_id_medicion").val().split("-");
          var nap = $("#nro_array_medicion").val();
          var j= 1;
          for(i=0;i<nap;i++){
            document.getElementById('examen_fisico_medicion' + array_medicion[i]).disabled = false;          
            j++;
          }

          var array_pc = $("#array_id_partes_cuerpo").val().split("-");
          var nap = $("#nro_array_partes_cuerpo").val();
          var j= 1;
          for(i=0;i<nap;i++){
            document.getElementById('examen_fisico_parte_cuerpo' + array_pc[i]).disabled = false;          
            j++;
          }

          $('#mas_menos_referencias').show();  
          var nap = $("#total_referencias").val();
          var j= 1;
          for(i=0;i<nap;i++){
            document.getElementById('nombre_clinica' + j).disabled = false;          
            document.getElementById('nombre_medico' + j).disabled = false;          
            document.getElementById('nombre_especialidad' + j).disabled = false;          
            document.getElementById('resumen_medico' + j).disabled = false;          
            j++;
          }

          $('#mas_menos_tratamientos').show();  
          var nap = $("#total_tratamientos").val();
          var j= 1;
          for(i=0;i<nap;i++){
            document.getElementById('nombre_medicamento' + j).disabled = false;          
            document.getElementById('prescripcion_medicamento' + j).disabled = false;          
            document.getElementById('duracion_medicamento' + j).disabled = false;          
            document.getElementById('observacion_medicamento' + j).disabled = false;          
            j++;
          }

          $('#mas_menos_estudios').show();  
          var nap = $("#total_estudios").val();
          var j= 1;
          for(i=0;i<nap;i++){
            document.getElementById('nombre_estudio' + j).disabled = false;          
            document.getElementById('observacion_estudio' + j).disabled = false;          
            j++;
          }

          $('#mas_menos_resultados').show();  
          var nap = $("#total_resultados").val();
          var j= 1;
          for(i=0;i<nap;i++){
              $('#eliminar_resultados'+ j).show(); 
            j++;
          }
          
          $(':radio:not(:checked)').attr('disabled', false);
          $(':radio:checked').attr('disabled', false);
          //document.getElementById('fecha_consulta').disabled = false;          
          //document.getElementById('hora').disabled = false;          
          document.getElementById('area').disabled = false;          
          document.getElementById('medico_tratante_consulta').disabled = false;          
          document.getElementById('diagnostico').disabled = false;          
          document.getElementById('ind_medica').disabled = false;          
          document.getElementById('observacion_consulta').disabled = false;          
          document.getElementById('condicion_general').disabled = false; 
          
          $(':checkbox:not(:checked)').attr('disabled', false); 
          $(':checkbox:checked').attr('disabled', false); 
          
          var dd = $("#patologia").mcDropdown();
          dd.disable(false);
          

}                                             


//funciones para mostrar mensaje de error o exito de validacion de datos del formulario
//http://stackoverflow.com/questions/14556049/return-value-to-caller-from-jconfirm-dialog
function mostrar_mensajes($mensaje,$tipo_mensaje){
    preguntar($mensaje,$tipo_mensaje);
}

function preguntar(mensaje, $tipo_mensaje){
    
    if ($tipo_mensaje == "Exito"){
        $.alerts.okButton="Aceptar";
        $.alerts.cancelButton="Cancelar";        
        jConfirm(mensaje, $tipo_mensaje, function(r){
                if (r) {
                    if ($tipo_mensaje == "Exito"){
                        //procesar_links(url);
                        ir_agregar();
                    }
                }
        });      
    }
    if ($tipo_mensaje == "Error"){
        $.alerts.alert(mensaje, $tipo_mensaje);
    }
    
}

/*function procesar_links(url){
    document.location=url.replace("@","_");
} */
//------ hasta aqui  ----
function ir_modificar(){        
    $('#ir_agregar_consulta').show();        
    $('#ir_modificar_consulta').hide();        
    activar_objetos_consulta();
    $("#accion").val('Modificar');
}

//funcion para ir a registrar los datos del formulario
function ir_agregar(){        
    var url=$("#url").val();
    $('#formulario').attr("action", url);
    $('#formulario').submit();
}       
//------ hasta aqui  ----    
</script>
<style type="text/css">
    #splitter{
        #border: none; /* solo para Internet Explorer*/
    }
    
    #navigation{
        background-color:white;
    }
    
    #mySelectBox, #mySelectBox2{ 
        width: 99%; 
        height: 280px;
    }
    
    #ant_medicos_scroll, #ant_familiares_scroll, #ant_ocupacionales_scroll, #ant_riesgos_ocp_org_scroll, #examen_fisico_scroll, #signos_vitales_scroll, #mediciones_scroll, #referencias_scroll, #tratamientos_scroll, #estudios_scroll, #resultados_scroll, #diagnosticos_scroll{
        overflow-y: auto;
        height:300px;
        width: 99%;
    }    
</style>
<br>
    <div id='splitter'>
        <div id="main">
            <ul id="navigation">
                <?php foreach($menu_cm as $item) {
                    $hijos=$item->hijos()->count();
                ?>
                <li>
                        <?php
                            if($item->exists()){
                                $url=$item->c_nombre_funcion;
                            }
                            echo $url;
                            
                            if($hijos) {
                                echo "<ul>";
                                $item_hijos=$item->hijos();
                                foreach($item_hijos as $hijo) {?>
                                    <li>
                                        <a href="javascript: void(0)" onClick="mostrar_ficha('<?php echo $hijo->c_url_funcion; ?>')"><?php echo $hijo->c_nombre_funcion; ?></a>                            
                                    </li>
                                <?php }
                                echo "</ul>";
                            }
                        ?>
                </li>
                <?php }?>
            </ul>  
        </div>
        <div>      
<form enctype="multipart/form-data" style="width: 100%; padding: 2px; border:0px" action="" method="post" id="formulario" name="formulario" class="der">            
            <div id="tipo_consulta">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "TIPO DE CONSULTA MEDICA";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <b>Seleccione:</b>
                <select style="width: 98%; height: 280px" id="tipo_consulta_medica" name="tipo_consulta_medica[]" multiple="multiple">
                    <?php foreach($tipo_consulta_medica as $resultado):
                        if ($select_tipo == $resultado->cpk_tipo_consulta){
                    ?>
                        <option value="<?php echo $resultado->cpk_tipo_consulta?>" selected> - <?php echo $resultado->c_nombre_tipo_consulta?></option>
                    <?php }else{ ?>
                        <option value="<?php echo $resultado->cpk_tipo_consulta?>" <?php echo set_select("tipo_consulta_medica",$resultado->cpk_tipo_consulta,$resultado->cpk_tipo_consulta==$tipo_consulta_medica)?>> - <?php echo $resultado->c_nombre_tipo_consulta?></option>
                    <?php } endforeach;?>
                </select>                  
            </div>  
    
            <div id="ant_medicos">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "ANTECEDENTES MEDICOS EN GENERAL";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="ant_medicos_scroll">
                    <table border="0px" style="width:95%">
                        <?php //$total_ant_medico = 0; 
                                foreach ($ant_medico as $item) { 
                                //$total_ant_medico++;  
                                $selec_ant_medico = "antecedente_medico".$item->cpk_tipo_antecedente_medico;
                        ?>
                            <tr>            
                                <td style="width:20%">
                                    <?php echo $item->c_nombre_tipo_antecedente_medico;?>:
                                </td>
                                <td style="width:75%">
                                    <textarea style="width: 98%" name="antecedente_medico<?php echo $item->cpk_tipo_antecedente_medico; ?>" id="antecedente_medico<?php echo $item->cpk_tipo_antecedente_medico;?>"><?php echo set_value('antecedente_medico'.$item->cpk_tipo_antecedente_medico,$$selec_ant_medico); ?></textarea>
                                </td>
                            <tr>
                        <?php } ?>
                    </table>
                </div>
            </div>  
    
            <div id="ant_familiares">
                <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "ANTECEDENTES FAMILIARES";?></h5> 
                            </td>
                            <td id="mas_menos_ant_fam" style="width: 15%; text-align: right">
                                    <a href="#" id="mas_ant_fam"><?php echo img(array("src"=>'imagenes/adm_agregar.png',"border"=>'0'))?></a> 
                                    &nbsp;
                                    <a href="#" id="menos_ant_fam"><?php echo img(array("src"=>'imagenes/adm_eliminar.png',"border"=>'0'))?></a> 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="ant_familiares_scroll">
                    <?php if ($select_ant_familiar != ""){ 
                        $i=1;
                        foreach ($select_ant_familiar as $item) {                            
                    ?>
                        
                        <table id="ant_fam<?php echo $i; ?>" border="0px" style="width: 95%;">
                        <tr>
                        <td style="width:20%">
                        <b>Parentesco<?php echo $i; ?></b>
                        </td>
                        <td style="width:75%">
                        &nbsp;
                        </td>
                        </tr>
                        <tr>
                        <td style="width:20%">
                        Parentesco:
                        </td>
                        <td style="width:75%">
                        <select style="width:100%" name="parentesco<?php echo $i; ?>" id="parentesco<?php echo $i; ?>">
                               <option selected="selected" value=""><?php echo 'Seleccione Parentesco'; ?></option>
                                <?php foreach($parentescos as $resultado):
                                    if ($item->cfkn_tipo_parentesco == $resultado->cpk_tipo_parentesco){
                                ?>
                                    <option value="<?php echo $resultado->cpk_tipo_parentesco?>" selected><?php echo $resultado->c_nombre_tipo_parentesco?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_tipo_parentesco?>"><?php echo $resultado->c_nombre_tipo_parentesco?></option>
                                <?php } endforeach;?>
                                    
                        </select>
                        </td>
                        </tr>
                        <tr>
                        <td style="width:20%">
                        Nombres:
                        </td>
                        <td style="width:75%">
                        <input style='width:97%' type='text' name="nombres_parentesco<?php echo $i; ?>" id="nombres_parentesco<?php echo $i; ?>" value="<?php echo $item->c_nombre?>">
                        </td>
                        </tr>
                        <tr>
                        <td style="width:20%">
                        Edad:
                        </td>
                        <td style="width:75%">
                        <input style='width:97%' type='text' name="edad_parentesco<?php echo $i; ?>" id="edad_parentesco<?php echo $i; ?>" value="<?php echo $item->c_edad?>">
                        </td>
                        </tr>
                        <tr>
                        <td style="width:20%">
                        Vive:
                        </td>
                        <td style="width:75%">
                        <select style='width:100%' name="vive_parentesco<?php echo $i; ?>" id="vive_parentesco<?php echo $i; ?>">
                        <option value=''><?php echo 'Seleccione'; ?></option>
                        <?php if ($item->c_muerte == 1){ ?>
                            <option selected="select" value='1'>Si</option>
                            <option value='0'>No</option>
                        <?php }else{ ?>
                            <option value='1'>Si</option>
                            <option selected="select" value='0'>No</option>
                        <?php } ?>
                        </select>
                        </td>
                        </tr>
                        <tr>
                        <td style="width:20%">
                        Patologia
                        </td>
                        <td style="width:75%">
                        <input style='width:97%' type='text' name="patologia_parentesco<?php echo $i; ?>" id="patologia_parentesco<?php echo $i; ?>" value="<?php echo $item->c_patologia?>"
                        </td>
                        </tr>
                        </table>
                        
                    <?php $i++;}} ?>
                        <table id="fila_cont_ant_fam" border="0px" style="width: 95%;">
                                <tr>
                                    <td>
                                    </td>
                                </tr>
                        </table>                    
                </div>
            </div>
    
    
            <div id="ant_ocupacionales">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "ANTECEDENTES OCUPACIONALES";?></h5> 
                            </td>
                            <td id="mas_menos_ant_ocup" style="width: 15%; text-align: right">
                                    <a href="#" id="mas_ant_ocup"><?php echo img(array("src"=>'imagenes/adm_agregar.png',"border"=>'0'))?></a> 
                                    &nbsp;
                                    <a href="#" id="menos_ant_ocup"><?php echo img(array("src"=>'imagenes/adm_eliminar.png',"border"=>'0'))?></a> 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="ant_ocupacionales_scroll"> 
                    <?php //if ($selec_ant_ocupacional != ""){ 
                        //$i=1;
                        for ($i = 1; $i <= $total_ant_ocupacionales; $i++) {
                        //foreach ($total_ant_ocupacionales as $item) { 
                    ?>

                            <table id="ant_ocup<?php echo $i; ?>" name="ant_ocup<?php echo $i; ?>" border="0px" style="width:95%">
                                <tr>
                                <td style='width:20%'>
                                <b>Antecedente Ocupacional<?php echo $i; ?>:</b>
                                </td>
                                <td style='width:75%'>
                                &nbsp;
                                </td>
                                </tr>

                                <?php 
                                    foreach ($ant_ocupacional as $item) { 
                                        $selec_ant_ocupacional = "antecedente_ocupacional".$item->cpk_tipo_antecedente_ocupacional."_".$i;
                                        //echo $$selec_ant_ocupacional;
                                ?>
                                        <tr>            
                                            <td style="width:20%">
                                                <?php echo $item->c_nombre_tipo_antecedente_ocupacional;?>:
                                            </td>
                                            <td style="width:75%">
                                                <textarea style="width: 98%" name="antecedente_ocupacional<?php echo $item->cpk_tipo_antecedente_ocupacional."_".$i; ?>" id="antecedente_ocupacional<?php echo $item->cpk_tipo_antecedente_ocupacional."_".$i; ?>"><?php echo set_value('antecedente_ocupacional'.$item->cpk_tipo_antecedente_ocupacional."_".$i,$$selec_ant_ocupacional); ?></textarea>
                                            </td>
                                        <tr>
                                    <?php } ?>
                            </table>
                    
                    <?php //$i++;
                            //}                            
                            } 
                    ?>
                    
                    <table id="fila_cont_ant_ocup" border="0px" style="width: 95%;">
                                <tr>
                                    <td>
                                    </td>
                                </tr>
                    </table>                                        
                </div>
            </div>      

    
<!--    
            <div id="ant_ocupacionales">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php //echo "ANTECEDENTES OCUPACIONALES";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="ant_ocupacionales_scroll">
                    <table border="0px" style="width:95%">
                        <?php 
                                //foreach ($ant_ocupacional as $item) { 
                                
                                //$selec_ant_ocupacional = "antecedente_ocupacional".$item->cpk_tipo_antecedente_ocupacional;
                        ?>
                            <tr>            
                                <td style="width:20%">
                                    <?php //echo $item->c_nombre_tipo_antecedente_ocupacional;?>:
                                </td>
                                <td style="width:75%">
                                    <textarea style="width: 98%" name="antecedente_ocupacional<?php //echo $item->cpk_tipo_antecedente_ocupacional; ?>" id="antecedente_ocupacional<?php //echo $item->cpk_tipo_antecedente_ocupacional;?>"><?php //echo set_value('antecedente_ocupacional'.$item->cpk_tipo_antecedente_ocupacional,$$selec_ant_ocupacional); ?></textarea>
                                </td>
                            <tr>
                        <?php //} ?>
                    </table>
                </div>
            </div>      
-->    
    
    
            <div id="ant_patologicos">
                <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "ANTECEDENTES PATOLOGICOS";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <b>Seleccione:</b>
                <select style="width: 98%; height: 280px" id="antecedente_patologico" name="antecedente_patologico[]" multiple="multiple">
                    <?php foreach($antecedente_patologico as $resultado){
                            $hijos=$resultado->hijos()->count();
                            $select_ant_patologico = "antecedente_patologico".$resultado->cpk_tipo_patologia;
                            if($hijos){
                   ?>
                                <optgroup label="<?php echo $resultado->c_nombre_tipo_patologia?>">   
                   <?php 
                                $item_hijos=$resultado->hijos();
                                foreach($item_hijos as $hijo) {
                                    $select_hijos_ant_patologico = "antecedente_patologico".$hijo->cpk_tipo_patologia;
                                    if ($$select_hijos_ant_patologico == $hijo->cpk_tipo_patologia){
                    ?>
                                        <option value="<?php echo $hijo->cpk_tipo_patologia?>" label="<?php echo $hijo->c_nombre_tipo_patologia?>" selected><?php echo $hijo->c_nombre_tipo_patologia?></option>
                    <?php           }else{ ?>
                                        <option value="<?php echo $hijo->cpk_tipo_patologia?>" label="<?php echo $hijo->c_nombre_tipo_patologia?>" <?php echo set_select("antecedente_patologico",$hijo->cpk_tipo_patologia,$hijo->cpk_tipo_patologia==$antecedente_patologico)?>><?php echo $hijo->c_nombre_tipo_patologia?></option>
                    <?php           }
                                }
                    ?>
                                </optgroup>
                    <?php
                            }else{
                                if ($$select_ant_patologico == $resultado->cpk_tipo_patologia){
                    ?>
                                    <option value="<?php echo $resultado->cpk_tipo_patologia?>" label="<?php echo $resultado->c_nombre_tipo_patologia?>" selected><?php echo $resultado->c_nombre_tipo_patologia?></option>
                    <?php       }else{ ?>
                                    <option value="<?php echo $resultado->cpk_tipo_patologia?>" label="<?php echo $resultado->c_nombre_tipo_patologia?>" <?php echo set_select("antecedente_patologico",$resultado->cpk_tipo_patologia,$resultado->cpk_tipo_patologia==$antecedente_patologico)?>><?php echo $resultado->c_nombre_tipo_patologia?></option>
                    <?php       }
                            }
                        } 
                    ?>
                </select>
            </div>
    
            <div id="ant_psicobiologicos">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "ANTECEDENTES PSICOBIOLOGICOS";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <b>Seleccione:</b>
                <select style="width: 98%; height: 280px" id="antecedente_psicobiologico" name="antecedente_psicobiologico[]" multiple="multiple">
                    <?php foreach($antecedente_psicobiologico as $resultado):
                        $select_ant_psicobiologico = "antecedente_psicobiologico".$resultado->cpk_tipo_habito;
                        if ($$select_ant_psicobiologico == $resultado->cpk_tipo_habito){
                    ?>
                            <option value="<?php echo $resultado->cpk_tipo_habito?>" label="<?php echo $resultado->c_nombre_tipo_habito?>" selected><?php echo $resultado->c_nombre_tipo_habito?></option>
                    <?php }else{ ?>
                            <option value="<?php echo $resultado->cpk_tipo_habito?>" label="<?php echo $resultado->c_nombre_tipo_habito?>" <?php echo set_select("antecedente_psicobiologico",$resultado->cpk_tipo_habito,$resultado->cpk_tipo_habito==$antecedente_psicobiologico)?>><?php echo $resultado->c_nombre_tipo_habito?></option>
                    <?php } endforeach;?>
                </select>                  
            </div>
    
            <div id="ant_riesgos_ocp_org">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "RIESGOS OCUPACIONALES - ORGANIZACIONAL";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
               <div id="ant_riesgos_ocp_org_scroll">
                    <table style="width: 95%;" border="0px">
                            <tr>
                                    <td style="width: 85%; vertical-align: top">
                                        <b>Seleccione:</b>
                                    </td>
                                    <td style="width: 5%; vertical-align: top; text-align: center">
                                        <b>B</b>
                                    </td>
                                    <td style="width: 5%; vertical-align: top; text-align: center">
                                        <b>R</b>
                                    </td>
                                    <td style="width: 5%; vertical-align: top; text-align: center">
                                        <b>D</b>
                                    </td>                                    
                            </tr>
                    </table>
                    <table style="width: 95%;" border="0px">
                        <?php foreach($antecedente_riesgo_ocp_org as $resultado){ 
                            $select_ant_riesgo_ocup_org = "antecedente_riesgo_ocp_org".$resultado->cpk_tipo_riesgo;
                            //echo $$select_ant_riesgo_ocup_org;
                            ?>
                            <tr>
                                    <td style="width: 85%; vertical-align: top">
                                        <?php echo $resultado->c_nombre_tipo_riesgo?>
                                    </td>
                                    <td style="width: 5%; vertical-align: top; text-align: center">
                                        <input type="checkbox" value="B" class="antecedente_riesgo_ocp_org<?php echo $resultado->cpk_tipo_riesgo; ?>" name="antecedente_riesgo_ocp_org<?php echo $resultado->cpk_tipo_riesgo; ?>[]" id="antecedente_riesgo_ocp_org<?php echo $resultado->cpk_tipo_riesgo; ?>" <?php echo ($$select_ant_riesgo_ocup_org == "B" ? "checked" : ""); ?> >
                                    </td>
                                    <td style="width: 5%; vertical-align: top; text-align: center">
                                        <input type="checkbox" value="R" class="antecedente_riesgo_ocp_org<?php echo $resultado->cpk_tipo_riesgo; ?>" name="antecedente_riesgo_ocp_org<?php echo $resultado->cpk_tipo_riesgo; ?>[]" id="antecedente_riesgo_ocp_org<?php echo $resultado->cpk_tipo_riesgo; ?>" <?php echo ($$select_ant_riesgo_ocup_org == "R" ? "checked" : ""); ?> >
                                    </td>
                                    <td style="width: 5%; vertical-align: top; text-align: center">
                                        <input type="checkbox" value="D" class="antecedente_riesgo_ocp_org<?php echo $resultado->cpk_tipo_riesgo; ?>" name="antecedente_riesgo_ocp_org<?php echo $resultado->cpk_tipo_riesgo; ?>[]" id="antecedente_riesgo_ocp_org<?php echo $resultado->cpk_tipo_riesgo; ?>" <?php echo ($$select_ant_riesgo_ocup_org == "D" ? "checked" : ""); ?> >
                                    </td>
                            </tr>
                        <?php } ?>                    
                    </table> 
                   <br>
                    <table style="width: 95%;" border="0px">
                            <tr>
                                    <td style="width: 85%; vertical-align: top">
                                        <b>B:</b>&nbsp;Buena.&nbsp;&nbsp;<b>R:</b>&nbsp;Regular.&nbsp;&nbsp;<b>D:</b>&nbsp;Deficiente.&nbsp;&nbsp;
                                    </td>
                                    <td style="width: 15%; vertical-align: top">
                                        &nbsp;
                                    </td>
                            </tr>
                    </table>                   
                </div>
            </div>   
    
            <div id="ant_riesgos_ocp_sbr">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "RIESGOS OCUPACIONALES X SOBRECARGA";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <b>Seleccione:</b>
                <select style="width: 98%; height: 280px" id="antecedente_riesgo_ocp_sbr" name="antecedente_riesgo_ocp_sbr[]" multiple="multiple">
                    <?php foreach($antecedente_riesgo_ocp_sbr as $resultado){
                            $hijos=$resultado->hijos()->count();
                            $select_ant_riesgo = "antecedente_riesgo_ocp_sbr".$resultado->cpk_tipo_riesgo;
                            if($hijos){
                   ?>
                                <optgroup label="<?php echo $resultado->c_nombre_tipo_riesgo?>">   
                   <?php 
                                $item_hijos=$resultado->hijos();
                                foreach($item_hijos as $hijo) {
                                    $select_hijo_ant_riesgo = "antecedente_riesgo_ocp_sbr".$hijo->cpk_tipo_riesgo;
                                    if ($$select_hijo_ant_riesgo == $hijo->cpk_tipo_riesgo){
                    ?>
                                        <option value="<?php echo $hijo->cpk_tipo_riesgo?>" label="<?php echo $hijo->c_nombre_tipo_riesgo?>" selected><?php echo $hijo->c_nombre_tipo_riesgo?></option>
                    <?php           }else{ ?>
                                        <option value="<?php echo $hijo->cpk_tipo_riesgo?>" label="<?php echo $hijo->c_nombre_tipo_riesgo?>" <?php echo set_select("antecedente_riesgo_ocp_sbr",$hijo->cpk_tipo_riesgo,$hijo->cpk_tipo_riesgo==$antecedente_riesgo_ocp_sbr)?>><?php echo $hijo->c_nombre_tipo_riesgo?></option>
                    <?php           }
                                }
                    ?>
                                </optgroup>
                    <?php
                            }else{
                                if ($$select_ant_riesgo_ocp_sbr == $resultado->cpk_tipo_riesgo){
                    ?>
                                    <option value="<?php echo $resultado->cpk_tipo_riesgo?>" label="<?php echo $resultado->c_nombre_tipo_riesgo?>" selected><?php echo $resultado->c_nombre_tipo_riesgo?></option>
                    <?php       }else{ ?>
                                    <option value="<?php echo $resultado->cpk_tipo_riesgo?>" label="<?php echo $resultado->c_nombre_tipo_riesgo?>" <?php echo set_select("antecedente_riesgo_ocp_sbr",$resultado->cpk_tipo_riesgo,$resultado->cpk_tipo_riesgo==$antecedente_riesgo_ocp_sbr)?>><?php echo $resultado->c_nombre_tipo_riesgo?></option>
                    <?php       }
                            }
                        } 
                    ?>
                </select>
            </div>   
    
            <div id="ant_riesgos_expuestos">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "RIESGOS EXPUESTOS";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <b>Seleccione:</b>
                <select style="width: 98%; height: 280px" id="antecedente_riesgo_exp" name="antecedente_riesgo_exp[]" multiple="multiple">
                    <?php foreach($antecedente_riesgo_exp as $resultado){
                            $hijos=$resultado->hijos()->count();
                            $select_ant_riesgo = "antecedente_riesgo_exp".$resultado->cpk_tipo_riesgo;
                            if($hijos){
                   ?>
                                <optgroup label="<?php echo $resultado->c_nombre_tipo_riesgo?>">   
                   <?php 
                                $item_hijos=$resultado->hijos();
                                foreach($item_hijos as $hijo) {
                                    $select_hijo_ant_riesgo = "antecedente_riesgo_exp".$hijo->cpk_tipo_riesgo;
                                    if ($$select_hijo_ant_riesgo == $hijo->cpk_tipo_riesgo){
                    ?>
                                        <option value="<?php echo $hijo->cpk_tipo_riesgo?>" label="<?php echo $hijo->c_nombre_tipo_riesgo?>" selected><?php echo $hijo->c_nombre_tipo_riesgo?></option>
                    <?php           }else{ ?>
                                        <option value="<?php echo $hijo->cpk_tipo_riesgo?>" label="<?php echo $hijo->c_nombre_tipo_riesgo?>" <?php echo set_select("antecedente_riesgo_exp",$hijo->cpk_tipo_riesgo,$hijo->cpk_tipo_riesgo==$antecedente_riesgo_exp)?>><?php echo $hijo->c_nombre_tipo_riesgo?></option>
                    <?php           }
                                }
                    ?>
                                </optgroup>
                    <?php
                            }else{
                                if ($$select_ant_riesgo_exp == $resultado->cpk_tipo_riesgo){
                    ?>
                                    <option value="<?php echo $resultado->cpk_tipo_riesgo?>" label="<?php echo $resultado->c_nombre_tipo_riesgo?>" selected><?php echo $resultado->c_nombre_tipo_riesgo?></option>
                    <?php       }else{ ?>
                                    <option value="<?php echo $resultado->cpk_tipo_riesgo?>" label="<?php echo $resultado->c_nombre_tipo_riesgo?>" <?php echo set_select("antecedente_riesgo_exp",$resultado->cpk_tipo_riesgo,$resultado->cpk_tipo_riesgo==$antecedente_riesgo_exp)?>><?php echo $resultado->c_nombre_tipo_riesgo?></option>
                    <?php       }
                            }
                        } 
                    ?>
                </select>
                <br><br><br><br><br><br>
            </div>   
    
            <div id="motivo">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "MOTIVO DE CONSULTA MEDICA";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="motivo_consulta_scroll">
                    <table border="0px" style="width:95%">
                            <tr>            
                                <td style="width:20%">
                                    <?php echo "Motivo de Consulta";?>:
                                </td>
                                <td style="width:75%">
                                    <textarea style="width: 98%" name="motivo_consulta" id="motivo_consulta"><?php echo set_value('motivo_consulta',$motivo_consulta); ?></textarea>
                                </td>
                            <tr>
                    </table>
                </div>
            </div>  
    
            <div id="signos_vitales">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "SIGNOS VITALES";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="signos_vitales_scroll">
                    <table border="0px" style="width:95%">
                        <?php //$total_examen_signo = 0;
                                foreach ($signos_vitales as $item) { 
                                    //$total_examen_signo++;
                                    $selec_efs = "examen_fisico_signo_vital".$item->cpk_signo_vital;
                        ?>
                            <tr>            
                                <td style="width:20%">
                                    <?php echo $item->c_nombre_signo_vital."(".$item->TMedida->c_nombre_medida.")";?>:
                                </td>
                                <td style="width:75%">
<!--                                    <input style="width:97%" type="text"  id="examen_fisico_signo_vital<?php echo $total_examen_signo; ?>" name="examen_fisico_signo_vital<?php echo $total_examen_signo; ?>" value="<?php echo set_value('examen_fisico_signo_vital'.$total_examen_signo,$descripcion)?>"> -->
                                    <input style="width:97%" type="text"  id="examen_fisico_signo_vital<?php echo $item->cpk_signo_vital; ?>" name="examen_fisico_signo_vital<?php echo $item->cpk_signo_vital; ?>" value="<?php echo set_value('examen_fisico_signo_vital'.$item->cpk_signo_vital,$$selec_efs)?>"> 
                                </td>
                            <tr>
                        <?php } ?>
                    </table>
                </div>
            </div> 
    
            <div id="mediciones">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "MEDICIONES GENERALES";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="mediciones_scroll">
                    <table border="0px" style="width:95%">
                        <?php  //$total_examen_medicion = 0;
                                foreach ($mediciones as $item) { 
                                    //$total_examen_medicion++;
                                    $selec_efm = "examen_fisico_medicion".$item->cpk_medicion;
                        ?>
                            <tr>            
                                <td style="width:20%">
                                    <?php echo $item->c_nombre_medicion."(".$item->TMedida->c_nombre_medida.")";?>:
                                </td>
                                <td style="width:75%">
<!--                                    <input style="width:97%" type="text"  id="examen_fisico_medicion<?php echo $total_examen_medicion; ?>" name="examen_fisico_medicion<?php echo $total_examen_medicion; ?>" value="<?php echo set_value('examen_fisico_medicion'.$total_examen_medicion,$descripcion)?>"> -->
                                    <input style="width:97%" type="text"  id="examen_fisico_medicion<?php echo $item->cpk_medicion; ?>" name="examen_fisico_medicion<?php echo $item->cpk_medicion; ?>" value="<?php echo set_value('examen_fisico_medicion'.$item->cpk_medicion,$$selec_efm)?>"> 
                                </td>
                            <tr>
                        <?php } ?>
                    </table>
                </div>
            </div> 
    
            <div id="examen_fisico">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "EXAMEN FISICO GENERAL";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="examen_fisico_scroll">
                    <table border="0px" style="width:95%">
                        <tr>            
                            <td style="width:20%">
                                <?php echo "Condicion General / Edo. Actual";?>:
                            </td>
                            <td style="width:75%">
                                <textarea style="width: 98%" name="condicion_general" id="condicion_general"><?php echo set_value('condicion_general',$condicion_general); ?></textarea>
                            </td>
                        <tr>
                        <?php //$total_examen_fisico = 0;
                                foreach ($partes_cuerpo as $item) { 
                                    //$total_examen_fisico++;
                                    $selec_efpc = "examen_fisico_parte_cuerpo".$item->cpk_parte_cuerpo;
                        ?>
                            <tr>            
                                <td style="width:20%">
                                    <?php echo $item->c_nombre_parte_cuerpo;?>:
                                </td>
                                <td style="width:75%">
                                    <?php if ($accion == "Agregar"){ ?>
<!--                                        <textarea style="width: 98%" name="examen_fisico_parte_cuerpo<?php echo $item->cpk_parte_cuerpo; ?>" id="examen_fisico_parte_cuerpo<?php echo $item->cpk_parte_cuerpo;?>"><?php //echo $item->c_descripcion;?></textarea>                                         -->
                                        <textarea style="width: 98%" name="examen_fisico_parte_cuerpo<?php echo $item->cpk_parte_cuerpo; ?>" id="examen_fisico_parte_cuerpo<?php echo $item->cpk_parte_cuerpo;?>"></textarea>                                         
                                    <?php }else{ ?>
                                        <textarea style="width: 98%" name="examen_fisico_parte_cuerpo<?php echo $item->cpk_parte_cuerpo; ?>" id="examen_fisico_parte_cuerpo<?php echo $item->cpk_parte_cuerpo;?>"><?php echo set_value('examen_fisico_parte_cuerpo'.$item->cpk_parte_cuerpo,$$selec_efpc)?></textarea> 
                                    <?php }  ?>        
                                </td>
                            <tr>
                        <?php } ?>
                    </table>
                </div>
            </div>  
    
            <div id="referencias">
                <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "REFERENCIAS MEDICAS";?></h5> 
                            </td>
                            <td id="mas_menos_referencias" style="width: 15%; text-align: right">
                                <a href="#" id="mas_referencias"><?php echo img(array("src"=>'imagenes/adm_agregar.png',"border"=>'0'))?></a> 
                                &nbsp;
                                <a href="#" id="menos_referencias"><?php echo img(array("src"=>'imagenes/adm_eliminar.png',"border"=>'0'))?></a> 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="referencias_scroll">
                    <?php if ($select_referencias != ""){ 
                        $i=1;
                        foreach ($select_referencias as $item) {                            
                    ?>
                    
                        <table id='referencias<?php echo $i; ?>' border='0px' style='width: 95%;'>
                        <tr>
                        <td style='width:20%'>
                        <b>Referencia<?php echo $i; ?>:</b>
                        </td>
                        <td style='width:75%'>
                        &nbsp;
                        </td>
                        </tr>
                        <tr>
                        <td style='width:20%'>
                        Nombre Clinica:
                        </td>
                        <td style='width:75%'>
                        <input style='width:98%' type='text' name='nombre_clinica<?php echo $i; ?>' id='nombre_clinica<?php echo $i; ?>' value="<?php echo $item->c_nombre_clinica?>">
                        </td>
                        </tr>
                        <tr>
                        <td style='width:20%'>
                        Nombre Medico:
                        </td>
                        <td style='width:75%'>
                        <input style='width:98%' type='text' name='nombre_medico<?php echo $i; ?>' id='nombre_medico<?php echo $i; ?>' value="<?php echo $item->c_nombre_medico?>">
                        </td>
                        </tr>
                        <tr>
                        <td style='width:20%'>
                        Nombre Especialidad:
                        </td>
                        <td style='width:75%'>
                        <select style="width:100%" name="nombre_especialidad<?php echo $i; ?>" id="nombre_especialidad<?php echo $i; ?>">
                               <option selected="selected" value=""><?php echo 'Seleccione Especialidad'; ?></option>
                                <?php foreach($especialidades as $resultado):
                                    if ($item->cfkn_ref_esp == $resultado->cpk_ref_esp){
                                ?>
                                    <option value="<?php echo $resultado->cpk_ref_esp?>" selected><?php echo $resultado->c_nombre_ref_esp?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_ref_esp?>"><?php echo $resultado->c_nombre_ref_esp?></option>
                                <?php } endforeach;?>
                                    
                        </select>
                        </td>
                        </tr>
                        <tr>
                        <td style='width:20%'>
                        Resumen Medico:
                        </td>
                        <td style='width:75%'>
                        <textarea style='width: 98%' name='resumen_medico<?php echo $i; ?>' id='resumen_medico<?php echo $i; ?>'><?php echo $item->c_resumen_medico?></textarea>
                        </td>
                        </tr>
                        </table>
                    
                    <?php $i++;}} ?>
                    
                    <table id="fila_cont_referencias" border="0px" style="width: 95%;">
                            <tr>
                                <td>&nbsp;</td>
                            </tr>
                    </table>                    
                </div>
            </div>
    
            <div id="tratamientos">
                <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "TRATAMIENTOS - PREESCRIPCION";?></h5> 
                            </td>
                            <td id="mas_menos_tratamientos" style="width: 15%; text-align: right">
                                <a href="#" id="mas_tratamientos"><?php echo img(array("src"=>'imagenes/adm_agregar.png',"border"=>'0'))?></a> 
                                &nbsp;
                                <a href="#" id="menos_tratamientos"><?php echo img(array("src"=>'imagenes/adm_eliminar.png',"border"=>'0'))?></a> 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="tratamientos_scroll">
                    <?php if ($select_tratamientos != ""){ 
                        $i=1;
                        foreach ($select_tratamientos as $item) {                            
                    ?>
                    
                        <table id='tratamientos<?php echo $i; ?>' border='0px' style='width: 95%;'>
                        <tr>
                        <td style='width:20%'>
                        <b>Tratamiento<?php echo $i; ?>:</b>
                        </td>
                        <td style='width:75%'>
                        &nbsp;
                        </td>
                        </tr>
                        <tr>
                        <td style='width:20%'>
                        Nombre:
                        </td>
                        <td style='width:75%'>
                        <input style='width:98%' type='text' name='nombre_medicamento<?php echo $i; ?>' id='nombre_medicamento<?php echo $i; ?>' value="<?php echo $item->c_nombre_medicamento?>">
                        </td>
                        </tr>
                        <tr>
                        <td style='width:20%'>
                        Preescripcion:
                        </td>
                        <td style='width:75%'>
                        <textarea style='width: 98%' name='prescripcion_medicamento<?php echo $i; ?>' id='prescripcion_medicamento<?php echo $i; ?>'><?php echo $item->c_prescripcion?></textarea>
                        </td>
                        </tr>
                        <tr>
                        <td style='width:20%'>
                        Duracion:
                        </td>
                        <td style='width:75%'>
                        <input style='width:98%' type='text' name='duracion_medicamento<?php echo $i; ?>' id='duracion_medicamento<?php echo $i; ?>' value="<?php echo $item->c_duracion?>">
                        </td>
                        </tr>
                        <tr>
                        <td style='width:20%'>
                        Observacion:
                        </td>
                        <td style='width:75%'>
                        <textarea style='width: 98%' name='observacion_medicamento<?php echo $i; ?>' id='observacion_medicamento<?php echo $i; ?>'><?php echo $item->c_observacion?></textarea>
                        </td>
                        </tr>
                        </table>
                    
                    <?php $i++;}} ?>
                    
                    <table id="fila_cont_tratamientos" border="0px" style="width: 95%;">
                            <tr>
                                <td>&nbsp;</td>
                            </tr>
                    </table>                    
                </div>
            </div>

            <div id="estudios">
                <table style="width:100%;" border="0px">
                    <tr>
                            <td style="width:85%; text-align:left">
                                <h5 style="vertical-align: middle"><?php echo "ESTUDIOS PARACLINICOS / DIAGNOSTICOS";?></h5> 
                            </td>
                            <td id="mas_menos_estudios" style="width:15%; text-align:right">
                                <a href="#" id="mas_estudios"><?php echo img(array("src"=>'imagenes/adm_agregar.png',"border"=>'0'))?></a> 
                                &nbsp;
                                <a href="#" id="menos_estudios"><?php echo img(array("src"=>'imagenes/adm_eliminar.png',"border"=>'0'))?></a> 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="estudios_scroll">
                    
                    <?php if ($select_estudios != ""){ 
                        $i=1;
                        foreach ($select_estudios as $item) {                            
                    ?>
                    
                        <table id='estudios<?php echo $i; ?>' border='0px' style='width: 95%;'>
                        <tr>
                        <td style='width:20%'>
                        <b>Estudio/Examen<?php echo $i; ?>:</b>
                        </td>
                        <td style='width:75%'>
                        &nbsp;
                        </td>
                        </tr>
                        <tr>
                        <td style='width:20%'>
                        Nombre:
                        </td>
                        <td style='width:75%'>
                        <select style="width:100%" name="nombre_estudio<?php echo $i; ?>" id="nombre_estudio<?php echo $i; ?>">
                               <option selected="selected" value=""><?php echo 'Seleccione Estudio'; ?></option>
                                <?php foreach($estudios as $resultado):
                                    if ($item->cfkn_estudio == $resultado->cpk_estudio){
                                ?>
                                    <option value="<?php echo $resultado->cpk_estudio?>" selected><?php echo $resultado->c_nombre_estudio?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_estudio?>"><?php echo $resultado->c_nombre_estudio?></option>
                                <?php } endforeach;?>
                                    
                        </select>
                        </td>
                        </tr>
                        <tr>
                        <td style='width:20%'>
                        Observacion:
                        </td>
                        <td style='width:75%'>
                        <textarea style='width: 98%' name='observacion_estudio<?php echo $i; ?>' id='observacion_estudio<?php echo $i; ?>'><?php echo $item->c_observacion ?></textarea>
                        </td>
                        </tr>
                        </table>

                    <?php $i++;}} ?>
                    
                    <table id="fila_cont_estudios" border="0px" style="width: 95%;">
                            <tr>
                                <td>&nbsp;</td>
                            </tr>
                    </table>                    
                </div>
            </div>

            <div id="resultados">
                <table style="width:100%;" border="0px">
                    <tr>
                            <td style="width:85%; text-align:left">
                                <h5 style="vertical-align: middle"><?php echo "RESULTADOS DE ESTUDIOS PARACLINICOS / DIAGNOSTICOS";?></h5> 
                            </td>
                            <td id="mas_menos_resultados" style="width:15%; text-align:right">
                                <a href="#" id="mas_resultados"><?php echo img(array("src"=>'imagenes/adm_agregar.png',"border"=>'0'))?></a> 
                                &nbsp;
                                <a href="#" id="menos_resultados"><?php echo img(array("src"=>'imagenes/adm_eliminar.png',"border"=>'0'))?></a> 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="resultados_scroll">
                    <span class="negrita"> <?php echo $this->lang->line("mensaje_etiqueta_extension_archivo");?> </span><br>
                    <span class="negrita"> <?php echo $this->lang->line("mensaje_etiqueta_max_tamano_adjunto");?></span><br>
                    
                    <?php 
                    if ($accion != "Agregar"){ 
                            $i=1;
                            foreach($resultados_adjuntos as $adj){
                    ?>                                
                                <table id='resultados<?php echo $i; ?>' class='resultados' border='0px' style='width: 95%;'>
                                <tr>
                                <td style='width:20%'>
                                Estudio / Examen Adjunto<?php echo $i; ?>:
                                </td>
                                <td style='width:75%'>
                                <?php
                                    if ($adj->c_nombre_adjunto != null){
                                        echo anchor("consultamedica/descargarResultadoAdjunto/".$adj->cpk_estudio_adjunto,$adj->c_nombre_adjunto);
                                    }else{
                                ?>
                                        <a href="javascript: void(0)"> <?php echo $this->lang->line("no_registros_adjuntos");?></a>
                                <?php
                                        //echo anchor("javascript: void(0)",$this->lang->line("no_registros_adjuntos"));
                                    }
                                ?>
                                    
                                    &nbsp;&nbsp; 
                                    <a href='#' id='eliminar_resultados<?php echo $i; ?>' class='borrar_adjunto' onClick='return EliminarResultadoAdjunto(<?php echo $adj->cpk_estudio_adjunto ?>,<?php echo $i; ?>);'><?php echo "(".$this->lang->line("eliminar").")"?></a>
                                    &nbsp;&nbsp;
                                    
                                    <input type="hidden" id="adjunto_estudio<?php echo $i; ?>" name="adjunto_estudio<?php echo $i; ?>" value="<?php echo $adj->c_nombre_adjunto ?>">
                                    <!-- un input escondido para saber cuales resultados van a ser guardados y cuales no -->
                                    <input type="hidden" id="adjunto<?php echo $i; ?>" name="adjunto<?php echo $i; ?>" value="1">
                                </td>
                                </tr>
                                <tr>
                                <td style='width:20%'>
                                Observacion Resultado<?php echo $i; ?>:
                                </td>
                                <td style='width:75%'>
                                    <textarea style='width: 98%' name='observacion_resultado<?php echo $i; ?>' id='observacion_resultado<?php echo $i; ?>'><?php echo $adj->c_observacion; ?></textarea>
                                </td>
                                </tr>                                
                                </table>
                    <?php $i++;}} ?>
                    
                    <table id="fila_cont_resultados" border="0px" style="width: 95%;">
                            <tr>
                                <td>&nbsp;</td>
<!--                                <td><input type="file" name="userfile" /></td> -->
                            </tr>
                    </table>                    
                </div>
            </div>
    
            <div id="diagnosticos">
               <table style="width: 100%;" border="0px">
                    <tr>
                            <td style="width: 85%; text-align: left">
                                <h5 style="vertical-align: middle"><?php echo "DIAGNOSTICO / EVALUACION FINAL";?></h5> 
                            </td>
                            <td style="width: 15%; text-align: right">
                                &nbsp; 
                            </td>
                        </tr>
                </table>  
                <div class="hr"><hr /></div>
                <br>
                <div id="diagnosticos_scroll">
                    <table border="0px" style="width:95%">
                        <tr>
                                <td style="width:20%">
                                    <?php //echo "Orden de la Consulta";?>
                                </td>
                                <td style="width:20%"><input type="radio" id="orden_consulta" name="orden_consulta" value="P" class="orden_consulta" <?php echo ($orden_consulta == "P" ? "checked" : ""); ?>><?php echo "Primaria"; ?></td> 
                                <td style="width:20%"><input type="radio" id="orden_consulta" name="orden_consulta" value="S" class="orden_consulta" <?php echo ($orden_consulta == "S" ? "checked" : ""); ?>><?php echo "Sucesiva"; ?></td>                                 
                                <td style="width:40%">&nbsp;</td>                    
                            </td>
                        </tr>
                    </table>
                    <table border="0px" style="width:95%">
                            <tr>            
                                <td style="width:20%">
                                    <?php echo "Fecha Consulta";?>:
                                </td>
                                <td style="width:75%">
                                    <input style="width: 98%" type="text" name="fecha_consulta" id="fecha_consulta" readonly="readonly" value="<?php echo set_value("fecha_consulta",$fecha_consulta)?>">
                                </td>
                            <tr>
                                
                            <tr>            
                                <td style="width:20%">
                                    <?php echo "Hora Consulta";?>:
                                </td>
                                <td style="width:98%">
<!--                                    
                                    <input id="hora" name="hora" type="text" value="<?php echo set_value("hora",$hora)?>" style="width:175px">
                                    <?php //echo img(array("src"=>'imagenes/admin/clock.png',"id"=>"trigger-test","alt"=>"Time","border"=>'0',"style"=>"position:absolute;margin:4px 0 0 0px;"))?>
                                    <br>
-->
					<div class="example-container">
						<div>
                                                    <input style="width:98%" id="hora" name="hora" type="text" value="<?php echo set_value("hora",$hora)?>">
						</div>					
					</div>
                                    
                                </td>
                            <tr>
                            <tr>            
                                <td style="width:20%">
                                    <?php echo "Area";?>:
                                </td>
                                <td colspan="2" style="width:75%">
                                    <span class="select-box">                        
                                    <select name="area" id="area" >
                                        <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                            <?php foreach($area as $resultado):
                                                if ($select_area== $resultado->cpk_area){
                                            ?>
                                                <option value="<?php echo $resultado->cpk_area?>" selected><?php echo $resultado->c_nombre_area?></option>
                                            <?php }else{ ?>
                                                <option value="<?php echo $resultado->cpk_area?>" <?php echo set_select("area",$resultado->cpk_area,$resultado->cpk_area==$area)?>><?php echo $resultado->c_nombre_area?></option>
                                            <?php } endforeach;?>
                                    </select>                                                                                                                       
                                    </span>
                                </td>
                            <tr>
                            <tr>
                                <td style="width:20%">
                                    <?php echo "Patologia";?>:
                                </td>
                                <td style="width:75%">
                                    <ul id="patologia_menu" class="mcdropdown_menu"> 

                                            <?php foreach($patologias as $item) {
                                                $hijos=$item->hijos()->count();
                                            ?>
                                            <li rel='<?php echo $item->cpk_patologia;?>'>
                                                <?php
                                            echo $item->c_nombre_patologia;
                                                ?>
                                                    <?php
                                                    if($hijos) {

                                            echo "<ul>";
                                                        $item_hijos=$item->hijos();
                                                        foreach($item_hijos as $hijo) {?>
                                                <li rel='<?php echo $hijo->cpk_patologia;?>'>
                                                                <?php 
                                                    echo $hijo->c_nombre_patologia;
                                                                ?>
                                                </li>
                                                        <?php }
                                            echo "</ul>";
                                                    }?>
                                                </li>
                                            <?php }?>
                                    </ul>
                                    <?php if ($accion != "Ver"){ ?>
                                        <input style="width: 98%" id="patologia" name="patologia" class="patologia" type="text" value="<?php echo $select_patologia?>">
                                    <?php }else{ ?>
                                        <input style="width: 98%" disabled id="patologia" name="patologia" class="patologia" type="text" value="<?php echo $select_patologia?>">
                                    <?php } ?>

                                    <?php echo form_error('patologia'); ?>
                                </td>
                            </tr>                                   
                            <tr>            
                                <td style="width:20%">
                                    <?php echo "Medico Tratante";?>:
                                </td>
                                <td id="por_trabajador" colspan="2" style="width:75%">
                                    <?php echo form_dropdown();?>  
                                </td>
                            <tr>
                            <tr>            
                                <td style="width:20%">
                                    <?php echo "Diagnostico";?>:
                                </td>
                                <td style="width:75%">
                                    <textarea style="width: 98%" name="diagnostico" id="diagnostico"><?php echo set_value('diagnostico',$diagnostico); ?></textarea>
                                </td>
                            <tr>
                            <tr>            
                                <td style="width:20%">
                                    <?php echo "Indicacion Medica";?>:
                                </td>
                                <td style="width:75%">
                                    <textarea style="width: 98%" name="ind_medica" id="ind_medica"><?php echo set_value('ind_medica',$ind_medica); ?></textarea>
                                </td>
                            <tr>
                            <tr>            
                                <td style="width:20%">
                                    <?php echo "Observacion";?>:
                                </td>
                                <td style="width:75%">
                                    <textarea style="width: 98%" name="observacion_consulta" id="observacion_consulta"><?php echo set_value('observacion_consulta',$observacion_consulta); ?></textarea>
                                </td>
                            <tr>
                            <tr>
                                <td style="width:20%">
                                    <?php echo "Vigilancia Epidemiologica";?>:
                                </td>
                                <!-- 1 en vigiancia - 0 no esta en vigilancia -->
                                <td><input type="checkbox" name="vig_epid" id="vig_epid" value="<?php echo $vig_epid; ?>" <?php echo ($vig_epid == 1 ? "checked" : ""); ?> <?php echo set_checkbox('vig_epid', '1'); ?> ><?php echo form_error('vig_epid'); ?>
                                    <!--<input type="checkbox" name="vig_epid" id="vig_epid" value="0" <?php //echo ($vig_epid == 1 ? "checked" : ""); ?> > -->
                                    </td>
                                <td>&nbsp;</td>                    
                                <td>&nbsp;</td>                    
                            </tr>
                                
                    </table>
                    
                    <div id="vigilancia_epidemiologica">
                            <table border="0px" style="width:95%">
                                    <tr>            
                                        <td style="width:20%">
                                            <?php echo "Fecha Inicio";?>:
                                        </td>
                                        <td style="width:75%">
                                            <input style="width: 98%" type="text" name="fechaini_vig" id="fechaini_vig" readonly="readonly" value="<?php echo set_value("fechaini_vig",$fechaini_vig)?>">
                                        </td>
                                    <tr>
                                    <tr>            
                                        <td style="width:20%">
                                            <?php echo "Fecha Fin";?>:
                                        </td>
                                        <td style="width:75%">
                                            <input style="width: 98%" type="text" name="fechafin_vig" id="fechafin_vig" readonly="readonly" value="<?php echo set_value("fechafin_vig",$fechafin_vig)?>">
                                        </td>
                                    <tr>
                            </table> 
                    </div>
                    
                </div>
            </div> 

            <input type="hidden" name="url" id="url" value="<?php echo site_url($links["agregar"]);?>">
            <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
            <input type="hidden" name="id" id="id" value="<?php echo $id?>">         
            <input type="hidden" name="mes_consulta" id="mes_consulta" value="<?php echo $mes_consulta?>">
            <input type="hidden" name="ano_consulta" id="ano_consulta" value="<?php echo $ano_consulta?>">         
            <input type="hidden" name="filtro_consulta" id="filtro_consulta" value="<?php echo $filtro_consulta?>">         
            
            <input type="hidden" id="array_parentesco" name="array_parentesco" value="<?php echo $array_parentesco;?>">            
            <input type="hidden" name="total_parentescos" id="total_parentescos" value="<?php echo $total_parentescos;?>">
            <input type="hidden" id="nro_array_parentesco" name="nro_array_parentesco" value="<?php echo $nro_array_parentesco;?>">            
            
            <input type="hidden" name="array_id_ant_medico" id="array_id_ant_medico" value="<?php echo $array_id_ant_medico;?>">
            <input type="hidden" name="nro_array_ant_medico" id="nro_array_ant_medico" value="<?php echo $nro_array_ant_medico;?>"> 

            <input type="hidden" name="array_id_ant_ocupacional" id="array_id_ant_ocupacional" value="<?php echo $array_id_ant_ocupacional;?>">
            <input type="hidden" name="array_ant_ocupacional" id="array_ant_ocupacional" value="<?php echo $array_ant_ocupacional;?>">
            <input type="hidden" name="total_ant_ocupacionales" id="total_ant_ocupacionales" value="<?php echo $total_ant_ocupacionales;?>">
            <input type="hidden" name="nro_array_ant_ocupacional" id="nro_array_ant_ocupacional" value="<?php echo $nro_array_ant_ocupacional;?>"> 

            <input type="hidden" name="array_ant_ocup_org" id="array_ant_ocup_org" value="<?php echo $array_ant_ocup_org;?>">
            <input type="hidden" name="total_ant_ocup_org" id="total_ant_ocup_org" value="<?php echo $total_ant_ocup_org;?>">
            
            <input type="hidden" name="array_id_signo" id="array_id_signo" value="<?php echo $array_id_signo;?>">
            <input type="hidden" name="nro_array_signo" id="nro_array_signo" value="<?php echo $nro_array_signo;?>"> 

            <input type="hidden" name="array_id_medicion" id="array_id_medicion" value="<?php echo $array_id_medicion;?>">
            <input type="hidden" name="nro_array_medicion" id="nro_array_medicion" value="<?php echo $nro_array_medicion;?>"> 
            
            <input type="hidden" name="array_id_partes_cuerpo" id="array_id_partes_cuerpo" value="<?php echo $array_id_partes_cuerpo;?>">
            <input type="hidden" name="nro_array_partes_cuerpo" id="nro_array_partes_cuerpo" value="<?php echo $nro_array_partes_cuerpo;?>"> 
            
            <input type="hidden" name="total_referencias" id="total_referencias" value="<?php echo $total_referencias;?>">
            <input type="hidden" name="total_tratamientos" id="total_tratamientos" value="<?php echo $total_tratamientos;?>">
            <input type="hidden" name="total_estudios" id="total_estudios" value="<?php echo $total_estudios;?>">
            <input type="hidden" name="total_resultados" id="total_resultados" value="<?php echo$total_resultados;?>">
                        
            <input type="hidden" id="array_id_especialidad" name="array_id_especialidad" value="<?php echo $array_id_especialidad;?>">            
            <input type="hidden" id="array_especialidad" name="array_especialidad" value="<?php echo $array_especialidad;?>">            
            <input type="hidden" id="nro_array_especialidad" name="nro_array_especialidad" value="<?php echo $nro_array_especialidad;?>">            

            <input type="hidden" id="array_id_estudio" name="array_id_estudio" value="<?php echo $array_id_estudio;?>">            
            <input type="hidden" id="array_estudio" name="array_estudio" value="<?php echo $array_estudio;?>">            
            <input type="hidden" id="nro_array_estudio" name="nro_array_estudio" value="<?php echo $nro_array_estudio;?>">            

            <input type="hidden" name="cedula_medico" id="cedula_medico" value="<?php echo $cedula_medico;?>">
            <input type="hidden" name="disable" id="disable" value="<?php echo $disable;?>">
            
    </form>
    
        </div>
    </div>
    <br>
    <table align="center" style="border:1px; width:100%">
        <tr>            
            <td align="right">
                <div id="ir_agregar_consulta">
                    <!--<a href="javascript: void(0)" onClick="ir_agregar()"> <?php //echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))?>&nbsp;<?php //echo $this->lang->line('aceptar');?></a>-->
                    <a href="javascript: void(0)" id="enviar"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('aceptar');?></a>
                </div>
                <div id="ir_modificar_consulta">
                    <a href="javascript: void(0)" onClick="ir_modificar()"> <?php echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('modificar');?></a>
                </div>                
            </td>
        </tr>        
    </table>
<br>
<?php echo anchor("consultamedica/listar_fechas_consultas/".$mes_consulta."/".$ano_consulta."/".$filtro_consulta, "<< ".$this->lang->line("volver")) ?>
