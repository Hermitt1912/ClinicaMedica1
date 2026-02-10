<?php
require_once __DIR__ . '/../dao/ExpedienteDao.php';

class ExpedienteControlador
{
    private $expedienteDao;

    public function __construct()
    {
        $this->expedienteDao = new ExpedienteDao();
    }

    public function listar()
    {
        $expedientes = $this->expedienteDao->listar();
        include __DIR__ . '/../vista/expediente/listar.php';
    }

    public function nuevo()
    {
        include __DIR__ . '/../vista/expediente/nuevo.php';
    }

    public function guardar()
    {
        if ($_POST) {
            $this->expedienteDao->registrar($_POST);
            header("Location: index.php?accion=listarExpedientes");
        }
    }

    public function editar($id)
    {
        $expediente = $this->expedienteDao->obtenerPorId($id);
        include __DIR__ . '/../vista/expediente/editar.php';
    }

    public function actualizar()
    {
        if ($_POST) {
            $this->expedienteDao->actualizar($_POST);
            header("Location: index.php?accion=listarExpedientes");
        }
    }

    public function eliminar($id)
    {
        $this->expedienteDao->eliminar($id);
        header("Location: index.php?accion=listarExpedientes");
    }
}
?>