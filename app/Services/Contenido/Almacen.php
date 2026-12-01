<?php
namespace Vitrina\Services\Contenido;

/*
 * Acceso de solo lectura a datos/contenido/<AAAA-MM>/<Cuenta>/...
 * Única puerta a los archivos de contenido: valida meses, cuentas y rutas para que
 * nunca se salga de esa carpeta ni se entregue un tipo de archivo no permitido.
 */
final class Almacen
{
    private $base;
    private $config;

    public function __construct(array $config, $base = null)
    {
        $this->config = $config;
        $this->base = rtrim(str_replace('\\', '/', $base !== null ? $base : VT_DIR_DATOS . '/contenido'), '/');
    }

    public static function mesValido($mes)
    {
        return is_string($mes) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes) === 1;
    }

    public function cuentasConfiguradas()
    {
        return $this->config['cuentas'];
    }

    /* Meses con carpeta, del más reciente al más antiguo. */
    public function meses()
    {
        $lista = [];
        foreach (glob($this->base . '/*', GLOB_ONLYDIR) ?: [] as $dir) {
            $m = basename($dir);
            if (self::mesValido($m)) {
                $lista[] = $m;
            }
        }
        rsort($lista);
        return $lista;
    }

    /* Carpetas de cuenta que existen en el mes y están configuradas. */
    public function cuentasDelMes($mes)
    {
        if (!self::mesValido($mes)) {
            return [];
        }
        $lista = [];
        foreach ($this->config['cuentas'] as $carpeta => $cfg) {
            if (is_dir($this->base . '/' . $mes . '/' . $carpeta)) {
                $lista[] = $carpeta;
            }
        }
        return $lista;
    }

    /* Archivo de textos de la cuenta (Textos-de-publicacion-*.txt), o null. */
    public function archivoTextos($mes, $cuenta)
    {
        $dir = $this->base . '/' . $mes . '/' . $cuenta;
        $lista = glob($dir . '/Textos*.txt') ?: [];
        return $lista ? $lista[0] : null;
    }

    /* Calendario del mes (raíz de la carpeta del mes, nombre según config 'calendario'), o null. */
    public function archivoCalendario($mes)
    {
        if (!self::mesValido($mes)) {
            return null;
        }
        $patron = isset($this->config['calendario']) ? basename($this->config['calendario']) : 'Calendario*.txt';
        $lista = glob($this->base . '/' . $mes . '/' . $patron) ?: [];
        return $lista ? $lista[0] : null;
    }

    /* Rutas relativas (dentro de la cuenta) de los archivos de una subcarpeta. */
    public function listar($mes, $cuenta, $sub, array $extensiones)
    {
        $dir = $this->base . '/' . $mes . '/' . $cuenta . '/' . $sub;
        $lista = [];
        foreach (glob($dir . '/*') ?: [] as $f) {
            if (is_file($f) && in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), $extensiones, true)) {
                $lista[] = $sub . '/' . basename($f);
            }
        }
        sort($lista, SORT_NATURAL);
        return $lista;
    }

    /* Documentos del mes que no son de una cuenta (p. ej. Diseñador/*.pdf), con ruta relativa al mes. */
    public function documentos($mes)
    {
        if (!self::mesValido($mes)) {
            return [];
        }
        $lista = [];
        $raiz = $this->base . '/' . $mes;
        $iter = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($raiz, \FilesystemIterator::SKIP_DOTS));
        foreach ($iter as $f) {
            if (!$f->isFile() || strtolower($f->getExtension()) !== 'pdf') {
                continue;
            }
            $rel = ltrim(substr(str_replace('\\', '/', $f->getPathname()), strlen($raiz)), '/');
            $lista[] = ['ruta' => $rel, 'nombre' => $f->getFilename(), 'bytes' => $f->getSize()];
        }
        usort($lista, function ($a, $b) { return strcmp($a['ruta'], $b['ruta']); });
        return $lista;
    }

    public function existe($mes, $relativa)
    {
        return $this->rutaSegura($mes, $relativa) !== null;
    }

    /*
     * Ruta absoluta de un archivo del mes, solo si está dentro de datos/contenido/<mes>,
     * existe y su extensión está permitida. Cualquier otra cosa devuelve null.
     */
    public function rutaSegura($mes, $relativa)
    {
        if (!self::mesValido($mes) || !is_string($relativa) || $relativa === '' || strlen($relativa) > 300) {
            return null;
        }
        $relativa = str_replace('\\', '/', $relativa);
        if (strpos($relativa, "\0") !== false || preg_match('#(^|/)\.\.(/|$)#', $relativa) || $relativa[0] === '/') {
            return null;
        }
        $ext = strtolower(pathinfo($relativa, PATHINFO_EXTENSION));
        if (!in_array($ext, $this->config['extensiones'], true)) {
            return null;
        }
        $raiz = realpath($this->base . '/' . $mes);
        $real = realpath($this->base . '/' . $mes . '/' . $relativa);
        if ($raiz === false || $real === false || !is_file($real)) {
            return null;
        }
        $raiz = str_replace('\\', '/', $raiz) . '/';
        $real = str_replace('\\', '/', $real);
        return strncmp($real, $raiz, strlen($raiz)) === 0 ? $real : null;
    }
}
