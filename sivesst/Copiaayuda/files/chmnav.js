/*************************************************************************
 chm2web Navigation Script 1.0 
 Copyright (c) 2002-2007 A!K Research Labs (http://www.aklabs.com)
 http://chm2web.aklabs.com - HTML Help Conversion Utility
**************************************************************************/

var NV = ["inicio.html","empresa.html","informacion-de-servicios.html","noticias.html","formas-de-pago.html","preguntas-frecuentes.html","testimonios.html","condiciones-de-uso.html","informacion-de-contacto.html","soporte.html","soporte-chat.html","publicidad.html","documentos.html","revocaciones.html","sesion.html","olvido-su-contrasena.html","pais.html","comprar.html","registrarse.html","ver-datos-del-perfil.html","cambiar-contrasena.html","cambiar-datos-personales.html","ver-las-ordenes-del-usuario.html","bandeja-de-entrada.html","correos-enviados.html","ver-detalle-de-la-notificacion.html","reenviar-notificacion.html","eliminar-notificacion.html","solicitar-comprobante-de-envio.html","acceso-a-destinatarios.html","nueva-notificacion.html","pago-por-excesos.html","recibir-comprobante-de-envio.html","recibir-acuse-de-recibo.html","recibir-comprobante-de-entrega.html","ver-el-listado-de-contactos.html","agregar-contacto.html","modificar-contacto.html","eliminar-contacto.html","agrupar-contactos.html","agregar-grupos-de-contacto.html","modificar-grupos-de-contacto.html","eliminar-grupos-de-contacto.html","revocaciones-publicadas.html","ver-detalle-de-una-revocacion.html","ingresar-un-revocacion.html","ver-todas-la-revocaciones-registradas.html","solicitar-comprobante-de-envio-de-revocaciones.html"];
var s = "source/";
function getNav(op) { var p=chmtop.c2wtopf.pageid;var n=s+p; var m=NV.length-1;for(i=0;i<=m;i++){if(NV[i]==p){if(op=="next"){if (i<m) {curpage=i+1;return s+NV[i+1];} else return n;}else{if(i>0) {curpage=i-1;return s+NV[i-1];} else return n;}}} return n;}
function syncTopic(){open('helpheaderc.html', 'header');open('helpcontents.html','toc');}
