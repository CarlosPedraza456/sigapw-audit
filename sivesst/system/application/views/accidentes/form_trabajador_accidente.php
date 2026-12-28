<script type="text/javascript">
    
   new YAHOO.Hack.FixIESelectWidth( 'codigo_acc' ); // siendo combojuegos el ID del combo
   new YAHOO.Hack.FixIESelectWidth( 'localidad' ); // siendo combojuegos el ID del combo
   new YAHOO.Hack.FixIESelectWidth( 'clasificacion' ); // siendo combojuegos el ID del combo
   new YAHOO.Hack.FixIESelectWidth( 'causa' ); // siendo combojuegos el ID del combo
   new YAHOO.Hack.FixIESelectWidth( 'tipo_evento' ); // siendo combojuegos el ID del combo
   new YAHOO.Hack.FixIESelectWidth( 'incapacidad' ); // siendo combojuegos el ID del combo
   new YAHOO.Hack.FixIESelectWidth( 'desviacion' ); // siendo combojuegos el ID del combo
   new YAHOO.Hack.FixIESelectWidth( 'condicion' ); // siendo combojuegos el ID del combo
   new YAHOO.Hack.FixIESelectWidth( 'agente' ); // siendo combojuegos el ID del combo
            
   var total_acc = 0; //para contar las n veces que se duplica un form las acciones
   var total_seg = 0; //para contar las n veces que se duplica un form los seguimientos

   $(document).ready(function(){

	$("#parte_lesionada").mcDropdown("#parte_lesionada_menu");

        /* activando el jquery del campo hora */
        //$('#hora').timepickr({handle: '#trigger-test'});
        $('#hora').timepicker();


        /* activando todos los jquery de los campos fechas */
   
   
        $("#fechaAcc").datepicker({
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

        $("#fecha_ejecucion").datepicker({
            dateFormat: "dd-mm-yy",
            //altField: "#fecha_ejecucion",
            //altFormat: "yy-mm-dd",
            duration: '',
            /*beforeShow: function(){
                var fecha1=new Date();
                $(this).datepicker("option","maxDate",fecha1);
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

        $("#fecha_propuesta").datepicker({
            dateFormat: "dd-mm-yy",
            //altField: "#fecha_propuesta",
            //altFormat: "yy-mm-dd",
            duration: '',
            /*beforeShow: function(){
                var fecha2=new Date();
                $(this).datepicker("option","maxDate",fecha2);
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


        $("#fechaMuerte").datepicker({
            dateFormat: "dd-mm-yy",
            //altField: "#fechaMuerte",
            //altFormat: "yy-mm-dd",
            duration: '',
            beforeShow: function(){
                var fecha3=new Date();
                $(this).datepicker("option","maxDate",fecha3);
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
        
        if ($('input[name=nuevo_acc]:checked', '#formulario').val() == 1){
                $('#mostrar_codigo').hide();                 
        }else{
                $('#mostrar_codigo').show();                 
        }           
        
        $("#nuevo_acc").click(function(){
        
                if ($(this).is(':checked')){
                    $('#mostrar_codigo').hide();                 
                }else{
                    $('#mostrar_codigo').show();                 
                }
                
        });  
        


        $("#codigo_acc").change(function(){
            
            var url=$("#mostrar_inf_evento").val()+"/"+$(this).val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();
            
        });    
        
                
        
        $('#mostrar_fm').hide();   
        $("#muerte").click(function(){
            if ($(this).is(':checked')){        
                $('#mostrar_fm').show();   
            }else{
                $('#mostrar_fm').hide();                   
            }
        });        

        $("#A").css('color', '#DA6506');     
        $("#acciones").hide();
        $("#seguimiento").hide();
        $("#tiempo_perdido").hide();
        $("#costos_accidente").hide();       


        /* activando y desactivando los campos del formulario de acuerdo a la accion: Agregar/Ver/Modificar */

        if($('#accion').val()=="Agregar"){
            $('#ir_agregar_acc').show();        
            $('#ir_modificar_lista').hide();        
            activar_objetos_accidente();
            activar_objetos_trabajador();            
        }
        

        if($('#accion').val()=="Modificar"){
            document.formulario.action =$('#url').val();
            $('#ir_agregar_acc').hide();        
            $('#ir_modificar_lista').show();        
            inactivar_objetos_accidente();                        
            activar_objetos_trabajador();            
        }   

        if($('#accion').val()=="Ver"){                     
            $('#ir_agregar_acc').hide();        
            $('#ir_modificar_lista').hide();        
            inactivar_objetos_accidente();                        
            inactivar_objetos_trabajador();                        
        }
        
        $('#costo_total').attr('disabled', 'disabled');    
        $('.costo').live('keyup',function(){
            var suma = 0;
            $('.costo').each(function(){
                        suma += Number($(this).val());
            });          
          $('#costo_total').val(parseFloat(suma).toFixed(2));
        });          
        
        $('.mas_acciones').live("click",function(){
        //$("#mas_acciones").click(function(){
                
                total_acc = parseInt($("#total_acciones").val());
                //alert("masacciones="+total_acc);
                cambiarTotal(1,"accion_seg");
                var codigo = "<table id='accion_seg" + total_acc + "' name='accion_seg" + total_acc + "' border='0px' style='width: 100%;'>";
                /*codigo += "<tr>";
                codigo += "<td colspan='5'>";
                codigo += "<b>Accion" + total_acc + ":</b>";
                codigo += "<\/td>";
                codigo += "<\/tr>";*/
                codigo += "<tr>";
                codigo += "<td style='vertical-align: top; width: 150px'>";
                codigo += "<textarea style='width: 150px; height: 50px' name='actividad" + total_acc + "' id='actividad" + total_acc + "'></textarea>";
                codigo += "<\/td>";
                codigo += "<td style='vertical-align: top'>";
                //llenando el select de los responsables de las acciones
                codigo += "<select name='responsable" + total_acc + "[]" + "' id='responsable" + total_acc + "'multiple='multiple' style='width:100%px' title='Seleccione Responsables:'>";
                
                var accion_evento = $("#accion").val();
                
                var array_cedula_resp = $("#array_cedula_resp").val().split("-");
                var array_nombre_resp = $("#array_nombre_resp").val().split("-");
                var array_apellido_resp = $("#array_apellido_resp").val().split("-");
                
                var array_cedula_resp_sel = $("#array_cedula_resp_sel").val().split("-");
                var array_nombre_resp_sel = $("#array_nombre_resp_sel").val().split("-");
                var array_apellido_resp_sel = $("#array_apellido_resp_sel").val().split("-");
                var array_estado_resp_sel = $("#array_estado_resp_sel").val().split("-");
                var nar = $("#nro_array_resp_accion").val();
                var nars = $("#nro_array_resp_accion_sel").val();
                if (nar == ""){
                    nar = 0;
                }
                if (nars == ""){
                    nars = 0;
                }
                for(i=0;i<=nar;i++){
                    var selected = false;
                    for(k=0;k<=nars;k++){
                        if (array_cedula_resp[i] == array_cedula_resp_sel[k]){
                            //alert("entro_select");
                            codigo += "<option value='" + array_cedula_resp_sel[k] + "'>" + array_apellido_resp_sel[k] + " " + array_nombre_resp_sel[k] + "</option>";
                            selected = true;
                        }
                    }
                    if ((!selected) && (accion_evento != "Ver")){  
                        codigo += "<option value='" + array_cedula_resp[i] + "'>" + array_apellido_resp[i] + " " + array_nombre_resp[i] + "</option>";
                    }
                }
                for(i=0;i<=nars;i++){
                    if (array_estado_resp_sel[i] == "R"){  
                        codigo += "<option value='" + array_cedula_resp_sel[i] + "'>" + array_apellido_resp_sel[i] + " " + array_nombre_resp_sel[i] + "</option>";
                    }
                }
                
                codigo += "</select>";
                codigo += "<\/td>";
                codigo += "<td style='vertical-align: top; width: 65px'>";
                codigo += "<input style='width: 65px' type='text' name='fecha_cump_acc" + total_acc + "' id='fecha_cump_acc" + total_acc + "' readonly='readonly' value=''>";
                codigo += "<\/td>";
                codigo += "<td style='vertical-align: top; width: 65px'>";
                codigo += "<input style='width: 65px' type='text' name='fecha_rep_acc" + total_acc + "' id='fecha_rep_acc" + total_acc + "' readonly='readonly' value=''>";
                codigo += "<\/td>";
                codigo += "<td style='vertical-align: top; width: 75px'>";
                //codigo += "<input style='width: 55px' type='text' id='estatus_acc" + total_acc + "' name='estatus_acc" + total_acc + "' value=''>*";
                codigo += "<span class='select-box'>";
                codigo += "<select style='width: 75px' name='estatus_acc" + total_acc + "' id='estatus_acc" + total_acc + "'>";
                codigo += "<option value='' selected>Seleccionar</option>";
                codigo += "<option value='0'>ABIERTO</option>";
                codigo += "<option value='1'>CERRADO</option>";
                codigo += "</select>";
                codigo += "</span>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td colspan='5' style='text-align: right'";
                //codigo += "<br><br>&nbsp;<a href='#' onclick='menos_acciones(" + total_acc + ")' id='menos_acciones" + total_acc + "'>Eliminar</a>"
                codigo += "<br><br>&nbsp;<a href='javascript:void(0)' class='menos_acciones' id='menos_acciones" + total_acc + "' name='" + total_acc + "'>Eliminar</a>"
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<\/table>";
                
                $(codigo).insertBefore("#fila_cont_acciones");
                
                new YAHOO.Hack.FixIESelectWidth('estatus_acc' + total_acc); // siendo estatus_acc el ID del combo
                
                $('#responsable'+total_acc).asmSelect({
                    addItemTarget: 'bottom',
                    removeLabel: 'eliminar',					// Text used in the "remove" link
                    animate: false,
                    highlight: false,
                    sortable: true
                });                  
                
                $("#fecha_cump_acc" + total_acc).datepicker({
                    dateFormat: "dd-mm-yy",
                    //altField: "#fecha_ejecucion",
                    //altFormat: "yy-mm-dd",
                    duration: '',
                    /*beforeShow: function(){
                        var fecha1=new Date();
                        $(this).datepicker("option","maxDate",fecha1);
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

                $("#fecha_rep_acc" + total_acc).datepicker({
                    dateFormat: "dd-mm-yy",
                    //altField: "#fecha_ejecucion",
                    //altFormat: "yy-mm-dd",
                    duration: '',
                    /*beforeShow: function(){
                        var fecha1=new Date();
                        $(this).datepicker("option","maxDate",fecha1);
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
                
                return false;
            });
            
            $('.menos_acciones').live("click",function(){
                //alert("attr name = "+$(this).attr('name'));
                total_acc = parseInt($("#total_acciones").val());
                return borrarElementos("accion_seg" + $(this).attr('name'),"accion_seg",parseInt($(this).attr('name')));
            });

            /*$("#menos_acciones").click(function(){
                alert($(this).attr('name'));
                //total_acc = parseInt($("#total_acciones").val());
                //return borrarElementos("accion_seg" + total_acc,"accion_seg");
            });*/
        
        
        $('.mas_seguimientos').live("click",function(){
                
                total_seg = parseInt($("#total_seguimientos").val());
                //alert($("#total_seguimientos").val());
                cambiarTotal(1,"seg");
                //alert(total_seg);
                var codigo = "<table id='seg" + total_seg + "' name='seg" + total_seg + "' border='0px' style='width: 98%;'>";
                codigo += "<tr>";
                codigo += "<td style='vertical-align: top'>";
                codigo += "<input style='width: 100px' type='text' name='fecha_ejec_seg" + total_seg + "' id='fecha_ejec_seg" + total_seg + "' readonly='readonly' value=''>";
                codigo += "<\/td>";
                codigo += "<td style='vertical-align: top'>";
                codigo += "<textarea style='width: 480px; height: 50px' name='desc_seg" + total_seg + "' id='desc_seg" + total_seg + "'></textarea>";
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<tr>";
                codigo += "<td  colspan='2' style='vertical-align: top; text-align: right'>";
                codigo += "<a href='javascript:void(0)' class='menos_seguimientos' id='menos_seguimientos" + total_seg + "' name='" + total_seg + "'>Eliminar</a>"
                codigo += "<\/td>";
                codigo += "<\/tr>";
                codigo += "<\/table>";
                $(codigo).insertBefore("#fila_cont_seguimiento");
                
                
                $("#fecha_ejec_seg" + total_seg).datepicker({
                    dateFormat: "dd-mm-yy",
                    //altField: "#fecha_ejecucion",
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

                return false;
            });
            
            
            $('.menos_seguimientos').live("click",function(){
                //alert("attr name = "+$(this).attr('name'));
                total_seg = parseInt($("#total_seguimientos").val());
                return borrarElementos("seg" + $(this).attr('name'),"seg",parseInt($(this).attr('name')));
            });
        
        
   });

/*
   function menos_acciones(value){ 
        alert("entroborrarelem = "+value);
        return borrarElementos("accion_seg" + value,"accion_seg",value);
    };        
*/       
       
    function borrarElementos(obj,form,value){
        $('#'+obj).remove();
        //$(obj).parent().parent().remove();
        cambiarTotal(-1,form);
        arreglarIds(value,form);
        return false;
    };        
       
    function cambiarTotal(n,form){
        if (form == "accion_seg"){
            total_acc = total_acc + n;  
            $("#total_acciones").val(total_acc);
        } 
        if (form == "seg"){
            total_seg = total_seg + n;  
            $("#total_seguimientos").val(total_seg);
        } 
    }

    function arreglarIds(value,form){
        if (form == "accion_seg"){        
            for(i=value;i<=total_acc;i++){
                //alert("value"+value+" i="+i);
                var obj_sig = i+1;
                //alert("obj_sig="+obj_sig);
                $("#accion_seg"+obj_sig).attr({
                    "id":"accion_seg"+i,
                    "name":"accion_seg"+i
                });
                $("#actividad"+obj_sig).attr({
                    "id":"actividad"+i,
                    "name":"actividad"+i
                });
                $("#responsable"+obj_sig).attr({
                    "id":"responsable"+i,
                    "name":"responsable"+i+"[]"
                });
                $("#fecha_cump_acc"+obj_sig).attr({
                    "id":"fecha_cump_acc"+i,
                    "name":"fecha_cump_acc"+i
                });
                $("#fecha_rep_acc"+obj_sig).attr({
                    "id":"fecha_rep_acc"+i,
                    "name":"fecha_rep_acc"+i
                });
                $("#estatus_acc"+obj_sig).attr({
                    "id":"estatus_acc"+i,
                    "name":"estatus_acc"+i
                });
                $("#menos_acciones"+obj_sig).attr({
                    "id":"menos_acciones"+i,
                    "name":i
                });
            }
        }
        if (form == "seg"){        
            for(i=value;i<=total_seg;i++){
                var obj_sig = i+1;
                $("#seg"+obj_sig).attr({
                    "id":"seg"+i,
                    "name":"seg"+i
                });
                $("#desc_seg"+obj_sig).attr({
                    "id":"desc_seg"+i,
                    "name":"desc_seg"+i
                });
                $("#fecha_ejec_seg"+obj_sig).attr({
                    "id":"fecha_ejec_seg"+i,
                    "name":"fecha_ejec_seg"+i
                });
                $("#menos_seguimientos"+obj_sig).attr({
                    "id":"menos_seguimientos"+i,
                    "name":i
                });
            }
        }               
    }

    function inactivar_objetos_accidente(){  
        
          $("#fechaAcc").datepicker('disable');
          //$("#fecha_ejecucion").datepicker('disable');
          //$("#fecha_propuesta").datepicker('disable');
          $('#observacion').attr('disabled','disabled');
          //$('#accion_correctiva').attr('disabled','disabled');
          $('#descripcion').attr('disabled','disabled');
          $('#causa_raiz').attr('disabled','disabled');
          $('#causa_inmediata').attr('disabled','disabled');
          $('#hora').attr('disabled','disabled');
          //$('#labor_acc').attr('disabled','disabled');
         $("[name=labor_acc]").attr("disabled", "disabled");
          
          $('#nuevo_acc').attr('disabled','disabled');        
          document.getElementById('codigo_acc').disabled = true;
          
          document.getElementById('localidad').disabled = true;
          document.getElementById('desviacion').disabled = true;
          document.getElementById('tipo_evento').disabled = true;
          document.getElementById('clasificacion').disabled = true;
          document.getElementById('condicion').disabled = true;
          document.getElementById('causa').disabled = true;              
          document.getElementById('agente').disabled = true;
          //para inactivar tiempo perdido
          $('#dias_perdidos').attr('disabled', 'disabled');
          $('#dias_cargados').attr('disabled', 'disabled');
          //para inactivar costos
          $('#directos').attr('disabled', 'disabled');
          $('#indirectos').attr('disabled', 'disabled');
          $('#costos_gastos_medicos').attr('disabled', 'disabled');
          $('#ambiente').attr('disabled', 'disabled');
          $('#maquinaria').attr('disabled', 'disabled');
          var suma = 0;
          $('.costo').each(function(){
                        suma += Number($(this).val());
          });          
          $('#costo_total').val(parseFloat(suma).toFixed(2));   
          
          
          for(i=1;i<=$("#total_acciones").val();i++){
                $('#fecha_cump_acc'+i).attr('disabled', 'disabled');
                $('#fecha_rep_acc'+i).attr('disabled', 'disabled');
                $('#estatus_acc'+i).attr('disabled', 'disabled');
          }

          for(i=1;i<=$("#total_seguimientos").val();i++){
                $('#fecha_ejec_seg'+i).attr('disabled', 'disabled');
          }          
          
          
          
    }     

    function activar_objetos_accidente(){        
        
/*            
            // con este se activan todos por igual
            $("select[multiple]").asmSelect({
                addItemTarget: 'bottom',
                removeLabel: 'eliminar',					// Text used in the "remove" link
                animate: false,
                highlight: false,
                sortable: true
            });  
*/            

            //por nombre se activan uno por uno
            $('#comite').asmSelect({
                addItemTarget: 'bottom',
                removeLabel: 'eliminar',					// Text used in the "remove" link
                animate: false,
                highlight: false,
                sortable: true
            });  
/*            
            $('#responsable').asmSelect({
                addItemTarget: 'bottom',
                removeLabel: 'eliminar',					// Text used in the "remove" link
                animate: false,
                highlight: false,
                sortable: true
            });  
*/            
            $('#testigo').asmSelect({
                addItemTarget: 'bottom',
                removeLabel: 'eliminar',					// Text used in the "remove" link
                animate: false,
                highlight: false,
                sortable: true
            });  
            

          if($('#accion').val()=="Agregar"){  
            $('#nuevo_acc').disabled = false;      
            document.getElementById('codigo_acc').disabled = false;
          }
          if($('#accion').val()=="Modificar"){  
            $('#nuevo_acc').attr('disabled','disabled');        
            document.getElementById('codigo_acc').disabled = true;
          }            
            
          $("#fechaAcc").datepicker('enable');
          //$("#fecha_ejecucion").datepicker('enable');
          //$("#fecha_propuesta").datepicker('enable');
          $('#observacion').disabled = false;
          //$('#accion_correctiva').disabled = false;
          $('#descripcion').disabled = false;
          $('#causa_raiz').disabled = false;
          $('#causa_inmediata').disabled = false;
          $('#hora').disabled = false;
          $('#labor_acc').disabled = false;
          $("[name=labor_acc]").disabled = false;
         
          document.getElementById('localidad').disabled = true;
          document.getElementById('desviacion').disabled = false;
          document.getElementById('tipo_evento').disabled = false;
          document.getElementById('clasificacion').disabled = false;
          document.getElementById('condicion').disabled = false;
          document.getElementById('causa').disabled = false;
          document.getElementById('agente').disabled = false;
          /*para inactivar tiempo perdido*/
          $('#dias_perdidos').disabled = false;
          $('#dias_cargados').disabled = false;
          /*para inactivar costos*/
          $('#directos').disabled = false;
          $('#indirectos').disabled = false;
          $('#costos_gastos_medicos').disabled = false;
          $('#ambiente').disabled = false;
          $('#maquinaria').disabled = false;
          var suma = 0;
          $('.costo').each(function(){
                        suma += Number($(this).val());
          });          
          $('#costo_total').val(parseFloat(suma).toFixed(2)); 


          /*para activar acciones*/
          
            for(i=1;i<=$("#total_acciones").val();i++){
             
                $('#responsable'+i).asmSelect({
                    addItemTarget: 'bottom',
                    removeLabel: 'eliminar',					// Text used in the "remove" link
                    animate: false,
                    highlight: false,
                    sortable: true
                });                  
                
                $("#fecha_cump_acc" + i).datepicker({
                    dateFormat: "dd-mm-yy",
                    //altField: "#fecha_ejecucion",
                    //altFormat: "yy-mm-dd",
                    duration: '',
                    /*beforeShow: function(){
                        var fecha1=new Date();
                        $(this).datepicker("option","maxDate",fecha1);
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

                $("#fecha_rep_acc" + i).datepicker({
                    dateFormat: "dd-mm-yy",
                    //altField: "#fecha_ejecucion",
                    //altFormat: "yy-mm-dd",
                    duration: '',
                    /*beforeShow: function(){
                        var fecha1=new Date();
                        $(this).datepicker("option","maxDate",fecha1);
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
                
                new YAHOO.Hack.FixIESelectWidth('estatus_acc' + i); // siendo estatus_acc el ID del combo                
             
            }

            for(i=1;i<=$("#total_seguimientos").val();i++){
             
                $("#fecha_ejec_seg" + i).datepicker({
                    dateFormat: "dd-mm-yy",
                    //altField: "#fecha_ejecucion",
                    //altFormat: "yy-mm-dd",
                    duration: '',
                    beforeShow: function(){
                        var fecha1=new Date();
                        $(this).datepicker("option","maxDate",fecha1);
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

            }



    } 
    
    function inactivar_objetos_trabajador(){   

          $("#fechaMuerte").datepicker('disable'); 
          $('#muerte').attr('disabled','disabled');
          //$('#labor_trab').attr('disabled','disabled');
          $("[name=labor_trab]").attr("disabled", "disabled");
          document.getElementById('incapacidad').disabled = true;
          document.getElementById('parte_lesionada').disabled = true;
          
    }     

     
    function activar_objetos_trabajador(){        
        
          $("#fechaMuerte").datepicker('enable');            
          $('#muerte').disabled = false;
          //$('#labor_trab').attr('disabled','');
          $("[name=labor_trab]").disabled = false;
          document.getElementById('incapacidad').disabled = false;
          document.getElementById('parte_lesionada').disabled = false;          

    } 

    function ir_agregar(){        
            var url=$("#url").val();
            $('#formulario').attr("action", url);
            $('#formulario').submit();
    }       
    
    
    function accidente(){
            $("#accidente").show();
            $("#acciones").hide();
            $("#seguimiento").hide();
            $("#tiempo_perdido").hide();
            $("#costos_accidente").hide();
            $("#A").css('color', '#DA6506');     
            $("#AC").css('color', '#4F6228');     
            $("#S").css('color', '#4F6228'); 
            $("#T").css('color', '#4F6228');     
            $("#C").css('color', '#4F6228');     
    }   

    function acciones(){
            $("#accidente").hide();
            $("#acciones").show();
            $("#seguimiento").hide();
            $("#tiempo_perdido").hide();
            $("#costos_accidente").hide();
            $("#A").css('color', '#4F6228');     
            $("#AC").css('color', '#DA6506');     
            $("#S").css('color', '#4F6228'); 
            $("#T").css('color', '#4F6228');     
            $("#C").css('color', '#4F6228');     
    }  
    
    function seguimiento(){
            $("#accidente").hide();
            $("#acciones").hide();
            $("#seguimiento").show();
            $("#tiempo_perdido").hide();
            $("#costos_accidente").hide();
            $("#A").css('color', '#4F6228');     
            $("#AC").css('color', '#4F6228');     
            $("#S").css('color', '#DA6506');     
            $("#T").css('color', '#4F6228');     
            $("#C").css('color', '#4F6228');     
    }   
    
    function tiempo(){
            $("#accidente").hide();
            $("#acciones").hide();
            $("#seguimiento").hide();
            $("#tiempo_perdido").show();
            $("#costos_accidente").hide();
            $("#A").css('color', '#4F6228');     
            $("#AC").css('color', '#4F6228');     
            $("#S").css('color', '#4F6228'); 
            $("#T").css('color', '#DA6506');     
            $("#C").css('color', '#4F6228');     
    }          

    function costo(){
            $("#accidente").hide();
            $("#acciones").hide();
            $("#seguimiento").hide();
            $("#tiempo_perdido").hide();
            $("#costos_accidente").show();
            $("#A").css('color', '#4F6228');     
            $("#AC").css('color', '#4F6228');     
            $("#S").css('color', '#4F6228'); 
            $("#T").css('color', '#4F6228');     
            $("#C").css('color', '#DA6506');               
    }          

    
    
</script>

<br>
<div style="width: 100%; text-align: right">
<a id="A" href="javascript: void(0)" onClick="accidente()">Accidente</a>
&nbsp;/&nbsp;
<a id="AC" href="javascript: void(0)" onClick="acciones()">Acciones</a>
&nbsp;/&nbsp;
<a id="S" href="javascript: void(0)" onClick="seguimiento()">Seguimiento</a>
&nbsp;/&nbsp;
<a id="T" href="javascript: void(0)" onClick="tiempo()">Tiempo Perdido</a>
&nbsp;/&nbsp;
<a id="C" href="javascript: void(0)" onClick="costo()">Costos</a>
</div>
<br>
        <!--<br>
        <h1><?php //echo $titulo_busqueda?></h1>        -->
        <?php //echo validation_errors();?>
        <?php $opciones = array(
                'opcion0' => 'Seleccione',
                'opcion1' => 'Opciones Lista 1',
                'opcion2' => 'Opciones Lista 2',
                'opcion3' => 'Opciones Lista 3',
                'opcion4' => 'Opciones Lista 4',
                );
        ?>
        <h5><b><?php echo $this->lang->line('campos_obligatorios'); ?></b></h5>
        
        <?php //echo form_open("accidente/registro_accidente",array('class' => 'der'))?>
        <?php //echo form_open('',array("id"=>"formulario","name"=>"formulario","class"=>"der"))?>
        <form style="width: 99%; padding: 2px" action="" method="post" id="formulario" name="formulario" class="der">             
            
<div id="accidente">
<h3><?php //echo "Registro de Accidentes"?></h3>   
<br>
        <table border="0px">
            <?php if ($accion == "Agregar") { ?>
                <tr>
                    <td><b><?php echo "NUEVO ACC."; ?></b></td>
                    <td><input type="checkbox" name="nuevo_acc" id="nuevo_acc" value="<?php echo $nuevo_acc; ?>" <?php echo ($nuevo_acc == 1 ? "checked" : ""); ?> <?php echo set_checkbox('nuevo_acc', '1'); ?> ><?php echo form_error('nuevo_acc'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>                    
                    <td>&nbsp;</td>                    
                </tr>
            <?php } ?>
                <tr id="mostrar_codigo">
                    <td><label><?php echo "Codigo Acc.";?></label></td>
                    <td>
                        <span class="select-box">                        
                        <select name="codigo_acc" id="codigo_acc" >
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar');  ?></option>
                                <?php foreach($codigo_acc as $resultado):
                                    if ($select_acc == $resultado->cpk_accidente){
                                ?>
                                    <option value="<?php echo $resultado->cpk_accidente?>" selected><?php echo $resultado->TLocalidad->c_nombre."-".$resultado->cpk_accidente;?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_accidente?>" <?php echo set_select("codigo_acc",$resultado->cpk_accidente,$resultado->cpk_accidente==$codigo_acc)?>><?php echo $resultado->TLocalidad->c_nombre."-".$resultado->cpk_accidente?></option>
                                <?php } endforeach;?>
                        </select>                                                                                                                        
                        </span>
                        <?php echo form_error('codigo_acc'); ?>
                    </td>
                    <td>*</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>                    
                </tr>   
                <tr>
                    <td colspan="7">&nbsp;</td>
                </tr>                
                <tr>
                    <td><label><?php echo "Proyecto";?></label></td>
                    <td>
                        <span class="select-box">                        
                        <select name="localidad" id="localidad" >
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($localidad as $resultado):
                                    if ($select_localidad == $resultado->cpk_localidad){
                                ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" selected><?php echo $resultado->c_nombre?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_localidad?>" <?php echo set_select("localidad",$resultado->cpk_localidad,$resultado->cpk_localidad==$localidad)?>><?php echo $resultado->c_nombre?></option>
                                <?php } endforeach;?>
                        </select>                                                                                                                       
                        </span>
                        <?php echo form_error('localidad'); ?> 
                    </td>
                    <td>&nbsp;</td>
                    <td><label><?php echo "Tipo Labor Accidente" ?></label></td>
                    <td><input type="radio" id="labor_acc" name="labor_acc" value="H" class="labor_acc" <?php echo ($labor_acc == "H" ? "checked" : ""); ?>><?php echo "Habitual"; ?></td> 
                    <td><input type="radio" id="labor_acc" name="labor_acc" value="NH" class="labor_acc" <?php echo ($labor_acc == "NH" ? "checked" : ""); ?>><?php echo "No Habitual"; ?></td> 
                    <td>&nbsp;</td>                    
                </tr>
                <tr>
                    <td><label><?php echo "Fecha del Acc.";?></label></td>
                    <td>
                        <input type="text" name="fechaAcc" id="fechaAcc" readonly="readonly" value="<?php echo set_value("fechaAcc",$fechaAcc)?>">
                        <?php echo form_error('fechaAcc'); ?>
                    </td>
                    <td>*</td>
                    <td>&nbsp;</td>
                    <td><input type="radio" id="labor_acc" name="labor_acc" value="I" class="labor_acc" <?php echo ($labor_acc == "I" ? "checked" : ""); ?>><?php echo "Itinere"; ?></td> 
                    <td><input type="radio" id="labor_acc" name="labor_acc" value="C" class="labor_acc" <?php echo ($labor_acc == "C" ? "checked" : ""); ?>><?php echo "Comun"; ?></td> 
                    <td>&nbsp;</td>                    
                </tr>                
                <tr>
                    <td><label><?php echo "Hora del Acc.";?></label></td>
                    <td>
                    <div class="example-container">
                        <div>
                            <input id="hora" name="hora" type="text" value="<?php echo set_value("hora",$hora)?>" style="width:175px">
                            <?php //echo img(array("src"=>'imagenes/admin/clock.png',"id"=>"trigger-test","alt"=>"Time","border"=>'0',"style"=>"position:absolute;margin:4px 0 0 0px;"))?>
                            <?php echo form_error('hora'); ?>                    
                        </div>					
                    </div>
<!--                 
					esto pertenece al objeto de hora anterior 
                    <input id="hora" name="hora" type="text" value="<?php //echo set_value("hora",$hora)?>" style="width:175px">
					<?php //echo img(array("src"=>'imagenes/admin/clock.png',"id"=>"trigger-test","alt"=>"Time","border"=>'0',"style"=>"position:absolute;margin:4px 0 0 0px;"))?>
                    <?php //echo form_error('hora'); ?>                    
-->                    
                    <td>*</td>
                    <td colspan="3">
                    <?php echo form_error('labor_acc'); ?>
                    </td>
                    <td>&nbsp;</td>                    
                </tr>    
                <tr>
                    <td><label><?php echo "Clasificacion del Acc.";?></label></td>
                    <td>
                        <span class="select-box">
                        <select name="clasificacion" id="clasificacion">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($clasificacion as $resultado):
                                    if ($select_clasificacion == $resultado->cpk_clasificacion){
                                ?>
                                    <option value="<?php echo $resultado->cpk_clasificacion?>" selected><?php echo $resultado->c_nombre_clasificacion?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_clasificacion?>" <?php echo set_select("clasificacion",$resultado->cpk_clasificacion,$resultado->cpk_clasificacion==$clasificacion)?>><?php echo $resultado->c_nombre_clasificacion?></option>
                                <?php } endforeach;?>
                        </select>                           
                        </span>
						<?php echo form_error('clasificacion'); ?>
                    </td>
                    <td>*</td>
                    <td><label><?php echo "Desviacion de Seguridad";?></label></td>
                    <td colspan="2">
                        <span class="select-box">
                        <select name="desviacion" id="desviacion">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($desviacion as $resultado):
                                    if ($select_desviacion == $resultado->cpk_desviacion){
                                ?>
                                    <option value="<?php echo $resultado->cpk_desviacion?>" selected><?php echo $resultado->c_nombre_desviacion?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_desviacion?>" <?php echo set_select("desviacion",$resultado->cpk_desviacion,$resultado->cpk_desviacion==$desviacion)?>><?php echo $resultado->c_nombre_desviacion?></option>
                                <?php } endforeach;?>
                        </select>                                                                         
                        </span>
						<?php echo form_error('desviacion'); ?>
                    </td>
                    <td>*</td>
                </tr>
                <tr>
                    <td><label><?php echo "Tipo de Acc.";?></label></td>
                    <td>
                        <span class="select-box">                        
                        <select name="tipo_evento" id="tipo_evento">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($tipo_evento as $resultado):
                                    if ($select_tipo_evento == $resultado->cpk_tipo_evento){
                                ?>
                                    <option value="<?php echo $resultado->cpk_tipo_evento?>" selected><?php echo $resultado->c_nombre_tipo_evento?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_tipo_evento?>" <?php echo set_select("tipo_evento",$resultado->cpk_tipo_evento,$resultado->cpk_tipo_evento==$tipo_evento)?>><?php echo $resultado->c_nombre_tipo_evento?></option>
                                <?php } endforeach;?>
                        </select>                                                                            
                        </span>
						<?php echo form_error('tipo_evento'); ?>
                    </td>
                    <td>*</td>
                    <td><label><?php echo "Condicion Insegura";?></label></td>
                    <td colspan="2">
                        <span class="select-box">                        
                        <select name="condicion" id="condicion">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                               <?php if ($select_condicion == "0"){ ?>
                                    <option selected="selected" value="0" <?php echo set_select("condicion","0",$condicion=="0")?>><?php echo $this->lang->line('no_aplica'); ?></option>
                                <?php }else{ ?>
                                    <option value="0" <?php echo set_select("condicion","0",$condicion=="0")?>><?php echo $this->lang->line('no_aplica'); ?></option>                                    
                                <?php } ?>
                                <?php foreach($condicion as $resultado):
                                    if ($select_condicion == $resultado->cpk_condicion){
                                ?>
                                    <option value="<?php echo $resultado->cpk_condicion?>" selected><?php echo $resultado->c_nombre_condicion?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_condicion?>" <?php echo set_select("condicion",$resultado->cpk_condicion,$resultado->cpk_condicion==$condicion)?>><?php echo $resultado->c_nombre_condicion?></option>
                                <?php } endforeach;?>
                        </select>                                                                                               
                        </span>
						 <?php echo form_error('condicion'); ?> 
                    </td>
                    <td>*</td>
                </tr>                
                <tr>
                    <td><label><?php echo "Causas del Acc.";?></label></td>
                    <td>
                        <span class="select-box">
                        <select name="causa" id="causa">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($causa as $resultado):
                                    if ($select_causa == $resultado->cpk_causa){
                                ?>
                                    <option value="<?php echo $resultado->cpk_causa?>" selected><?php echo $resultado->c_nombre_causa?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_causa?>" <?php echo set_select("causa",$resultado->cpk_causa,$resultado->cpk_causa==$causa)?>><?php echo $resultado->c_nombre_causa?></option>
                                <?php } endforeach;?>
                        </select>                                                                          
                        </span>
						<?php echo form_error('causa'); ?>
                    </td>
                    <td>*</td>
                    <td><label><?php echo "Agente Causal";?></label></td>
                    <td colspan="2">
                        <span class="select-box">                          
                        <select  name="agente" id="agente">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                                <?php foreach($agente as $resultado):
                                    if ($select_agente == $resultado->cpk_agente){
                                ?>
                                    <option value="<?php echo $resultado->cpk_agente?>" selected><?php echo $resultado->c_nombre_agente?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_agente?>" <?php echo set_select("agente",$resultado->cpk_agente,$resultado->cpk_agente==$agente)?>><?php echo $resultado->c_nombre_agente?></option>
                                <?php } endforeach;?>
                        </select>    
                        </span> 
							<?php echo form_error('agente'); ?>						
                    </td>
                    <td>*</td>
                </tr>
                <tr>
                    <td><label><?php echo "Causa Raiz";?></label></td>
                    <td><input type="text" id="causa_raiz" name="causa_raiz" value="<?php echo set_value("causa_raiz",$causa_raiz)?>"> <?php echo form_error('causa_raiz'); ?></td>
                    <td>&nbsp;</td>
                    <td><label><?php echo "Causa Inmediata";?></label></td>
                    <td colspan="2"><input type="text"  id="causa_inmediata" name="causa_inmediata" value="<?php echo set_value("causa_inmediata",$causa_inmediata)?>"><?php echo form_error('causa_inmediata'); ?></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="vertical-align: top"><label><?php echo "Descripcion del Acc.";?></label></td>
                    <td colspan="5"><textarea style="width: 510px" name="descripcion" id="descripcion"><?php echo set_value('descripcion',$descripcion); ?></textarea> <?php echo form_error('descripcion'); ?></td>
                    <td>*</td>
                </tr>
                <tr>
                    <td style="vertical-align: top"><label><?php echo "Observacion";?></label></td>
                    <td colspan="5"><textarea style="width: 510px" name="observacion" id="observacion"><?php echo set_value('observacion',$observacion); ?></textarea> <?php echo form_error('observacion'); ?></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="vertical-align: top"><label><?php echo "Testigos del Acc.";?></label></td>
                    
                    <td style="vertical-align: top">
                        <span class="select-box">                        
                        <select id="testigo" multiple="multiple" name="testigo[]" title="Seleccione Testigos:">                                        
                            <?php foreach($testigo as $resultado): ?>
                                <?php $selected = false; ?>                          
                                <?php foreach($testigo_seleccionado as $resultado1): ?>
                                    <?php if ($resultado1->cfkn_cedula == $resultado->cpk_cedula){ ?>
                                        <option value="<?php echo $resultado1->cfkn_cedula?>" selected><?php echo $resultado1->TAntecedenteLaborale->TTrabajador->c_apellido." ".$resultado1->TAntecedenteLaborale->TTrabajador->c_nombre;?></option>
                                        <?php $selected = true; ?>
                                    <?php } ?>
                                 <?php endforeach;?>                                    
                                <?php if ((!$selected) && ($accion == "Agregar")){ ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" <?php echo set_select("testigo",$resultado->cpk_cedula,$resultado->cpk_cedula==$testigo)?>><?php echo $resultado->c_apellido." ".$resultado->c_nombre;?></option>                                                                            
                                <?php } ?>
                             <?php endforeach;?>                                       
                             <!--se vuelve a recorrer el listado de testigos seleccionado en caso de trabajadores asociados al accidente pero que ya no laboran para la empresa -->
                             <?php foreach($testigo_seleccionado as $resultado1): ?>
                                <?php if ($resultado1->TAntecedenteLaborale->TTrabajador->c_estado == "R"){ ?>
                                    <option value="<?php echo $resultado1->cfkn_cedula?>" selected><?php echo $resultado1->TAntecedenteLaborale->TTrabajador->c_apellido." ".$resultado1->TAntecedenteLaborale->TTrabajador->c_nombre;?></option>
                                <?php } ?>
                             <?php endforeach;?>                                    
                        </select> 
                        </span>
			<?php echo form_error('testigo'); ?> 
                    </td>
                    <td style="vertical-align: top">*</td>
                    <td style="vertical-align: top"><label><?php echo "Comite de Investigacion";?></label></td>
                    <td style="vertical-align: top" colspan="2">
                        <select id="comite" multiple="multiple" name="comite[]" title="Seleccione Comite:">
                            <?php foreach($comite as $resultado): ?>
                                <?php $selected = false; ?>                          
                                <?php foreach($comite_seleccionado as $resultado1): ?>
                                    <?php if ($resultado1->cfkn_cedula == $resultado->cpk_cedula){ ?>
                                            <option value="<?php echo $resultado1->cfkn_cedula?>" selected><?php echo $resultado1->TAntecedenteLaborale->TTrabajador->c_apellido." ".$resultado1->TAntecedenteLaborale->TTrabajador->c_nombre;?></option>
                                    <?php $selected = true; } ?>                                            
                                 <?php endforeach;?>                                    
                                <?php if ((!$selected) && ($accion == "Agregar")){ ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" <?php echo set_select("comite",$resultado->cpk_cedula,$resultado->cpk_cedula==$comite)?>><?php echo $resultado->c_apellido." ".$resultado->c_nombre;?></option>                                                                            
                                <?php } ?>
                             <?php endforeach;?>                                    
                             <!--se vuelve a recorrer el listado de comite seleccionado en caso de trabajadores asociados al accidente pero que ya no laboran para la empresa-->
                             <?php foreach($comite_seleccionado as $resultado1): ?>
                                <?php if ($resultado1->TAntecedenteLaborale->TTrabajador->c_estado == "R"){ ?>
                                    <option value="<?php echo $resultado1->cfkn_cedula?>" selected><?php echo $resultado1->TAntecedenteLaborale->TTrabajador->c_apellido." ".$resultado1->TAntecedenteLaborale->TTrabajador->c_nombre;?></option>
                                <?php } ?>                                            
                             <?php endforeach;?>                                    
                        </select> <?php echo form_error('comite'); ?>
                    </td>                    
                    <td style="vertical-align: top">*</td>
                </tr>                
        </table>            
<!--
        <br>
        <table border="0">
                <tr>
                    <td colspan="6" style="font-weight: bold"><?php echo "ACCIONES CORRECTIVAS:";?></td>
                </tr>
                <tr>
                    <td colspan="6">&nbsp;</td>
                </tr>
                <tr>
                    <td><label><?php echo "Acciones Correctivas";?></label></td>
                    <td colspan="4"><textarea style="width: 510px" name="accion_correctiva" id="accion_correctiva"><?php echo set_value('accion_correctiva',$accion_correctiva); ?></textarea><?php echo form_error('accion_correctiva'); ?></td>
                    <td>*</td>
                </tr>
                <tr>
                    <td colspan="6">&nbsp;</td>
                </tr>                
                <tr>
                    <td><label><?php echo "Fecha Propuesta";?></label></td>
                    <td><input type="text" name="fecha_propuesta" id="fecha_propuesta" readonly value="<?php echo set_value("fecha_propuesta",$fecha_propuesta)?>"><?php echo form_error('fecha_propuesta'); ?></td>
                    <td>*</td>
                    <td><label><?php echo "Fecha de Ejecucion";?></label></td>
                    <td><input type="text" name="fecha_ejecucion" id="fecha_ejecucion" readonly value="<?php echo set_value("fecha_ejecucion",$fecha_ejecucion)?>"><?php echo form_error('fecha_ejecucion'); ?></td>
                    <td>*</td>
                </tr>
                <tr>
                    <td colspan="6">&nbsp;</td>
                </tr>                
                <tr>
                    <td><label><?php echo "Responsables";?></label></td>
                    <td>
                        <select id="responsable" multiple="multiple" name="responsable[]" title="Seleccione Responsables:">
                            <?php foreach($responsable as $resultado): ?>
                                <?php $selected = false; ?>
                                <?php foreach($responsable_seleccionado as $resultado1): ?>
                                    <?php if ($resultado1->cfkn_cedula == $resultado->cpk_cedula){ ?>
                                        <option value="<?php echo $resultado1->cfkn_cedula?>" selected><?php echo $resultado1->TAntecedenteLaborale->TTrabajador->c_apellido." ".$resultado1->TAntecedenteLaborale->TTrabajador->c_nombre;?></option>
                                        <?php $selected = true; ?>
                                    <?php } ?>
                                 <?php endforeach;?>                                    
                                <?php if ((!$selected) && ($accion == "Agregar")){ ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" <?php echo set_select("responsable",$resultado->cpk_cedula,$resultado->cpk_cedula==$responsable)?>><?php echo $resultado->c_apellido." ".$resultado->c_nombre;?></option>                                                                            
                                <?php } ?>
                             <?php endforeach;?>                                    
                             se vuelve a recorrer el listado de responsables seleccionado en caso de trabajadores asociados al accidente pero que ya no laboran para la empresa 
                             <?php foreach($responsable_seleccionado as $resultado1): ?>
                                <?php if ($resultado1->TAntecedenteLaborale->TTrabajador->c_estado == "R"){ ?>
                                    <option value="<?php echo $resultado1->cfkn_cedula?>" selected><?php echo $resultado1->TAntecedenteLaborale->TTrabajador->c_apellido." ".$resultado1->TAntecedenteLaborale->TTrabajador->c_nombre;?></option>
                                <?php } ?>
                             <?php endforeach;?>                                    
                        </select> <?php echo form_error('responsable'); ?>
                    </td>                    
                    <td>*</td>
                    <td><label><?php echo "Comite de Investigacion";?></label></td>
                    <td>
                        <select id="comite" multiple="multiple" name="comite[]" title="Seleccione Comite:">
                            <?php foreach($comite as $resultado): ?>
                                <?php $selected = false; ?>                          
                                <?php foreach($comite_seleccionado as $resultado1): ?>
                                    <?php if ($resultado1->cfkn_cedula == $resultado->cpk_cedula){ ?>
                                            <option value="<?php echo $resultado1->cfkn_cedula?>" selected><?php echo $resultado1->TAntecedenteLaborale->TTrabajador->c_apellido." ".$resultado1->TAntecedenteLaborale->TTrabajador->c_nombre;?></option>
                                    <?php $selected = true; } ?>                                            
                                 <?php endforeach;?>                                    
                                <?php if ((!$selected) && ($accion == "Agregar")){ ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" <?php echo set_select("comite",$resultado->cpk_cedula,$resultado->cpk_cedula==$comite)?>><?php echo $resultado->c_apellido." ".$resultado->c_nombre;?></option>                                                                            
                                <?php } ?>
                             <?php endforeach;?>                                    
                             se vuelve a recorrer el listado de comite seleccionado en caso de trabajadores asociados al accidente pero que ya no laboran para la empresa
                             <?php foreach($comite_seleccionado as $resultado1): ?>
                                <?php if ($resultado1->TAntecedenteLaborale->TTrabajador->c_estado == "R"){ ?>
                                    <option value="<?php echo $resultado1->cfkn_cedula?>" selected><?php echo $resultado1->TAntecedenteLaborale->TTrabajador->c_apellido." ".$resultado1->TAntecedenteLaborale->TTrabajador->c_nombre;?></option>
                                <?php } ?>                                            
                             <?php endforeach;?>                                    
                        </select> <?php echo form_error('comite'); ?>
                    </td>                    
                    <td>*</td>
                </tr> 
            </table>  
        
-->    

        <br>        
        <table border="0">
                <tr>
                    <td colspan="7" style="font-weight: bold"><?php echo "DATOS DEL TRABAJADOR:";?></td>
                </tr>                
                <tr>
                    <td colspan="7">&nbsp;</td>
                </tr>                
                <tr>
                    <td><label><?php echo "Parte del Cuerpo Lesionada";?></label></td>
                    <td>  
                        
                        <ul id="parte_lesionada_menu" class="mcdropdown_menu"> 

                                <?php 

                                $listado=Doctrine_Query::create()
                                ->from("TParteCuerpoLesionada l")
                                ->where("l.c_activo = 1")
                                ->addWhere("l.c_parte_lesionada_padre is NULL or l.c_parte_lesionada_padre=''")
                                ->orderBy("l.c_orden asc")
                                ->execute();        

                                $nh=0; 

                                ?>
                                <?php foreach($listado as $item) {
                                    $hijos=$item->hijos()->count();
                                ?>
                                <li rel='<?php echo $item->cpk_parte_lesionada;?>'>
                                    <?php
                                echo $item->c_nombre_parte_lesionada;
                                    ?>
                                        <?php
                                        if($hijos) {

                                echo "<ul>";
                                            $item_hijos=$item->hijos();
                                            foreach($item_hijos as $hijo) {?>
                                    <li rel='<?php echo $hijo->cpk_parte_lesionada;?>'>
                                                    <?php 
                                        echo $hijo->c_nombre_parte_lesionada;
                                                    ?>
                                    </li>
                                            <?php }
                                echo "</ul>";
                                        }?>
                                    </li>
                                <?php }?>
                        </ul>          
                        <?php if ($accion != "Ver"){ ?>
                        <input id="parte_lesionada" name="parte_lesionada" class="parte_lesionada" type="text" value="<?php echo set_value("parte_lesionada",$parte_lesionada == "" ? $parte_lesionada : $select_parte_lesionada)?>">
                        <?php }else{ ?>
                            <input disabled id="parte_lesionada" name="parte_lesionada" class="parte_lesionada" type="text" value="<?php echo set_value("parte_lesionada",$select_parte_lesionada)?>">
                        <?php } ?>
                        
                        <?php echo form_error('parte_lesionada'); ?>
                    </td>                    
                    <td>*</td>
                    <td><label><?php echo "Tipo Labor Trabajador" ?></label></td>
                    <td><input type="radio" id="labor_trab" name="labor_trab" value="H" class="labor_trab" <?php echo ($labor_trab == "H" ? "checked" : ""); ?>><?php echo "Habitual"; ?></td> 
                    <td><input type="radio" id="labor_trab" name="labor_trab" value="NH" class="labor_trab" <?php echo ($labor_trab == "NH" ? "checked" : ""); ?>><?php echo "No Habitual"; ?></td> 
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label><?php echo "Discapacidad";?></label></td>
                    <td>
                        <span class="select-box">                        
                        <select name="incapacidad" id="incapacidad">
                               <option selected="selected" value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                               <?php if ($select_incapacidad == "0"){ ?>
                                   <option selected="selected" value="0" <?php echo set_select("incapacidad","0",$incapacidad=="0")?>><?php echo $this->lang->line('no_aplica'); ?></option>
                                <?php }else{ ?>
                                   <option value="0" <?php echo set_select("incapacidad","0",$incapacidad=="0")?>><?php echo $this->lang->line('no_aplica'); ?></option>
                                <?php } ?>
                                <?php foreach($incapacidad as $resultado):
                                    if ($select_incapacidad == $resultado->cpk_incapacidad){
                                ?>
                                    <option value="<?php echo $resultado->cpk_incapacidad?>" selected><?php echo $resultado->c_nombre_incapacidad?></option>
                                <?php }else{ ?>
                                    <option value="<?php echo $resultado->cpk_incapacidad?>" <?php echo set_select("incapacidad",$resultado->cpk_incapacidad,$resultado->cpk_incapacidad==$incapacidad)?>><?php echo $resultado->c_nombre_incapacidad?></option>
                                <?php } endforeach;?>
                        </select>                                                  
                        </span>
			<?php echo form_error('incapacidad'); ?>
                    </td>                    
                    <td>*</td>
                    <td><label>&nbsp;</label></td>
                    <td><input type="radio" id="labor_trab" name="labor_trab" value="I" class="labor_trab" <?php echo ($labor_trab == "I" ? "checked" : ""); ?>><?php echo "Itinere"; ?></td> 
                    <td><input type="radio" id="labor_trab" name="labor_trab" value="C" class="labor_trab" <?php echo ($labor_trab == "C" ? "checked" : ""); ?>><?php echo "Comun"; ?></td> 
                    <td>&nbsp;</td>
                </tr>  
                <tr>
                <td><label style="width: 120px"><?php echo "Muerte";?></label></td>
                <td><input type="checkbox" name="muerte" id="muerte" <?php echo ($muerte == 1 ? "checked" : ""); ?> ></td>
                <td colspan="5">&nbsp;</td>
                </tr>
        </table>    
        <div id="mostrar_fm">
            <table style="border:0px">    
                        <tr>
                                <td><label style="width: 120px"><?php echo "Fecha de Muerte";?></label></td>
                                <td>
                                <input type="text" name="fechaMuerte" id="fechaMuerte" readonly value="<?php echo set_value("fechaMuerte",$fechaMuerte)?>">
                            <!-- <input type="hidden" id="fechaMuerte" name="fechaMuerte" value="<?php //echo set_value("fechaMuerte",$fechaMuerte)?>"> -->
                                </td>
                                <td colspan="5">&nbsp;</td>
                        </tr>                                    
            </table>
        </div>             
</div>
            
<!--
                            <?php //foreach($comite as $resultado):
                                        //if ($accion == "Agregar") {
                                             //if ($select_comite == $resultado->cpk_cedula){
                                        ?>
                                            <option value="<?php //echo $resultado->cpk_cedula?>" selected><?php //echo $resultado->c_nombre." ".$resultado->c_apellido;?></option>
                                        <?php //}else{ ?>
                                            <option value="<?php //echo $resultado->cpk_cedula?>"><?php //echo $resultado->c_nombre." ".$resultado->c_apellido;?></option>
                                        <?php //}}
                                        //if ($accion != "Agregar") { ?>
                                            <option value="<?php //echo $resultado->cfkn_cedula?>" selected><?php //echo $resultado->TTrabajador->c_nombre." ".$resultado->TTrabajador->c_apellido;?></option>
                                        <?php //}?>
                             <?php //endforeach;?>
-->            
  
<div id="acciones">
        <table border="0px" style="width: 100%">
            <tr>
                <td style="width: 170px">
                <b>Actividad</b>
                </td>
                <td style="width: 210px">
                <b>Responsables</b>
                </td>
                <td style="width: 80px">
                <b>Fecha Cumplimiento</b>
                </td>
                <td style="width: 80px">
                <b>Fecha Reprog.</b>
                </td>
                <td style="width: 70px">
                <b>Estatus</b>
                </td>
            </tr>
        </table>

        <input type="hidden" name="val_accion" id="val_accion" value="">
        <?php echo form_error('val_accion'); ?>
        
        <?php if ($select_accion_seg != ""){ 
            $i=1;
            foreach ($select_accion_seg as $item){                            
        ?>                        
                <table id='accion_seg<?php echo $i; ?>' name='accion_seg<?php echo $i; ?>'  border='0px' style='width: 100%;'>
                    <tr>
                        <td colspan='5'>
                            <b>Accion<?php echo $i; ?>:</b>
                        </td>
                    </tr>
                    <tr>
                        <td style='vertical-align: top; width: 150px'>
                            <textarea style='width: 150px; height: 50px' name='actividad<?php echo $i; ?>' id='actividad<?php echo $i; ?>'><?php echo $item->c_actividad?></textarea>
                        </td>
                        <td style='vertical-align: top'>
                <!--llenando el select de los responsables de las acciones-->
                            <select name='responsable<?php echo $i; ?>[]" + "' id='responsable<?php echo $i; ?>'multiple='multiple' style='width:100%px' title='Seleccione Responsables:'>
                            <?php
                               $responsable_seleccionado=Doctrine_Query::create()
                                    ->from("TResponsableAccion ra")
                                    ->where("ra.cfkn_accion=?",$item->cpk_accion) 
                                    ->execute();                               
                            ?>                                                
                            <?php foreach($responsable as $resultado): ?>
                                <?php $selected = false; ?>
                                <?php foreach($responsable_seleccionado as $resultado1): ?>
                                    <?php if ($resultado1->cfkn_cedula == $resultado->cpk_cedula){ ?>
                                        <option value="<?php echo $resultado1->cfkn_cedula?>" selected><?php echo $resultado1->TAntecedenteLaborale->TTrabajador->c_apellido." ".$resultado1->TAntecedenteLaborale->TTrabajador->c_nombre;?></option>
                                        <?php $selected = true; ?>
                                    <?php } ?>
                                 <?php endforeach;?>                                    
                                <?php if ((!$selected) && ($accion == "Agregar")){ ?>
                                    <option value="<?php echo $resultado->cpk_cedula?>" <?php echo set_select("responsable",$resultado->cpk_cedula,$resultado->cpk_cedula==$responsable)?>><?php echo $resultado->c_apellido." ".$resultado->c_nombre;?></option>                                                                            
                                <?php } ?>
                             <?php endforeach;?>                                    
                             <!--se vuelve a recorrer el listado de responsables seleccionado en caso de trabajadores asociados al accidente pero que ya no laboran para la empresa -->
                             <?php foreach($responsable_seleccionado as $resultado1): ?>
                                <?php if ($resultado1->TAntecedenteLaborale->TTrabajador->c_estado == "R"){ ?>
                                    <option value="<?php echo $resultado1->cfkn_cedula?>" selected><?php echo $resultado1->TAntecedenteLaborale->TTrabajador->c_apellido." ".$resultado1->TAntecedenteLaborale->TTrabajador->c_nombre;?></option>
                                <?php } ?>
                             <?php endforeach;?>                                                   
                            </select>
                </td>
                <td style='vertical-align: top; width: 65px'>
                    <input style='width: 65px' type='text' name='fecha_cump_acc<?php echo $i; ?>' id='fecha_cump_acc<?php echo $i; ?>' readonly='readonly' value='<?php echo date('d-m-Y', strtotime($item->c_fecha_cumplimiento))?>'>
                </td>
                <td style='vertical-align: top; width: 65px'>
                    <?php if ($item->c_fecha_reprog != null) { ?>
                        <input style='width: 65px' type='text' name='fecha_rep_acc<?php echo $i; ?>' id='fecha_rep_acc<?php echo $i; ?>' readonly='readonly' value='<?php echo date('d-m-Y', strtotime($item->c_fecha_reprog))?>'>
                    <?php }else{ ?>
                        <input style='width: 65px' type='text' name='fecha_rep_acc<?php echo $i; ?>' id='fecha_rep_acc<?php echo $i; ?>' readonly='readonly' value=''>
                    <?php } ?>
                </td>
                <td style='vertical-align: top; width: 75px'>
                <!--<input style='width: 55px' type='text' id='estatus_acc<?php //echo $i; ?>' name='estatus_acc<?php echo $i; ?>' value='<?php //echo $item->c_estatus?>'>* -->
                    <span class="select-box">   
                        <select style='width: 75px' name='estatus_acc<?php echo $i; ?>' id='estatus_acc<?php echo $i; ?>'>
                            <option value=""><?php echo $this->lang->line('seleccionar'); ?></option>
                            <?php if ($item->c_estatus == 0){ ?>
                                <option value="0" selected><?php echo "ABIERTO"?></option>
                                <option value="1"><?php echo "CERRADO"?></option>
                            <?php }else{ ?>
                                <option value="0"><?php echo "ABIERTO"?></option>
                                <option value="1" selected><?php echo "CERRADO"?></option>
                            <?php } ?>
                        </select>                                                                           
                    </span>                   
                </td>
                </tr>
                    <tr>
                        <td colspan='5' style="text-align: right">
                            <?php if ($accion != "Ver"){ ?>
                                <a href="javascript:void(0)" class="menos_acciones" id="menos_acciones<?php echo $i; ?>" name="<?php echo $i; ?>">Eliminar</a>
                            <?php } ?>
                        </td>
                    </tr>
                </table>    
        <?php $i++;}} ?>    
                
        <table id="fila_cont_acciones" border="0px" style="width: 95%;">
            <tr>
                <td>&nbsp;</td>
            </tr>
        </table>   
        <?php if ($accion == "Agregar"){ ?>    
            <table style="width: 100%;" border="0px">
                <tr>
                    <td id="mas_menos_acciones" style="width: 15%; text-align: left">
                        <a href="#" class="mas_acciones" id="mas_acciones"><?php echo img(array("src"=>'imagenes/adm_agregar1.png',"border"=>'0',"title"=>'Agregar Accion'))?>Agregar</a> 
                    <!--&nbsp;
                        <a href="#" class="menos_acciones" id="menos_acciones"><?php echo img(array("src"=>'imagenes/adm_eliminar1.png',"border"=>'0',"title"=>'Eliminar Accion'))?></a> 
                    -->
                    </td>
                </tr>
            </table>  
        <?php } ?>
</div>            
           
<div id="seguimiento">
        <table border="0px" style="width: 100%">
            <tr>
                <td style="width: 20%">
                <b>Fecha Cumplimiento</b>
                </td>
                <td style="width: 80%">
                <b>Seguimiento</b>
                </td>
            </tr>
        </table>
        
        <?php if ($select_seguimiento != ""){ 
            $i=1;
            foreach ($select_seguimiento as $item){                            
        ?>                        
                <table id='seg<?php echo $i; ?>' name='seg<?php echo $i; ?>'  border='0px' style='width: 98%;'>
                <tr>
                    <td style='vertical-align: top'>
                        <input style='width: 100px' type='text' name='fecha_ejec_seg<?php echo $i; ?>' id='fecha_ejec_seg<?php echo $i; ?>' readonly='readonly' value='<?php echo date('d-m-Y', strtotime($item->c_fecha_ejecucion_seg))?>'>
                    </td>
                    <td style='vertical-align: top'>
                        <textarea style='width: 480px; height: 50px' name='desc_seg<?php echo $i; ?>' id='desc_seg<?php echo $i; ?>'><?php echo $item->c_descripcion_seg?></textarea>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style='vertical-align: top; text-align: right'>
                        <?php if ($accion == "Agregar"){ ?>
                            <a href="javascript:void(0)" class="menos_seguimientos" id="menos_seguimientos<?php echo $i; ?>" name="<?php echo $i; ?>">Eliminar</a>
                        <?php } ?>
                    </td>
                </tr>
                </table>
        <?php $i++;}} ?>    
                
        <table id="fila_cont_seguimiento" border="0px" style="width: 95%;">
            <tr>
                <td>&nbsp;</td>
            </tr>
        </table>   
        <?php if ($accion == "Agregar"){ ?>    
            <table style="width: 100%;" border="0px">
                <tr>
                    <td id="mas_menos_seguimiento" style="width: 15%; text-align: left">
                        <a href="#" class="mas_seguimientos" id="mas_seguimientos"><?php echo img(array("src"=>'imagenes/adm_agregar1.png',"border"=>'0',"title"=>'Agregar Seguimiento'))?>Agregar</a> 
                    <!--&nbsp;
                        <a href="#" class="menos_acciones" id="menos_acciones"><?php echo img(array("src"=>'imagenes/adm_eliminar1.png',"border"=>'0',"title"=>'Eliminar Seguimiento'))?></a> 
                    -->
                    </td>
                </tr>
            </table>  
        <?php } ?>
</div>            


<div id="tiempo_perdido">
<h3><?php //echo "Tiempo Perdido"?></h3>
        <table style="border:0px">
                <tr>
                    <td><label style="width: 120px"><?php echo "Dias Perdidos";?></label></td>
                    <td><input type="text" id="dias_perdidos" name="dias_perdidos" value="<?php echo set_value("dias_perdidos",$dias_perdidos)?>"><?php echo form_error('dias_perdidos'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label style="width: 120px"><?php echo "Dias Cargados";?></label></td>
                    <td><input type="text" id="dias_cargados" name="dias_cargados" value="<?php echo set_value("dias_cargados",$dias_cargados)?>"><?php echo form_error('dias_cargados'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
        </table>
</div>
            
       

<div id="costos_accidente">
<h3><?php //echo "Costos x Accidente"?></h3>                
        <table style="border:0px">
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>Nota: Los costos solo puede contener numeros y dos decimales, separados de un punto (0000.00) .</td>
                </tr>
        </table>
        <table style="border:0px">
                <tr>
                    <td><label style="width: 120px"><?php echo "Directos x Ausencia";?></label></td>
                    <td><input type="text" id="directos" name="directos" class="costo" value="<?php echo set_value("directos",$directos)?>"><?php echo form_error('directos'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label style="width: 120px"><?php echo "Indirectos x Ausencia";?></label></td>
                    <td><input type="text" id="indirectos" name="indirectos" class="costo" value="<?php echo set_value("indirectos",$indirectos)?>"><?php echo form_error('indirectos'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label style="width: 120px"><?php echo "Costos x Dias Cargados";?></label></td>
                    <td><input type="text" id="costos_gastos_medicos" name="costos_gastos_medicos" class="costo" value="<?php echo set_value("costos_gastos_medicos",$costos_gastos_medicos)?>"><?php echo form_error('costos_gastos_medicos'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label style="width: 120px"><?php echo "Ambiente";?></label></td>
                    <td><input type="text" id="ambiente" name="ambiente" class="costo" value="<?php echo set_value("ambiente",$ambiente)?>"><?php echo form_error('ambiente'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label style="width: 120px"><?php echo "Maquinarias, Equipos e Infraestructura";?></label></td>
                    <td><input type="text" id="maquinaria" name="maquinaria" class="costo" value="<?php echo set_value("maquinaria",$maquinaria)?>"><?php echo form_error('maquinaria'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><label style="width: 120px; font-weight: bold"><?php echo "Costo Total:";?></label></td>
                    <td><input type="text" id="costo_total" name="costo_total" value=""><?php echo form_error('costo_total'); ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>                
                <!--<tr>
                    <td><label style="width: 120px"><?php //echo "Total Costos";?></label></td>
                    <td><input type="text" id="total_costo" name="total_costo" value="<?php //echo set_value("total_costo",$total_costo)?>"></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>-->
        </table>
</div>

            <br>
            <table align="center" style="border:0px; width:100%">
                <tr>            
                   <!-- <td align="center"><?php //echo form_submit('submit', "ENTRAR"); ?></td>-->
                    <td align="right">
                        &nbsp;&nbsp;
                        <div id="ir_agregar_acc">
                            <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('aceptar');?></a>
                            <!-- <a href="javascript:formulario.submit()"> <?php //echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0')).$this->lang->line('aceptar');?></a> -->
                            <input type="hidden" name="url" id="url" value="<?php echo site_url("accidente/registro_accidente");?>">
                        </div>
                        <div id="ir_modificar_lista">
                            <a href="javascript: void(0)" onClick="ir_agregar()"> <?php echo img(array("src"=>'imagenes/admin/accept.png',"border"=>'0'))?>&nbsp;<?php echo $this->lang->line('modificar');?></a>
                            <!-- <a href="javascript:formulario.submit()"> <?php //echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0')).$this->lang->line('modificar');?></a> -->
                            <input type="hidden" name="url" id="url" value="<?php echo site_url("accidente/registro_accidente");?>">
                        </div>
                        <!--
                        <div id="ir_modificar_ver">
                            <a href="javascript: void(0)" onClick="activar_objetos()"> <?php //echo img(array("src"=>'imagenes/admin/edit.png',"border"=>'0'))?>&nbsp;<?php //echo $this->lang->line('modificar');?></a>
                            <input type="hidden" name="url" id="url" value="<?php //echo site_url("accidente/registro_accidente");?>">
                        </div>
                        -->
                    </td>
                </tr>        
            </table>
                <input type="hidden" name="id" id="id" value="<?php echo $id?>">         
                <input type="hidden" name="mostrar_inf_evento" id="mostrar_inf_evento" value="<?php echo site_url("accidente/agregar/0");?>">
                <!--<input type="hidden" name="url" id="url" value="<?php //echo $url?>">               
                <input type="hidden" name="submenu" id="submenu" value="<?php //echo $submenu?>"> -->           
                <input type="hidden" name="accion" id="accion" value="<?php echo $accion?>">
            
                <!-- inputs hidden para llenar el select con javascript -->
                <input type="hidden" name="total_acciones" id="total_acciones" value="<?php echo $total_acciones;?>">
                <input type="hidden" name="nro_array_resp_accion" id="nro_array_resp_accion" value="<?php echo $nro_array_resp_accion;?>">
                <input type="hidden" name="array_cedula_resp" id="array_cedula_resp" value="<?php echo $array_cedula_resp;?>">
                <input type="hidden" name="array_nombre_resp" id="array_nombre_resp" value="<?php echo $array_nombre_resp;?>">
                <input type="hidden" name="array_apellido_resp" id="array_apellido_resp" value="<?php echo $array_apellido_resp;?>">
                <input type="hidden" name="nro_array_resp_accion_sel" id="nro_array_resp_accion_sel" value="<?php echo $nro_array_resp_accion_sel;?>">
                <input type="hidden" name="array_cedula_resp_sel" id="array_cedula_resp_sel" value="<?php echo $array_cedula_resp_sel;?>">
                <input type="hidden" name="array_nombre_resp_sel" id="array_nombre_resp_sel" value="<?php echo $array_nombre_resp_sel;?>">
                <input type="hidden" name="array_apellido_resp_sel" id="array_apellido_resp_sel" value="<?php echo $array_apellido_resp_sel;?>">
                <input type="hidden" name="array_estado_resp_sel" id="array_estado_resp_sel" value="<?php echo $array_estado_resp_sel;?>">
            
                <input type="hidden" name="total_seguimientos" id="total_seguimientos" value="<?php echo $total_seguimientos;?>">
                
            </form>
<br>
<?php echo anchor("accidente/listar/".$start, "<< ".$this->lang->line("volver")) ?>
<?php //echo anchor("accidente/", "<< ".$this->lang->line("volver")) ?>        
