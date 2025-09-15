// Paso 1: buscar cliente
$sql = "SELECT id FROM clientes WHERE telefono = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $telefono);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Cliente ya existe
    $row = $result->fetch_assoc();
    $cliente_id = $row['id'];
} else {
    // Registrar cliente nuevo
    $sql = "INSERT INTO clientes (nombre, telefono) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nombre, $telefono);
    $stmt->execute();
    $cliente_id = $stmt->insert_id;
}

// Paso 2: insertar ticket
$sql = "INSERT INTO tickets (cliente_id, servicio, importe, anticipo, fecha_entrada, fecha_salida) 
        VALUES (?, ?, ?, ?, NOW(), ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isdds", $cliente_id, $servicio, $importe, $anticipo, $fecha_salida);
$stmt->execute();
