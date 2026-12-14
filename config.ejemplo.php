<?php
// Ejemplo de configuración. Normalmente no lo necesitas: instalar.php crea config.php solo.
// Si prefieres hacerlo a mano, copia este archivo como config.php, cambia los datos
// y luego crea las tablas abriendo instalar.php.
return array(
    // Cambia "micuenta_vitrina" por el nombre real de la base de datos en cPanel.
    'db_dsn' => 'mysql:host=localhost;dbname=micuenta_vitrina;charset=utf8mb4',
    'db_usuario' => 'micuenta_vitrina',
    'db_clave' => 'la-contraseña-de-mysql',
    'zona_horaria' => 'America/Bogota',
    // Tamaño máximo de cada archivo dentro del .zip, en MB.
    'max_archivo_mb' => 50,
    // Opcional: el correo de los avisos. Normalmente se configura en el panel
    // (tu nombre → Correo del panel). Si lo pones aquí, el panel usa esto.
    // 'correo' => array(
    //     'modo' => 'smtp', 'host' => 'mail.tudominio.com', 'puerto' => 465, 'seguridad' => 'ssl',
    //     'usuario' => 'avisos@tudominio.com', 'clave' => 'la-contraseña-del-correo',
    //     'remitente' => 'avisos@tudominio.com', 'nombre' => 'VDN Value',
    //     'porHora' => 50, // correos de campaña por hora (máximo)
    // ),
);
