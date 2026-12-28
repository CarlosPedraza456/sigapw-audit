/**
 *
 * Rich Text Editor
 * Author: Jose Carrero http://josercl.blogspot.com
 *
 * Publicado bajo licencia GPL
 *
 */
(function($){

    $.fn.richText=function(options){

        var defaults={
            "format": true,
            "align": true,
            "lists": true,
            "character": true,
            "undo-redo": true,
            "font": true,
            "extra-html": true
        };

        var opts=$.extend({},defaults,options);

        var bar2={
            "format":{
                "button0":{
                    "name":"negrita",
                    "help": "Negrita"
                },
                "button1":{
                    "name":"italica",
                    "help":"Italica"
                },
                "button2":{
                    "name":"subrayado",
                    "help": "Subrayado"
                }
            },
            "align":{
                "button0":{
                    "name":"align-izquierda",
                    "help":"Alinear a la Izquierda"
                },
                "button1":{
                    "name":"align-derecha",
                    "help":"Alinear a la Derecha"
                },
                "button2":{
                    "name":"align-centro",
                    "help":"Centrar texto"
                },
                "button3":{
                    "name":"align-justificado",
                    "help":"Alineacion Justificada"
                }
            },
            "lists":{
                "button0":{
                    "name":"ol-list",
                    "help":"Insertar Lista Numerada"
                },
                "button1":{
                    "name":"ul-list",
                    "help":"Insertar Lista"
                },
                "button2":{
                    "name":"indent",
                    "help":"Aumentar Sangria"
                },
                "button3":{
                    "name":"outdent",
                    "help": "Disminuir Sangria"
                }
            },
            "character":{
                "button0":{
                    "name":"superindice",
                    "help":"Superindice"
                },
                "button1":{
                    "name":"subindice",
                    "help":"Subindice"
                },
                "button2":{
                    "name":"tachado",
                    "help":"Tachado"
                },
                "button3":{
                    "name":"big",
                    "help":"Aumentar Tamaño"
                },
                "button4":{
                    "name":"small",
                    "help":"Disminuir Tamaño"
                }
            }
        };

        var bar1={
            "font":{
                "button0": {
                    "name":"no-format",
                    "help":"Eliminar Formato"
                },
                "select1": {
                    "name":"font-selector",
                    "titulo": "Fuente",
                    "opciones": [
                    "Arial",
                    "Arial Narrow",
                    "Book Antigua",
                    "Century Gothic",
                    "Garamond",
                    "Georgia",
                    "Impact",
                    "Lucida Console",
                    "Sans serif",
                    "Tahoma",
                    "Times New Roman",
                    "Verdana"
                    ]
                },
                "select2": {
                    "name": "size-selector",
                    "titulo": "Tamaño",
                    "opciones": [1,2,3,4,5,6,7]
                },
                "button1": {
                    "name":"color-selector",
                    "help":"Cambiar Color"
                },
                "button2": {
                    "name":"backcolor-selector",
                    "help":"Resaltar"
                }
            },
            "undo-redo":{
                "button0":{
                    "name":"undo",
                    "help":"Deshacer"
                },
                "button1":{
                    "name":"redo",
                    "help":"Rehacer"
                }
            },
            "extra-html":{
                "button0":{
                    "name":"insert-image",
                    "help":"Insertar Imagen"
                },
                "button1":{
                    "name":"make-link",
                    "help":"Insertar Hipervinculo"
                },
                "button2":{
                    "name":"make-table",
                    "help":"Insertar Tabla"
                },
                "button3":{
                    "name":"horizontal-rule",
                    "help":"Insertar Barra Horizontal"
                },
                "button4":{
                    "name":"html-button",
                    "help":"Ver codigo HTML"
                }
            }
        }

        var bars={
            0: bar1,
            1: bar2
        }

        var selectedText="";

        return this.each(function(){

            var obj=$(this);

            var id=$(this).attr("id");
            var ename_wrapper="wrapper"+id;
            var ename=id+"_editor";
            var editor_width=$(this).attr("clientWidth")+"px";
            var editor_height=$(this).attr("clientHeight")+"px";

            $(this).css("display","none");

            function setFocus(n){
                $("#"+n).attr("contentWindow").focus();
            }


            function doEdit(n,command,ui,param){
                var eldoc=$.fn.richText.getDocument(ename);
                eldoc.execCommand("styleWithCSS",false,false)
                try{
                    eldoc.execCommand(command,ui,param);
                }catch(e){
                    var theselection=eldoc.selection.createRange();
                    if(command=="increasefontsize"){
                        theselection.pasteHTML(theselection.htmlText.big());
                    }
                    if(command=="decreasefontsize"){
                        theselection.pasteHTML(theselection.htmlText.small());
                    }
                    if(command=="inserthtml"){
                        theselection.pasteHTML(param);
                    }
                    if(command=="hilitecolor"){
                        eldoc.execCommand("backcolor",ui,param);
                    }
                }
                setFocus(n);
            }

            function makeTable(filas,columnas){
                var code="<table border=\"1\">\n";
                for(i=0;i<filas;i++){
                    code+="\t<tr>\n";
                    for(j=0;j<columnas;j++){
                        code+="\t\t<td>&nbsp;<\/td>\n";
                    }
                    code+="\t<\/tr>\n";
                }
                code+="<\/table>\n";
                return code;
            }

            function selectText(){
                if(document.body.createTextRange){
                    var eldoc=$.fn.richText.getDocument(ename);
                    var range=eldoc.selection.createRange();
                    selectedText=range.text;
                }
            }

            /***** Creacion del codigo ********/
            var code="<div class=\"text-wrapper\" id=\""+ename_wrapper+"\">";
            code+="<div class=\"barras\" style=\"width: "+editor_width+"\">";

            $.each(bars,function(k,v){
                code+="<ul class=\"button_bar\" id=\"bar"+k+"_"+ename+"\">";
                $.each(v,function(k2,v2){
                    if(opts[k2]){
                        code+="<li class=\"toolbar\"><div class=\"handler\"></div>";
                        $.each(v2,function(k3,v3){
                            if($.fn.richText.startsWith(k3, "button")){
                                code+="<input type=\"button\" class=\"editor-button "+v3["name"]+"\" id=\""+v3["name"]+"_"+id+"\" title=\""+v3["help"]+"\">";
                            }else if($.fn.richText.startsWith(k3, "select")){
                                code+="<div class=\"custom-select\" id=\""+v3["name"]+"_"+id+"\">";
                                code+="<div class=\"combo-izq\"><\/div><input type=\"button\" id=\""+v3["name"]+"_"+id+"_button\" value=\""+v3["titulo"]+"\">";
                                code+="<ul id=\""+v3["name"]+"_"+id+"_ul\" class=\"opciones\">";
                                $.each(v3["opciones"],function(k4,v4){
                                    code+="<li><a href=\"#\" onclick=\"return false;\">"+v4+"<\/a><\/li>";
                                });
                                code+="</ul><\/div>\n";
                                
                            }
                        });
                        code+="<\/li>";
                    }
                })
                code+="<\/ul>";
            });
            code+="<\/div><\/div>";

            $(code).appendTo($(this).attr("parentNode"));
            /***** Fin Creacion del codigo ********/

            /******** Inicializacion de las acciones de los botones ***********/
            $("#negrita_"+id).click(function(){
                doEdit(ename,"bold",false,null);
            });

            $("#undo_"+id).click(function(){
                doEdit(ename,"undo",false,null);
            });
            $("#redo_"+id).click(function(){
                doEdit(ename,"redo",false,null);
            });
            $("#big_"+id).click(function(){
                doEdit(ename,"increasefontsize",false,null);
            });
            $("#small_"+id).click(function(){
                doEdit(ename,"decreasefontsize",false,null);
            });

            $("#italica_"+id).click(function(){
                doEdit(ename,"italic",false,null);
            });
            $("#subrayado_"+id).click(function(){
                doEdit(ename,"underline",false,null);
            });

            $("#subindice_"+id).click(function(){
                doEdit(ename,"subscript",false,null);
            });
            $("#superindice_"+id).click(function(){
                doEdit(ename,"superscript",false,null);
            });
            $("#tachado_"+id).click(function(){
                doEdit(ename,"strikethrough",false,null);
            });

            $("#insert-image_"+id).click(function(){
                var img=prompt('URL de la imagen','http://');
                if(img!=null && img!=undefined && img!=""){
                    doEdit(ename,'insertimage',false,img);
                }
            });
            $("#make-link_"+id).click(function(){
                var url=prompt('URL de destino','http://');
                if(url!=null && url!=undefined && url!=""){
                    doEdit(ename,'createlink',false,url);
                }
            });
            $("#make-table_"+id).click(function(){
                var rows=0;
                var cols=0;
                rows=prompt("Introduzca el numero de filas");
                if(rows!=null && rows.replace(" ","")!="" && !isNaN(rows)){
                    cols=prompt("Introduzca el numero de columnas");
                    if(cols!=null && cols.replace(" ","")!="" && !isNaN(cols)){
                        doEdit(ename,'inserthtml',false,makeTable(rows,cols));
                    }
                }
            });
            $("#horizontal-rule_"+id).click(function(){
                doEdit(ename,'inserthorizontalrule',false,null);
            });

            $("#align-izquierda_"+id).click(function(){
                doEdit(ename,'justifyleft',false,null);
            });
            $("#align-centro_"+id).click(function(){
                doEdit(ename,'justifycenter',false,null);
            });
            $("#align-derecha_"+id).click(function(){
                doEdit(ename,'justifyright',false,null);
            });
            $("#align-justificado_"+id).click(function(){
                doEdit(ename,'justifyfull',false,null);
            });

            $("#ol-list_"+id).click(function(){
                doEdit(ename,'insertorderedlist',false,null);
            });
            $("#ul-list_"+id).click(function(){
                doEdit(ename,'insertunorderedlist',false,null);
            });
            $("#indent_"+id).click(function(){
                doEdit(ename,'indent',false,null);
            });
            $("#outdent_"+id).click(function(){
                doEdit(ename,'outdent',false,null);
            });

            $("#no-format_"+id).click(function(){
                doEdit(ename,'removeformat',false,null);
            });

            $("#html-button_"+id).click(function(){
                var contenido=$.fn.richText.getContent(ename);
                $("#"+ename_wrapper).hide();
                $("#"+id).val(contenido).show();
                
                $("<p><input type='button' value='Ver Editor'><\/p>").click(function(){
                    $("#"+ename_wrapper).show();
                    $.fn.richText.getDocument(ename).body.innerHTML=$("#"+id).val();
                    $("#"+id).val(contenido).hide();
                    $(this).remove();
                }).appendTo($("#"+id).attr("parentNode"));
            });

            $("#backcolor-selector_"+id).val("A").css({
                backgroundColor: "white"
            }).ColorPicker({
                color: "000000",
                onBeforeShow: selectText,
                onChange: function(hsb,hex,rgb){
                    $("#backcolor-selector_"+id).css("backgroundColor", "#"+hex);
                },
                onSubmit: function(hsb, hex, rgb, el){
                    $(el).css("backgroundColor", "#"+hex);
                    
                    $(el).ColorPickerHide();
                    
                    var hexopuesto=$(el).ColorPickerRGBHEX({
                        r: 255-rgb.r,
                        g: 255-rgb.g,
                        b: 255-rgb.b
                    });
                    $("#backcolor-selector_"+id).css("color", "#"+hexopuesto);

                    if(document.body.createTextRange){
                        var eldoc=$.fn.richText.getDocument(ename);
                        var rng=eldoc.body.createTextRange();
                        rng.findText(selectedText,1,0);
                        rng.select();
                    }

                    doEdit(ename,'hilitecolor',false,"#"+hex);
                }
            });

            $("#color-selector_"+id).css({
                backgroundColor: "black"
            }).ColorPicker({
                color: "000000",
                onBeforeShow: selectText,
                onChange: function(hsb,hex,rgb){
                    $("#color-selector_"+id).css("backgroundColor", "#"+hex);
                },
                onSubmit: function(hsb, hex, rgb, el){
                    $(el).css("backgroundColor", "#"+hex);
                    $(el).ColorPickerHide();

                    if(document.body.createTextRange){
                        var eldoc=$.fn.richText.getDocument(ename);
                        var rng=eldoc.body.createTextRange();
                        rng.findText(selectedText,1,0);
                        rng.select();
                    }
                    doEdit(ename,'forecolor',false,"#"+hex);
                    
                }
            });

            $(".custom-select input").click(function(){
                var elselector=$(this).attr("id").replace("_button","_ul");
                $("#"+elselector).show();
            });
            
            $(".custom-select li").hover(function(){
                $(this).addClass("over");
            },function(){
                $(this).removeClass("over");
            });

            $("#font-selector_"+id+"_ul li a").click(function(){
                doEdit(ename,'fontname',false,$(this).html().toLowerCase());
                $("#font-selector_"+id+"_ul").toggle();
                $("#font-selector_"+id+"_button").val($(this).html()).css("fontFamily",$(this).html().toLowerCase());
            }).each(function(k,v){
                $(v).css("fontFamily",$(v).html());
            });

            $("#size-selector_"+id+"_ul li a").click(function(){
                doEdit(ename,'fontsize',false,$(this).html());
                $("#size-selector_"+id+"_ul").toggle();
                $("#size-selector_"+id+"_button").val($(this).html());
            }).each(function(k,v){
                $(v).html().fontsize(k+1);
            });

            /******** Fin Inicializacion de las acciones de los botones *******/


            /************* Creacion del editor ********************/
            $("<iframe id='"+ename+"' class='textEditor' style='width: "+editor_width+"; height: "+editor_height+"'><\/iframe>").appendTo("#"+ename_wrapper);
            var doc = $.fn.richText.getDocument(ename);
            textEditor=$("#"+ename);
            w3c = $(textEditor).attr("contentDocument") !== undefined ? true : false;
            doc.designMode = w3c ? "on" : "On";
            doc.open();
            codigo="<html><head><\/head><body>"+$(this).val()+"<\/body><\/html>";
            doc.write(codigo);
            doc.close();

            $("#"+ename).ready(function(){
                $($.fn.richText.getDocument(ename)).blur(function(){
                    $("#"+id).val($.fn.richText.getContent(ename));
                });
            });
        });

    };

    $.fn.richText.getContent=function(ename){
        return $.fn.richText.getDocument(ename).body.innerHTML;
    };

    $.fn.richText.getDocument=function(ename){
        return $($("#"+ename).attr("contentWindow")).attr("document");
    };

    $.fn.richText.startsWith=function(str1,str2){
        var n=str2.length;
        return str1.substring(0, n)==str2;
    };

    $.fn.RichTextContent=function(){
        return $.fn.richText.getContent($(this).attr("id")+"_editor");
    }
    
})(jQuery)