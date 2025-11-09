<?php
require_once '../config/conexion.php';

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

switch ($action) {
    case 'crear':
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $telefono = $_POST['telefono'];
        $fecha_ingreso = $_POST['fecha_ingreso'];
        
        $sql = "INSERT INTO empleados (nombre, apellido, telefono, fecha_ingreso) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $apellido, $telefono, $fecha_ingreso);
        
        if ($stmt->execute()) {
            header("Location: index.php?msg=creado");
        } else {
            header("Location: crear.php?error=1");
        }
        break;
        
    case 'editar':
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $telefono = $_POST['telefono'];
        $fecha_ingreso = $_POST['fecha_ingreso'];
        
        $sql = "UPDATE empleados SET nombre=?, apellido=?, telefono=?, fecha_ingreso=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nombre, $apellido, $telefono, $fecha_ingreso, $id);
        
        if ($stmt->execute()) {
            header("Location: index.php?msg=actualizado");
        } else {
            header("Location: editar.php?id=$id&error=1");
        }
        break;
        
    case 'eliminar':
        $id = $_GET['id'];
        
        $sql = "DELETE FROM empleados WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            header("Location: index.php?msg=eliminado");
        } else {
            header("Location: index.php?error=1");
        }
        break;
        
    default:
        header("Location: index.php");
        break;
}

$conn->close();
?>