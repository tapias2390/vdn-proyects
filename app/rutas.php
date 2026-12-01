<?php
/*
 * Rutas del panel: api.php?accion=<nombre>.
 * 'post' => true obliga a usar POST (si no, responde 405).
 * 'cabecera' => false: no exige X-Vitrina (archivos pedidos por <video>/<img>/<a>);
 * igual exige sesión y que la petición venga del mismo sitio.
 */
function vt_ruta($controlador, $metodo, $post, $cabecera = true)
{
    return ['controlador' => $controlador, 'metodo' => $metodo, 'post' => $post, 'cabecera' => $cabecera];
}

return [
    // Sesión y accesos
    'estado' => vt_ruta('SesionController', 'estado', false),
    'entrar' => vt_ruta('SesionController', 'entrar', true),
    'salir' => vt_ruta('SesionController', 'salir', true),
    'cambiarClave' => vt_ruta('SesionController', 'cambiarClave', true),
    'restablecerClave' => vt_ruta('SesionController', 'restablecerClave', true),

    // Tablero
    'datos' => vt_ruta('DatosController', 'datos', false),

    // Proyectos
    'detalle' => vt_ruta('ProyectoController', 'detalle', false),
    'crearProyecto' => vt_ruta('ProyectoController', 'crear', true),
    'actualizarProyecto' => vt_ruta('ProyectoController', 'actualizar', true),
    'borrarProyecto' => vt_ruta('ProyectoController', 'borrar', true),

    // Versiones y archivos
    'version' => vt_ruta('VersionController', 'ver', false),
    'crearVersion' => vt_ruta('VersionController', 'crear', true),
    'archivo' => vt_ruta('ArchivoController', 'descargar', false),
    'archivosExistentes' => vt_ruta('ArchivoController', 'existentes', true),
    'subirParte' => vt_ruta('ArchivoController', 'subirParte', true),

    // Notas
    'crearNota' => vt_ruta('NotaController', 'crear', true),
    'resolverNota' => vt_ruta('NotaController', 'resolver', true),
    'borrarNota' => vt_ruta('NotaController', 'borrar', true),

    // Tareas de los proyectos
    'tareaGuardar' => vt_ruta('TareaController', 'guardar', true),
    'tareaBorrar' => vt_ruta('TareaController', 'borrar', true),

    // Horas y cronómetro
    'crearTiempo' => vt_ruta('TiempoController', 'crear', true),
    'borrarTiempo' => vt_ruta('TiempoController', 'borrar', true),
    'iniciarCrono' => vt_ruta('TiempoController', 'iniciarCrono', true),
    'detenerCrono' => vt_ruta('TiempoController', 'detenerCrono', true),

    // Versiones: volver a una anterior y registrar descargas
    'restaurarVersion' => vt_ruta('VersionController', 'restaurar', true),
    'registrarDescarga' => vt_ruta('VersionController', 'registrarDescarga', true),

    // CRM: clientes, historial, seguimientos, oportunidades y plantillas
    'crmGuardar' => vt_ruta('CrmController', 'guardar', true),
    'crmBorrar' => vt_ruta('CrmController', 'borrar', true),
    'crmCliente' => vt_ruta('CrmController', 'cliente', false),

    // Mensajes con el cliente (lado del equipo)
    'mensajes' => vt_ruta('MensajeController', 'listar', false),
    'enviarMensaje' => vt_ruta('MensajeController', 'enviar', true),
    'marcarLeidos' => vt_ruta('MensajeController', 'marcarLeidos', true),

    // Portal del cliente (lado del equipo)
    'portalCrearEnlace' => vt_ruta('PortalEquipoController', 'crearEnlace', true),
    'portalRevocar' => vt_ruta('PortalEquipoController', 'revocar', true),
    'portalInvitar' => vt_ruta('PortalEquipoController', 'invitar', true),
    'enviarCorreo' => vt_ruta('PortalEquipoController', 'enviarCorreo', true),

    // Correo de los avisos
    'correoAjustes' => vt_ruta('CorreoController', 'ajustes', false),
    'correoGuardar' => vt_ruta('CorreoController', 'guardar', true),
    'correoProbar' => vt_ruta('CorreoController', 'probar', true),
    'miCorreo' => vt_ruta('CorreoController', 'miCorreo', true),

    // Portal del cliente (lado del cliente)
    'portalEntrar' => vt_ruta('PortalController', 'entrar', true),
    'portalDatos' => vt_ruta('PortalController', 'datos', false),
    'portalMensajes' => vt_ruta('PortalController', 'mensajes', false),
    'portalEnviar' => vt_ruta('PortalController', 'enviar', true),
    'portalLeidos' => vt_ruta('PortalController', 'leidos', true),
    'portalSalir' => vt_ruta('PortalController', 'salir', true),

    // Contenido de redes: calendario del mes y archivos de datos/contenido/<AAAA-MM>/
    'contenido' => vt_ruta('ContenidoController', 'listar', false),
    'contenidoSincronizar' => vt_ruta('ContenidoController', 'sincronizar', true),
    'contenidoActualizar' => vt_ruta('ContenidoController', 'actualizar', true),
    'contenidoCrear' => vt_ruta('ContenidoController', 'crear', true),
    'contenidoBorrar' => vt_ruta('ContenidoController', 'borrar', true),
    'contenidoArchivo' => vt_ruta('ContenidoController', 'archivo', false, false),

    // Base de datos de negocios: importar Excel, campañas por WhatsApp o correo y prospectos
    'negocios' => vt_ruta('NegocioController', 'listar', false),
    'negociosImportar' => vt_ruta('NegocioController', 'importar', true),
    'negocioGuardar' => vt_ruta('NegocioController', 'guardar', true),
    'negociosEstado' => vt_ruta('NegocioController', 'estado', true),
    'negociosBorrar' => vt_ruta('NegocioController', 'borrar', true),
    'importacionBorrar' => vt_ruta('NegocioController', 'borrarImportacion', true),
    'campanaCrear' => vt_ruta('NegocioController', 'crearCampana', true),
    'campanaEnviar' => vt_ruta('NegocioController', 'enviarCampana', true),
    'campanaMarcar' => vt_ruta('NegocioController', 'marcarCampana', true),
    'campanaBorrar' => vt_ruta('NegocioController', 'borrarCampana', true),
    'envioMarcar' => vt_ruta('NegocioController', 'marcarEnvio', true),
    'negocioRespuesta' => vt_ruta('NegocioController', 'respuesta', true),
    'negocioACliente' => vt_ruta('NegocioController', 'aCliente', true),
];
