<?php

$host = 'localhost';
$dbname = 'proyecto_final';
$username = 'root';
$password = '';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Variables para edición
    $editando = false;
    $nombreEditar = '';
    $emailEditar = '';
    $idEditar = '';

    /* =========================
       ELIMINAR USUARIO
    ========================== */
    if (isset($_GET['eliminar'])) {
        $id = $_GET['eliminar'];
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute(['id' => $id]);
        header("Location: index.php");
        exit;
    }

    /* =========================
       CARGAR USUARIO A EDITAR
    ========================== */
    if (isset($_GET['editar'])) {
        $id = $_GET['editar'];
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute(['id' => $id]);
        $usuario = $stmt->fetch();

        if ($usuario) {
            $editando = true;
            $idEditar = $usuario['id'];
            $nombreEditar = $usuario['nombre'];
            $emailEditar = $usuario['email'];
        }
    }

    /* =========================
       AGREGAR O ACTUALIZAR
    ========================== */
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = $_POST['nombre'];
        $email = $_POST['email'];

        // ACTUALIZAR
        if (isset($_POST['id'])) {
            $id = $_POST['id'];
            $sql = "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                'nombre' => $nombre,
                'email' => $email,
                'id' => $id
            ]);
        }
        // AGREGAR
        else {
            $sql = "INSERT INTO usuarios VALUES (null, :nombre, :email)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                'nombre' => $nombre,
                'email' => $email
            ]);
        }

        header("Location: index.php");
        exit;
    }

    /* =========================
       OBTENER USUARIOS
    ========================== */
    $stmt = $conexion->query("SELECT * FROM usuarios");
    $usuarios = $stmt->fetchAll();

} catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
}

require "index.view.php";
