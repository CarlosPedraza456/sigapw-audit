
/* Simple AJAX TREE MENU*/
/* Menu modificado */


$(document).ready(function(){
    
                    
                /*     
    $(".admin ul li").find("ul").show();
    /*$(".admin ul li ul li").find("a").css('background-color','#CACACA');                            
                     */  

           
          /*
    $(".admin ul li:has(ul)>a").click(function(){
        $(this).parent().find("ul").toggle();
	$(this).toggleClass("con_hijos");
	$(this).toggleClass("contraer");
	return false;
    });
    */
  
   
	$('#menu li a').click(function(event){
		var elem = $(this).next();
		if(elem.is('ul')){
			event.preventDefault();
			$('#menu ul:visible').not(elem).slideUp();
			elem.slideToggle();
		}
	});


});
