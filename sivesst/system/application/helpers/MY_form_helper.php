<?php
    function set_select($field = '', $value = '', $default = FALSE)
    {
        $f=str_replace("[]","",$field);
        if(isset($_POST[$f])){
            if(!is_array($_POST[$f]) && $_POST[$f] == $value) {

                return ' selected="selected"';
            }
            if(is_array($_POST[$f]) && in_array($value,$_POST[$f])) {
                return ' selected="selected"';
            }
        }else{
            if($default){
                return ' selected="selected"';
            }
        }
        return "";
    }

    function set_checkbox($field = '', $value = '', $default = FALSE)
    {
        $f=$field;
        if((isset($_POST[$f]) && $_POST[$f] == $value)) {
                return ' checked';
        }else{
            if(count($_POST) && !isset($_POST[$f])){
                if($default){
                    return " checked";
                }else{
                    return " ";
                }
            }else if(!count($_POST) && $default){
                return ' checked';
            }
        }
        return "";
    }
    
    function set_radio($field = '', $value = '', $default = FALSE)
    {
        return set_checkbox($field,$value,$default);
    }
?>
