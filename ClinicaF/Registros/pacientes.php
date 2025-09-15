<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pacientes Registrados</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "../Estilos/sidebar.php"; ?>

<div id="main-content" class="container mt-5">
    <center>
    <header>
        <?php
        session_start();
        require '../Estilos/encabezado.php';
        echo "<p id='centrado'>";
        echo 'Pacientes Registrados';
        echo '</p>';
        ?>
    </header>
    <section>
        <div class="row">
            <div class="col-md-12">
                <h3>Pacientes Registrados</h3>
                <a href="add_paciente.php" class="btn btn-success mb-3">Agregar Nuevo Paciente</a>
                <?php
                include "../bd/db.php";
                $sql = "SELECT * FROM pacientes ORDER BY nombre, apellido";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    echo '<table class="table table-bordered">';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>Nombre</th>';
                    echo '<th>Apellidos</th>';
                    echo '<th>Edad</th>';
                    echo '<th>Peso</th>';
                    echo '<th>Antecedentes Clínicos</th>';
                    echo '<th>Diagnóstico Clínico</th>';
                    echo '<th>Teléfono</th>';
                    echo '<th>Dirección</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';
                    while($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . $row["nombre"] . '</td>';
                        echo '<td>' . $row["apellido"] . '</td>';
                        echo '<td>' . $row["edad"] . '</td>';
                        echo '<td>' . $row["peso"] . '</td>';
                        echo '<td><a href="documentos/' . $row["antecedentes_clinicos"] . '" target="_blank">Ver Documento</a></td>';
                        echo '<td>' . $row["diagnostico_clinico"] . '</td>';
                        echo '<td>' . $row["telefono"] . '</td>';
                        echo '<td>' . $row["direccion"] . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody>';
                    echo '</table>';
                } else {
                    echo '<p>No hay pacientes registrados.</p>';
                }

                $conn->close();
                ?>
            </div>
        </div>
    </section>
    <footer class="mt-5">
        <?php require '../Estilos/pie.php'; ?>
    </footer>
    </center>
</div>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
