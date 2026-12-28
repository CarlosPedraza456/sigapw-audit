<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Description of fecha_helper
 *
 * @author jose
 */
function human_to_mysql($fecha_human) {
	$pedazos = explode("/", $fecha_human);
	return $pedazos[2] . "-" . $pedazos[0] . "-" . $pedazos[1] . " 00:00:00";
}

function fecha_timestamp($fecha_human, $final_timestamp = " 00:00:00") {
	$pedazos = explode("/", $fecha_human);
//        echo "posicicon 2: ".$pedazos[2];
//        print_r($pedazos);
	return $pedazos[2] . "-" . $pedazos[0] . "-" . $pedazos[1] . $final_timestamp;
}

function timestamp_fecha($timestamp_mysql) {
	if ($timestamp_mysql != "") {
		$pedazos = explode(" ", $timestamp_mysql);
		return fecha_mysql_to_human($pedazos[0]);
	} else {
		return "";
	}
}

function mysql_to_human($timestamp_mysql, $h24 = false) {
	$pedazos = explode(" ", $timestamp_mysql);
	return fecha_mysql_to_human($pedazos[0]) . " " . hora_mysql_to_human($pedazos[1], $h24);
}

function fecha_mysql_to_human($fecha_mysql) {
	$pedazos = explode("-", $fecha_mysql);
	return $pedazos[2] . "/" . $pedazos[1] . "/" . $pedazos[0];
}

function hora_mysql_to_human($hora_mysql, $h24 = false) {
	$pedazos = explode(":", $hora_mysql);
	$mod = " AM";
	$hora = $pedazos[0];
	$minutos = $pedazos[1];
	if (!$h24) {
		if ($hora > 12 || ($hora == 12 && $minutos > 0)) {
			$mod = " PM";
			$hora -= 12;
		}
	} else {
		$mod = "";
	}
	return $hora_completa = str_pad($hora, 2, "0", STR_PAD_LEFT) . ":" . str_pad($minutos, 2, "0", STR_PAD_LEFT) . $mod;
}

function timestamp_abreviado($timestamp){
	$pedazos=explode(" ",$timestamp);
	$fecha=$pedazos[0];
	$hora=$pedazos[1];
	$pedazos_fecha=explode("-",$fecha);
	return $pedazos_fecha[2]." ".mes_to_human($pedazos_fecha[1])." - ".hora_mysql_to_human($hora,false);
}

function mes_to_human($mes) {
	$CI=get_instance();
	return substr($CI->lang->line("mes_".(int)$mes),0,3);
}
?>
