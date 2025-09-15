<?php
include '../bd/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $tipo_consulta = $_POST['tipo_consulta'];
    $direccion = $tipo_consulta === 'Domicilio' ? $_POST['direccion'] : 'N/A';
    $telefono = $_POST['telefono'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    // Verificar si ya existe una cita en la misma fecha y hora
    $sql_check = "SELECT * FROM citas WHERE fecha = '$fecha' AND hora = '$hora'";
    $result = $conn->query($sql_check);

    if ($result->num_rows > 0) {
        echo "Ya existe una cita en esta fecha y hora. Por favor, elige otro horario.";
    } else {
        $sql = "INSERT INTO citas (nombre, apellido, direccion, tipo_consulta, telefono, fecha, hora) 
                VALUES ('$nombre', '$apellido', '$direccion', '$tipo_consulta', '$telefono', '$fecha', '$hora')";

        if ($conn->query($sql) === TRUE) {
            echo "Nueva cita registrada exitosamente";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    $conn->close();
}

header("Location: index.php");
exit();
?>
