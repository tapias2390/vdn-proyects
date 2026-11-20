<?php
namespace Vitrina\Services;

use PDO;
use Vitrina\Models\Interaccion;
use Vitrina\Models\Meta;
use Vitrina\Models\PortalEnlace;
use Vitrina\Models\Usuario;

/* Avisos automáticos por correo al cliente y al equipo. */
final class Avisos
{
    const EMPRESAS = ['value' => 'VDN Value', 'brands' => 'VDN Brands', 'valley' => 'VDN Valley'];

    private $db;
    private $correo;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->correo = new Correo($db);
    }

    public static function firma($empresaVdn)
    {
        return is_string($empresaVdn) && array_key_exists($empresaVdn, self::EMPRESAS) ? self::EMPRESAS[$empresaVdn] : 'VDN Value';
    }

    /*
     * Avisa al cliente por correo (si lo tiene activado) con un enlace nuevo a su portal.
     * $clave y $minutos evitan repetir el mismo aviso seguido.
     */
    public function cliente(array $cli, $clave, $minutos, $asunto, $texto, $boton)
    {
        if (!(int) $cli['avisos'] || !correoValido((string) $cli['correo']) || !$this->correo->estaActivo()) {
            return 'apagado';
        }
        if ($clave && !(new Meta($this->db))->avisoPermitido($clave, $minutos)) {
            return 'esperando';
        }
        $tok = (new PortalEnlace($this->db))->crear($cli['id'], null, 30, 'correo');
        $r = $this->correo->avisar($cli['correo'], $asunto, str_replace('{nombre}', primerNombre($cli), $texto), $boton, urlPanel() . '#acceso=' . $tok, self::firma($cli['empresa_vdn']));
        if ($r === 'enviado') {
            (new Interaccion($this->db))->registrar($cli['id'], 'sistema', 'Correo automático: «' . $asunto . '».', null);
        }
        return $r;
    }

    /* A quién avisar en el equipo: el encargado del proyecto o, si no tiene, los administradores. */
    public function correosEquipo(array $proyecto)
    {
        $usuarios = new Usuario($this->db);
        $lista = [];
        if (!empty($proyecto['encargado'])) {
            $c = $usuarios->correoDe($proyecto['encargado']);
            if ($c && correoValido($c)) {
                $lista[] = $c;
            }
        }
        if (!$lista) {
            foreach ($usuarios->correosAdmins() as $c) {
                if ($c && correoValido($c)) {
                    $lista[] = $c;
                }
            }
        }
        return array_values(array_unique($lista));
    }

    public function equipo(array $proyecto, $asunto, $texto, $enlace, $responderA)
    {
        foreach ($this->correosEquipo($proyecto) as $para) {
            $this->correo->avisar($para, $asunto, $texto, 'Abrir en la Vitrina', $enlace, 'Vitrina · VDN Value', $responderA);
        }
    }
}
