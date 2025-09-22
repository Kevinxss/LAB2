<?php
// Conectar a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "formulario_db";
$conn = new mysqli($servername, $username, $password, $dbname);
// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $edad = $_POST['edad'];

    // Actualizar datos en la base de datos
    $sql = "UPDATE usuarios SET nombre=?, email=?, edad=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssii", $nombre, $email, $edad, $id);

    if ($stmt->execute()) {
        // Redirigir después de editar correctamente
        $stmt->close();
        $conn->close();
        header("Location: mostrar_datos.php");
        exit();
    } else {
        echo "Error al editar los datos: " . $conn->error;
    }
    $stmt->close();
    $conn->close();
} else if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT nombre, email, edad FROM usuarios WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($nombre, $email, $edad);
    $stmt->fetch();
    ?>
    <link rel="stylesheet" href="style.css">
    <h1>Editar Usuario</h1>
    <form method="POST" action="editar_datos.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required><br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>
        <label for="edad">Edad:</label>
        <input type="number" id="edad" name="edad" value="<?php echo htmlspecialchars($edad); ?>" required><br><br>
        <input type="submit" value="Guardar Cambios">
    </form>
    <?php
    $stmt->close();
    $conn->close();
} else {
    echo "ID de usuario no especificado.";
}
?>