<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Juego de la Lotería</title>
</head>
<body>
    <main class="juego">
        <?php
        require_once 'config.php';
        $puntaje = isset($_SESSION['puntaje']) ? (int) $_SESSION['puntaje'] : PUNTAJE_INICIAL;
        $resultado = $_SESSION['resultado'] ?? '';
        $numeros = $_SESSION['numeros'] ?? [1, 1, 1];
        $esGanador = $resultado === 'Ganaste';
        $esGameOver = $resultado === 'Game Over';
        ?>

        <header class="cabecera">
            <p class="version">v<?php echo VERSION; ?></p>
            <h1>Juego de la Lotería</h1>
            <p class="puntaje-label">Tu puntaje</p>
            <p class="puntaje-valor"><?php echo $puntaje; ?></p>
        </header>

        <section class="tragamonedas" aria-label="Resultado de la jugada">
            <div class="imagenes" role="group">
                <?php foreach ($numeros as $num) { ?>
                    <figure class="carta">
                        <img src="imagenes/<?php echo (int) $num; ?>.jpg" alt="Símbolo <?php echo (int) $num; ?>" />
                    </figure>
                <?php } ?>
            </div>
        </section>

        <?php if ($resultado !== '') { ?>
            <p class="resultado <?php echo $esGanador ? 'resultado--gano' : ($esGameOver ? 'resultado--over' : 'resultado--perdio'); ?>">
                <?php echo htmlspecialchars($resultado); ?>
            </p>
        <?php } ?>

        <nav class="acciones">
            <?php if ($esGameOver) { ?>
                <button type="button" class="btn btn-primario" onclick="location.href='index.php'">Vuelve a jugar</button>
            <?php } else { ?>
                <button type="button" class="btn btn-primario" onclick="location.href='index.php?action=jugar'">Juguemos</button>
                <button type="button" class="btn btn-secundario" onclick="location.href='index.php?action=guardar'">Guardar puntaje</button>
            <?php } ?>
        </nav>

        <footer class="pie">
            <p>Tres iguales: +200 · Distintos: −10 · Puntaje inicial: <?php echo PUNTAJE_INICIAL; ?></p>
        </footer>
    </main>
</body>
</html>
