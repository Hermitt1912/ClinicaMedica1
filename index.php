<?php
session_start();

require_once __DIR__ . '/controlador/CitaControlador.php';
require_once __DIR__ . '/controlador/UsuarioControlador.php';
require_once __DIR__ . '/controlador/MedicoControlador.php';
require_once __DIR__ . '/controlador/PacienteControlador.php';


$accion = $_GET['accion'] ?? 'inicio';
$usuarioCtrl = new UsuarioControlador();
$medicoCtrl = new MedicoControlador();
$pacienteCtrl = new PacienteControlador();
$citaCtrl = new CitaControlador();

switch ($accion) {
    case 'login':
        include 'vista/login.php';
        break;

    case 'procesarLogin':
        $usuarioCtrl->procesarLogin($_POST['usuario'], $_POST['clave']);
        break;

    case 'inicio':
        include_once __DIR__ . '/vista/inicio.php';
        break;
    //pacientes
    case 'listarPacientes':
        $pacienteCtrl->listar();
        break;

    case 'nuevoPaciente':
        include_once __DIR__ . '/vista/paciente/registrar.php';
        break;

    case 'guardarPaciente':
        $pacienteCtrl->registrar();
        break;
    case 'editarPaciente':
        $pacienteCtrl->editar($_GET['id']);
        break;

    case 'actualizarPaciente':
        $pacienteCtrl->actualizar();
        break;

    case 'eliminarPaciente':
        $pacienteCtrl->eliminar();
        break;

    //medicos
    case 'listarMedico':
        $medicoCtrl->listar();
        break;

    case 'nuevoMedico':
        $medicoCtrl->nuevo();
        break;
    case 'guardarMedico':
        $medicoCtrl->guardar();
        break;

    case 'editarMedico':
        $medicoCtrl->editar($_GET['id']);
        break;
    case 'actualizarMedico':
        $medicoCtrl->actualizar();
        break;

    case 'eliminarMedico':
        $medicoCtrl->eliminar($_GET['id']);
        break;

    default:
        include_once __DIR__ . '/vista/inicio.php';
        break;

    // citas
    case 'listarCitas':
        $citaCtrl->listar();
        break;

    case 'nuevaCita':
        $citaCtrl->nuevo();
        break;

    case 'guardarCita':
        $citaCtrl->guardar();
        break;

    case 'eliminarCita':
        $citaCtrl->eliminar($_GET['id']);
        break;
}
