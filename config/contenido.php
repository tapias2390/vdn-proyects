<?php
/*
 * Sección Contenido: todo lo que el panel necesita saber de las redes sale de aquí.
 * Ni el PHP ni el JavaScript repiten estos nombres: para agregar una cuenta, un formato
 * o un estado, se cambia este archivo y nada más.
 *
 * Cuentas: la clave es el nombre de su carpeta en datos/contenido/<AAAA-MM>/.
 *   usuario       perfil de la marca.
 *   publica_desde perfil desde el que se sube el post (si es otro, se invita a la marca como colaboradora).
 *   colaborador   perfil al que hay que invitar como colaborador al publicar (o null).
 */
return [
    'cuentas' => [
        'VDN-Brands' => [
            'nombre' => 'VDN Brands',
            'usuario' => '@vdnbrands',
            'publica_desde' => '@vdnconsulting.value',
            'colaborador' => '@vdnbrands',
            'hora_es' => '14:00',
            'hora_co' => '08:00',
            'color' => 'var(--st-progreso)',
        ],
        'VDN-Consulting' => [
            'nombre' => 'VDN Consulting',
            'usuario' => '@vdnconsulting.value',
            'publica_desde' => '@vdnconsulting.value',
            'colaborador' => null,
            'hora_es' => '19:00',
            'hora_co' => '13:00',
            'color' => 'var(--st-revision)',
        ],
    ],

    // Archivos que se pueden ver o descargar desde el panel.
    'extensiones' => ['mp4', 'mov', 'webm', 'jpg', 'jpeg', 'png', 'webp', 'pdf', 'txt'],

    // Formato => nombre visible. 'archivos' indica si la pieza lleva vídeo propio en Reels/.
    'formatos' => [
        'reel' => ['nombre' => 'Reel', 'plural' => 'Reels', 'video' => true],
        'carrusel' => ['nombre' => 'Carrusel', 'plural' => 'Carruseles', 'video' => false],
        'historia' => ['nombre' => 'Historia', 'plural' => 'Historias', 'video' => false],
        'post' => ['nombre' => 'Post', 'plural' => 'Posts', 'video' => false],
    ],

    // Estado => nombre visible y color. El orden es el del flujo de trabajo.
    'estados' => [
        'pendiente' => ['nombre' => 'Por hacer', 'color' => 'var(--st-pendiente)'],
        'listo' => ['nombre' => 'Listo', 'color' => 'var(--st-progreso)'],
        'programado' => ['nombre' => 'Programado', 'color' => 'var(--st-revision)'],
        'publicado' => ['nombre' => 'Publicado', 'color' => 'var(--st-terminado)'],
    ],

    // Archivo opcional en la raíz de cada mes con el calendario completo (también lo que aún no tiene archivos).
    'calendario' => 'Calendario*.txt',
];
