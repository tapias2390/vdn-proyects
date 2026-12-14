<?php
namespace Vitrina\Services\Contenido;

/*
 * Entrega un archivo al navegador con soporte de rangos (HTTP 206),
 * para que los vídeos se puedan adelantar sin descargarlos enteros.
 */
final class Transmisor
{
    const TIPOS = [
        'mp4' => 'video/mp4', 'mov' => 'video/quicktime', 'webm' => 'video/webm',
        'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp',
        'pdf' => 'application/pdf', 'txt' => 'text/plain; charset=utf-8',
    ];

    public function enviar($ruta, $descargar = false)
    {
        $tam = filesize($ruta);
        $ext = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));
        $tipo = array_key_exists($ext, self::TIPOS) ? self::TIPOS[$ext] : 'application/octet-stream';
        $ini = 0;
        $fin = $tam - 1;
        $parcial = false;
        $rango = isset($_SERVER['HTTP_RANGE']) ? (string) $_SERVER['HTTP_RANGE'] : '';
        if ($rango !== '' && $tam > 0) {
            if (!preg_match('/^bytes=(\d*)-(\d*)$/', trim($rango), $m) || ($m[1] === '' && $m[2] === '')) {
                $this->noSatisfacible($tam);
            }
            if ($m[1] === '') {
                $ini = max(0, $tam - (int) $m[2]);
            } else {
                $ini = (int) $m[1];
                if ($m[2] !== '') {
                    $fin = min($fin, (int) $m[2]);
                }
            }
            if ($ini > $fin || $ini >= $tam) {
                $this->noSatisfacible($tam);
            }
            $parcial = true;
        }
        if (ini_get('zlib.output_compression')) {
            ini_set('zlib.output_compression', 'Off');
        }
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        @set_time_limit(0);
        http_response_code($parcial ? 206 : 200);
        header('Content-Type: ' . $tipo);
        header('Accept-Ranges: bytes');
        header('Content-Length: ' . ($fin - $ini + 1));
        if ($parcial) {
            header('Content-Range: bytes ' . $ini . '-' . $fin . '/' . $tam);
        }
        $nombre = str_replace(['"', "\r", "\n"], '', basename($ruta));
        header('Content-Disposition: ' . ($descargar ? 'attachment' : 'inline') . '; filename="' . $nombre . '"; filename*=UTF-8\'\'' . rawurlencode($nombre));
        header('Content-Security-Policy: sandbox');
        header('Cache-Control: private, max-age=3600');
        $f = fopen($ruta, 'rb');
        fseek($f, $ini);
        $falta = $fin - $ini + 1;
        while ($falta > 0 && !feof($f) && !connection_aborted()) {
            $trozo = fread($f, (int) min(1048576, $falta));
            if ($trozo === false || $trozo === '') {
                break;
            }
            echo $trozo;
            flush();
            $falta -= strlen($trozo);
        }
        fclose($f);
        exit;
    }

    private function noSatisfacible($tam)
    {
        http_response_code(416);
        header('Content-Range: bytes */' . $tam);
        exit;
    }
}
