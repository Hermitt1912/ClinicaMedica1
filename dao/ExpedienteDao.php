<?php
require_once __DIR__ . '/../config/Conexion.php';

class ExpedienteDao{
    public function listar() {
        $pdo = Conexion::conectar();
        $sql = "SELECT * FROM expedientes";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $pdo = Conexion::conectar();
        $sql = "SELECT * FROM expedientes WHERE idExpediente = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function registrar($data) {
        $pdo = Conexion::conectar();
        $sql = "INSERT INTO expedientes (idPaciente, idMedico, fecha, diagnostico, tratamiento)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['idPaciente'],
            $data['idMedico'],
            $data['fecha'],
            $data['diagnostico'],
            $data['tratamiento']
        ]);
    }

    public function actualizar($data) {
        $pdo = Conexion::conectar();
        $sql = "UPDATE expedientes 
                SET idPaciente=?, idMedico=?, fecha=?, diagnostico=?, tratamiento=?
                WHERE idExpediente=?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['idPaciente'],
            $data['idMedico'],
            $data['fecha'],
            $data['diagnostico'],
            $data['tratamiento'],
            $data['idExpediente']
        ]);
    }

    public function eliminar($id) {
        $pdo = Conexion::conectar();
        $sql = "DELETE FROM expedientes WHERE idExpediente = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>