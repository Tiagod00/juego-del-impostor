<?php
session_start();

// --- Reiniciar el juego si se presiona el botón de reinicio ---
if (isset($_POST['reiniciar'])) {
    session_destroy();
    header("Location: impostor.php");
    exit;
}

// --- Lógica principal del juego ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fase 1: Configurar el juego
    if (isset($_POST['num_jugadores'])) {
        $num_jugadores = intval($_POST['num_jugadores']);

        // Lista de posibles palabras secretas
        $palabras = ["pizza", "gato", "playa", "montaña", "escuela", "cine", "bosque", "fútbol", "auto", "avión", "helado", "computadora"];
        $palabra_secreta = $palabras[array_rand($palabras)];

        // Elegir impostor al azar
        $impostor = rand(1, $num_jugadores);

        // Guardar datos en la sesión
        $_SESSION['num_jugadores'] = $num_jugadores;
        $_SESSION['palabra_secreta'] = $palabra_secreta;
        $_SESSION['impostor'] = $impostor;
        
    } elseif (isset($_SESSION['num_jugadores']) && isset($_POST['jugador'])) {
        // Fase 2: Mostrar rol del jugador
        $jugador = intval($_POST['jugador']);
        if ($_SESSION['impostor'] == $jugador) {
            $mensaje = "Eres el <b>IMPOSTOR 🤫</b><br><br>No sabes la palabra secreta.";
        } else {
            $mensaje = "Eres un <b>INOCENTE 🕵️‍♂️</b><br><br>La palabra secreta es: <b>" . htmlspecialchars($_SESSION['palabra_secreta']) . "</b>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>🎭 Juego del Impostor</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #121212;
    color: #f5f5f5;
    text-align: center;
    padding: 40px;
}
button {
    background: #4CAF50;
    color: white;
    padding: 10px 20px;
    margin: 5px;
    border: none;
    cursor: pointer;
    border-radius: 8px;
    font-size: 16px;
}
button:hover { background: #45a049; }
input[type="number"] {
    padding: 8px;
    border-radius: 5px;
    border: none;
    width: 100px;
    text-align: center;
}
.card {
    margin: 20px auto;
    background: #1e1e1e;
    padding: 20px;
    border-radius: 12px;
    width: 320px;
    box-shadow: 0 0 10px rgba(255,255,255,0.1);
}
.red {
    background: #e74c3c;
}
.red:hover {
    background: #c0392b;
}
</style>
</head>
<body>

<h1>🎭 Juego del Impostor</h1>

<?php if (!isset($_SESSION['num_jugadores'])): ?>

<!-- FASE 1: Configuración del juego -->
<form method="POST">
    <label for="num_jugadores">¿Cuántos jugadores van a participar?</label><br><br>
    <input type="number" name="num_jugadores" min="3" max="12" required>
    <br><br>
    <button type="submit">Iniciar Juego</button>
</form>

<?php elseif (!isset($mensaje)): ?>

<!-- FASE 2: Lista de jugadores -->
<h3>Jugadores: <?= $_SESSION['num_jugadores'] ?></h3>
<p>Cada jugador debe pasar y presionar su botón para ver su rol 👇</p>

<?php for ($i = 1; $i <= $_SESSION['num_jugadores']; $i++): ?>
<form method="POST" style="display:inline-block;">
    <input type="hidden" name="jugador" value="<?= $i ?>">
    <button type="submit">Jugador <?= $i ?> - Ver mi rol</button>
</form>
<?php endfor; ?>

<br><br>
<form method="POST">
    <button type="submit" name="reiniciar" class="red">🔄 Reiniciar Juego</button>
</form>

<?php else: ?>

<!-- FASE 3: Mostrar rol del jugador -->
<div class="card">
    <h2>Jugador <?= htmlspecialchars($_POST['jugador']) ?></h2>
    <p><?= $mensaje ?></p>
</div>

<form method="POST">
    <button type="submit">Volver a la lista de jugadores</button>
</form>

<br>
<form method="POST">
    <button type="submit" name="reiniciar" class="red">🔄 Reiniciar Juego</button>
</form>

<?php endif; ?>

</body>
</html>
