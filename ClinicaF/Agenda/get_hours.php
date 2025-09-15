<?php
include "../bd/db.php";

if (isset($_GET['fecha'])) {
    $fecha = $_GET['fecha'];
    $horas_ocupadas = [];

    $sql = "SELECT hora FROM citas WHERE fecha = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $fecha);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $horas_ocupadas[] = $row['hora'];
    }

    $stmt->close();
    $conn->close();

    echo json_encode($horas_ocupadas);
}
?>
