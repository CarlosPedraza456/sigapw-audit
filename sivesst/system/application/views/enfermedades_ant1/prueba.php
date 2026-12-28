<!--
<script type="text/javascript">  
   $(document).ready(function(){   
        alert("prueba");  
        $("#splitter").jqxSplitter();               
   });    
</script>
</head>
<body>
    <div style="border: none;" id="splitter">
        <div>xxxx</div>
        <div>xxxx</div>
    </div>
</body>
-->

<script type="text/javascript">
       $(document).ready(function () {
                     
            $("#mySelectBox").toChecklist();
            
            /*alert($('#mySelectBox').isChecklist());*/
        });
       
</script>
<style type="text/css">
    #mySelectBox { 
        width: 100%; 
        height: 100%; 
    }    
</style>

<br>
<select id="mySelectBox" multiple="multiple">
	<option>Value 1</option>
	<option>Value 2</option>
	<option>Value 3</option>
</select>          
                