<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Citas</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include "../Estilos/sidebar.php"; ?>
    <div id="main-content">
        <div class="container mt-5">
            <h2 class="text-center mb-4">Citas Reservadas</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Dirección</th>
                        <th>Tipo de Consulta</th>
                        <th>Teléfono</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include "../bd/db.php";

                    $sql = "SELECT * FROM citas WHERE fecha BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 2 DAY) ORDER BY fecha, hora";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>" . $row["id"]. "</td>
                                    <td>" . $row["nombre"]. "</td>
                                    <td>" . $row["apellido"]. "</td>
                                    <td>" . $row["direccion"]. "</td>
                                    <td>" . $row["tipo_consulta"]. "</td>
                                    <td>" . $row["telefono"]. "</td>
                                    <td>" . $row["fecha"]. "</td>
                                    <td>" . $row["hora"]. "</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' class='text-center'>No hay citas reservadas</td></tr>";
                    }

                    $conn->close();
                    ?>
                </tbody>
            </table>
            <button class="btn btn-primary btn-block" onclick="window.location.href='citas.php'">Reservar Nueva Cita</button>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
