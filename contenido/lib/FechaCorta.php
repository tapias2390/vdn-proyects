<?php
namespace Vitrina\Services\Contenido;

/*
 * Fechas cortas en español tal como las escribe el equipo: «mar 1 dic», «30 nov».
 * El mes de la carpeta (AAAA-MM) da el año: en 2026-12, «lun 30 nov» es 2026-11-30
 * y «vie 1 ene» es 2027-01-01.
 */
final class FechaCorta
{
    const MESES = ['ene' => 1, 'feb' => 2, 'mar' => 3, 'abr' => 4, 'may' => 5, 'jun' => 6, 'jul' => 7, 'ago' => 8, 'sep' => 9, 'oct' => 10, 'nov' => 11, 'dic' => 12];

    /* Devuelve AAAA-MM-DD, o null si el texto no trae una fecha válida («día por decidir»). */
    public static function aIso($texto, $mes)
    {
        $texto = (string) $texto;
        if (preg_match('/\b(\d{4})-(\d{2})-(\d{2})\b/', $texto, $m)) {
            return checkdate((int) $m[2], (int) $m[3], (int) $m[1]) ? $m[0] : null;
        }
        if (!preg_match('/\b(\d{1,2})\s+(ene|feb|mar|abr|may|jun|jul|ago|sep|oct|nov|dic)\b/u', mb_strtolower($texto, 'UTF-8'), $m)) {
            return null;
        }
        $anio = (int) substr($mes, 0, 4);
        $mesCarpeta = (int) substr($mes, 5, 2);
        $mesFecha = self::MESES[$m[2]];
        if ($mesCarpeta === 12 && $mesFecha === 1) {
            $anio++;
        } elseif ($mesCarpeta === 1 && $mesFecha === 12) {
            $anio--;
        }
        $dia = (int) $m[1];
        return checkdate($mesFecha, $dia, $anio) ? sprintf('%04d-%02d-%02d', $anio, $mesFecha, $dia) : null;
    }
}
