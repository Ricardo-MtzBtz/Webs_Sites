<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Agenda de Citas</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <?php include "../Estilos/sidebar.php"; ?>
    <div id="main-content">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <h2 class="text-center mb-4">Reservar Cita</h2>
                    <form action="add_cita.php" method="POST">
                        <div class="form-group">
                            <label for="nombre">Nombre:</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="form-group">
                            <label for="apellido">Apellidos:</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" required>
                        </div>
                        <div class="form-group">
                            <label for="tipo_consulta">Tipo de Consulta:</label>
                            <select class="form-control" id="tipo_consulta" name="tipo_consulta" required>
                                <option value="Clinica">Clínica</option>
                                <option value="Domicilio">Domicilio</option>
                            </select>
                        </div>
                        <div class="form-group" id="direccion-group" style="display: none;">
                            <label for="direccion">Dirección:</label>
                            <input type="text" class="form-control" id="direccion" name="direccion">
                        </div>
                        <div class="form-group">
                            <label for="telefono">Teléfono:</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" required>
                        </div>
                        <div class="form-group">
                            <label for="fecha">Fecha:</label>
                            <input type="date" class="form-control" id="fecha" name="fecha" required>
                        </div>
                        <div class="form-group">
                            <label for="hora">Hora:</label>
                            <select class="form-control" id="hora" name="hora" required>
                                <!-- Opciones de hora se generarán dinámicamente -->
                            </select>
                        </div>
                        <button type="submit" class="btn btn-block btn-primary" name="guardar">Reservar</button>
                        <button type="button" class="btn btn-block btn-secondary"
                            onclick="window.location.href='index.php'">Menu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS (opcional, para ciertas características como dropdowns) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('tipo_consulta').addEventListener('change', function () {
            var tipo = this.value;
            var direccionGroup = document.getElementById('direccion-group');
            if (tipo === 'Domicilio') {
                direccionGroup.style.display = 'block';
                document.getElementById('direccion').required = true;
            } else {
                direccionGroup.style.display = 'none';
                document.getElementById('direccion').required = false;
            }
        });

        document.getElementById('fecha').addEventListener('change', function () {
            var fecha = this.value;
            fetch(`get_hours.php?fecha=${fecha}`)
                .then(response => response.json())
                .then(data => {
                    var horaSelect = document.getElementById('hora');
                    horaSelect.innerHTML = ''; // Limpiar opciones anteriores
                    var horarioDeAtencion = [
                        '08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00'];
                    horarioDeAtencion.forEach(hora => {
                        if (!data.includes(hora)) {
                            var option = document.createElement('option');
                            option.value = hora;
                            option.text = hora;
                            horaSelect.appendChild(option);
                        }
                    });
                });
        });
    </script>
</body>

</html>