<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>CONTROL GENERAL DE FIRET</title>
    <link href="estilos.css" rel="stylesheet">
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
                echo 'BIENVENIDO ' . $_SESSION['admin'] . '<br>';
                echo '</p>';
                ?>
            </header>
            <section>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card border-0 shadow">
                            <img src="../image/1.png" class="card-img-top" alt="Registro De Nuevos Pacientes">
                            <div class="card-body">
                                <h5 class="card-title">Registro De Nuevos Pacientes</h5>
                                <a href="../Registros/pacientes.php" class="btn btn-custom">Ir</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow">
                            <img src="../image/2.png" class="card-img-top" alt="Historias Clinicas">
                            <div class="card-body">
                                <h5 class="card-title">Historias Clinicas</h5>
                                <a href="#" class="btn btn-custom">Ir</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow">
                            <img src="../image/3.png" class="card-img-top" alt="Notas Subsecuentes">
                            <div class="card-body">
                                <h5 class="card-title">Notas Subsecuentes</h5>
                                <a href="#" class="btn btn-custom">Ir</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-md-6">
                        <h3 class="text-custom">Citas Pendientes</h3>
                        <?php
                        include "../bd/db.php";
                        $sql = "SELECT * FROM citas WHERE fecha >= CURDATE() ORDER BY fecha, hora LIMIT 5";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            echo '<ul class="list-group">';
                            while ($row = $result->fetch_assoc()) {
                                echo '<li class="list-group-item">';
                                echo 'Nombre: ' . $row["nombre"] . ' ' . $row["apellido"];
                                echo ' - Fecha: ' . $row["fecha"];
                                echo ' - Hora: ' . $row["hora"];
                                echo '</li>';
                            }
                            echo '</ul>';
                        } else {
                            echo '<p>No hay citas pendientes.</p>';
                        }

                        $conn->close();
                        ?>
                    </div>
                    <div class="col-md-6">
                        <h3 class="text-custom">Notas Administrativas</h3>
                        <?php
                        include "../bd/db.php";
                        $sql = "SELECT * FROM notas_administrativas ORDER BY fecha DESC LIMIT 5";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            echo '<ul class="list-group">';
                            while ($row = $result->fetch_assoc()) {
                                echo '<li class="list-group-item">';
                                echo '<strong>Fecha:</strong> ' . $row["fecha"] . '<br>';
                                echo '<strong>Nota:</strong> ' . $row["nota"];
                                echo '</li>';
                            }
                            echo '</ul>';
                        } else {
                            echo '<p>No hay notas administrativas recientes.</p>';
                        }

                        $conn->close();
                        ?>
                    </div>
                </div>
            </section>
        </center>
    </div>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>

</html>