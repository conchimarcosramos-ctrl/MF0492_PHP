<?php

// CONFIGURACIÓN DE LA BASE DE DATOS

$host = 'db';
$dbname = 'pedidos_db';
$username = 'postgres';
$password = 'postgres';
try{
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexión exitosa a la base de datos.";

// CREAR LA TABLA SI NO EXISTE

    $pdo->exec("CREATE TABLE IF NOT EXISTS pedidos (
        id SERIAL PRIMARY KEY,
        nome VARCHAR(255) NOT NULL,
        apelido VARCHAR(255) NOT NULL,
        producto VARCHAR(255) NOT NULL,
        cantidade INT NOT NULL,
        data_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
    )");
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// PROCESAR EL FORMULARIO

if (isset($_GET['api']) && $_GET['api'] === 'pedidos') {
    header ('Content-Type: application/json');
    $stmt = $pdo->query("SELECT * FROM pedidos");
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($pedidos, JSON_PRETTY_PRINT);
    exit;
}
$erro = '';$confirmacion = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $apelido = $_POST['apelido'] ?? '';
    $producto = $_POST['producto'] ?? '';
    $cantidade = $_POST['cantidade'] ?? ''; 

    if (empty($nome) || empty($apelido) || empty($producto) || empty($cantidade)) {
        $erro = 'Por favor, completa todos los campos.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO pedidos (nome, apelido, producto, cantidade) VALUES (:nome, :apelido, :producto, :cantidade)');
        $stmt->execute(['nome' => $nome, 'apelido' => $apelido, 'producto' => $producto, 'cantidade' => $cantidade]);
        $confirmacion = 'Pedido realizado correctamente.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Pedidos</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f44; padding: 20px; }
        .container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555;    }   
        input[type="text"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        input[type="submit"] { background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        input[type="submit"]:hover { background-color: #45a049; }
        .error { color: red; margin-top: 5px; }
        .success { color: green; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Formulario de Pedidos</h2>
        <?php if ($erro): ?>
            <p class="error"><?php echo $erro; ?></p>
        <?php endif; ?>
        <?php if ($confirmacion): ?>
            <p class="success"><?php echo $confirmacion; ?></p>     
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nome">Nombre:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="apelido">Apellido:</label>
                <input type="text" id="apelido" name="apelido" required>
            </div>
            <div class="form-group">
                <label for="producto">Producto:</label>
                <input type="text" id="producto" name="producto" required>
            </div>
            <div class="form-group">
                <label for="cantidade">Cantidad:</label>
                <input type="text" id="cantidade" name="cantidade" required>
            </div>
            <input type="submit" value="Realizar Pedido">
        </form>
    </div>
<h2> Lista de pedidos </h2>
    <div class="container">
        <table border="1" width="100%" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Fecha del Pedido</th>
            </tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM pedidos ORDER BY data_pedido DESC");
            while ($pedido = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($pedido['id']) . "</td>";
                echo "<td>" . htmlspecialchars($pedido['nome']) . "</td>";
                echo "<td>" . htmlspecialchars($pedido['apelido']) . "</td>";
                echo "<td>" . htmlspecialchars($pedido['producto']) . "</td>";
                echo "<td>" . htmlspecialchars($pedido['cantidade']) . "</td>";
                echo "<td>" . htmlspecialchars($pedido['data_pedido']) . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
    <h2> API de Pedidos </h2>
    <p>Para acceder a la API de pedidos, haz una solicitud GET a <code>/index.php?api=pedidos</code>. Esto devolverá un JSON con todos los pedidos
realizados.</p>

<?php
// Cerrar la conexión a la base de datos
$stmt = $pdo->query("SELECT * FROM pedidos ORDER BY data_pedido DESC");
foreach ($stmt->fetchAll() as $pedido): 
?>

<tr>
    <td><?php echo htmlspecialchars($pedido['id']); ?></td>
    <td><?php echo htmlspecialchars($pedido['nome']); ?></td>
    <td><?php echo htmlspecialchars($pedido['apelido']); ?></td>
    <td><?php echo htmlspecialchars($pedido['producto']); ?></td>

</tr>

<?php
endforeach;
?>

<h2> API de Pedidos </h2>
<p>Para acceder a la API de pedidos, haz una solicitud GET a <code>/index.php?api=pedidos</code>. Esto devolverá un JSON con todos los pedidos realizados.</p>
<p><a href="localhost:8080/?api=pedidos">Ver API de Pedidos</a></p>
</body>
</html>