<script type="text/javascript">
     
    function ir_menu(url){        
          //alert (url);  
	document.location=url.replace("@","_");

    }
    
</script>     
     
    <ul id="menu">
        <?php $nh=0; ?>
        <?php foreach($listado as $item) {
            $hijos=$item->hijos()->count();
        ?>
        <li class='<?php if($hijos){echo "hijos";}?>'>
            <?php
        	if($item->exists()){
                    //esta entrando aqui siempre
                    $url=$item->c_nombre_funcion;
        	}/*else{
                    $url=$item->c_nombre_funcion;
        	}
                echo $url;*/
                $class="";
                if($hijos){
                    //$url=" ".$url;
                    $class="con_hijos_".$nh;
                }
                $nh++;
                
                //if($class == ""){$sh=0;}else{$sh=$class;}
                echo anchor($item->c_url_funcion, $url,array("class"=>$class));
                ?>
                <!-- <a class="<?php echo $class;?>" href="javascript: void(0)" onClick="ir_menu('<?php //echo site_url('menu/selecciona_menu'.'/'.$sh."/".$item->c_url_funcion); ?>')"><?php //echo $url;?></a>                            -->
                <?php
                if($hijos) {
                    //$submenu=unserialize($this->session->userdata('menu'));
                    $submenu="";
                    //echo $submenu;
                    if (($submenu != "") & ($submenu ==$class)){ /* para dejar abierto el menu en la pagina actual*/
                        echo "<ul style='display: block'>";
                    }else{
                        echo "<ul>";
                    }
                    $item_hijos=$item->hijos();
                    foreach($item_hijos as $hijo) {?>
                        <li>
                            <?php echo anchor($hijo->c_url_funcion,$hijo->c_nombre_funcion)?>
<!--                            <a href="javascript: void(0)" onClick="ir_menu('<?php //echo site_url('menu/selecciona_menu'.'/'.$class."/".$hijo->c_url_funcion); ?>')"><?php //echo $hijo->c_nombre_funcion;?></a>                            -->
                        </li>
                    <?php }
                    echo "</ul>";
                }?>
            </li>
        <?php }?>
    </ul>  
    <input type="hidden" name="submenu" id="submenu" value="<?php echo $submenu?>">            
