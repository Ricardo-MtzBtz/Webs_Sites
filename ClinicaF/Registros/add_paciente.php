<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Nuevo Paciente</title>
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
        echo 'Agregar Nuevo Paciente';
        echo '</p>';
        ?>
    </header>
    <section>
        <div class="row mt-5">
            <div class="col-md-12">
                <h3>Agregar Nuevo Paciente</h3>
                <form action="add_paciente.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="nombre">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="form-group">
                        <label for="apellido">Apellidos:</label>
                        <input type="text" class="form-control" id="apellido" name="apellido" required>
                    </div>
                    <div class="form-group">
                        <label for="edad">Edad:</label>
                        <input type="number" class="form-control" id="edad" name="edad" required>
                    </div>
                    <div class="form-group">
                        <label for="peso">Peso:</label>
                        <input type="number" class="form-control" id="peso" name="peso" required>
                    </div>
                    <div class="form-group">
                        <label for="antecedentes_clinicos">Antecedentes Clínicos:</label>
                        <input type="file" class="form-control" id="antecedentes_clinicos" name="antecedentes_clinicos" required>
                    </div>
                    <div class="form-group">
                        <label for="diagnostico_clinico">Diagnóstico Clínico:</label>
                        <textarea class="form-control" id="diagnostico_clinico" name="diagnostico_clinico" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="telefono">Teléfono:</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" required>
                    </div>
                    <div class="form-group">
                        <label for="direccion">Dirección:</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Agregar Paciente</button>
                </form>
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

<?php
include "../bd/db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $edad = $_POST['edad'];
    $peso = $_POST['peso'];
    $diagnostico_clinico = $_POST['diagnostico_clinico'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    // Generar el nombre del archivo
    $target_dir = "documentos/";
    $timestamp = time();
    $filename = $nombre . "_" . $apellido . "_" . $timestamp . "." . strtolower(pathinfo($_FILES["antecedentes_clinicos"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . $filename;
    $uploadOk = 1;

    // Check if file is a actual document or fake document
    $check = filesize($_FILES["antecedentes_clinicos"]["tmp_name"]);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        echo "El archivo no es un documento.";
        $uploadOk = 0;
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        echo "El archivo ya existe.";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["antecedentes_clinicos"]["size"] > 500000) {
        echo "El archivo es demasiado grande.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($uploadOk && (strtolower(pathinfo($target_file, PATHINFO_EXTENSION)) != "pdf" && strtolower(pathinfo($target_file, PATHINFO_EXTENSION)) != "doc" && strtolower(pathinfo($target_file, PATHINFO_EXTENSION)) != "docx")) {
        echo "Solo se permiten archivos PDF, DOC y DOCX.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Tu archivo no fue subido.";
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["antecedentes_clinicos"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO pacientes (nombre, apellido, edad, peso, antecedentes_clinicos, diagnostico_clinico, telefono, direccion) VALUES ('$nombre', '$apellido', '$edad', '$peso', '$filename', '$diagnostico_clinico', '$telefono', '$direccion')";

            if ($conn->query($sql) === TRUE) {
                echo "Nuevo registro creado exitosamente";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }

            $conn->close();
        } else {
            echo "Hubo un error subiendo tu archivo.";
        }
    }
}
?>
