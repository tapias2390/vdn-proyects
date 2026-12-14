<?php
namespace Vitrina\Services\Contenido;

/*
 * Lee el calendario del mes (datos/contenido/<AAAA-MM>/Calendario*.txt): una línea por pieza,
 * incluidas las que aún no tienen archivos (carruseles, historias, reels por grabar).
 *
 *   # Cuenta | Fecha | Formato | Pieza | Titular | Palabra | Estado | Notas
 *   VDN-Brands | lun 30 nov | Carrusel | K1 | Esto es VDN Brands | WEB | Listo | Fijarlo arriba
 *   VDN-Consulting | | Reel | C10 | Tu marca en 6 indicadores | VALLEY | Listo | Propuesta: sáb 5 dic
 *
 * Fecha vacía = sin día. Formato y Estado aceptan la clave o el nombre de config/contenido.php.
 * No toca disco ni base de datos: recibe el texto y devuelve las piezas y los avisos.
 */
final class LectorCalendario
{
    private $cuentas;
    private $formatos;
    private $estados;

    public function __construct(array $config)
    {
        $this->cuentas = array_keys($config['cuentas']);
        $this->formatos = self::indice($config['formatos']);
        $this->estados = self::indice($config['estados']);
    }

    /* Mapa «texto normalizado» => clave, con la clave, el nombre y el plural. */
    private static function indice(array $mapa)
    {
        $i = [];
        foreach ($mapa as $clave => $d) {
            foreach ([$clave, isset($d['nombre']) ? $d['nombre'] : '', isset($d['plural']) ? $d['plural'] : ''] as $t) {
                if ($t !== '') {
                    $i[self::norm($t)] = $clave;
                }
            }
        }
        return $i;
    }

    private static function norm($t)
    {
        $t = mb_strtolower(trim((string) $t), 'UTF-8');
        return strtr($t, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n']);
    }

    /* Devuelve ['piezas' => [...], 'avisos' => ['línea N: motivo', ...]]. */
    public function leer($contenido, $mes)
    {
        $contenido = str_replace(["\r\n", "\r"], "\n", (string) $contenido);
        if (strncmp($contenido, "\xEF\xBB\xBF", 3) === 0) {
            $contenido = substr($contenido, 3);
        }
        $piezas = [];
        $avisos = [];
        foreach (explode("\n", $contenido) as $n => $linea) {
            $linea = trim($linea);
            if ($linea === '' || $linea[0] === '#') {
                continue;
            }
            $c = array_map('trim', explode('|', $linea));
            if (count($c) < 4) {
                $avisos[] = 'línea ' . ($n + 1) . ': faltan columnas';
                continue;
            }
            $c = array_pad($c, 8, '');
            if (!in_array($c[0], $this->cuentas, true)) {
                $avisos[] = 'línea ' . ($n + 1) . ': la cuenta «' . $c[0] . '» no está en config/contenido.php';
                continue;
            }
            $formato = isset($this->formatos[self::norm($c[2])]) ? $this->formatos[self::norm($c[2])] : null;
            if ($formato === null) {
                $avisos[] = 'línea ' . ($n + 1) . ': formato «' . $c[2] . '» desconocido';
                continue;
            }
            $pieza = strtoupper($c[3]);
            if (!preg_match('/^[A-Z0-9][A-Z0-9._-]{0,19}$/', $pieza)) {
                $avisos[] = 'línea ' . ($n + 1) . ': código de pieza «' . $c[3] . '» no válido';
                continue;
            }
            $fecha = FechaCorta::aIso($c[1], $mes);
            if ($c[1] !== '' && $fecha === null) {
                $avisos[] = 'línea ' . ($n + 1) . ': fecha «' . $c[1] . '» no válida (queda sin día)';
            }
            $palabra = strtoupper(preg_replace('/[^A-Za-zÁÉÍÓÚÑáéíóúñ]/u', '', $c[5]));
            $estado = $c[6] !== '' && isset($this->estados[self::norm($c[6])]) ? $this->estados[self::norm($c[6])] : null;
            $piezas[$c[0] . '|' . $formato . '|' . $pieza] = [
                'cuenta' => $c[0], 'fecha' => $fecha, 'formato' => $formato, 'pieza' => $pieza,
                'titular' => $c[4] !== '' ? mb_substr($c[4], 0, 200, 'UTF-8') : null,
                'palabra' => $palabra !== '' ? mb_substr($palabra, 0, 20, 'UTF-8') : null,
                'estado' => $estado,
                'notas' => implode(' | ', array_filter(array_slice($c, 7), 'strlen')),
            ];
        }
        return ['piezas' => array_values($piezas), 'avisos' => $avisos];
    }
}
