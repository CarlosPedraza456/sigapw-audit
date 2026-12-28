<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">    
<!--
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />    
-->
<title>Panel</title>
<link href="jqwidgets/styles/jqx.base.css" type="text/css" rel="stylesheet">
<script src="jquery-1.7.2.js" type="text/javascript"></script>
<script src="jquery-ui.js" type="text/javascript"></script>
<script src="jquery-1.7.2.min.js" type="text/javascript"></script>
<script src="jqwidgets/jqxcore.js" type="text/javascript"></script>
<script src="jqwidgets/jqxbuttons.js" type="text/javascript"></script>
<script src="jqwidgets/jqxsplitter.js" type="text/javascript"></script>

<script type="text/javascript">  
       $(document).ready(function () {
		$('#splitter').jqxSplitter({ width: '100%', height: '100%', panels: [{ size: '20%', max: 1000, min: 250 }, { size: '80%', max: 2000}] });
		//$('#splitter').jqxSplitter({ width: 615, height: 500, panels: [{ size: 150 }, { size: 475}] });          
       });
    function ir_agregar(id){
            if (id == "1"){
                    $('#num1').show();        
                    $('#num2').hide();  
                    $('#num3').hide();  
            }
            if (id == "2"){
                    $('#num1').hide();        
                    $('#num2').show();  
                    $('#num3').hide();  
            }
            if (id == "3"){
                    $('#num1').hide();        
                    $('#num2').hide();  
                    $('#num3').show();  
            }
    }  
</script>
</head>
<body>
    <div style="border: 1px;" id="splitter">
        <div>
            <a href="javascript: void(0)" onClick="ir_agregar('1')">Top of Page</a>
            <br>
            <a href="javascript: void(0)" onClick="ir_agregar('2')">Content Start</a>
            <br>
            <a href="javascript: void(0)" onClick="ir_agregar('3')">Footer</a>
        </div>
        <div>
            <div id="num1">uno</div>
            <div id="num2">dos</div>
            <div id="num3">tres</div>
        </div>
    </div>
<br>
xxxxxxxxxx

</body>

</html>

