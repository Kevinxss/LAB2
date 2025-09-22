<?php
$servername = "localhost";
$username = "root"; // Usuario por defecto de XAMPP
$password = ""; // Contraseña por defecto de XAMPP
$dbname = "formulario_db";
$conn = new mysqli($servername, $username, $password, $dbname);
// Verificar la conexión
if ($conn->connect_error) {
 die("Conexión fallida: " . $conn->connect_error);
}

// Obtener el ID del usuario a eliminar
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Eliminar el usuario de la base de datos
    $sql = "DELETE From usuarios where id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        echo "El usuario fue eliminado exitosamente";
    }else{
        echo "Error al eliminar al usuario: " . $conn->error;
    }
    $stmt->close();
    $conn->close();

    header("Location: mostrar_datos.php");
    exit();
}
?>