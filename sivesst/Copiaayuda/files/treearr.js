var TITEMS = [ 
 ["www.notifica.net", null, "1",
  ["Portal", null, "1",
   ["Inicio", "source/inicio.html", "11"],
   ["La Empresa", "source/empresa.html", "11"],
   ["Información de Servicios", "source/informacion-de-servicios.html", "11"],
   ["Noticias", "source/noticias.html", "11"],
   ["Formas de Pago", "source/formas-de-pago.html", "11"],
   ["Preguntas Frecuentes", "source/preguntas-frecuentes.html", "11"],
   ["Testimonios", "source/testimonios.html", "11"],
   ["Condiciones de Uso", "source/condiciones-de-uso.html", "11"],
   ["Información de Contácto", "source/informacion-de-contacto.html", "11"],
   ["Soporte", "source/soporte.html", "11"],
   ["Soporte (Chat)", "source/soporte-chat.html", "11"],
   ["Publicidad", "source/publicidad.html", "11"],
   ["Documentos y Clausulas", "source/documentos.html", "11"],
   ["Revocaciones", "source/revocaciones.html", "11"]
  ],
  ["Accesar a Notifica", null, "1",
   ["Iniciar Sesion", "source/sesion.html", "11"],
   ["¿Olvido su Contraseña?", "source/olvido-su-contrasena.html", "11"],
   ["Seleccionar Pais", "source/pais.html", "11"],
   ["Comprar un Servicio", "source/comprar.html", "11"],
   ["Registrarse", "source/registrarse.html", "11"]
  ],
  ["Mi Cuenta", null, "1",
   ["Mis Datos", null, "1",
    ["Datos de Perfil", "source/ver-datos-del-perfil.html", "11"],
    ["Modificar Contraseña", "source/cambiar-contrasena.html", "11"],
    ["Modificar Datos Personales", "source/cambiar-datos-personales.html", "11"],
    ["Ordenes de Usuario", "source/ver-las-ordenes-del-usuario.html", "11"]
   ],
   ["Servicio de Notificaciones", null, "1",
    ["Mis Notificaciones", null, "1",
     ["Notificaciones Recibidas", "source/bandeja-de-entrada.html", "11"],
     ["Notificaciones Enviadas", "source/correos-enviados.html", "11"],
     ["Ver Detalle de la Notificacion", "source/ver-detalle-de-la-notificacion.html", "11"],
     ["Reenviar Notificación", "source/reenviar-notificacion.html", "11"],
     ["Eliminar Notificacion", "source/eliminar-notificacion.html", "11"],
     ["Solicitar Comprobante de Envio", "source/solicitar-comprobante-de-envio.html", "11"],
     ["Acceso a Destinatarios", "source/acceso-a-destinatarios.html", "11"]
    ],
    ["Enviar una notificacion", null, "1",
     ["Nueva Notificacion", "source/nueva-notificacion.html", "11"],
     ["Pago por Excesos", "source/pago-por-excesos.html", "11"],
     ["Recibir Comprobante de Envio", "source/recibir-comprobante-de-envio.html", "11"],
     ["Recibir Acuse de Recibo", "source/recibir-acuse-de-recibo.html", "11"],
     ["Recibir Comprobante de Entrega", "source/recibir-comprobante-de-entrega.html", "11"]
    ],
    ["Administar Contactos", null, "1",
     ["Listado de contactos", "source/ver-el-listado-de-contactos.html", "11"],
     ["Agregar Contacto", "source/agregar-contacto.html", "11"],
     ["Modificar Contacto", "source/modificar-contacto.html", "11"],
     ["Eliminar Contacto", "source/eliminar-contacto.html", "11"],
     ["Listado de Grupos de Contactos", "source/agrupar-contactos.html", "11"],
     ["Agregar Grupos de Contacto", "source/agregar-grupos-de-contacto.html", "11"],
     ["Modificar Grupos de Contacto", "source/modificar-grupos-de-contacto.html", "11"],
     ["Eliminar grupos de Contacto", "source/eliminar-grupos-de-contacto.html", "11"]
    ]
   ],
   ["Servicio de Revocaciones", null, "1",
    ["Publicación de Revocacion de Poderes", "source/revocaciones-publicadas.html", "11"],
    ["Ver Detalle de la Revocacion", "source/ver-detalle-de-una-revocacion.html", "11"],
    ["Publicar una Revocación", "source/ingresar-un-revocacion.html", "11"],
    ["Ver Todas la Revocaciones Publicadas", "source/ver-todas-la-revocaciones-registradas.html", "11"],
    ["Solicitar Comprobante de Envio de Revocaciones", "source/solicitar-comprobante-de-envio-de-revocaciones.html", "11"]
   ]
  ]
 ]
];


var FITEMS = arr_flatten(TITEMS);

function arr_flatten (x) {
   var y = []; if (x == null) return y;
   for (var i=0; i<x.length; i++) {
      if (typeof(x[i]) == "object") {
         var flat = arr_flatten(x[i]);
         for (var j=0; j<flat.length; j++)
             y[y.length]=flat[j];
      } else {
         if ((i%3==0))
          y[y.length]=x[i+1];
      }
   }
   return y;
}

