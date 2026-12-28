<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Description of fecha_helper
 *
 * @author jose
 */

function session_misServicios($usuario,$pais) {

            $CI = get_instance();

            //verificando en la tabla de ordenes
            /*$ordenO=Doctrine_Query::create()
            ->from("TDetalleOrden d")
            ->innerJoin("d.TServicio s")
            ->innerJoin("d.TOrdenServicio os")
            ->Where("s.TTipoServicio.cpk_tipo_servicio=?",1)
            ->addWhere("s.cfkn_pais=?",$pais->cpk_pais)
            ->addWhere("os.cfkn_pais=?",$pais->cpk_pais)
            ->addWhere("os.TTipoOrden.cpk_tipo_orden=?",1)
            ->addWhere("os.TUsuario.c_usuario=?",$usuario->c_usuario);*/
            //->addWhere("d.c_consumido=?",0);
            //$ordenO=$ordenO->execute();
            //-----
            //print_r($ordenO);
            //echo $ordenO->cpk_detalle_orden;
            //echo "contador".$ordenO->count();
            /*$tamano = $ordenO->count();
            if ($tamano > 0){
            	//echo "si tiene correo";
                $CI->session->set_userdata('menucorreo',1);
            }else{
                $CI->session->set_userdata('menucorreo',0);
            }*/
            
            $CI->session->set_userdata('menucorreo',1);

            $orden1=Doctrine_Query::create()
            ->from("TDetalleOrden d")
            ->innerJoin("d.TServicio s")
            ->innerJoin("d.TOrdenServicio os")
            ->Where("s.TTipoServicio.cpk_tipo_servicio=?",2)
            ->addWhere("s.TPais.cpk_pais=?",$pais->cpk_pais)
            ->addWhere("os.TPais.cpk_pais=?",$pais->cpk_pais)
            ->addWhere("os.TTipoOrden.cpk_tipo_orden=?",1)
            ->addWhere("os.TUsuario.c_usuario=?",$usuario->c_usuario)
            //->addWhere("d.c_consumido=?",0)
            ->execute();

            //print_r($orden1);

            $tamano = $orden1->count();
            if ($tamano > 0){
                $CI->session->set_userdata('menurevocacion',1);
            }else{
                $CI->session->set_userdata('menurevocacion',0);
            }

            if ($usuario->c_clave){
                $CI->session->set_userdata('menudatos',1);
            }else{
                $CI->session->set_userdata('menudatos',0);
            }

            if (!$usuario->c_clave){
                $q = Doctrine_Query :: create()
                           ->from("TCorreo c")
                           ->where("c.TTipoCorreo.cpk_tipo_correo=1") //1=Correo
                           ->addWhere("c.c_destinatario=?", $usuario->c_usuario)
                           ->orderBy("c.t_fecha_correo desc")
                           ->execute();

                if($q->count() > 0){
                    $CI->session->set_userdata('menucorreo',1);
                }
            }
}


?>
