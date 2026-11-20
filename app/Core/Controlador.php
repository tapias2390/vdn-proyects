<?php
namespace Vitrina\Core;

use PDO;
use Vitrina\Models\Cliente;
use Vitrina\Models\Proyecto;
use Vitrina\Services\Auth;
use Vitrina\Services\Portal;

abstract class Controlador
{
    /** @var PDO */
    protected $db;
    /** @var Peticion */
    protected $peticion;
    /** @var Auth */
    protected $auth;

    public function __construct(PDO $db, Peticion $peticion)
    {
        $this->db = $db;
        $this->peticion = $peticion;
        $this->auth = new Auth($db);
    }

    /* Campo del cuerpo JSON o $porDefecto si no viene. */
    protected function campo($clave, $porDefecto = null)
    {
        return isset($this->peticion->cuerpo[$clave]) ? $this->peticion->cuerpo[$clave] : $porDefecto;
    }

    /*
     * Para lo que pueden ver el equipo y el cliente (versiones y archivos):
     * null si es alguien del equipo, la fila del cliente si entra por su portal.
     */
    protected function lectorPortal()
    {
        if ($this->auth->usuarioActual()) {
            return null;
        }
        $cli = (new Portal($this->db))->actual();
        if (!$cli) {
            Respuesta::error('Tu sesión terminó. Vuelve a entrar.', 401, 'sesion');
        }
        return $cli;
    }

    protected function clienteOFallar($id)
    {
        $c = (new Cliente($this->db))->buscar($id);
        if (!$c) {
            Respuesta::error('Ese cliente ya no existe.', 404);
        }
        return $c;
    }

    protected function proyectoOFallar($id)
    {
        $p = (new Proyecto($this->db))->buscar($id);
        if (!$p) {
            Respuesta::error('Ese proyecto ya no existe.', 404);
        }
        return $p;
    }
}
